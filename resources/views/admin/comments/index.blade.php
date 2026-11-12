<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <h1 class="text-lg font-semibold text-white">Community comments</h1>
            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-2.5 py-1 text-xs font-semibold text-violet-200">{{ $comments->total() }} total</span>
        </div>
    </x-slot>

    <div
         x-data="{ notifications: [], unreadCount: 0, error: '', syncSidebar(){window.dispatchEvent(new CustomEvent('admin-notification-count',{detail:{kind:'comment',count:this.unreadCount}}));}, async load(){try{const r=await fetch(@js(route('notifications.index',['kind'=>'comment'])),{headers:{Accept:'application/json'}});if(!r.ok)throw new Error('Could not load comment notifications.');const d=await r.json();this.notifications=d.notifications||[];this.unreadCount=Number(d.unread_count)||0;}catch(e){this.error=e.message;}}, notificationFor(id,actor,heading){return this.notifications.find(n=>Number(n.meta?.comment_id)===Number(id)||Number(new URL(n.url,window.location.origin).hash.replace('#comments-',''))===Number(id)) || this.notifications.find(n=>n.meta?.actor_name===actor && n.meta?.heading===heading);}, async markRead(n){if(!n||n.read_at)return;const r=await fetch(@js(url('/notifications'))+'/'+encodeURIComponent(n.id)+'/read',{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){n.read_at=new Date().toISOString();this.unreadCount=Math.max(0,this.unreadCount-1);this.syncSidebar();}else this.error='Could not mark this comment notification as read.';}, async readAll(){const r=await fetch(@js(route('notifications.read-all',['kind'=>'comment'])),{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){this.notifications=this.notifications.map(n=>({...n,read_at:n.read_at||new Date().toISOString()}));this.unreadCount=0;this.syncSidebar();}else this.error='Could not mark comment notifications as read.';}, async clear(n){if(!n)return;const r=await fetch(@js(url('/notifications'))+'/'+encodeURIComponent(n.id),{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){this.notifications=this.notifications.filter(x=>x.id!==n.id);if(!n.read_at)this.unreadCount=Math.max(0,this.unreadCount-1);this.syncSidebar();}else this.error='Could not clear this notification.';}, async clearAll(){if(!this.notifications.length||!confirm('Clear all comment notifications?'))return;const r=await fetch(@js(route('notifications.clear',['kind'=>'comment'])),{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});if(r.ok){this.notifications=[];this.unreadCount=0;this.syncSidebar();}else this.error='Could not clear comment notifications.';} }"
         x-init="load()">

    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm text-gray-400">Set comments as available or unavailable, manage reactions, and delete comments here.</p>
            <nav class="mt-4 flex flex-wrap gap-2" aria-label="Comment status filter">
                @foreach (['approved' => 'Available', 'pending' => 'Pending review', 'rejected' => 'Unavailable', 'all' => 'All comments'] as $key => $label)
                    <a href="{{ route('admin.comments.index', array_filter(['status' => $key, 'content_id' => request('content_id')])) }}" @class(['rounded-lg border px-4 py-2 text-sm font-medium transition', 'border-violet-400 bg-violet-500/15 text-violet-200' => $status === $key, 'border-gray-800 bg-gray-900 text-gray-400 hover:text-white' => $status !== $key])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs text-gray-400"><span x-text="unreadCount">0</span> unread</span>
            <button type="button" @click="readAll()" :disabled="unreadCount===0" :class="unreadCount ? 'bg-emerald-500/10 border-emerald-400/35 text-emerald-300 hover:bg-emerald-500/20' : 'bg-transparent border-emerald-400/15 text-emerald-200/50 cursor-not-allowed'" class="rounded-lg border px-3 py-2 text-xs font-semibold transition">Mark all read</button>
            <button type="button" @click="clearAll()" :disabled="notifications.length===0" :class="notifications.length ? 'bg-rose-500/10 border-rose-400/35 text-rose-300 hover:bg-rose-500/20' : 'bg-transparent border-rose-400/15 text-rose-200/50 cursor-not-allowed'" class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-2 text-xs font-semibold transition"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Clear all</button>
        </div>
        <p x-show="error" x-text="error" class="basis-full text-xs text-rose-400" role="alert"></p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200" role="status">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @forelse ($comments as $comment)
            <article id="comment-{{ $comment->id }}" class="rounded-xl border border-gray-800 bg-gray-900 p-5">
                <div class="flex flex-wrap items-start gap-3">
                    @if ($comment->user)
                        <button type="button" data-avatar-lightbox-trigger data-avatar-src="{{ $comment->user->avatarUrl() }}" data-avatar-alt="{{ $comment->user->name }} profile photo" aria-label="Preview {{ $comment->user->name }}'s profile photo" title="Preview profile photo" class="fh-avatar-hoverable group relative block h-11 w-11 shrink-0 overflow-hidden rounded-full border border-violet-400/30 bg-gray-800 p-0">
                            <img src="{{ $comment->user->avatarUrl() }}" onerror="this.onerror=null;this.src='{{ asset('images/fanhub-avatar.svg') }}'" alt="" class="h-full w-full rounded-full object-cover">
                            <span class="fh-avatar-hover-indicator" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 8.5v4.6m-2.3-2.3h4.6"/></svg></span>
                        </button>
                    @else
                        <img src="{{ asset('images/fanhub-avatar.svg') }}" alt="" class="h-11 w-11 shrink-0 rounded-full border border-violet-400/30 object-cover">
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><h2 @class(['font-semibold text-white' => $comment->user, 'font-semibold text-rose-300' => ! $comment->user])>{{ $comment->user?->displayName() ?? 'Unavailable' }}</h2><x-user-role-badge :user="$comment->user" :unavailable="! $comment->user" /></div>
                        <p class="mt-0.5 text-xs text-gray-400">{{ $comment->content?->title ?? 'Deleted content' }} Ã‚Â· {{ $comment->created_at?->format('d M Y, h:i A') }}</p>
                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-gray-200">{{ $comment->body }}</p>
                        @if ($comment->replies->isNotEmpty())
                            <div class="mt-4 space-y-3 border-l-2 border-violet-500/20 pl-3">
                                <details class="group">
                                    <summary class="fh-replies-toggle cursor-pointer list-none marker:hidden py-1 text-xs font-semibold text-violet-300 hover:text-white">
                                        <svg class="fh-replies-chevron mr-1 inline h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        {{ $comment->replies->count() }} more {{ \Illuminate\Support\Str::plural('reply', $comment->replies->count()) }}
                                    </summary>
                                    @foreach ($comment->replies as $reply)
                                        @include('admin.comments.partials.reply', ['reply' => $reply])
                                    @endforeach
                                </details>
                            </div>
                        @endif
                        @if ($comment->admin_reaction)
                            <div class="mt-3 rounded-lg border border-violet-400/20 bg-violet-500/5 p-3 text-sm">
                                <p class="inline-flex items-center gap-1.5 font-semibold text-violet-200">FanHub+ reaction <x-reaction-emoji :reaction="$comment->admin_reaction" /></p>
                            </div>
                        @endif
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span @class(['rounded-full px-2.5 py-1 text-xs font-semibold', 'bg-emerald-500/10 text-emerald-300' => $comment->status === 'approved', 'bg-amber-500/10 text-amber-300' => $comment->status === 'pending', 'bg-rose-500/10 text-rose-300' => $comment->status === 'rejected'])>{{ match ($comment->status) { 'approved' => 'Available', 'pending' => 'Pending review', default => 'Unavailable' } }}</span>
                        <div class="flex items-center gap-2">
                            <button type="button" x-show="notificationFor({{ $comment->id }}, @js($comment->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')) && !notificationFor({{ $comment->id }}, @js($comment->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')).read_at" @click="markRead(notificationFor({{ $comment->id }}, @js($comment->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')))" class="rounded-lg border border-emerald-400/25 px-2.5 py-1.5 text-xs font-semibold text-emerald-300">Mark read</button>
                            <span x-cloak x-show="notificationFor({{ $comment->id }}, @js($comment->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? ''))?.read_at" class="text-xs font-semibold text-emerald-400">✓ Read</span>
                            <button type="button" x-show="notificationFor({{ $comment->id }}, @js($comment->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? ''))" @click="clear(notificationFor({{ $comment->id }}, @js($comment->user?->displayName() ?? 'Deleted user'), @js($comment->content?->title ?? '')))" aria-label="Clear comment notification" title="Clear notification" class="inline-flex items-center gap-1 rounded-lg border border-rose-400/25 bg-rose-500/10 px-2.5 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/20"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Clear</button>
                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Permanently delete this comment and all of its replies?')">
                            @csrf @method('DELETE')
                            <button type="submit" aria-label="Delete comment and replies" class="rounded-lg border border-rose-400/25 bg-rose-500/10 px-2.5 py-1.5 text-xs font-semibold text-rose-300 transition hover:border-rose-400/50 hover:bg-rose-500/20 hover:text-rose-100">Delete comment</button>
                        </form>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.comments.update', $comment) }}" class="mt-4 space-y-3 border-t border-gray-800 pt-4">
                    @csrf @method('PATCH')
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="sr-only" for="comment-status-{{ $comment->id }}">Visibility</label>
                        <select id="comment-status-{{ $comment->id }}" name="status" class="min-h-10 rounded-lg border border-gray-700 bg-gray-800 px-3 text-sm text-white">
                            <option value="approved" @selected($comment->status === 'approved')>Available to everyone</option>
                            <option value="pending" @selected($comment->status === 'pending')>Hide for review</option>
                            <option value="rejected" @selected($comment->status === 'rejected')>Unavailable — hidden from public</option>
                        </select>
                        <x-reaction-picker name="admin_reaction" :value="$comment->admin_reaction" id-prefix="comment-reaction-{{ $comment->id }}" />
                        <button type="submit" class="fh-admin-moderation-save min-h-10 rounded-lg bg-violet-700 px-4 font-semibold text-white transition hover:bg-violet-600">Save moderation</button>
                        @if ($comment->content)<a href="{{ route('contents.show', $comment->content) }}#comments-{{ $comment->id }}" class="ml-auto text-sm text-violet-300 hover:text-white">View on content Ã¢â€ â€™</a>@endif
                    </div>
                </form>
            </article>
        @empty
            <div class="rounded-xl border border-gray-800 bg-gray-900 p-8 text-center">
                <h2 class="font-semibold text-white">No {{ $status === 'all' ? '' : $status }} comments</h2>
                <p class="mt-1 text-sm text-gray-400">Comments posted on content pages will appear here.</p>
            </div>
        @endforelse
    </div>

    </div>
    <div class="mt-6">{{ $comments->links() }}</div>
</x-admin-layout>
