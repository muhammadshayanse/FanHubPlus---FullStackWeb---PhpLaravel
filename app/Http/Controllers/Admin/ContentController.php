<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\LogsAdminActivity;
use App\Models\Category;
use App\Models\Content;
use App\Support\UploadStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentController extends Controller
{
    use LogsAdminActivity;
    public function index(Request $request): View
    {
        $contents = Content::withTrashed()->with(['user', 'category'])
            ->whereNotIn('type', ['music', 'podcast'])
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->category, fn($q, $v) => $q->where('category_id', $v))
            ->when($request->status, fn($q, $v) => $v === 'trashed' ? $q->onlyTrashed() : $q->where('status', $v))
            ->latest()->paginate(20)->withQueryString();

        $categories = Category::orderBy('name')->get();
        return view('admin.contents.index', compact('contents', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.contents.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type'        => 'required|in:movie,series,anime,game,art,other',
            'genre'       => 'nullable|string|max:100',
            'year'        => 'nullable|integer|min:1900|max:' . (date('Y') + 2),
            'body'        => 'required|string',
            'trailer_url' => 'nullable|url:https|max:2048',
            'video_file' => 'nullable|file|mimes:mp4,webm,ogg|max:102400',
            'hero_caption' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'status'      => 'required|in:draft,published',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data['user_id'] = auth()->id();
        $data['is_featured'] = $request->boolean('is_featured');
        if ($request->hasFile('thumbnail')) $data['thumbnail'] = UploadStorage::store($request->file('thumbnail'), 'thumbnails', 'public', 'thumbnail');
        if ($request->hasFile('video_file')) {
            $data['video_path'] = UploadStorage::store($request->file('video_file'), 'videos', 'public', 'video_file');
            $data['trailer_url'] = null;
        }
        unset($data['video_file']);
        Content::create($data);
        return redirect()->route('admin.contents.index')->with('success', 'Content created.');
    }

    public function edit(Content $content): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.contents.edit', compact('content', 'categories'));
    }

    public function update(Request $request, Content $content): RedirectResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type'        => 'required|in:movie,series,anime,game,art,other',
            'genre'       => 'nullable|string|max:100',
            'year'        => 'nullable|integer|min:1900|max:' . (date('Y') + 2),
            'body'        => 'required|string',
            'trailer_url' => 'nullable|url:https|max:2048',
            'video_file' => 'nullable|file|mimes:mp4,webm,ogg|max:102400',
            'hero_caption' => 'nullable|string|max:500',
            'is_featured' => 'nullable|boolean',
            'status'      => 'required|in:draft,published',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_thumbnail' => 'nullable|boolean',
            'remove_video' => 'nullable|boolean',
        ]);
        $oldThumbnail = $content->thumbnail;
        $oldVideo = $content->video_path;
        $data['is_featured'] = $request->boolean('is_featured');
        if ($request->hasFile('thumbnail')) $data['thumbnail'] = UploadStorage::store($request->file('thumbnail'), 'thumbnails', 'public', 'thumbnail');
        elseif ($request->boolean('remove_thumbnail')) $data['thumbnail'] = null;
        if ($request->boolean('remove_video')) {
            $data['video_path'] = null;
            $data['trailer_url'] = null;
        } elseif ($request->hasFile('video_file')) {
            $data['video_path'] = UploadStorage::store($request->file('video_file'), 'videos', 'public', 'video_file');
            $data['trailer_url'] = null;
        }
        unset($data['video_file'], $data['remove_video']);
        $content->update($data);
        if ($oldThumbnail && $oldThumbnail !== $content->thumbnail && !filter_var($oldThumbnail, FILTER_VALIDATE_URL)) Storage::disk('public')->delete($oldThumbnail);
        if ($oldVideo && $oldVideo !== $content->video_path) Storage::disk('public')->delete($oldVideo);
        return redirect()->route('admin.contents.index')->with('success', 'Content updated.');
    }

    public function destroy(Content $content): RedirectResponse
    {
        $this->auditLog('content.delete', 'Content', $content->id, "Deleted: {$content->title}");
        $content->delete();
        return back()->with('success', 'Content soft-deleted.');
    }

    public function moderate(Content $content): RedirectResponse
    {
        $nextStatus = $content->status === 'published' ? 'draft' : 'published';
        $content->update(['status' => $nextStatus]);
        $this->auditLog('content.moderate', 'Content', $content->id, "Set {$content->title} to {$nextStatus}");

        return back()->with('success', $nextStatus === 'draft'
            ? 'Content hidden from the site.'
            : 'Content published on the site.');
    }

    public function restore(int $id): RedirectResponse
    {
        Content::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Content restored.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Only the Super Admin can permanently delete content.');
        $content = Content::withTrashed()->findOrFail($id);
        $this->auditLog('content.force_delete', 'Content', $content->id, "Permanently deleted: {$content->title}");
        foreach ([$content->thumbnail, $content->video_path] as $path) {
            if (filled($path) && ! filter_var($path, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($path);
            }
        }
        $content->forceDelete();

        return back()->with('success', 'Content permanently deleted.');
    }

}
