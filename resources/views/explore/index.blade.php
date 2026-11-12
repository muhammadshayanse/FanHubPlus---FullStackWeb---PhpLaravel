<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta />
    <script>
        (() => {
            try {
                const preference = localStorage.getItem('fh-theme') || 'system';
                const theme = preference === 'system'
                    ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark')
                    : preference;
                document.documentElement.setAttribute('data-theme', theme);
                const fontSize = localStorage.getItem('fh_fontSize') || 'md';
                document.documentElement.style.fontSize = ({ sm: '14px', md: '16px', lg: '18px' })[fontSize] || '16px';
            } catch (_) {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.style.fontSize = '16px';
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        #filter-form .fh-explore-select {
            position: relative;
            min-height: 2.65rem;
            height: 2.65rem;
            padding: .45rem .8rem !important;
            border-color: rgb(71 85 105 / .78);
            background-color: rgb(30 41 59 / .88);
            color: #f8fafc;
            box-shadow: 0 5px 16px rgb(0 0 0 / .14), inset 0 1px 0 rgb(255 255 255 / .035);
            transition: border-color .18s ease, background-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }
        #filter-form .fh-select-wrap {
            position: relative;
            display: inline-block;
            flex: 0 0 auto;
        }
        #filter-form .fh-custom-select {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: .65rem;
            border: 1px solid rgb(71 85 105 / .78);
            border-radius: .65rem;
            text-align: left;
            font-size: .875rem;
            cursor: pointer;
        }
        #filter-form .fh-custom-select__arrow {
            position: absolute;
            top: calc(50% - .2rem);
            right: .9rem;
            width: .5rem;
            height: .5rem;
            border-right: 2px solid #c4b5fd;
            border-bottom: 2px solid #c4b5fd;
            transform: rotate(45deg);
            transition: transform .2s ease, border-color .2s ease;
            pointer-events: none;
        }
        #filter-form .fh-custom-select__arrow.is-open {
            top: calc(50% - .05rem);
            transform: rotate(225deg);
            border-color: #a5b4fc;
        }
        #filter-form .fh-select-menu {
            position: absolute;
            z-index: 50;
            top: calc(100% + .3rem);
            left: 0;
            width: max(100%, 9rem);
            max-height: 14rem;
            overflow-y: auto;
            padding: .3rem;
            border: 1px solid rgb(100 116 139 / .55);
            border-radius: .65rem;
            background: #10141f;
            box-shadow: 0 14px 28px rgb(0 0 0 / .42), 0 1px 0 rgb(255 255 255 / .04) inset;
            transform-origin: top left;
        }
        #filter-form .fh-select-option {
            display: block;
            width: 100%;
            padding: .46rem .62rem;
            border: 0;
            border-radius: .4rem;
            background: transparent;
            color: #d1d5db;
            text-align: left;
            font-size: .84rem;
            cursor: pointer;
            transition: color .12s ease, background-color .12s ease;
        }
        #filter-form .fh-select-option:hover,
        #filter-form .fh-select-option:focus-visible {
            outline: none;
            color: #fff;
            background: rgb(148 163 184 / .13);
        }
        #filter-form .fh-select-option.is-selected {
            color: #e0e7ff;
            background: rgb(99 102 241 / .19);
            box-shadow: inset 2px 0 #818cf8;
        }
        #filter-form .fh-custom-select[aria-label="Sort by"] { width: 11rem; }
        #filter-form .fh-custom-select[aria-label="Category"],
        #filter-form .fh-custom-select[aria-label="Genre"] { width: 12rem; }
        #filter-form .fh-custom-select[aria-label="Year"],
        #filter-form .fh-custom-select[aria-label="Content type"] { width: 8.5rem; }
        #filter-form .fh-custom-select[aria-label="Minimum rating"] { width: 6rem; }
        #filter-form .fh-custom-select:hover {
            border-color: rgb(129 140 248 / .8);
            background-color: rgb(38 49 70 / .98);
        }
        #filter-form .fh-custom-select:focus-visible {
            outline: none;
            border-color: rgb(129 140 248);
            box-shadow: 0 0 0 3px rgb(99 102 241 / .24), 0 8px 22px rgb(0 0 0 / .22);
        }
        [data-theme="light"] #filter-form .fh-custom-select {
            color: #1e293b;
            border-color: #cbd5e1;
            background-color: #fff;
            box-shadow: 0 4px 12px rgb(15 23 42 / .07), inset 0 1px 0 #fff;
        }
        [data-theme="light"] #filter-form .fh-custom-select__arrow { border-color: #6366f1; }
        [data-theme="light"] #filter-form .fh-select-menu {
            border-color: #c7d2fe;
            background: #fff;
            box-shadow: 0 18px 40px rgb(15 23 42 / .2);
        }
        [data-theme="light"] #filter-form .fh-select-option {
            color: #1e293b;
        }
        [data-theme="light"] #filter-form .fh-select-option:hover,
        [data-theme="light"] #filter-form .fh-select-option:focus-visible {
            color: #1e1b4b;
            background: #f1f5f9;
        }
        [data-theme="light"] #filter-form .fh-select-option.is-selected {
            color: #312e81;
            background: #e0e7ff;
            box-shadow: inset 2px 0 #6366f1;
        }
        @media (prefers-reduced-motion: reduce) {
            #filter-form .fh-custom-select,
            #filter-form .fh-custom-select__arrow,
            #filter-form .fh-select-option { transition: none; }
        }
        @media (max-width: 640px) {
            #filter-form .fh-custom-select[aria-label="Sort by"] { width: 100%; }
            #filter-form .fh-custom-select[aria-label="Category"],
            #filter-form .fh-custom-select[aria-label="Genre"] { width: min(12rem, calc(50vw - 2rem)); }
        }
    </style>
</head>
<body class="bg-gray-950 text-white font-sans antialiased min-h-screen">

{{-- ── Nav (same as home) ───────────────────────────────────────────────── --}}
@include('layouts.navigation')

<main id="fh-main-content" class="fh-explore-page max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-6" tabindex="-1">

    <h1 class="text-2xl font-bold mb-6">Explore Content</h1>

    {{-- ── Filter Bar ───────────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('explore') }}" id="filter-form"
          x-data="{ open: false }">

        {{-- Search + Sort row --}}
        <div class="flex flex-col sm:flex-row gap-3 mb-4">
            {{-- Search input --}}
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input type="text" name="q" value="{{ $search }}" data-fh-search autocomplete="off"
                       placeholder="Search titles, descriptions…"
                       class="w-full bg-gray-800 border border-gray-700 text-white placeholder-gray-500
                              rounded-lg pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2
                              focus:ring-indigo-500 focus:border-transparent">
            </div>

            {{-- Sort --}}
            <x-explore-dropdown name="sort" label="Sort by"
                :selected="in_array($sort, ['newest', 'latest']) ? 'newest' : (in_array($sort, ['trending', 'popular']) ? 'trending' : $sort)"
                :options="[['value' => 'newest', 'label' => 'Newest'], ['value' => 'trending', 'label' => 'Trending'], ['value' => 'rating', 'label' => 'Top rated'], ['value' => 'views', 'label' => 'Most viewed']]" />

            {{-- Toggle filters button (mobile) --}}
            <button type="button" @click="open = !open"
                    class="sm:hidden flex items-center gap-2 bg-gray-800 border border-gray-700
                           text-white rounded-lg px-4 py-2.5 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 4h18M7 8h10M11 12h4"/>
                </svg>
                Filters
            </button>

            {{-- Search submit --}}
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg px-5 py-2.5 text-sm font-medium transition">
                Search
            </button>
        </div>

        {{-- Filter dropdowns (always visible on sm+, toggle on mobile) --}}
        <div :class="open ? 'flex' : 'hidden sm:flex'" class="flex-wrap gap-3 mb-4">

            {{-- Category --}}
            <x-explore-dropdown name="category" label="Category"
                :selected="(string) ($filters['category'] ?? '')"
                :options="$categories->map(fn ($cat) => ['value' => (string) $cat->id, 'label' => $cat->name])->prepend(['value' => '', 'label' => 'All Categories'])->values()->all()" />

            {{-- Genre --}}
            <x-explore-dropdown name="genre" label="Genre"
                :selected="(string) ($filters['genre'] ?? '')"
                :options="collect($genres)->map(fn ($genre) => ['value' => (string) $genre, 'label' => (string) $genre])->prepend(['value' => '', 'label' => 'All Genres'])->values()->all()" />

            {{-- Year --}}
            <x-explore-dropdown name="year" label="Year"
                :selected="(string) ($filters['year'] ?? '')"
                :options="collect($years)->map(fn ($year) => ['value' => (string) $year, 'label' => (string) $year])->prepend(['value' => '', 'label' => 'All Years'])->values()->all()" />

            {{-- Type --}}
            <x-explore-dropdown name="type" label="Content type"
                :selected="(string) ($filters['type'] ?? '')"
                :options="collect($types)->map(fn ($type) => ['value' => (string) $type, 'label' => ucfirst($type)])->prepend(['value' => '', 'label' => 'All Types'])->values()->all()" />

            <label class="text-sm text-gray-400 flex items-center gap-2">Minimum rating
                <x-explore-dropdown name="min_rating" label="Minimum rating"
                    :selected="(string) ($filters['min_rating'] ?? '')"
                    :options="[['value' => '', 'label' => 'Any'], ['value' => '3', 'label' => '3+'], ['value' => '4', 'label' => '4+'], ['value' => '5', 'label' => '5+']]" />
            </label>

        </div>
    </form>

    {{-- ── Active Filter Chips ──────────────────────────────────────────── --}}
    @if (count($activeFilters) > 0)
        <div class="flex flex-wrap gap-2 mb-5">
            @foreach ($activeFilters as $key => $value)
                @php
                    $label = match($key) {
                        'category' => 'Category: ' . ($categories->firstWhere('id', $value)?->name ?? $value),
                        'genre'    => 'Genre: ' . $value,
                        'year'     => 'Year: ' . $value,
                        'type'     => 'Type: ' . ucfirst($value),
                        'search'   => 'Search: "' . $value . '"',
                        'sort'     => 'Sort: ' . ucfirst($value),
                        default    => $key . ': ' . $value,
                    };
                    // Build URL without this filter
                    $remaining = array_filter(
                        array_merge($filters, ['search' => $search, 'sort' => $sort]),
                        fn($v, $k) => filled($v) && $k !== $key,
                        ARRAY_FILTER_USE_BOTH
                    );
                @endphp
                <a href="{{ route('explore', $remaining) }}"
                   class="inline-flex items-center gap-1.5 bg-indigo-600/20 border border-indigo-500/40
                          text-indigo-300 text-xs px-3 py-1 rounded-full hover:bg-red-600/20
                          hover:border-red-500/40 hover:text-red-300 transition">
                    {{ $label }}
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            @endforeach
            <a href="{{ route('explore') }}"
               class="text-xs text-gray-500 hover:text-gray-300 px-2 py-1 transition">
                Clear all
            </a>
        </div>
    @endif

    {{-- ── Results count ────────────────────────────────────────────────── --}}
    <p class="text-sm text-gray-400 mb-5">
        {{ $contents->total() }} {{ Str::plural('result', $contents->total()) }} found
    </p>

    {{-- ── Content Grid ─────────────────────────────────────────────────── --}}
    @if ($contents->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <svg class="w-16 h-16 text-gray-700 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-gray-400 text-lg font-medium">No content found</p>
            <p class="text-gray-600 text-sm mt-1">Try adjusting your filters or search term.</p>
            <a href="{{ route('explore') }}" class="mt-4 text-indigo-400 hover:text-indigo-300 text-sm transition">
                Clear all filters
            </a>
        </div>
    @else
        <div class="fh-explore-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($contents as $content)
                <x-content-card :content="$content" />
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-10 dark-pagination">
            {{ $contents->links() }}
        </div>
    @endif

</main>

@include('layouts.footer')


<script>
(() => {
    const input = document.querySelector('[data-fh-search]');
    if (!input) return;
    let timer;
    const list = document.createElement('div');
    list.className = 'fh-search-suggestions';
    list.setAttribute('role', 'listbox');
    input.parentElement.appendChild(list);
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            const term = input.value.trim();
            if (!term) { list.replaceChildren(); return; }
            try {
                const response = await fetch(`{{ route('api.contents.search') }}?q=${encodeURIComponent(term)}`, { headers: { Accept: 'application/json' } });
                const results = await response.json();
                list.replaceChildren(...results.map((item) => {
                    const link = document.createElement('a');
                    link.className = 'fh-search-suggestion';
                    link.href = item.url;
                    link.textContent = item.title + (item.year ? ` (${item.year})` : '');
                    link.setAttribute('role', 'option');
                    return link;
                }));
            } catch (_) { list.replaceChildren(); }
        }, 300);
    });
    document.addEventListener('click', (event) => { if (!input.parentElement.contains(event.target)) list.replaceChildren(); });
})();
</script>

@stack('scripts')
</body>
</html>
