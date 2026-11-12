<x-app-layout>
    <x-slot name="header">
        <div class="fh-dashboard-heading">
            <span class="fh-dashboard-heading__eyebrow">Your FanHub+</span>
            <h1>Welcome back, {{ Auth::user()->name }}</h1>
            <p>Pick up where you left off and keep your fandom close.</p>
        </div>
    </x-slot>

    <div class="fh-dashboard-page py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Stats --}}
            @php
                $bookmarkCount = Auth::user()->bookmarks()
                    ->whereHas('content', fn ($query) => $query->where('status', 'published'))
                    ->count();
                $ratingCount   = Auth::user()->ratings()->count();
                $reviewCount   = Auth::user()->ratings()->whereNotNull('review')->where('review', '<>', '')->count();
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 fh-stagger">
                <div class="fh-stat-card bg-gray-900 border border-gray-800 rounded-xl p-5 text-center" data-scroll-reveal>
                    <p class="fh-stat-card__number text-3xl font-bold text-indigo-400">{{ $bookmarkCount }}</p>
                    <p class="text-sm text-gray-400 mt-1">Bookmarks</p>
                </div>
                <div class="fh-stat-card bg-gray-900 border border-gray-800 rounded-xl p-5 text-center" data-scroll-reveal>
                    <p class="fh-stat-card__number text-3xl font-bold text-indigo-400">{{ $ratingCount }}</p>
                    <p class="text-sm text-gray-400 mt-1">Ratings Given</p>
                </div>
                <div class="fh-stat-card bg-gray-900 border border-gray-800 rounded-xl p-5 text-center" data-scroll-reveal>
                    <p class="fh-stat-card__number text-3xl font-bold text-indigo-400">{{ $reviewCount }}</p>
                    <p class="text-sm text-gray-400 mt-1">Comments & Reviews</p>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 fh-stagger">
                <a href="{{ route('explore') }}"
                   class="fh-quick-action flex items-center gap-4 bg-gray-900 border border-gray-800 hover:border-indigo-500/50 rounded-xl p-5 transition group" data-scroll-reveal>
                    <div class="fh-quick-action__icon w-10 h-10 bg-indigo-600/20 rounded-lg flex items-center justify-center group-hover:bg-indigo-600/40 transition">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-white text-sm">Explore Content</p>
                        <p class="text-xs text-gray-500">Browse the community catalog</p>
                    </div>
                </a>
                <a href="{{ route('bookmarks.index') }}"
                   class="fh-quick-action flex items-center gap-4 bg-gray-900 border border-gray-800 hover:border-indigo-500/50 rounded-xl p-5 transition group" data-scroll-reveal>
                    <div class="fh-quick-action__icon w-10 h-10 bg-indigo-600/20 rounded-lg flex items-center justify-center group-hover:bg-indigo-600/40 transition">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-white text-sm">My Bookmarks</p>
                        <p class="text-xs text-gray-500">{{ $bookmarkCount }} saved items</p>
                    </div>
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="fh-quick-action flex items-center gap-4 bg-gray-900 border border-gray-800 hover:border-indigo-500/50 rounded-xl p-5 transition group" data-scroll-reveal>
                    <div class="fh-quick-action__icon w-10 h-10 bg-indigo-600/20 rounded-lg flex items-center justify-center group-hover:bg-indigo-600/40 transition">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-white text-sm">My Profile</p>
                        <p class="text-xs text-gray-500">Manage your account details</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
