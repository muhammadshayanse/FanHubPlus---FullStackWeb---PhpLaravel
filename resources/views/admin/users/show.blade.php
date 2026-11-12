<x-admin-layout>
    <style>
        .fh-admin-avatar-hover-zoom{z-index:1;transform-origin:center;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
        .fh-admin-avatar-hover-zoom:hover,.fh-admin-avatar-hover-zoom:focus-visible{z-index:30;transform:scale(1.18);border-color:rgba(196,181,253,.95);box-shadow:0 5px 16px rgba(0,0,0,.4),0 0 0 3px rgba(139,92,246,.18)}
        @media(max-width:700px){.fh-admin-avatar-hover-zoom:hover,.fh-admin-avatar-hover-zoom:focus-visible{transform:scale(1.12)}}
        @media(prefers-reduced-motion:reduce){.fh-admin-avatar-hover-zoom{transition:none}}
    </style>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-white transition">← Users</a>
            <span class="text-gray-600">/</span>
            <h1 class="text-lg font-semibold text-white">{{ $user->isSuperAdmin() ? $user->displayName() : $user->name }}</h1>
        </div>
    </x-slot>

        <div class="max-w-4xl space-y-6">
        <div class="fh-admin-user-identity bg-gray-900 border border-gray-800 rounded-xl p-6 flex items-center gap-5">
            @if ($user->hasAvatarPhoto())
                <button type="button" data-avatar-lightbox-trigger data-avatar-target="#admin-user-avatar-{{ $user->id }}" aria-label="Preview {{ $user->name }}'s profile photo" @class(['fh-admin-avatar-corner-hover fh-admin-avatar-hover-zoom group relative h-16 w-16 shrink-0 overflow-hidden rounded-full border border-violet-300/35 bg-gray-800 shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-violet-300 transition hover:border-violet-200'])>
                    <img id="admin-user-avatar-{{ $user->id }}" src="{{ $user->avatarUrl() }}" alt="" class="h-full w-full object-cover">
                    <span aria-hidden="true" class="absolute inset-0 grid place-items-center bg-gray-950/55 text-white opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m16 16 4.5 4.5M10.8 7.8v6m-3-3h6"/></svg></span>
                </button>
            @else
                <div role="img" aria-label="No profile photo" title="No profile photo" class="fh-admin-user-avatar-empty grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-full border bg-gradient-to-br from-gray-800 to-gray-900 text-gray-500 shadow-md">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke-width="1.5"/><path d="M4.8 20c.7-3.5 3.3-5.5 7.2-5.5s6.5 2 7.2 5.5" stroke-width="1.5" stroke-linecap="round"/></svg>
                </div>
            @endif
            <div class="fh-admin-user-identity__copy">
                <h2 class="fh-admin-user-identity__name">{{ $user->isSuperAdmin() ? $user->displayName() : $user->name }}</h2>
                <p class="fh-admin-user-identity__email">{{ $user->email }}</p>
                <div class="fh-admin-user-identity__badges">
                    @if ($user->firebase_uid)
                        <span title="This account is linked to Google sign-in" class="inline-flex items-center rounded-full border border-blue-400/25 bg-blue-400/[.08] px-2 py-0.5 text-xs font-semibold text-blue-200">Google linked</span>
                    @else
                        <span title="This account uses email and password sign-in" class="inline-flex items-center rounded-full border border-gray-600/70 bg-gray-700/35 px-2 py-0.5 text-xs font-semibold text-gray-300">Email / password</span>
                    @endif
                    @if ($user->isAdmin())
                        <x-user-role-badge :user="$user" />
                    @endif
                    @if ($user->isBanned())
                        <span class="px-2 py-0.5 text-xs rounded-full bg-red-500/20 text-red-300 border border-red-500/40">Banned since {{ $user->banned_at->format('d M Y') }}</span>
                    @endif
                    @if ($user->trashed())
                        <span class="px-2 py-0.5 text-xs rounded-full bg-gray-700 text-gray-400 border border-gray-600">Deleted {{ $user->deleted_at->format('d M Y') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            @foreach ([
                ['label' => 'Content',   'value' => $user->contents()->count()],
                ['label' => 'Articles',  'value' => $user->articles()->count()],
                ['label' => 'Bookmarks', 'value' => $user->bookmarks()->count()],
                ['label' => 'Ratings',   'value' => $user->ratings()->count()],
                ['label' => 'Comments',  'value' => $user->contentComments()->count()],
            ] as $stat)
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-indigo-400">{{ $stat['value'] }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>

        <section class="overflow-hidden rounded-xl border border-gray-800 bg-gray-900">
            <div class="flex items-center justify-between gap-3 border-b border-gray-800 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-white">Star ratings</h2>
                    <p class="mt-1 text-xs text-gray-500">Each member can save one star rating per content item.</p>
                </div>
                <a href="{{ route('admin.comments.index', ['status' => 'all', 'user_id' => $user->id]) }}" class="text-sm font-medium text-violet-300 hover:text-white">View comments</a>
            </div>
            <div class="divide-y divide-gray-800">
                @forelse ($ratings as $rating)
                    <article class="px-5 py-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-medium text-white">{{ $rating->content?->title ?? 'Deleted content' }}</p>
                            <div class="flex items-center gap-2">
                                <span class="text-amber-300">{{ $rating->rating }}/5</span>
                                <span class="text-xs text-gray-500">Rating</span>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-600">{{ $rating->created_at?->format('M j, Y g:i A') }}</p>
                    </article>
                @empty
                    <p class="px-5 py-6 text-sm text-gray-500">This user has not rated any content.</p>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-gray-800 bg-gray-900">
            <div class="flex items-center justify-between gap-3 border-b border-gray-800 px-5 py-4">
                <div><h2 class="font-semibold text-white">Public comments</h2><p class="mt-1 text-xs text-gray-500">Comments and FanHub+ replies shown under content pages.</p></div>
                <a href="{{ route('admin.comments.index', ['status' => 'all', 'user_id' => $user->id]) }}" class="text-sm font-medium text-violet-300 hover:text-white">Comment panel</a>
            </div>
            <div class="divide-y divide-gray-800">
                @forelse ($comments as $comment)
                    <article class="px-5 py-4">
                        <p class="font-medium text-white">{{ $comment->content?->title ?? 'Deleted content' }}</p>
                        <p class="mt-2 break-words whitespace-pre-line text-sm text-gray-300">{{ $comment->body }}</p>
                        <p class="mt-2 text-xs text-gray-500">{{ ucfirst($comment->status) }} · {{ $comment->created_at?->format('M j, Y g:i A') }}</p>
                    </article>
                @empty
                    <p class="px-5 py-6 text-sm text-gray-500">This user has not commented on content.</p>
                @endforelse
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-gray-800 bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-800 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-white">Private support requests</h2>
                    <p class="mt-1 text-xs text-gray-500">Private replies and status updates appear in the user’s My messages.</p>
                </div>
                <a href="{{ route('admin.contact.index') }}" class="text-sm font-medium text-violet-300 hover:text-white">Contact inbox</a>
            </div>
            <div class="divide-y divide-gray-800">
                @forelse ($feedbackMessages as $message)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <p class="font-medium text-white">{{ $message->subject }}</p>
                            <p class="mt-1 text-xs text-gray-500">{{ $message->reference_code }} · {{ $message->statusLabel() }} · {{ $message->created_at?->format('M j, Y') }}</p>
                        </div>
                        <a href="{{ route('admin.feedback.show', $message) }}" class="text-sm text-indigo-300 hover:text-white">Open &amp; reply</a>
                    </div>
                @empty
                    <p class="px-5 py-6 text-sm text-gray-500">No contact form messages from this user.</p>
                @endforelse
            </div>
        </section>

        <div class="grid gap-4 rounded-xl border border-gray-800 bg-gray-900 p-5 text-sm sm:grid-cols-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Sign-in method</p>
                <p class="mt-1 text-white">{{ $user->firebase_uid ? 'Google linked' : 'Email and password' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Account created</p>
                <p class="mt-1 text-white">{{ $user->created_at?->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') ?? 'Unavailable' }}</p>
                <p class="mt-1 text-xs text-gray-500">Live from the account record · {{ config('app.timezone') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Current password last set / changed</p>
                @if ($user->password_changed_at)
                    <p class="mt-1 text-white">{{ $user->password_changed_at->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') }}</p>
                    <p class="mt-1 text-xs text-gray-500">Exact timestamp saved when the password was last changed or reset.</p>
                @else
                    <p class="mt-1 text-white">{{ $user->created_at?->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') ?? 'Not recorded' }}</p>
                    <p class="mt-1 text-xs text-amber-300">Estimate from account creation; this older account's exact password-change date was not stored. Future changes and resets will show the exact time.</p>
                @endif
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Account last updated</p>
                <p class="mt-1 text-white">{{ $user->updated_at?->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') ?? 'Unavailable' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Email verified</p>
                <p class="mt-1 text-white">{{ $user->email_verified_at?->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') ?? 'No' }}</p>
            </div>
            <div class="sm:col-span-2 border-t border-gray-800 pt-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Website data first recorded</p>
                <p class="mt-1 text-white">{{ $firstSiteRecordAt?->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') ?? 'No dated records found' }}</p>
                <p class="mt-1 text-xs text-gray-500">Calculated from the earliest user, content, category, article, or contact record. This is the earliest database activity; a separate website launch date is not stored.</p>
            </div>
        </div>
    </div>
</x-admin-layout>
