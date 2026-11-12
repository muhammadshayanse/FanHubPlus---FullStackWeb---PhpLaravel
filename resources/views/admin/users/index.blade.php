<x-admin-layout>
    <x-slot name="header"><h1 class="text-lg font-semibold text-white">Users</h1></x-slot>

    <style>
        .fh-admin-avatar-hover-zoom{z-index:1;transform-origin:center;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
        .fh-admin-avatar-hover-zoom:hover,.fh-admin-avatar-hover-zoom:focus-visible{z-index:30;transform:scale(1.18);border-color:rgba(196,181,253,.95);box-shadow:0 5px 16px rgba(0,0,0,.4),0 0 0 3px rgba(139,92,246,.18)}
        @media(max-width:700px){.fh-admin-avatar-hover-zoom:hover,.fh-admin-avatar-hover-zoom:focus-visible{transform:scale(1.12)}}
        @media(prefers-reduced-motion:reduce){.fh-admin-avatar-hover-zoom{transition:none}}
    </style>

    <div class="flex flex-wrap gap-3 mb-5">
        <form method="GET" class="flex gap-2 flex-1 min-w-0">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email…"
                   class="flex-1 bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            <select name="filter" class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2">
                <option value="">All</option>
                <option value="admin"   {{ request('filter') === 'admin'   ? 'selected' : '' }}>Admins</option>
                <option value="banned"  {{ request('filter') === 'banned'  ? 'selected' : '' }}>Banned</option>
                <option value="deleted" {{ request('filter') === 'deleted' ? 'selected' : '' }}>Deleted</option>
            </select>
            <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm rounded-lg transition">Filter</button>
        </form>
    </div>

    <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-800 text-sm">
            <thead class="bg-gray-800/50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">User</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Joined</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-400 uppercase">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @forelse ($users as $user)
                <tr @class(['hover:bg-gray-800/30 transition', 'opacity-50' => $user->trashed(), 'bg-amber-400/[0.045]' => $user->isSuperAdmin()])>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if ($user->hasAvatarPhoto())
                                <button type="button" data-avatar-lightbox-trigger data-avatar-target="#admin-user-avatar-{{ $user->id }}" aria-label="Preview {{ $user->name }}'s profile photo" title="{{ $user->avatarSource() === 'google' ? 'Google profile photo — hover to enlarge; click to inspect' : 'Uploaded photo — hover to enlarge; click to inspect' }}" @class(['fh-admin-avatar-corner-hover fh-admin-avatar-hover-zoom group relative h-11 w-11 shrink-0 overflow-hidden rounded-full border border-violet-300/35 bg-gray-800 shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-violet-300 cursor-zoom-in transition hover:border-violet-200 hover:shadow-md hover:shadow-violet-950/30'])>
                                    <img id="admin-user-avatar-{{ $user->id }}" src="{{ $user->avatarUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                    @if ($user->avatarSource() !== 'google')
                                        <span aria-hidden="true" class="fh-admin-avatar-hover-overlay text-white"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m16 16 4.5 4.5M10.8 7.8v6m-3-3h6"/></svg></span>
                                    @endif
                                </button>
                            @else
                                <div role="img" aria-label="No profile photo" title="No profile photo" class="fh-admin-user-avatar-empty grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-full border bg-gradient-to-br from-gray-800 to-gray-900 text-gray-500 shadow-sm">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke-width="1.5"/><path d="M4.8 20c.7-3.5 3.3-5.5 7.2-5.5s6.5 2 7.2 5.5" stroke-width="1.5" stroke-linecap="round"/></svg>
                                </div>
                            @endif
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-medium text-white">{{ $user->isSuperAdmin() ? $user->displayName() : $user->name }}</p>
                                    @if ($user->isSuperAdmin())
                                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-300/25 bg-amber-300/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-200"><svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="m10 1.7 2.3 4.7 5.2.8-3.8 3.7.9 5.2-4.6-2.5-4.6 2.5.9-5.2L2.5 7.2l5.2-.8L10 1.7Z"/></svg>Owner</span>
                                    @endif
                                </div>
                                <div class="mt-0.5 flex flex-wrap items-center gap-1.5">
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    @if ($user->firebase_uid)
                                        <span title="This account is linked to Google sign-in" class="inline-flex items-center rounded-full border border-blue-400/25 bg-blue-400/[.08] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-blue-200">Google linked</span>
                                    @else
                                        <span title="This account uses email and password sign-in" class="inline-flex items-center rounded-full border border-gray-600/70 bg-gray-700/35 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-gray-300">Email / password</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex flex-wrap gap-1">
                            @if ($user->isAdmin())
                                <x-user-role-badge :user="$user" />
                            @elseif ($user->role === 'organizer')
                                <span class="px-2 py-0.5 text-xs rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/40">Organizer</span>
                            @endif
                            @if ($user->isBanned())
                                <span class="px-2 py-0.5 text-xs rounded-full bg-red-500/20 text-red-300 border border-red-500/40">Banned</span>
                            @endif
                            @if ($user->trashed())
                                <span class="px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400 border border-gray-600">Deleted</span>
                            @endif
                            @if (!$user->isAdmin() && !$user->isBanned() && !$user->trashed())
                                <span class="px-2 py-0.5 text-xs rounded-full bg-green-500/20 text-green-300 border border-green-500/40">Active</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-3 flex-wrap">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="text-indigo-400 hover:text-indigo-300 transition">View</a>

                            @if ($user->id !== auth()->id())
                                @if (!$user->trashed())
                                    @if ($user->isAdmin())
                                        @if (auth()->user()->isSuperAdmin() && !$user->isSuperAdmin())
                                            <form method="POST" action="{{ route('admin.users.demote', $user) }}">@csrf
                                                <button class="text-yellow-400 hover:text-yellow-300 transition">Demote</button>
                                            </form>
                                        @endif
                                    @elseif ($user->role === 'organizer')
                                        <form method="POST" action="{{ route('admin.users.demote-organizer', $user) }}">@csrf
                                            <button class="text-yellow-400 hover:text-yellow-300 transition">Remove organizer</button>
                                        </form>
                                        @if (auth()->user()->isSuperAdmin())
                                            <form method="POST" action="{{ route('admin.users.promote', $user) }}">@csrf
                                                <button class="text-green-400 hover:text-green-300 transition">Promote admin</button>
                                            </form>
                                        @endif
                                    @else
                                        <form method="POST" action="{{ route('admin.users.promote-organizer', $user) }}">@csrf
                                            <button class="text-blue-400 hover:text-blue-300 transition">Make organizer</button>
                                        </form>
                                        @if (auth()->user()->isSuperAdmin())
                                            <form method="POST" action="{{ route('admin.users.promote', $user) }}">@csrf
                                                <button class="text-green-400 hover:text-green-300 transition">Promote admin</button>
                                            </form>
                                        @endif
                                    @endif

                                    @if (!$user->isAdmin())
                                        @if ($user->isBanned())
                                            <form method="POST" action="{{ route('admin.users.unban', $user) }}">@csrf
                                                <button class="text-blue-400 hover:text-blue-300 transition">Unban</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.ban', $user) }}">@csrf
                                                <button class="text-orange-400 hover:text-orange-300 transition">Ban</button>
                                            </form>
                                        @endif

                                    @endif
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Permanently delete this user and their account data? This cannot be undone.')">@csrf @method('DELETE')
                                            <button class="text-red-400 hover:text-red-300 transition">Delete permanently</button>
                                        </form>
                                    @endif
                                @else
                                    <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">@csrf
                                        <button class="text-green-400 hover:text-green-300 transition">Restore</button>
                                    </form>
                                    @if (auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                              onsubmit="return confirm('Permanently delete this user and their account data? This cannot be undone.')">@csrf @method('DELETE')
                                            <button class="text-red-400 hover:text-red-300 transition">Delete permanently</button>
                                        </form>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-10 text-center text-gray-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4">{{ $users->links() }}</div>
    </div>
</x-admin-layout>
