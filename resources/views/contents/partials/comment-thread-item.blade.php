<article id="comments-{{ $comment->id }}" class="scroll-mt-28 {{ $depth === 0 ? 'border-b border-gray-800/70 py-3' : 'py-1.5' }}">
    <div @class(['flex gap-3' => $depth === 0, 'flex gap-2' => $depth > 0])>
        @if ($comment->user)
            <button type="button" data-avatar-lightbox-trigger data-avatar-src="{{ $comment->user->avatarUrl() }}" data-avatar-alt="{{ $comment->user->name }} profile photo" aria-label="Preview {{ $comment->user->name }}'s profile photo" title="Preview profile photo" @class(['group relative block h-10 w-10' => $depth === 0, 'group relative block h-7 w-7' => $depth > 0, 'shrink-0 overflow-hidden rounded-full border border-violet-400/30 bg-gray-800 p-0'])>
                <img src="{{ $comment->user->avatarUrl() }}" onerror="this.onerror=null;this.src='{{ asset('images/fanhub-avatar.svg') }}'" alt="" class="h-full w-full rounded-full object-cover">
                <span class="fh-avatar-hover-indicator" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 8.5v4.6m-2.3-2.3h4.6"/></svg></span>
            </button>
        @else
            <img src="{{ asset('images/fanhub-avatar.svg') }}" alt="" @class(['h-10 w-10' => $depth === 0, 'h-7 w-7' => $depth > 0, 'shrink-0 rounded-full border border-violet-400/30 bg-gray-800 object-cover'])>
        @endif
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1.5">
                <span @class(['text-sm' => $depth === 0, 'text-xs' => $depth > 0, 'font-semibold text-white' => $comment->user, 'font-semibold text-rose-300' => ! $comment->user])>{{ $comment->user?->displayName() ?? 'Unavailable' }}</span>
                <x-user-role-badge :user="$comment->user" :unavailable="! $comment->user" />
                @if ($depth === 0 && $comment->user?->isAdmin())
                    <span class="inline-flex items-center gap-1 rounded-full border border-sky-400/25 bg-sky-400/10 px-2 py-0.5 text-[10px] font-semibold text-sky-200"><x-ui-icon name="pin" class="h-3 w-3" /> Pinned</span>
                @endif
                @if ($comment->user?->email)<span class="break-all text-xs text-gray-400">{{ $comment->user->email }}</span>@endif
                <span class="text-gray-700" aria-hidden="true">·</span>
                <time class="text-xs text-gray-500" datetime="{{ $comment->created_at?->toIso8601String() }}">{{ $comment->created_at?->diffForHumans() }}</time>
                @if ($comment->edited_at)<span class="text-[11px] text-gray-500">Edited</span>@endif
            </div>
            @php
                $commentBodyParts = preg_split('/(@[\w.+-]+@[\w.-]+\.[A-Za-z]{2,})/u', $comment->body, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$comment->body];
            @endphp
            <p class="mt-1.5 break-words whitespace-pre-line text-sm leading-relaxed text-gray-300">@foreach ($commentBodyParts as $bodyPart)@if (preg_match('/^@[\w.+-]+@[\w.-]+\.[A-Za-z]{2,}$/u', $bodyPart))<span class="font-semibold text-sky-400">{{ $bodyPart }}</span>@else{{ $bodyPart }}@endif @endforeach</p>

            <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                @if ($comment->user && ! $comment->user->isBanned())
                @auth
                    @foreach (['like' => 'Like', 'dislike' => 'Dislike'] as $reactionValue => $reactionLabel)
                        <form method="POST" action="{{ route('comments.reactions.store', $comment) }}">
                            @csrf
                            <input type="hidden" name="reaction" value="{{ $reactionValue }}">
                            <button type="submit" @class([
                                'inline-flex min-h-8 items-center gap-1.5 rounded-full border px-3 font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-400',
                                'border-violet-400/50 bg-violet-500/15 text-violet-200' => $comment->viewer_reaction === $reactionValue,
                                'border-gray-700 bg-gray-900/60 text-gray-400 hover:border-violet-400/40 hover:text-violet-200' => $comment->viewer_reaction !== $reactionValue,
                            ]) aria-pressed="{{ $comment->viewer_reaction === $reactionValue ? 'true' : 'false' }}">
                                @if ($reactionValue === 'like')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 10v10m0-10 4-7c1.2 0 2 .8 2 2v4h5.2a2 2 0 0 1 2 2.3l-1 6A2 2 0 0 1 17.2 19H7m0-9H4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h3"/></svg>
                                @else
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 14V4m0 10-4 7c-1.2 0-2-.8-2-2v-4H5.8a2 2 0 0 1-2-2.3l1-6A2 2 0 0 1 5.8 5H17m0 9h3a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-3"/></svg>
                                @endif
                                <span>{{ $reactionLabel }}</span>
                                <span>{{ $reactionValue === 'like' ? $comment->likes_count : $comment->dislikes_count }}</span>
                            </button>
                        </form>
                    @endforeach
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-8 items-center gap-1.5 rounded-full border border-gray-700 bg-gray-900/60 px-3 font-semibold text-gray-400 transition hover:border-violet-400/40 hover:text-violet-200" aria-label="Sign in to like or dislike this comment">
                        <span>Like {{ $comment->likes_count }}</span><span aria-hidden="true">·</span><span>Dislike {{ $comment->dislikes_count }}</span>
                    </a>
                @endauth
                @else
                    <span class="inline-flex min-h-8 items-center gap-1.5 rounded-full border border-rose-400/20 bg-rose-500/5 px-3 font-medium text-rose-200/80">Interactions disabled <span class="text-rose-200/60">· Like {{ $comment->likes_count }} · Dislike {{ $comment->dislikes_count }}</span></span>
                @endif
            </div>

            @if ($comment->staffReactions->isNotEmpty())
                <div class="mt-2 flex flex-wrap items-center gap-2" aria-label="Admin and owner reactions">
                    @foreach ($comment->staffReactions as $staffReaction)
                        @if ($staffReaction->user)
                            @php($staffUser = $staffReaction->user)
                            <span class="inline-flex min-h-7 items-center gap-1.5 rounded-full border border-amber-400/25 bg-amber-400/5 py-1 pl-1 pr-2.5 text-[11px] font-medium text-amber-200"
                                  title="{{ $staffUser->displayName() }} ({{ $staffUser->isSuperAdmin() ? 'Owner' : 'Admin' }}) {{ $staffReaction->reaction === 'like' ? 'liked' : 'disliked' }} this comment">
                                <button type="button" data-avatar-lightbox-trigger data-avatar-src="{{ $staffUser->avatarUrl() }}" data-avatar-alt="{{ $staffUser->displayName() }} profile photo" aria-label="Preview {{ $staffUser->displayName() }} profile photo" class="h-5 w-5 shrink-0 overflow-hidden rounded-full border border-amber-300/40 p-0">
                                    <img src="{{ $staffUser->avatarUrl() }}" onerror="this.onerror=null;this.src='{{ asset('images/fanhub-avatar.svg') }}'" alt="" class="h-full w-full rounded-full object-cover">
                                </button>
                                <span>{{ $staffUser->isSuperAdmin() ? 'Owner' : 'Admin' }} {{ $staffUser->displayName() }} {{ $staffReaction->reaction === 'like' ? 'liked' : 'disliked' }}</span>
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif

            @include('contents.partials.comment-actions', ['comment' => $comment])

            @auth
                @if ($comment->user && ! $comment->user->isBanned())
                <details class="fh-reply-composer mt-2.5 text-sm">
                    <summary class="inline-flex min-h-9 cursor-pointer list-none marker:hidden items-center gap-2 rounded-lg border border-violet-400/20 bg-violet-500/5 px-3 font-semibold text-violet-200 transition hover:border-violet-400/40 hover:bg-violet-500/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-400">
                        <span aria-hidden="true" class="fh-reply-composer__icon text-sm leading-none transition-transform">+</span>
                        <span class="fh-reply-composer__open-label">Reply</span><span class="fh-reply-composer__close-label">Close reply</span>
                    </summary>
                    <form method="POST" action="{{ route('comments.replies.store', $comment) }}" x-data="{ submitting: false }" @submit="if (submitting) { $event.preventDefault(); return; } submitting = true" class="mt-3 w-full max-w-2xl space-y-3 rounded-xl border border-gray-800 bg-gray-950/60 p-3 sm:p-4">
                        @csrf
                        <p class="text-xs text-gray-400">Replying to <span class="font-semibold text-violet-200">{{ $comment->user?->displayName() ?? 'FanHub member' }}</span>@if ($comment->user?->email) <span class="text-gray-500">({{ $comment->user->email }})</span>@endif</p>
                        <label class="sr-only" for="reply-{{ $comment->id }}">Write a reply to {{ $comment->user?->displayName() ?? 'this member' }}</label>
                        <textarea id="reply-{{ $comment->id }}" name="reply_body" required maxlength="2000" rows="2" placeholder="Write a public reply..." class="block min-h-20 w-full resize-y rounded-lg border border-gray-700 bg-gray-900 px-3 py-2.5 text-sm leading-relaxed text-white placeholder-gray-500 transition focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">{{ old('reply_body', $comment->user?->email ? '@'.$comment->user->email.' ' : '') }}</textarea>
                        @error('reply_body')<p class="text-sm text-rose-300" role="alert">{{ $message }}</p>@enderror
                        <div class="flex justify-end">
                            <button type="submit" :disabled="submitting" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-violet-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-violet-500 disabled:cursor-wait disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-violet-300"><span x-show="!submitting">Post reply</span><span x-show="submitting" x-cloak>Posting...</span></button>
                        </div>
                    </form>
                </details>
                @endif
            @endauth

            @if ($comment->replies->isNotEmpty())
                <div class="mt-2.5 border-l-2 border-violet-500/20 pl-2.5 sm:pl-3">
                    <details class="group mt-1">
                        <summary class="fh-replies-toggle inline-flex min-h-8 cursor-pointer list-none marker:hidden items-center gap-2 rounded-lg px-2 text-xs font-semibold text-violet-300 transition hover:bg-violet-500/5 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-400">
                            <svg class="fh-replies-chevron h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $comment->replies->count() }} more {{ \Illuminate\Support\Str::plural('reply', $comment->replies->count()) }}
                        </summary>
                        <div class="mt-1">
                            @foreach ($comment->replies as $reply)
                                @include('contents.partials.comment-thread-item', ['comment' => $reply, 'depth' => $depth + 1])
                            @endforeach
                        </div>
                    </details>
                </div>
            @endif

            @if ($comment->admin_reaction)
                <div class="mt-3 rounded-lg border border-violet-400/20 bg-violet-500/5 p-3">
                    <p class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-200">FanHub+ reaction <x-reaction-emoji :reaction="$comment->admin_reaction" /></p>
                </div>
            @endif
        </div>
    </div>
</article>
