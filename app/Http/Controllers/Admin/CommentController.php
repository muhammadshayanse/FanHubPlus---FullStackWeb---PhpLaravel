<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentComment;
use App\Notifications\SiteNotification;
use App\Support\SiteNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'approved');
        abort_unless(in_array($status, ['pending', 'approved', 'rejected', 'all'], true), 404);

        $comments = ContentComment::query()
            ->with(['user:id,name,email,avatar,updated_at,is_admin,banned_at', 'content:id,title'])
            ->leftJoin('users as comment_authors', 'comment_authors.id', '=', 'content_comments.user_id')
            ->select('content_comments.*')
            ->whereNull('parent_id')
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($request->integer('content_id'), fn ($query, $id) => $query->where('content_id', $id))
            ->when($request->integer('user_id'), fn ($query, $id) => $query->where('user_id', $id))
            ->orderByRaw('CASE WHEN comment_authors.id IS NULL OR comment_authors.banned_at IS NOT NULL OR comment_authors.deleted_at IS NOT NULL THEN 1 ELSE 0 END')
            ->orderByDesc('comment_authors.is_admin')
            ->latest('content_comments.created_at')
            ->paginate(25)
            ->withQueryString();

        $threadParents = $comments->getCollection();
        while ($threadParents->isNotEmpty()) {
            foreach ($threadParents as $threadParent) {
                $threadParent->setRelation('replies', collect());
            }

            $children = ContentComment::query()
                ->whereIn('parent_id', $threadParents->modelKeys())
                ->with('user:id,name,email,avatar,updated_at,is_admin,banned_at')
                ->leftJoin('users as comment_authors', 'comment_authors.id', '=', 'content_comments.user_id')
                ->select('content_comments.*')
                ->orderByRaw('CASE WHEN comment_authors.id IS NULL OR comment_authors.banned_at IS NOT NULL OR comment_authors.deleted_at IS NOT NULL THEN 1 ELSE 0 END')
                ->orderBy('content_comments.created_at')
                ->get();

            if ($children->isEmpty()) {
                break;
            }

            $childrenByParent = $children->groupBy('parent_id');
            foreach ($threadParents as $threadParent) {
                $threadParent->setRelation('replies', $childrenByParent->get($threadParent->id, collect()));
            }

            $threadParents = $children;
        }

        return view('admin.comments.index', compact('comments', 'status'));
    }

    public function update(Request $request, ContentComment $comment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'admin_reaction' => ['nullable', 'in:like,heart,thanks,laugh,wow,celebrate,fire,clap,sad,thinking,love,party,handshake,wave,raised_hands,ok_hand,fingers_crossed,heart_hands'],
        ]);

        $before = $comment->only(['status', 'admin_reaction']);
        $comment->update($data);
        $comment->refresh();

        $changed = collect($before)->contains(fn ($value, $field) => $value !== $comment->{$field});
        if ($changed && $comment->user) {
            $parts = [];
            if ($before['status'] !== $comment->status) {
                $parts[] = match ($comment->status) {
                    'approved' => 'Your comment is public now.',
                    'rejected' => 'Your comment was removed from public view.',
                    default => 'Your comment is hidden while it is being reviewed.',
                };
            }
            if ($before['admin_reaction'] !== $comment->admin_reaction && filled($comment->admin_reaction)) {
                $parts[] = 'FanHub reacted '.match ($comment->admin_reaction) { 'like' => '👍', 'heart' => '❤️', 'thanks' => '🙏', 'laugh' => '😂', 'wow' => '😮', 'celebrate' => '🎉', 'fire' => '🔥', 'clap' => '👏', 'sad' => '😢', 'thinking' => '🤔', 'love' => '😍', 'party' => '🥳', 'handshake' => '🤝', 'wave' => '👋', 'raised_hands' => '🙌', 'ok_hand' => '👌', 'fingers_crossed' => '🤞', 'heart_hands' => '🫶', default => '✨' }.'.';
            }

            if ($parts !== []) {
                $comment->user->notify(new SiteNotification(
                    'Update on your comment',
                    implode(' ', $parts),
                    $comment->content ? route('contents.show', $comment->content).'#comments-'.$comment->id : route('explore'),
                    'comment',
                    true,
                    true,
                    SiteNotifications::actorMeta($request->user(), $comment->content?->title),
                ));
            }
        }

        return back()->with('success', 'Comment moderation settings saved. Post public replies from the comment thread.');
    }

    public function destroy(ContentComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted from the community.');
    }
}

