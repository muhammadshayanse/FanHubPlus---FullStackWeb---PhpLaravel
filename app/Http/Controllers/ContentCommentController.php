<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\ContentComment;
use App\Models\ContentCommentReaction;
use App\Models\User;
use App\Notifications\SiteNotification;
use App\Support\SiteNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContentCommentController extends Controller
{
    public function redirectLegacy(string $content): \Illuminate\Http\RedirectResponse
    {
        return redirect()->to(route('contents.show', $content).'#comments');
    }

    public function react(Request $request, ContentComment $comment): RedirectResponse
    {
        abort_unless($comment->status === 'approved' && $comment->content?->isPublished(), 404);
        abort_unless($comment->user && ! $comment->user->isBanned(), 404, 'Reactions are unavailable for this comment.');

        $data = $request->validate([
            'reaction' => ['required', 'in:like,dislike'],
        ]);

        $reaction = ContentCommentReaction::query()
            ->where('comment_id', $comment->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($reaction?->reaction === $data['reaction']) {
            $reaction->delete();
        } else {
            ContentCommentReaction::updateOrCreate(
                ['comment_id' => $comment->id, 'user_id' => $request->user()->id],
                ['reaction' => $data['reaction']],
            );
        }

        $rootId = $comment->parent_id ?? $comment->id;

        return back()->withFragment('comments-'.$rootId);
    }

    public function store(Request $request, Content $content): RedirectResponse
    {
        abort_unless($content->isPublished() || $request->user()->isAdmin(), 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = ContentComment::create([
            'content_id' => $content->id,
            'user_id' => $request->user()->id,
            'body' => trim($data['body']),
            'status' => 'approved',
        ]);

        SiteNotifications::notifyAdmins(
            'New public comment',
            $request->user()->name.' commented on '.$content->title.'.',
            route('admin.comments.index', ['status' => 'approved', 'content_id' => $content->id]),
            'comment',
            (int) $request->user()->id,
            [
                'actor_name' => $request->user()->name,
                'actor_email' => $request->user()->email,
                'actor_avatar' => $request->user()->avatarUrl(),
                'heading' => $content->title,
                'comment_id' => $comment->id,
            ],
        );

        return redirect()->to(route('contents.show', $content).'#comments-'.$comment->id)
            ->with('comment_saved', 'Your comment is now visible to everyone.');
    }

    public function reply(Request $request, ContentComment $comment): RedirectResponse
    {
        abort_unless($comment->status === 'approved', 404);
        abort_unless($comment->user && ! $comment->user->isBanned(), 404, 'Replies are unavailable for this comment.');
        abort_unless($comment->content?->isPublished() || $request->user()->isAdmin(), 404);

        $data = $request->validate(['reply_body' => ['required', 'string', 'max:2000']]);
        $reply = ContentComment::create([
            'content_id' => $comment->content_id,
            'parent_id' => $comment->id,
            'user_id' => $request->user()->id,
            'body' => trim($data['reply_body']),
            'status' => 'approved',
        ]);

        $contentTitle = $comment->content->title;
        $replyUrl = route('contents.show', $comment->content).'#comments-'.$reply->id;
        $actorMeta = [
            'actor_id' => $request->user()->id,
            'actor_name' => $request->user()->name,
            'actor_email' => $request->user()->email,
            'actor_avatar' => $request->user()->avatarUrl(),
            'heading' => $contentTitle,
            'comment_id' => $reply->id,
        ];
        $notifiedUserIds = collect();

        if ($comment->user && $comment->user_id !== $request->user()->id) {
            $comment->user->notify(new SiteNotification(
                'New reply to your comment',
                $request->user()->name.' replied to your comment on '.$contentTitle.'.',
                $replyUrl,
                'comment',
                meta: $actorMeta,
            ));
            $notifiedUserIds->push($comment->user_id);
        }

        preg_match_all('/@([\w.+-]+@[\w.-]+\.[A-Za-z]{2,})/u', $data['reply_body'], $mentionMatches);
        $mentionedEmails = collect($mentionMatches[1] ?? [])->map(fn ($email) => mb_strtolower($email))->unique()->take(10);
        foreach ($mentionedEmails as $email) {
            $mentionedUser = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
            if (! $mentionedUser || $mentionedUser->id === $request->user()->id || $notifiedUserIds->contains($mentionedUser->id)) {
                continue;
            }

            $mentionedUser->notify(new SiteNotification(
                'You were mentioned in a reply',
                $request->user()->name.' mentioned you in a reply on '.$contentTitle.'.',
                $replyUrl,
                'comment',
                meta: $actorMeta,
            ));
            $notifiedUserIds->push($mentionedUser->id);
        }

        SiteNotifications::notifyAdmins(
            'New public comment reply',
            $request->user()->name.' replied on '.$comment->content->title.'.',
            route('admin.comments.index', ['status' => 'approved', 'content_id' => $comment->content_id]),
            'comment',
            (int) $request->user()->id,
            $actorMeta,
            $notifiedUserIds->all(),
        );

        return back()->with('comment_saved', 'Your reply is now visible to everyone.')
            ->withFragment('comments-'.$reply->id);
    }

    public function update(Request $request, ContentComment $comment): RedirectResponse
    {
        abort_unless($comment->user_id === $request->user()->id, 403);
        abort_unless(
            $request->user()->isSuperAdmin()
                || $request->user()->isAdmin()
                || ($comment->created_at && $comment->created_at->greaterThanOrEqualTo(now()->subMinutes(15))),
            403,
            'Comments can only be edited within 15 minutes.'
        );
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $comment->update(['body' => trim($data['body']), 'edited_at' => now()]);
        $rootId = $comment->parent_id ?? $comment->id;

        return back()->with('comment_saved', 'Your comment has been updated.')
            ->withFragment('comments-'.$rootId);
    }

    public function destroy(Request $request, ContentComment $comment): RedirectResponse
    {
        abort_unless($comment->user_id === $request->user()->id, 403);
        abort_unless(
            $request->user()->isSuperAdmin()
                || $request->user()->isAdmin()
                || ($comment->created_at && $comment->created_at->greaterThanOrEqualTo(now()->subHours(15))),
            403,
            'Comments can only be deleted within 15 hours.'
        );
        $rootId = $comment->parent_id ?? $comment->id;
        $content = $comment->content;
        $comment->delete();

        return redirect()->route('contents.show', $content)
            ->with('comment_saved', 'Your comment has been deleted.')
            ->withFragment('comments-'.$rootId);
    }
}
