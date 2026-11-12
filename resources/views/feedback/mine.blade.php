<x-app-layout>
    <section class="fh-support-inbox mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <header class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[.18em] text-violet-300">Your account</p>
            <h1 class="mt-1 text-3xl font-bold text-white">My support requests</h1>
            <p class="mt-2 text-sm text-gray-400">Review the details you submitted, save each reference code, and follow the status and team replies.</p>
        </header>

        @guest
            <div class="rounded-xl border border-violet-400/20 bg-gray-900 p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-white">Sign in to view your support requests</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-400">Your messages, reference codes, request statuses, and team replies are private to your account. Sign in to see them here.</p>
                <a href="{{ route('login') }}" class="mt-5 inline-flex items-center justify-center rounded-lg bg-violet-600 px-5 py-2.5 font-semibold text-white transition hover:bg-violet-500">Sign in to continue</a>
            </div>
        @else
        <div class="space-y-4">
            @forelse ($messages as $message)
                <article class="rounded-xl border border-gray-800 bg-gray-900 p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="font-semibold text-white">{{ $message->subject }}</h2>
                            <p class="mt-1 text-xs text-gray-500">Ref: <span class="font-mono text-violet-300">{{ $message->reference_code }}</span> · {{ $message->created_at?->format('M j, Y') }}</p>
                        </div>
                        <span class="rounded-full border px-2.5 py-1 text-xs {{ $message->statusBadgeClass() }}">{{ $message->statusLabel() }}</span>
                    </div>
                    <dl class="mt-4 grid gap-3 rounded-lg border border-gray-800 bg-gray-950/40 p-3 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs font-medium text-gray-500">Topic</dt><dd class="mt-1 text-gray-200">{{ $message->topicLabel() }}</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Contact name</dt><dd class="mt-1 text-gray-200">{{ $message->name }}</dd></div>
                        <div><dt class="text-xs font-medium text-gray-500">Contact email</dt><dd class="mt-1 break-all text-gray-200">{{ $message->email }}</dd></div>
                        @if($message->context_url)
                            <div class="sm:col-span-2"><dt class="text-xs font-medium text-gray-500">Related page</dt><dd class="mt-1 break-all"><a href="{{ $message->context_url }}" target="_blank" rel="noopener noreferrer" class="text-violet-300 underline underline-offset-2">{{ $message->context_url }}</a></dd></div>
                        @endif
                    </dl>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-gray-500">Your message</p>
                    <p class="mt-1 break-words whitespace-pre-line text-sm text-gray-300">{{ $message->message }}</p>
                    @if ($message->admin_notes || $message->admin_reaction)
                        <div class="mt-4 rounded-lg border border-violet-400/15 bg-violet-500/5 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-violet-200">Reply from the FanHub team</p>
                            @if ($message->admin_notes)<p class="mt-2 break-words whitespace-pre-line text-sm text-gray-200">{{ $message->admin_notes }}</p>@endif
                            @if ($message->admin_reaction)<p class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-violet-300">FanHub reaction: <x-reaction-emoji :reaction="$message->admin_reaction" /></p>@endif
                        </div>
                    @else
                        <p class="mt-3 text-xs text-gray-500">The team has not replied yet.</p>
                    @endif
                </article>
            @empty
                <div class="rounded-xl border border-gray-800 bg-gray-900 p-8 text-center">
                    <h2 class="font-semibold text-white">No support requests yet</h2>
                    <p class="mt-1 text-sm text-gray-400">Requests you send while signed in will appear here with their reference codes and updates.</p>
                    <a href="{{ route('contact.create') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white hover:bg-indigo-500">Contact the team</a>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $messages->links() }}</div>
        @endguest
    </section>
</x-app-layout>
