<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.contact.index') }}" class="text-gray-400 hover:text-white transition">← Contact</a>
            <span class="text-gray-600">/</span>
            <h1 class="text-lg font-semibold text-white truncate">{{ $feedback->subject }}</h1>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Breadcrumb --}}
        <div class="lg:col-span-3">
            <x-breadcrumb :crumbs="[
                ['label' => 'Contact', 'url' => route('admin.contact.index')],
                ['label' => $feedback->subject],
            ]" />
        </div>

        {{-- Message --}}
        <div class="lg:col-span-2 space-y-5">
            @php($submitterUnavailable = (bool) $feedback->submitter_deleted_at || ($feedback->user_id !== null && ! $feedback->user))
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-2.5 py-1 text-xs rounded-full border {{ $feedback->typeBadgeClass() }}">{{ $feedback->channel === 'contact' ? 'Contact' : 'Feedback' }}</span>
                    <span class="px-2.5 py-1 text-xs rounded-full border border-violet-400/30 bg-violet-500/10 text-violet-200">{{ $feedback->topicLabel() }}</span>
                    <span class="px-2.5 py-1 text-xs rounded-full border {{ $feedback->statusBadgeClass() }}">{{ $feedback->statusLabel() }}</span>
                    <span class="text-xs text-gray-500 ml-auto">{{ $feedback->created_at->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') }} · {{ config('app.timezone') }}</span>
                </div>
                <h2 class="text-white font-semibold mb-3">{{ $feedback->subject }}</h2>
                <p class="break-words text-gray-300 text-sm leading-relaxed whitespace-pre-wrap">{{ $feedback->message }}</p>
                @if ($feedback->context_url)
                    <a href="{{ $feedback->context_url }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex break-all text-sm text-violet-300 underline decoration-violet-400/40 underline-offset-4 hover:text-white">Open related page</a>
                @endif
            </div>

            {{-- Submitter info --}}
            <div class="fh-admin-feedback-sender overflow-hidden rounded-xl border border-violet-400/20 bg-gradient-to-br from-gray-900 via-gray-900 to-violet-950/40 text-sm shadow-lg shadow-violet-950/10">
                <div class="flex items-center gap-4 border-b border-gray-800 p-5">
                    @if (! $submitterUnavailable && $feedback->user)
                        <button type="button" data-avatar-lightbox-trigger data-avatar-src="{{ $feedback->user->avatarUrl() }}" data-avatar-alt="{{ $feedback->user->name }} profile photo" aria-label="Preview {{ $feedback->user->name }}'s profile photo" title="Preview profile photo" class="fh-avatar-hoverable relative block h-16 w-16 shrink-0 overflow-hidden rounded-full border-2 border-violet-400/50 bg-gray-800 p-0 shadow-md shadow-violet-900/30">
                            <img src="{{ $feedback->user->avatarUrl() }}" data-fallback-avatar="{{ asset('images/fanhub-avatar.svg') }}" onerror="this.onerror=null;this.src=this.dataset.fallbackAvatar" alt="" class="h-full w-full rounded-full object-cover">
                            <span class="fh-avatar-hover-indicator" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 8.5v4.6m-2.3-2.3h4.6"/></svg></span>
                        </button>
                    @else
                        <img src="{{ asset('images/fanhub-avatar.svg') }}" alt="{{ $submitterUnavailable ? 'Unavailable' : ($feedback->name ?? 'Visitor') }} profile photo" class="h-16 w-16 shrink-0 rounded-full border-2 border-violet-400/50 bg-gray-800 object-cover shadow-md shadow-violet-900/30">
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="mb-1 text-[11px] font-semibold uppercase tracking-[.18em] text-violet-300">Message sender</p>
                        <h2 @class(['truncate text-lg font-bold text-white' => ! $submitterUnavailable, 'truncate text-lg font-bold text-rose-300' => $submitterUnavailable])>{{ $submitterUnavailable ? 'Unavailable' : ($feedback->user?->name ?? $feedback->name ?? 'Anonymous') }}</h2>
                        @if ($submitterUnavailable)
                            <div class="mt-2"><x-user-role-badge :user="null" :unavailable="true" /></div>
                        @elseif ($feedback->user?->isBanned())
                            <div class="mt-2"><x-user-role-badge :user="$feedback->user" /></div>
                        @endif
                        @if ($feedback->email && ! $submitterUnavailable)
                            <a href="mailto:{{ $feedback->email }}" class="mt-1 block truncate text-sm text-gray-300 hover:text-violet-300">{{ $feedback->email }}</a>
                        @else
                            <p class="mt-1 text-sm text-gray-500">No email provided</p>
                        @endif
                    </div>
                    @if ($feedback->user)
                        <a href="{{ route('admin.users.show', $feedback->user) }}" class="hidden rounded-lg border border-violet-400/30 px-3 py-2 text-xs font-semibold text-violet-200 transition hover:bg-violet-500/10 sm:inline-flex">View account</a>
                    @else
                        <span class="hidden rounded-full border border-gray-700 px-3 py-1.5 text-xs text-gray-400 sm:inline-flex">Guest</span>
                    @endif
                </div>
                <div class="grid gap-4 p-5 sm:grid-cols-2">
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Message ID</p><p class="mt-1 font-mono font-semibold text-gray-200">#{{ $feedback->id }}</p></div>
                    @if ($feedback->user_id)<div><p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Account ID</p><p class="mt-1 font-mono font-semibold text-gray-200">#{{ $feedback->user_id }}</p></div>@endif
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Reference code</p><p class="mt-1 font-mono font-semibold tracking-wider text-violet-200">{{ $feedback->reference_code }}</p></div>
                    <div><p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Received</p><p class="mt-1 text-gray-200">{{ $feedback->created_at->timezone(config('app.timezone'))->format('d M Y, h:i A') }}</p></div>
                </div>
            </div>
        </div>

        {{-- Update status --}}
        <div>
            <form method="POST" action="{{ route('admin.feedback.update', $feedback) }}"
                  class="bg-gray-900 border border-gray-800 rounded-xl p-5 space-y-4">
                @csrf @method('PATCH')

                <p class="text-sm font-medium text-white">Reply to sender</p>

                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status"
                            class="mt-1 block w-full bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2">
                        <option value="new"       {{ $feedback->status === 'new'       ? 'selected' : '' }}>Pending</option>
                        <option value="reviewed"  {{ $feedback->status === 'reviewed'  ? 'selected' : '' }}>In Review</option>
                        <option value="resolved"  {{ $feedback->status === 'resolved'  ? 'selected' : '' }}>Resolved</option>
                        <option value="dismissed" {{ $feedback->status === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                    </select>
                </div>

                <div>
                    <x-input-label for="admin_notes" value="Your reply" />
                    <textarea id="admin_notes" name="admin_notes" rows="5"
                              class="mt-1 block w-full bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2 resize-none">{{ old('admin_notes', $feedback->admin_notes) }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">The sender can read your reply on the contact request tracking page using their reference code. You can also update the request status below.</p>
                </div>

                <div>
                    <x-input-label for="admin_reaction" value="Reaction" />
                    <x-reaction-picker name="admin_reaction" :value="old('admin_reaction', $feedback->admin_reaction)" />
                </div>

                <x-primary-button class="w-full justify-center">Save reply and status</x-primary-button>
            </form>
        </div>
    </div>
</x-admin-layout>
