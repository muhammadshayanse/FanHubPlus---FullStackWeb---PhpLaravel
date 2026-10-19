<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\LogsAdminActivity;
use App\Models\Category;
use App\Models\Event;
use App\Support\UploadStorage;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Support\EventLocations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    use LogsAdminActivity;
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:120',
            'status' => 'nullable|in:all,upcoming,ongoing,past,trashed',
            'category' => 'nullable|integer|exists:categories,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'sort' => 'nullable|in:soonest,latest,popular,newest',
        ]);

        $now = now();
        $status = $filters['status'] ?? 'all';
        $categories = Category::orderBy('name')->get(['id', 'name']);
        $events = Event::withTrashed()->with(['user', 'category'])
            ->withCount([
                'rsvps as going_count' => fn ($query) => $query->where('status', 'going'),
                'rsvps as interested_count' => fn ($query) => $query->where('status', 'interested'),
            ])
            ->when($status === 'trashed', fn ($query) => $query->onlyTrashed())
            ->when($status !== 'trashed', fn ($query) => $query->whereNull('deleted_at'))
            ->when($status === 'upcoming', fn ($query) => $query->where('start_datetime', '>', $now))
            ->when($status === 'ongoing', fn ($query) => $query->where('start_datetime', '<=', $now)->where('end_datetime', '>', $now))
            ->when($status === 'past', fn ($query) => $query->where('start_datetime', '<=', $now)->where(fn ($q) => $q->whereNull('end_datetime')->orWhere('end_datetime', '<=', $now)))
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters) {
                $term = '%'.trim($filters['search']).'%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)
                    ->orWhere('city', 'like', $term)
                    ->orWhere('venue_name', 'like', $term));
            })
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('start_datetime', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('start_datetime', '<=', $date))
            ->when(($filters['sort'] ?? 'soonest') === 'popular', fn ($query) => $query->orderByDesc('going_count')->orderBy('start_datetime'))
            ->when(($filters['sort'] ?? 'soonest') === 'latest', fn ($query) => $query->orderByDesc('start_datetime'))
            ->when(($filters['sort'] ?? 'soonest') === 'newest', fn ($query) => $query->latest())
            ->when(($filters['sort'] ?? 'soonest') === 'soonest', fn ($query) => $query->orderBy('start_datetime'))
            ->paginate(20)->withQueryString();

        $stats = [
            'upcoming' => Event::where('start_datetime', '>', $now)->count(),
            'ongoing' => Event::where('start_datetime', '<=', $now)->where('end_datetime', '>', $now)->count(),
            'past' => Event::where('start_datetime', '<=', $now)->where(fn ($query) => $query->whereNull('end_datetime')->orWhere('end_datetime', '<=', $now))->count(),
            'trashed' => Event::onlyTrashed()->count(),
        ];

        return view('admin.events.index', compact('events', 'categories', 'stats', 'status'));
    }

    public function edit(Event $event): View
    {
        $categories = Category::orderBy('name')->get();
        $countries = config('event_locations.countries', []);
        return view('admin.events.edit', compact('event', 'categories', 'countries'));
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => null,
            'categories' => Category::orderBy('name')->get(),
            'countries' => config('event_locations.countries', []),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $this->prepareLocation($request->safe()->except('cover_image'));
        if ($request->hasFile('cover_image')) $data['cover_image'] = UploadStorage::store($request->file('cover_image'), 'events', 'public', 'cover_image');
        $event = Event::create($data + ['user_id' => $request->user()->id]);
        $this->auditLog('event.create', 'Event', $event->id, "Created: {$event->title}");

        return redirect()->route('admin.events.index')->with('success', 'Event created.');
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $data = $this->prepareLocation($request->safe()->except('cover_image'));
        $oldCover = $event->cover_image;
        $newCover = null;
        if ($request->hasFile('cover_image')) {
            $newCover = UploadStorage::store($request->file('cover_image'), 'events', 'public', 'cover_image');
            $data['cover_image'] = $newCover;
        }
        try { $event->update($data); }
        catch (\Throwable $exception) { if ($newCover) Storage::disk('public')->delete($newCover); throw $exception; }
        if ($newCover && $oldCover) Storage::disk('public')->delete($oldCover);

        $this->auditLog('event.update', 'Event', $event->id, "Updated: {$event->title}");
        return redirect()->route('admin.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->auditLog('event.delete', 'Event', $event->id, "Deleted: {$event->title}");
        $event->delete();
        return back()->with('success', 'Event soft-deleted.');
    }

    public function restore(int $id): RedirectResponse
    {
        Event::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Event restored.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Only the Super Admin can permanently delete events.');
        $event = Event::withTrashed()->findOrFail($id);
        $this->auditLog('event.force_delete', 'Event', $event->id, "Permanently deleted: {$event->title}");
        if ($event->cover_image && ! filter_var($event->cover_image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($event->cover_image);
        }
        $event->forceDelete();

        return back()->with('success', 'Event permanently deleted.');
    }

    private function prepareLocation(array $data): array
    {
        $custom = (bool) ($data['custom_location'] ?? false);
        unset($data['custom_location']);
        $coordinates = $custom ? null : EventLocations::coordinates($data['country'] ?? null, $data['city'] ?? null);
        if ($coordinates) [$data['latitude'], $data['longitude']] = $coordinates;
        return $data;
    }
}
