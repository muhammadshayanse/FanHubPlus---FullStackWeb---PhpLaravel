<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.merchandise.index') }}" class="text-gray-400 hover:text-white transition">← Merchandise</a>
            <span class="text-gray-600">/</span>
            <h1 class="text-lg font-semibold text-white">Add Merchandise</h1>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form method="POST" action="{{ route('admin.merchandise.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('merchandise._form', ['merchandise' => null])

            <div class="flex gap-3">
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-lg transition">Create listing</button>
                <a href="{{ route('admin.merchandise.index') }}" class="px-5 py-2 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm rounded-lg transition">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
