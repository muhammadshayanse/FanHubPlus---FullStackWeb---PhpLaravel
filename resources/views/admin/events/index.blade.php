<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-semibold text-white">Events</h1>
                <p class="mt-0.5 text-xs text-gray-500">Manage community events</p>
            </div>
            <a href="{{ route('admin.events.create') }}"
               class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-violet-300/20 bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-950/40 transition duration-200 hover:-translate-y-0.5 hover:from-indigo-500 hover:to-violet-500 hover:shadow-indigo-900/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-300 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-950">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                </svg>
                Create Event
            </a>
        </div>
    </x-slot>

    @if (session('success'))<p class="mb-4 rounded-lg border border-emerald-500/30 bg-emerald-950/30 px-4 py-2 text-sm text-emerald-300" role="status">{{ session('success') }}</p>@endif
    <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ([['Upcoming', $stats['upcoming'], 'text-emerald-600 dark:text-emerald-300'], ['Ongoing', $stats['ongoing'], 'text-amber-600 dark:text-amber-300'], ['Past', $stats['past'], 'text-slate-500 dark:text-slate-300'], ['Trashed', $stats['trashed'], 'text-rose-600 dark:text-rose-300']] as [$label, $count, $tone])
            <div class="rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm dark:border-gray-800 dark:bg-gray-900"><p class="text-xs font-medium text-gray-500">{{ $label }}</p><p class="mt-1 text-2xl font-bold {{ $tone }}">{{ $count }}</p></div>
        @endforeach
    </div>
    <form method="GET" class="mb-5 grid grid-cols-1 gap-2 rounded-xl border border-gray-200 bg-white p-3 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:grid-cols-2 xl:grid-cols-7">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title…"
               class="flex-1 min-w-0 bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2">
        <select name="status" class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2">
            <option value="all" @selected($status === 'all')>All active events</option>
            <option value="upcoming" @selected($status === 'upcoming')>Upcoming</option>
            <option value="ongoing" @selected($status === 'ongoing')>Ongoing</option>
            <option value="past" @selected($status === 'past')>Past</option>
            <option value="trashed" @selected($status === 'trashed')>Trashed</option>
        </select>
        <select name="category" aria-label="Filter by category" class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)request('category') === (string)$category->id)>{{ $category->name }}</option>@endforeach</select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" aria-label="Events starting from" class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2">
        <input type="date" name="date_to" value="{{ request('date_to') }}" aria-label="Events starting through" class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2">
        <select name="sort" aria-label="Sort events" class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2"><option value="soonest" @selected(request('sort', 'soonest') === 'soonest')>Soonest first</option><option value="latest" @selected(request('sort') === 'latest')>Latest first</option><option value="popular" @selected(request('sort') === 'popular')>Most going</option><option value="newest" @selected(request('sort') === 'newest')>Recently added</option></select>
        <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm rounded-lg transition">Apply filters</button>
        <a href="{{ route('admin.events.index') }}" class="rounded-lg border border-gray-700 px-4 py-2 text-sm text-gray-300 transition hover:bg-gray-800">Reset</a>
    </form>

    <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-800 text-sm">
            <thead class="bg-gray-800/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Title</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Author</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Start</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Going / Interested</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @forelse ($events as $event)
                <tr class="hover:bg-gray-800/30 transition {{ $event->trashed() ? 'opacity-50' : '' }}">
                    <td class="px-5 py-3 font-medium text-white max-w-xs truncate">{{ $event->title }}</td>
                    <td class="px-5 py-3"><div class="flex flex-wrap items-center gap-2 text-gray-300">{{ $event->user?->displayName() ?? 'Unknown user' }}<x-user-role-badge :user="$event->user" /></div></td>
                    <td class="px-5 py-3 text-gray-400"><span class="block">{{ $event->start_datetime->format('d M Y') }}</span><span class="text-xs text-gray-500">{{ $event->start_datetime->format('h:i A') }}</span></td>
                    <td class="px-5 py-3"><span class="font-semibold text-emerald-600 dark:text-emerald-300">{{ $event->going_count }}</span><span class="text-gray-500"> / </span><span class="text-amber-600 dark:text-amber-300">{{ $event->interested_count }}</span></td>
                    <td class="px-5 py-3">
                        @if ($event->trashed())
                            <span class="px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400">Trashed</span>
                        @else
                            <span class="px-2 py-0.5 text-xs rounded-full border {{ $event->statusBadgeClass() }}">{{ ucfirst($event->status()) }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-3">
                            @if ($event->trashed())
                                <form method="POST" action="{{ route('admin.events.restore', $event->id) }}">@csrf
                                    <button class="text-green-400 hover:text-green-300 transition">Restore</button>
                                </form>
                                @if(auth()->user()->isSuperAdmin())<form method="POST" action="{{ route('admin.events.force-destroy', $event->id) }}" onsubmit="return confirm('Permanently delete this event? This cannot be undone.')">@csrf @method('DELETE')<button class="text-red-400 hover:text-red-300 transition">Delete permanently</button></form>@endif
                            @else
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-indigo-400 hover:text-indigo-300 transition">Edit</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hide this event? You can restore it from Trashed.')">@csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-300 transition">Hide</button>
                                </form>
                                @if(auth()->user()->isSuperAdmin())
                                    <form method="POST" action="{{ route('admin.events.force-destroy', $event->id) }}" onsubmit="return confirm('Permanently delete this event? This cannot be undone.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="whitespace-nowrap text-red-500 hover:text-red-300 transition">Delete permanently</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-500">No events found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $events->links() }}</div>
    </div>
</x-admin-layout>
