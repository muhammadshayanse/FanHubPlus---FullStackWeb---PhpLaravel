<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContentRequest;
use App\Http\Requests\UpdateContentRequest;
use App\Models\Category;
use App\Models\Content;
use App\Services\AnalyticsLogger;
use App\Support\UploadStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(Request $request): View
    {
        $contents = Content::with(['user', 'category'])
            ->where('user_id', $request->user()->id)
            ->excludeAudioContent()
            ->latest()
            ->paginate(10);

        return view('contents.index', compact('contents'));
    }

    public function create(): View
    {
        return view('contents.create', [
            'categories' => Category::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreContentRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = UploadStorage::store($request->file('thumbnail'), 'thumbnails', 'public', 'thumbnail');
        }

        $request->user()->contents()->create($data);

        return redirect()->route('contents.index')
            ->with('success', 'Content created successfully.');
    }

    public function show(Request $request, Content $content, AnalyticsLogger $analytics): View
    {
        abort_if(in_array($content->type, ['music', 'podcast'], true), 404);
        abort_unless(
            $content->isPublished() || $request->user()?->can('update', $content),
            404
        );

        $analytics->log('content_view', ['content_id' => $content->id]);
        $sessionKey = 'viewed_content_' . $content->id;
        if (! session()->has($sessionKey)) {
            $content->increment('views_count');
            session()->put($sessionKey, true);
        }

        $content->load([
            'user', 'category',
            'tags' => fn ($query) => $query->withCount('contents'),
            'characters',
            'timelineEvents',
            'ratings',
        ]);

        $userBookmarked = auth()->check()
            ? $content->bookmarks()->where('user_id', auth()->id())->exists()
            : false;

        $userRating = auth()->check()
            ? $content->ratings()->where('user_id', auth()->id())->value('rating')
            : null;
        $comments = $content->comments()
            ->with('user:id,name,email,avatar,updated_at,is_admin,banned_at')
            ->with('staffReactions.user:id,name,email,avatar,updated_at,is_admin,role')
            ->where('status', 'approved')
            ->whereNull('parent_id')
            ->leftJoin('users as comment_authors', 'comment_authors.id', '=', 'content_comments.user_id')
            ->select('content_comments.*')
            ->withCount([
                'reactions as likes_count' => fn ($query) => $query->where('reaction', 'like'),
                'reactions as dislikes_count' => fn ($query) => $query->where('reaction', 'dislike'),
            ])
            ->orderByRaw('CASE WHEN comment_authors.id IS NULL OR comment_authors.banned_at IS NOT NULL OR comment_authors.deleted_at IS NOT NULL THEN 1 ELSE 0 END')
            ->orderByDesc('comment_authors.is_admin')
            ->latest('content_comments.created_at')
            ->paginate(10, ['*'], 'comments_page')
            ->withQueryString();
        $threadParents = $comments->getCollection();
        while ($threadParents->isNotEmpty()) {
            foreach ($threadParents as $threadParent) {
                $threadParent->setRelation('replies', collect());
            }

            $children = \App\Models\ContentComment::query()
                ->where('status', 'approved')
                ->whereIn('parent_id', $threadParents->modelKeys())
                ->with('user:id,name,email,avatar,updated_at,is_admin,banned_at')
                ->with('staffReactions.user:id,name,email,avatar,updated_at,is_admin,role')
                ->withCount([
                    'reactions as likes_count' => fn ($query) => $query->where('reaction', 'like'),
                    'reactions as dislikes_count' => fn ($query) => $query->where('reaction', 'dislike'),
                ])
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
        if (auth()->check()) {
            $viewerReactions = \App\Models\ContentCommentReaction::query()
                ->where('user_id', auth()->id())
                ->whereHas('comment', fn ($query) => $query->where('content_id', $content->id))
                ->pluck('reaction', 'comment_id');

            $pendingComments = $comments->getCollection();
            while ($pendingComments->isNotEmpty()) {
                foreach ($pendingComments as $pendingComment) {
                    $pendingComment->setAttribute('viewer_reaction', $viewerReactions->get($pendingComment->id));
                }
                $pendingComments = $pendingComments->flatMap(fn ($pendingComment) => $pendingComment->replies);
            }
        }
        $commentCount = $content->comments()->where('status', 'approved')->count();

        $userNote = auth()->check()
            ? $content->notes()->where('user_id', auth()->id())->value('note')
            : null;
        $noteDetails = auth()->check()
            ? $content->notes()->where('user_id', auth()->id())->first(['timestamp_seconds', 'is_spoiler'])
            : null;

        // Active fandom profile (for My List state)
        $profileId = session('active_profile_id');
        $profile   = ($profileId && $request->user())
            ? $request->user()->profiles()->whereKey($profileId)->first()
            : null;
        $inList    = $profile
            ? \App\Models\MyList::where('profile_id', $profile->id)->where('content_id', $content->id)->exists()
            : false;

        // Related chain: same genre OR category, excluding self, ordered by views
        $related = Content::with('category')
            ->where('status', 'published')
            ->excludeAudioContent()
            ->where('id', '!=', $content->id)
            ->where(function ($q) use ($content) {
                $q->where('genre', $content->genre)
                  ->orWhere('category_id', $content->category_id);
            })
            ->orderByDesc('views_count')
            ->limit(12)
            ->get();

        // "Play Next" = highest-viewed related item
        $playNext = $related->first();

        return view('contents.show', compact(
            'content', 'userBookmarked', 'userRating', 'comments', 'commentCount', 'userNote', 'noteDetails',
            'profile', 'inList', 'related', 'playNext'
        ));
    }

    public function edit(Content $content): View
    {
        $this->authorize('update', $content);

        return view('contents.edit', [
            'content'    => $content,
            'categories' => Category::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateContentRequest $request, Content $content): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail');
        $previousThumbnail = $content->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = UploadStorage::store($request->file('thumbnail'), 'thumbnails', 'public', 'thumbnail');
        }

        $content->update($data);

        if (! empty($data['thumbnail']) && $previousThumbnail && $previousThumbnail !== $content->thumbnail) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($previousThumbnail);
        }

        return redirect()->route('contents.index')
            ->with('success', 'Content updated successfully.');
    }

    public function destroy(Request $request, Content $content): RedirectResponse
    {
        $this->authorize('delete', $content);

        $content->delete();

        return redirect()->route('contents.index')
            ->with('success', 'Content deleted.');
    }
}
