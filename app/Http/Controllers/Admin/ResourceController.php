<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource as FanResource;
use App\Support\SiteNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request): View
    {
        $resources = FanResource::with('user')
            ->when($request->integer('resource_id'), fn ($query, $id) => $query->whereKey($id))
            ->latest()->paginate(30)->withQueryString();
        return view('admin.resources.index', compact('resources'));
    }

    public function moderate(Request $request, FanResource $resource): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'reason' => ['nullable', 'required_if:decision,reject', 'string', 'max:1000'],
        ]);
        $wasApproved = $resource->is_approved;
        $previousReason = $resource->moderation_reason;
        $resource->update([
            'is_approved' => $data['decision'] === 'approve',
            'moderation_reason' => $data['decision'] === 'reject' ? $data['reason'] : null,
        ]);

        if (($wasApproved !== $resource->is_approved || $previousReason !== $resource->moderation_reason) && $resource->user) {
            $approved = $resource->is_approved;
            $message = $approved
                ? 'Your resource “'.$resource->title.'” has been approved and is now available.'
                : 'Your resource “'.$resource->title.'” was not approved. '.($resource->moderation_reason ?? '');

            $resource->user->notify(new \App\Notifications\SiteNotification(
                $approved ? 'Resource approved' : 'Resource update',
                trim($message),
                route('resources.index'),
                'resource',
                true,
                true,
                SiteNotifications::actorMeta($request->user(), $resource->title),
            ));
        }

        return back()->with('success', 'Resource moderation updated.');
    }
}
