<x-admin-layout>
    <h1 class="text-2xl font-bold text-white mb-6">Fan Resource Review</h1>
    <div class="space-y-4">
        @forelse ($resources as $resource)
            <article class="bg-gray-900 border border-gray-800 rounded-xl p-5">
                <h2 class="text-white font-semibold">{{ $resource->title }}</h2>
                <p class="flex flex-wrap items-center gap-2 text-gray-400">{{ $resource->type }} · {{ $resource->user?->displayName() ?? 'Unknown user' }} <x-user-role-badge :user="$resource->user" /> · {{ $resource->file_size_kb }} KB</p>
                @if ($resource->moderation_reason)<p class="text-red-300">{{ $resource->moderation_reason }}</p>@endif
                @unless ($resource->is_approved)
                    <form method="POST" action="{{ route('admin.resources.moderate', $resource) }}" class="mt-3 flex flex-wrap items-center gap-2">
                        @csrf
                        <button name="decision" value="approve" class="min-h-[40px] shrink-0 rounded bg-green-700 px-3 py-2 text-white">Approve</button>
                        <button name="decision" value="reject" class="min-h-[40px] shrink-0 rounded bg-red-700 px-3 py-2 text-white">Reject</button>
                        <input name="reason" placeholder="Reason if rejecting" class="min-h-[40px] w-full min-w-0 rounded bg-gray-800 px-3 text-white sm:w-auto sm:flex-1">
                    </form>
                @endunless
            </article>
        @empty
            <p class="text-gray-400">No submitted resources.</p>
        @endforelse
        {{ $resources->links() }}
    </div>
</x-admin-layout>
