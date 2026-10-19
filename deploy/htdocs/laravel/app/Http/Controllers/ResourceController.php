<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResourceRequest;
use App\Models\Resource as FanResource;
use App\Support\UploadStorage;
use App\Support\SiteNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = FanResource::with(['user', 'content'])->where('is_approved', true)->latest()->paginate(24);
        return view('resources.index', compact('resources'));
    }

    public function store(StoreResourceRequest $request): RedirectResponse
    {
        $file = $request->file('file');
        $thumbnail = in_array(strtolower((string) $file->getMimeType()), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)
            ? UploadStorage::store($file, 'resource-thumbnails', 'public', 'file')
            : null;
        $storedFile = null;

        try {
            $storedFile = UploadStorage::store($file, 'fan-resources', 'local', 'file');
            $resource = $request->user()->resources()->create([
                ...$request->safe()->except('file'),
                'file_path' => $storedFile,
                'thumbnail_path' => $thumbnail,
                'file_size_kb' => (int) ceil($file->getSize() / 1024),
            ]);

        } catch (\Throwable $exception) {
            if ($thumbnail) {
                Storage::disk('public')->delete($thumbnail);
            }
            if ($storedFile) {
                Storage::disk('local')->delete($storedFile);
            }

            throw $exception;
        }

        SiteNotifications::notifyAdmins(
            'Resource awaiting review',
            $request->user()->name.' submitted “'.$resource->title.'” for moderator review.',
            route('admin.resources.index', ['resource_id' => $resource->id]),
            'resource',
            (int) $request->user()->id,
            [
                'actor_name' => $request->user()->name,
                'actor_email' => $request->user()->email,
                'actor_avatar' => $request->user()->avatarUrl(),
                'heading' => $resource->title,
            ],
        );

        return back()->with('success', 'Resource submitted for moderator review.');
    }

    public function download(FanResource $resource): Response
    {
        abort_unless($resource->is_approved && Storage::disk('local')->exists($resource->file_path), 404);
        $resource->increment('download_count');
        return Storage::disk('local')->download($resource->file_path, basename($resource->file_path));
    }
}
