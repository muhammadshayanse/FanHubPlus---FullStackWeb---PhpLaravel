@props([
    'content',
    'rank'       => null,
    'isNew'      => false,
    'matchPct'   => null,
    'progress'   => null,
    'inList'     => false,
    'bookmarked' => null,
])

@php
    $poster = $content->thumbnailUrl();
    $typeLabel = match (strtolower((string) $content->type)) {
        'movie', 'film' => 'Film',
        'series', 'tv', 'television' => 'TV',
        'anime' => 'Anime',
        'game', 'gaming' => 'Gaming',
        default => $content->category?->name ?? Str::headline((string) $content->type),
    };
@endphp

<article class="fh-content-card group relative isolate flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#11131d] text-white shadow-lg transition duration-200" data-content-id="{{ $content->id }}">
    <div class="fh-content-card__media relative aspect-video w-full overflow-hidden bg-[#171827]">
        <a href="{{ route('contents.show', $content) }}" class="absolute inset-0 block h-full w-full" data-content-id="{{ $content->id }}" @if(!empty($content->trailer_url)) data-trailer="{{ $content->trailer_url }}" @endif>
            <x-media-image :src="$poster" :title="$content->title" :category="$content->category?->name ?? $content->type" kind="content" :record-key="$content->id" :alt="$content->title.' poster'" class="block h-full w-full scale-[1.12] object-cover object-center transition-transform duration-300 group-hover:scale-[1.16]" />
        </a>

        @if ($isNew)
            <span class="fh-content-card__badge fh-content-card__badge--new">NEW</span>
        @elseif ($matchPct !== null)
            <span class="fh-content-card__badge fh-content-card__badge--match">{{ round($matchPct * 100) }}% Match</span>
        @endif

        @if ($rank !== null)
            <span class="fh-content-card__rank" aria-label="Rank {{ $rank }}">{{ $rank }}</span>
        @endif

        @if ($progress !== null && $progress > 0)
            <div class="fh-content-card__progress" aria-label="{{ $progress }}% complete"><span style="width: {{ min(100, max(0, $progress)) }}%"></span></div>
        @endif
    </div>

    <div class="relative z-[5] mt-3 flex px-4">
        <x-bookmark-button :content="$content" :bookmarked="$bookmarked" :show-label="true" class="fh-content-card__bookmark inline-flex min-h-8 items-center justify-center gap-2 rounded-full border border-white/25 bg-black/80 px-3 text-xs font-bold text-white shadow-lg opacity-100 pointer-events-auto backdrop-blur transition hover:border-violet-300 hover:bg-violet-700" />
    </div>

    <div class="fh-content-card__details flex min-w-0 flex-col gap-3 px-4 pb-4 pt-3">
        <a href="{{ route('contents.show', $content) }}" class="block min-w-0 text-inherit no-underline">
            <h3 class="fh-content-card__title line-clamp-3 h-auto text-base leading-[1.32]" title="{{ $content->title }}">{{ $content->title }}</h3>
        </a>
        <div class="fh-content-card__meta flex min-w-0 items-center gap-2 overflow-visible text-xs text-gray-300">
            <span class="fh-content-card__tag inline-flex max-w-full flex-none items-center rounded-full border border-violet-300/30 bg-violet-500/15 px-2 py-1 text-[.7rem] font-bold leading-tight text-violet-100">{{ $typeLabel }}</span>
            @if ($content->year)
                <span class="fh-content-card__tag fh-content-card__tag--year inline-flex flex-none items-center rounded-full border border-slate-400/30 bg-slate-400/10 px-2 py-1 text-[.7rem] font-semibold leading-tight text-slate-300">{{ $content->year }}</span>
            @endif
        </div>
    </div>
</article>
