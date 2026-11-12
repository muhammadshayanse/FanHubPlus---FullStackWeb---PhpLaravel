<div class="flex items-start gap-2.5 py-2">
    @if ($reply->user)
        <button type="button" data-avatar-lightbox-trigger data-avatar-src="{{ $reply->user->avatarUrl() }}" data-avatar-alt="{{ $reply->user->name }} profile photo" aria-label="Preview {{ $reply->user->name }}'s profile photo" title="Preview profile photo" class="fh-avatar-hoverable group relative block h-8 w-8 shrink-0 overflow-hidden rounded-full border border-gray-700 bg-gray-800 p-0">
            <img src="{{ $reply->user->avatarUrl() }}" onerror="this.onerror=null;this.src='{{ asset('images/fanhub-avatar.svg') }}'" alt="" class="h-full w-full rounded-full object-cover">
            <span class="fh-avatar-hover-indicator" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 8.5v4.6m-2.3-2.3h4.6"/></svg></span>
        </button>
    @else
        <img src="{{ asset('images/fanhub-avatar.svg') }}" alt="" class="h-8 w-8 shrink-0 rounded-full border border-gray-700 object-cover">
    @endif
    <div class="min-w-0 flex-1">
        <p class="flex flex-wrap items-center gap-2 text-xs"><span @class(['font-semibold text-white' => $reply->user, 'font-semibold text-rose-300' => ! $reply->user])>{{ $reply->user?->displayName() ?? 'Unavailable' }}</span><x-user-role-badge :user="$reply->user" :unavailable="! $reply->user" /><span class="font-normal text-gray-500">replied</span></p>
        <p class="mt-1 whitespace-pre-line break-words text-sm text-gray-300">{{ $reply->body }}</p>
        @if ($reply->replies->isNotEmpty())
            <div class="mt-2 border-l-2 border-gray-700 pl-3">
                <details class="group">
                    <summary class="fh-replies-toggle cursor-pointer list-none marker:hidden py-1 text-xs font-semibold text-violet-300 hover:text-white">
                        <svg class="fh-replies-chevron mr-1 inline h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ $reply->replies->count() }} more {{ \Illuminate\Support\Str::plural('reply', $reply->replies->count()) }}
                    </summary>
                    @foreach ($reply->replies as $nestedReply)
                        @include('admin.comments.partials.reply', ['reply' => $nestedReply])
                    @endforeach
                </details>
            </div>
        @endif
    </div>
    <div class="flex shrink-0 items-center gap-2">
        <button type="button" x-show="notificationFor({{ $reply->id }}, @js($reply->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')) && !notificationFor({{ $reply->id }}, @js($reply->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')).read_at" @click="markRead(notificationFor({{ $reply->id }}, @js($reply->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')))" class="rounded-lg border border-emerald-400/25 px-2 py-1.5 text-[11px] font-semibold text-emerald-300">Mark read</button>
        <span x-cloak x-show="notificationFor({{ $reply->id }}, @js($reply->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? ''))?.read_at" class="text-[11px] font-semibold text-emerald-400">✓ Read</span>
        <button type="button" x-show="notificationFor({{ $reply->id }}, @js($reply->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? ''))" @click="clear(notificationFor({{ $reply->id }}, @js($reply->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')))" aria-label="Clear comment notification" title="Clear notification" class="inline-flex items-center gap-1 rounded-lg border border-rose-400/25 bg-rose-500/10 px-2 py-1.5 text-[11px] font-semibold text-rose-300 transition hover:bg-rose-500/20"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Clear</button>
    <form method="POST" action="{{ route('admin.comments.destroy', $reply) }}" onsubmit="return confirm('Clear this reply and all of its replies?')">
        @csrf @method('DELETE')
        <button type="submit" class="rounded-lg border border-rose-400/20 px-2.5 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/10">Clear</button>
    </form>
    </div>
</div>
