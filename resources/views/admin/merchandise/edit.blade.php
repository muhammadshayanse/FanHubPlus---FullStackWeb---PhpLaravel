<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.merchandise.index') }}" class="text-gray-400 hover:text-white transition">← Merchandise</a>
            <span class="text-gray-600">/</span>
            <h1 class="text-lg font-semibold text-white">Edit Merchandise</h1>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form method="POST" action="{{ route('admin.merchandise.update', $merchandise) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')
            @include('merchandise._form', ['merchandise' => $merchandise])

            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-lg transition">Save changes</button>
                <a href="{{ route('admin.merchandise.index') }}" class="px-5 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm rounded-lg transition">Cancel</a>
            </div>
        </form>

        @if ($merchandise->images->isNotEmpty())
            <section class="mt-6 rounded-xl border border-gray-800 bg-gray-900 p-5">
                <h2 class="font-semibold text-white">Gallery images</h2>
                <div class="mt-4 flex flex-wrap gap-4">
                    @foreach ($merchandise->images as $image)
                        <div class="flex flex-col gap-2">
                            <x-media-image :src="$image->url()" :title="$merchandise->title" :category="$merchandise->category?->name ?? 'Merchandise'" kind="merchandise" :record-key="$image->id" :alt="$merchandise->title.' gallery image'" class="h-24 w-24 rounded-lg border border-gray-700 object-cover" />
                            <form method="POST" action="{{ route('admin.merchandise.images.destroy', [$merchandise, $image]) }}" onsubmit="return confirm('Remove this image?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:text-red-300">Remove image</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-admin-layout>
