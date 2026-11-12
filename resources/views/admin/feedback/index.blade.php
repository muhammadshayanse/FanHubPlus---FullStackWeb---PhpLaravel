<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h1 class="text-lg font-semibold text-white">Contact</h1>
            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-2.5 py-1 text-xs font-semibold text-violet-200">{{ $feedback->total() }} total</span>
        </div>
    </x-slot>

    <x-breadcrumb :crumbs="[['label' => 'Contact']]" class="mb-4" />

    <div
         x-data="{ notifications: [], unreadCount: 0, error: '', syncSidebar(){window.dispatchEvent(new CustomEvent('admin-notification-count',{detail:{kind:'feedback',count:this.unreadCount}}));}, async load(){ try { const r=await fetch(@js(route('notifications.index',['kind'=>'feedback'])),{headers:{Accept:'application/json'}}); if(!r.ok) throw new Error('Could not load contact notifications.'); const d=await r.json(); this.notifications=d.notifications||[]; this.unreadCount=Number(d.unread_count)||0; } catch(e){this.error=e.message;} }, notificationFor(ref){return this.notifications.find(n=>n.meta?.reference===ref);}, async markRead(n){if(!n||n.read_at)return; const r=await fetch(@js(url('/notifications'))+'/'+encodeURIComponent(n.id)+'/read',{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}}); if(r.ok){n.read_at=new Date().toISOString();this.unreadCount=Math.max(0,this.unreadCount-1);this.syncSidebar();}else this.error='Could not mark this message as read.';}, async readAll(){const r=await fetch(@js(route('notifications.read-all',['kind'=>'feedback'])),{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){this.notifications=this.notifications.map(n=>({...n,read_at:n.read_at||new Date().toISOString()}));this.unreadCount=0;this.syncSidebar();}else this.error='Could not mark messages as read.';}, async clear(n){if(!n)return;const r=await fetch(@js(url('/notifications'))+'/'+encodeURIComponent(n.id),{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){this.notifications=this.notifications.filter(x=>x.id!==n.id);if(!n.read_at)this.unreadCount=Math.max(0,this.unreadCount-1);this.syncSidebar();}else this.error='Could not clear this notification.';}, async clearAll(){if(!this.notifications.length||!confirm('Clear all contact notifications?'))return;const r=await fetch(@js(route('notifications.clear',['kind'=>'feedback'])),{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){this.notifications=[];this.unreadCount=0;this.syncSidebar();}else this.error='Could not clear notifications.';} }"
         x-init="load()">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2">
            <select name="topic" onchange="this.form.submit()" aria-label="Filter by topic" class="rounded-lg border border-gray-700 bg-gray-900 px-3 py-2 text-sm text-white">
                <option value="">All topics</option>
                <option value="general_question" @selected(request('topic') === 'general_question')>General question</option>
                <option value="account_access" @selected(request('topic') === 'account_access')>Account or sign-in</option>
                <option value="technical_issue" @selected(request('topic') === 'technical_issue')>Website problem</option>
                <option value="privacy" @selected(request('topic') === 'privacy')>Privacy</option>
                <option value="partnership" @selected(request('topic') === 'partnership')>Business or partnership</option>
                <option value="other" @selected(request('topic') === 'other')>Other request</option>
            </select>
            <select name="status" onchange="this.form.submit()" aria-label="Filter by status" class="rounded-lg border border-gray-700 bg-gray-900 px-3 py-2 text-sm text-white">
                <option value="">All statuses</option>
                <option value="new" @selected(request('status') === 'new')>Pending</option>
                <option value="reviewed" @selected(request('status') === 'reviewed')>In review</option>
                <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
                <option value="dismissed" @selected(request('status') === 'dismissed')>Dismissed</option>
            </select>
        </form>
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs text-gray-400"><span x-text="unreadCount">0</span> unread</span>
            <button type="button" @click="readAll()" :disabled="unreadCount===0" :class="unreadCount ? 'bg-emerald-500/10 border-emerald-400/35 text-emerald-300 hover:bg-emerald-500/20' : 'bg-transparent border-emerald-400/15 text-emerald-200/50 cursor-not-allowed'" class="rounded-lg border px-3 py-2 text-xs font-semibold transition">Mark all read</button>
            <form method="POST" action="{{ route('admin.contact.clear-all') }}" onsubmit="return confirm('Clear all matching contact requests? This cannot be undone.')">
                @csrf @method('DELETE')
                @if(request('topic'))<input type="hidden" name="topic" value="{{ request('topic') }}">@endif
                @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-400/35 bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/20"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Clear all</button>
            </form>
        </div>
        <p x-show="error" x-text="error" class="basis-full text-xs text-rose-400" role="alert"></p>
    </div>

    <div class="space-y-3">
        @forelse ($feedback as $item)
            @php
                $submitterUnavailable = (bool) $item->submitter_deleted_at || ($item->user_id !== null && ! $item->user);
                $senderName = $submitterUnavailable ? 'Unavailable' : ($item->user?->name ?? $item->name ?? 'Anonymous');
                $avatar = $submitterUnavailable ? asset('images/fanhub-avatar.svg') : ($item->user?->avatarUrl() ?? asset('images/fanhub-avatar.svg'));
            @endphp
            <article class="group relative rounded-2xl border border-gray-800 bg-gray-900/90 transition duration-200 hover:-translate-y-0.5 hover:border-violet-400/35 hover:bg-gray-900 hover:shadow-xl hover:shadow-violet-950/15 {{ $item->status === 'new' ? 'ring-1 ring-inset ring-violet-500/10' : '' }}">
                <a href="{{ route('admin.feedback.show', ['feedback' => $item, 'channel' => $channel]) }}" class="absolute inset-0 z-[15] rounded-2xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-violet-400" aria-label="Open message from {{ $senderName }}: {{ $item->subject }}"></a>
                <div class="relative flex items-start gap-4 p-4 sm:p-5">
                    @if (! $submitterUnavailable && $item->user)
                        <button type="button" data-avatar-lightbox-trigger data-avatar-src="{{ $avatar }}" data-avatar-alt="{{ $senderName }} profile photo" aria-label="Preview {{ $senderName }}'s profile photo" title="Preview profile photo" class="fh-avatar-hoverable relative z-20 block h-12 w-12 shrink-0 overflow-hidden rounded-full border border-violet-400/30 bg-gray-800 p-0 shadow-md shadow-violet-950/20 sm:h-14 sm:w-14">
                            <img src="{{ $avatar }}" data-fallback-avatar="{{ asset('images/fanhub-avatar.svg') }}" onerror="this.onerror=null;this.src=this.dataset.fallbackAvatar" alt="" loading="lazy" class="h-full w-full rounded-full object-cover">
                            <span class="fh-avatar-hover-indicator" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 8.5v4.6m-2.3-2.3h4.6"/></svg></span>
                        </button>
                    @else
                        <img src="{{ $avatar }}" data-fallback-avatar="{{ asset('images/fanhub-avatar.svg') }}" onerror="this.onerror=null;this.src=this.dataset.fallbackAvatar" alt="Profile photo for {{ $senderName }}" loading="lazy" class="h-12 w-12 shrink-0 rounded-full border border-violet-400/30 bg-gray-800 object-cover shadow-md shadow-violet-950/20 sm:h-14 sm:w-14">
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <h2 @class(['max-w-full truncate font-semibold text-white' => ! $submitterUnavailable, 'max-w-full truncate font-semibold text-rose-300' => $submitterUnavailable])>{{ $senderName }}</h2>
                            @if ($submitterUnavailable)
                                <x-user-role-badge :user="null" :unavailable="true" />
                            @elseif ($item->user?->isBanned())
                                <x-user-role-badge :user="$item->user" />
                            @elseif ($item->user)
                                <span class="rounded-full border border-emerald-400/20 bg-emerald-500/10 px-2 py-0.5 text-[10px] font-semibold text-emerald-300">Member</span>
                            @else
                                <span class="rounded-full border border-gray-700 bg-gray-800 px-2 py-0.5 text-[10px] font-semibold text-gray-400">Guest</span>
                            @endif
                        </div>
                        @if ($item->email && ! $submitterUnavailable)<p class="mt-0.5 truncate text-xs text-gray-400">{{ $item->email }}</p>@endif
                        <div class="mt-2 flex min-w-0 flex-wrap items-center gap-2">
                            <span class="max-w-full truncate text-sm font-semibold text-violet-200 group-hover:text-violet-100">{{ $item->subject }}</span>
                            <span class="rounded-full border px-2 py-0.5 text-[10px] font-medium {{ $item->typeBadgeClass() }}">{{ $item->topicLabel() }}</span>
                            <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
                        </div>
                        <p class="mt-2 line-clamp-2 break-words text-sm leading-relaxed text-gray-400">{{ $item->message }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-gray-500">
                            <span class="font-mono">ID #{{ $item->id }}</span>
                            @if ($item->user_id)<span class="font-mono">Account #{{ $item->user_id }}</span>@endif
                            <span class="hidden text-gray-700 sm:inline">·</span>
                            <span>{{ $item->created_at->timezone(config('app.timezone'))->format('d M Y, h:i A') }}</span>
                            <span class="hidden text-gray-700 sm:inline">·</span>
                            <span class="font-mono tracking-wide">Ref {{ $item->reference_code }}</span>
                            <span class="ml-auto inline-flex items-center gap-1 font-semibold text-violet-300 sm:hidden">Open <span aria-hidden="true">→</span></span>
                        </div>
                    </div>
                    <div class="relative z-20 flex shrink-0 flex-col items-end gap-3 self-stretch sm:flex-row sm:items-center">
                        <div class="flex items-center gap-2">
                            <button type="button" x-show="notificationFor(@js($item->reference_code)) && !notificationFor(@js($item->reference_code)).read_at" @click="markRead(notificationFor(@js($item->reference_code)))" class="rounded-lg border border-emerald-400/25 px-2 py-1 text-xs font-medium text-emerald-300">Mark read</button>
                            <span x-cloak x-show="notificationFor(@js($item->reference_code))?.read_at" class="text-xs font-semibold text-emerald-400">✓ Read</span>
                        </div>
                        <a href="{{ route('admin.feedback.show', ['feedback' => $item]) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-violet-300 transition hover:text-white group-hover:translate-x-0.5" aria-label="Open contact message from {{ $senderName }}">Open <span aria-hidden="true">→</span></a>
                        <form method="POST" action="{{ route('admin.feedback.destroy', ['feedback' => $item, 'channel' => $channel]) }}" onsubmit="return confirm('Clear this message?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-lg px-2 py-1 text-xs font-medium text-red-400 transition hover:bg-red-500/10 hover:text-red-300" aria-label="Clear message from {{ $senderName }}">Clear</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-700 bg-gray-900/50 px-5 py-14 text-center">
                <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-violet-500/10 text-violet-300"><x-ui-icon :name="$channel === 'contact' ? 'mail' : 'sparkles'" class="h-6 w-6" /></div>
                <h2 class="font-semibold text-white">No {{ $channel === 'contact' ? 'contact messages' : 'feedback' }} found</h2>
                <p class="mt-1 text-sm text-gray-500">New messages will appear here.</p>
            </div>
        @endforelse
    </div>
    </div>

    <div class="mt-5">{{ $feedback->links() }}</div>
</x-admin-layout>
