<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\LogsAdminActivity;
use App\Http\Requests\StoreMerchandiseRequest;
use App\Http\Requests\UpdateMerchandiseRequest;
use App\Models\Category;
use App\Models\Merchandise;
use App\Models\MerchandiseImage;
use App\Models\MerchandiseTag;
use App\Support\UploadStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MerchandiseController extends Controller
{
    use LogsAdminActivity;

    public function create(): View
    {
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        $tags = MerchandiseTag::orderBy('name')->get();

        return view('admin.merchandise.create', compact('categories', 'tags'));
    }

    public function store(StoreMerchandiseRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'gallery', 'tags']);

        if ($request->hasFile('image')) {
            $data['image'] = UploadStorage::store($request->file('image'), 'merchandise', 'public', 'image');
        }

        $merchandise = $request->user()->merchandise()->create($data);

        foreach ($request->file('gallery', []) as $index => $file) {
            $path = UploadStorage::store($file, 'merchandise', 'public', 'gallery');
            $merchandise->images()->create(['image_path' => $path, 'sort_order' => $index]);
        }

        $merchandise->tags()->sync($request->input('tags', []));
        $this->auditLog('merchandise.create', 'Merchandise', $merchandise->id, "Created listing: {$merchandise->title}");

        return redirect()->route('admin.merchandise.index')->with('success', 'Merchandise created.');
    }

    public function index(Request $request): View
    {
        $merchandise = Merchandise::withTrashed()->with(['user', 'category'])
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->status, fn($q, $v) => $v === 'trashed' ? $q->onlyTrashed() : $q->where('status', $v))
            ->latest()->paginate(20)->withQueryString();

        $categories = Category::orderBy('name')->get();
        return view('admin.merchandise.index', compact('merchandise', 'categories'));
    }

    public function edit(Merchandise $merchandise): View
    {
        $categories = Category::orderBy('name')->get();
        $tags = MerchandiseTag::orderBy('name')->get();
        $merchandise->load(['tags', 'images', 'category']);

        return view('admin.merchandise.edit', compact('merchandise', 'categories', 'tags'));
    }

    public function update(UpdateMerchandiseRequest $request, Merchandise $merchandise): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'gallery', 'tags']);
        $oldImage = $merchandise->image;
        if ($request->hasFile('image')) {
            $data['image'] = UploadStorage::store($request->file('image'), 'merchandise', 'public', 'image');
        }

        $merchandise->update($data);

        if ($oldImage && $oldImage !== $merchandise->image && ! filter_var($oldImage, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($oldImage);
        }

        if ($request->hasFile('gallery')) {
            $nextOrder = (int) $merchandise->images()->max('sort_order') + 1;
            foreach ($request->file('gallery') as $index => $file) {
                $path = UploadStorage::store($file, 'merchandise', 'public', 'gallery');
                $merchandise->images()->create(['image_path' => $path, 'sort_order' => $nextOrder + $index]);
            }
        }

        $merchandise->tags()->sync($request->input('tags', []));
        $this->auditLog('merchandise.update', 'Merchandise', $merchandise->id, "Updated listing: {$merchandise->title}");

        return redirect()->route('admin.merchandise.index')->with('success', 'Merchandise updated.');
    }

    public function destroyImage(Merchandise $merchandise, MerchandiseImage $image): RedirectResponse
    {
        $image = $merchandise->images()->findOrFail($image->id);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image removed.');
    }

    public function destroy(Merchandise $merchandise): RedirectResponse
    {
        $this->auditLog('merchandise.delete', 'Merchandise', $merchandise->id, "Removed listing: {$merchandise->title}");
        $merchandise->delete();
        return back()->with('success', 'Merchandise soft-deleted.');
    }

    public function moderate(Merchandise $merchandise): RedirectResponse
    {
        $nextStatus = $merchandise->status === 'active' ? 'inactive' : 'active';
        $merchandise->update(['status' => $nextStatus]);
        $this->auditLog('merchandise.moderate', 'Merchandise', $merchandise->id, "Set {$merchandise->title} to {$nextStatus}");

        return back()->with('success', $nextStatus === 'inactive'
            ? 'Shop listing deactivated.'
            : 'Shop listing reactivated.');
    }

    public function restore(int $id): RedirectResponse
    {
        Merchandise::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Merchandise restored.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Only the Super Admin can permanently delete shop listings.');
        $item = Merchandise::withTrashed()->with('images')->findOrFail($id);
        $this->auditLog('merchandise.force_delete', 'Merchandise', $item->id, "Permanently deleted: {$item->title}");
        foreach ([$item->image, ...$item->images->pluck('image_path')->all()] as $path) {
            if (filled($path) && ! filter_var($path, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($path);
            }
        }
        $item->tags()->detach();
        $item->images()->delete();
        $item->forceDelete();

        return back()->with('success', 'Shop listing permanently deleted.');
    }
}
