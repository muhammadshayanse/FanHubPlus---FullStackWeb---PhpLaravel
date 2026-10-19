@auth
    @if (auth()->id() === $comment->user_id)
        @php
            $isSuperAdmin = auth()->user()->isSuperAdmin();
            $isAdminComment = $comment->user?->isAdmin() ?? false;
            $canEditComment = $isSuperAdmin || $isAdminComment || $comment->created_at?->greaterThanOrEqualTo(now()->subMinutes(15));
            $canDeleteComment = $isSuperAdmin || $isAdminComment || $comment->created_at?->greaterThanOrEqualTo(now()->subHours(15));
        @endphp
        @if ($canEditComment || $canDeleteComment)
        <div class="mt-3 inline-flex flex-wrap items-center gap-2 rounded-xl border border-gray-800 bg-gray-950/50 p-1.5 text-xs font-semibold">
            @if ($canEditComment)
                <details class="fh-comment-edit">
                    <summary class="inline-flex min-h-8 cursor-pointer list-none marker:hidden items-center rounded-lg px-3 text-gray-300 transition hover:bg-violet-500/10 hover:text-violet-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-400">
                        <span class="fh-comment-edit__open-label">Edit</span><span class="fh-comment-edit__close-label">Cancel</span>
                    </summary>
                    <form method="POST" action="{{ route('comments.update', $comment) }}" class="mt-3 w-full max-w-xl space-y-3 rounded-xl border border-gray-700/80 bg-gray-950/70 p-3 sm:p-4">
                        @csrf
                        @method('PATCH')
                        <label class="sr-only" for="comment-edit-{{ $comment->id }}">Edit your comment</label>
                        <textarea id="comment-edit-{{ $comment->id }}" name="body" required maxlength="2000" rows="3" class="block min-h-24 w-full resize-y rounded-lg border border-gray-700 bg-gray-900 px-3 py-2.5 text-sm font-normal leading-relaxed text-white placeholder-gray-500 transition focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">{{ $comment->body }}</textarea>
                        @error('body')<p class="text-sm font-normal text-rose-300" role="alert">{{ $message }}</p>@enderror
                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-violet-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-300">Save changes</button>
                        </div>
                    </form>
                </details>
            @endif
            @if ($canDeleteComment)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?')" class="border-l border-gray-800 pl-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-8 items-center rounded-lg px-3 text-gray-400 transition hover:bg-rose-500/10 hover:text-rose-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-400">Delete</button>
                </form>
            @endif
        </div>
        @endif
    @endif
@endauth
