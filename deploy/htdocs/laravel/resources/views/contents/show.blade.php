<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-white font-sans antialiased">

{{-- Nav --}}
@include('layouts.navigation')

{{-- Hero Banner --}}
<div class="fh-content-detail-hero relative h-64 sm:h-80 overflow-hidden">
    <x-media-image :src="$content->thumbnailUrl()" :title="$content->title" :category="$content->category?->name ?? $content->type" kind="content" :record-key="$content->id" :alt="$content->title" class="w-full h-full object-cover opacity-40" />
    <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/60 to-transparent"></div>
    <div class="absolute bottom-0 left-0 right-0 max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="fh-content-detail-hero__meta flex flex-wrap items-center gap-2 mb-2 text-xs text-gray-400">
            <a href="{{ route('explore', ['category' => $content->category_id]) }}"
               class="text-indigo-400 font-semibold uppercase tracking-widest hover:text-indigo-300 transition">
                {{ $content->category->name }}
            </a>
            @if ($content->type) <span>&middot; {{ ucfirst($content->type) }}</span> @endif
            @if ($content->genre) <span>&middot; {{ $content->genre }}</span> @endif
            @if ($content->year)  <span>&middot; {{ $content->year }}</span>  @endif
            <span>&middot; {{ $content->views_count }} views</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-bold leading-tight">{{ $content->title }}</h1>
        <p class="fh-content-detail-hero__byline mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-gray-400">by <span class="fh-content-detail-hero__author text-gray-200">{{ $content->user?->displayName() ?? 'Unknown author' }}</span><x-user-role-badge :user="$content->user" /> <span aria-hidden="true">·</span> {{ $content->created_at->format('d M Y') }}</p>
    </div>
</div>

<div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Main Column Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
    <div class="lg:col-span-2 space-y-10">

        {{-- Quick Facts / Full Story toggle --}}
        <div x-data="{ tab: 'story' }" class="space-y-4">
            <x-tag-cloud :tags="$content->tags" />
            <div class="flex gap-1 bg-gray-900 border border-gray-800 rounded-lg p-1 w-fit">
                <button @click="tab = 'facts'"
                        :class="tab === 'facts' ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:text-white'"
                        class="px-4 py-1.5 text-sm font-medium rounded-md transition">
                    Quick Facts
                </button>
                <button @click="tab = 'story'"
                        :class="tab === 'story' ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:text-white'"
                        class="px-4 py-1.5 text-sm font-medium rounded-md transition">
                    Full Story
                </button>
            </div>

            {{-- Quick Facts: bullet-list of key metadata --}}
            <div x-show="tab === 'facts'" x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <ul class="space-y-2 text-sm text-gray-300">
                    @if ($content->category)
                        <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Category</span> {{ $content->category->name }}</li>
                    @endif
                    @if ($content->genre)
                        <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Genre</span> {{ $content->genre }}</li>
                    @endif
                    @if ($content->type)
                        <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Type</span> {{ ucfirst($content->type) }}</li>
                    @endif
                    @if ($content->year)
                        <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Year</span> {{ $content->year }}</li>
                    @endif
                    <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Views</span> {{ number_format($content->views_count) }}</li>
                    <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Rating</span>
                        {{ $content->averageRating() ? $content->averageRating() . '/5 (' . $content->ratingsCount() . ' ratings)' : 'No ratings yet' }}
                    </li>
                    <li class="flex flex-wrap items-center gap-2"><span class="text-gray-500 w-24 shrink-0">Author</span> {{ $content->user?->displayName() ?? 'Unknown author' }} <x-user-role-badge :user="$content->user" /></li>
                    <li class="flex gap-2"><span class="text-gray-500 w-24 shrink-0">Published</span> {{ $content->created_at->format('d M Y') }}</li>
                </ul>
            </div>

            {{-- Full Story: full body text --}}
            <div x-show="tab === 'story'" x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 class="prose prose-invert prose-sm sm:prose max-w-none leading-relaxed">
                {!! nl2br(e($content->body)) !!}
            </div>
        </div>

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Characters Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        @php $trailer = $content->trailerEmbed(); @endphp
        @if ($trailer)
            <section>
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-gray-800 pb-2">
                    <h2 class="text-lg font-semibold">Watch video</h2>
                    @auth
                        <x-bookmark-button :content="$content" :bookmarked="$userBookmarked" :show-label="true"
                                           class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-indigo-400/40 bg-indigo-600/15 px-4 py-2 text-sm font-semibold text-indigo-200 transition hover:bg-indigo-600/30" />
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-700 px-4 py-2 text-sm font-semibold text-gray-200 transition hover:border-indigo-400">
                            Sign in to bookmark
                        </a>
                    @endauth
                </div>
                <div class="aspect-video w-full overflow-hidden rounded-xl border border-gray-800 bg-black">
                    @if ($trailer['type'] === 'iframe')
                        <iframe src="{{ $trailer['src'] }}"
                                title="{{ $content->title }} video"
                                class="w-full h-full"
                                loading="lazy"
                                allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen></iframe>
                    @else
                        <video controls preload="metadata" playsinline poster="{{ $content->thumbnailUrl() }}" class="w-full h-full">
                            <source src="{{ $trailer['src'] }}">
                            Aap ka browser video support nahi karta.
                        </video>
                    @endif
                </div>
            </section>
        @endif

        @if ($content->characters->isNotEmpty())
        <section>
            <h2 class="text-lg font-semibold mb-4 border-b border-gray-800 pb-2">Characters</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach ($content->characters as $char)
                <div class="bg-gray-900 rounded-lg p-3 text-center">
                    <x-media-image :src="$char->imageUrl()" :title="$char->name" :category="$content->category?->name ?? 'Character'" kind="character" :record-key="$char->id" :alt="$char->name" class="w-16 h-16 rounded-full object-cover mx-auto mb-2" />
                    <p class="text-sm font-semibold leading-tight">{{ $char->name }}</p>
                    @if ($char->alias)
                        <p class="text-xs text-gray-400">"{{ $char->alias }}"</p>
                    @endif
                    <span class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded-full
                        {{ match($char->role) {
                            'protagonist' => 'bg-indigo-600/30 text-indigo-300',
                            'antagonist'  => 'bg-red-600/30 text-red-300',
                            'supporting'  => 'bg-gray-700 text-gray-300',
                            default       => 'bg-gray-800 text-gray-400',
                        } }}">
                        {{ ucfirst($char->role) }}
                    </span>
                    @if ($char->description)
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $char->description }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Timeline Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        @if ($content->timelineEvents->isNotEmpty())
        <section>
            <h2 class="text-lg font-semibold mb-4 border-b border-gray-800 pb-2">Timeline</h2>
            <div class="relative pl-6 border-l-2 border-indigo-600/40 space-y-6">
                @foreach ($content->timelineEvents as $event)
                <div class="relative">
                    <div class="absolute -left-[1.35rem] top-1 w-3 h-3 rounded-full bg-indigo-500 border-2 border-gray-950"></div>
                    <div class="bg-gray-900 rounded-lg p-4">
                        <div class="flex items-center gap-3 mb-1">
                            <p class="font-semibold text-sm">{{ $event->title }}</p>
                            @if ($event->event_date)
                                <span class="text-xs text-gray-500">{{ $event->event_date->format('d M Y') }}</span>
                            @endif
                        </div>
                        @if ($event->description)
                            <p class="text-sm text-gray-400">{{ $event->description }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Add Character (owner only) Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        @can('update', $content)
        <section x-data="{ openChar: false, openTimeline: false }">
            <div class="flex gap-3 flex-wrap">
                <button @click="openChar = !openChar"
                        class="text-sm bg-gray-800 hover:bg-gray-700 border border-gray-700 px-4 py-2 rounded-lg transition">
                    + Add Character
                </button>
                <button @click="openTimeline = !openTimeline"
                        class="text-sm bg-gray-800 hover:bg-gray-700 border border-gray-700 px-4 py-2 rounded-lg transition">
                    + Add Timeline Event
                </button>
                <a href="{{ route('admin.contents.edit', $content) }}"
                   class="text-sm bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg transition">
                    Edit Content
                </a>
            </div>

            {{-- Add Character Form --}}
            <div x-show="openChar" x-transition class="mt-4 bg-gray-900 border border-gray-800 rounded-lg p-5">
                <h3 class="font-semibold mb-4 text-sm">Add Character</h3>
                <form method="POST" action="{{ route('characters.store', $content) }}"
                      enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Name *</label>
                        <input name="name" required class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Alias</label>
                        <input name="alias" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Role *</label>
                        <select name="role" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @foreach (['protagonist','antagonist','supporting','other'] as $r)
                                <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Order</label>
                        <input name="order_index" type="number" min="0" value="0"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-gray-400 mb-1">Description</label>
                        <textarea name="description" rows="2"
                                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-gray-400 mb-1">Image</label>
                        <input name="image" type="file" accept="image/*"
                               class="text-sm text-gray-400 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-200">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-5 py-2 rounded-lg transition">
                            Save Character
                        </button>
                    </div>
                </form>
            </div>

            {{-- Add Timeline Form --}}
            <div x-show="openTimeline" x-transition class="mt-4 bg-gray-900 border border-gray-800 rounded-lg p-5">
                <h3 class="font-semibold mb-4 text-sm">Add Timeline Event</h3>
                <form method="POST" action="{{ route('timeline.store', $content) }}"
                      class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Title *</label>
                        <input name="title" required class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Date (optional)</label>
                        <input name="event_date" type="date"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-gray-400 mb-1">Description</label>
                        <textarea name="description" rows="2"
                                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Order</label>
                        <input name="order_index" type="number" min="0" value="0"
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-5 py-2 rounded-lg transition">
                            Save Event
                        </button>
                    </div>
                </form>
            </div>
        </section>
        @endcan

        <section id="comments" class="scroll-mt-24 space-y-5" aria-labelledby="comments-heading">
            <div class="flex flex-wrap items-end justify-between gap-3 border-b border-gray-800 pb-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.18em] text-violet-300">Community</p>
                    <h2 id="comments-heading" class="mt-1 text-xl font-bold text-white">Comments <span class="text-sm font-medium text-gray-500">{{ $commentCount }}</span></h2>
                </div>
                <p class="text-xs text-gray-500">Comments and replies are public. Be respectful.</p>
            </div>

            @if (session('comment_saved'))
                <p class="rounded-lg border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200" role="status">{{ session('comment_saved') }}</p>
            @endif
            @if (session('comment_rate_limited'))
                <p class="rounded-lg border border-amber-400/20 bg-amber-500/10 px-4 py-3 text-sm text-amber-200" role="status">{{ session('comment_rate_limited') }}</p>
            @endif

            @auth
                <form method="POST" action="{{ route('comments.store', $content) }}" x-data="{ submitting: false }" @submit="if (submitting) { $event.preventDefault(); return; } submitting = true" class="rounded-xl border border-gray-800 bg-gray-900 p-4 sm:p-5">
                    @csrf
                    <label for="comment-body" class="mb-2 block text-sm font-semibold text-white">Join the conversation</label>
                    <textarea id="comment-body" name="body" required maxlength="2000" rows="3" placeholder="Add a public comment..." class="w-full resize-y rounded-lg border border-gray-700 bg-gray-950 px-3 py-3 text-sm text-white placeholder-gray-500 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-500/20">{{ old('body') }}</textarea>
                    @error('body')<p class="mt-2 text-sm text-rose-300" role="alert">{{ $message }}</p>@enderror
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-gray-500">Your name and profile photo will be visible to everyone.</p>
                        <button type="submit" :disabled="submitting" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-violet-600 px-5 py-2 text-sm font-bold text-white transition hover:bg-violet-500 disabled:cursor-wait disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-violet-300"><span x-show="!submitting">Post comment</span><span x-show="submitting" x-cloak>Posting...</span></button>
                    </div>
                </form>
            @else
                <div class="rounded-xl border border-gray-800 bg-gray-900 p-4 text-sm text-gray-300">
                    <a href="{{ route('login') }}" class="font-semibold text-violet-300 hover:text-white">Sign in</a> to post a public comment.
                </div>
            @endauth

            <div class="space-y-4">
                @forelse ($comments as $comment)
                    @include('contents.partials.comment-thread-item', ['comment' => $comment, 'depth' => 0])
                @empty
                    <div class="rounded-xl border border-dashed border-gray-700 px-5 py-10 text-center">
                        <h3 class="font-semibold text-white">Start the conversation</h3>
                        <p class="mt-1 text-sm text-gray-500">There are no comments yet.</p>
                    </div>
                @endforelse
            </div>
            <div>{{ $comments->links() }}</div>
        </section>

    </div>
    {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Sidebar Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
    <div class="space-y-6">

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Bookmark + Share Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        <div class="bg-gray-900 rounded-xl p-5 space-y-4">

            {{-- My List toggle (profile-scoped, AJAX) --}}
        @auth
        @if ($profile)
            <div x-data="myListWidget({{ $inList ? 'true' : 'false' }}, {{ $content->id }})">
                <button @click="toggle()"
                        :class="inList ? 'bg-green-700 hover:bg-green-600' : 'bg-gray-800 hover:bg-gray-700 border border-gray-700'"
                        class="flex items-center gap-2 text-sm px-4 py-2 rounded-lg transition-all duration-200 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!inList" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        <path x-show="inList" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span x-text="inList ? 'Ã¢Å“â€œ In My List' : '+ My List'"></span>
                </button>
                <p x-show="msg" x-text="msg" class="text-xs text-gray-400 mt-1" x-cloak></p>
            </div>
            @endif
            @else
            <a href="{{ route('login') }}"
               class="flex items-center gap-2 text-sm bg-gray-800 hover:bg-gray-700 border border-gray-700 px-4 py-2 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                </svg>
                Sign in to access member features
            </a>
            @endauth

            {{-- Share buttons --}}
            @auth
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-2">Share</p>
                <div class="flex gap-2 flex-wrap">
                    @php $shareUrl = urlencode(url()->current()); $shareTitle = urlencode($content->title); @endphp
                    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                       target="_blank" rel="noopener" data-fh-share="twitter"
                       class="text-xs bg-gray-800 hover:bg-sky-600 border border-gray-700 px-3 py-1.5 rounded-lg transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        X
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                       target="_blank" rel="noopener" data-fh-share="facebook"
                       class="text-xs bg-gray-800 hover:bg-blue-600 border border-gray-700 px-3 py-1.5 rounded-lg transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </a>
                    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}"
                       target="_blank" rel="noopener" data-fh-share="whatsapp"
                       class="text-xs bg-gray-800 hover:bg-green-600 border border-gray-700 px-3 py-1.5 rounded-lg transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                    <a href="https://www.reddit.com/submit?url={{ $shareUrl }}&title={{ $shareTitle }}"
                       target="_blank" rel="noopener" data-fh-share="reddit"
                       class="text-xs bg-gray-800 hover:bg-orange-600 border border-gray-700 px-3 py-1.5 rounded-lg transition">Reddit</a>
                    <button data-fh-share="copy" onclick="navigator.clipboard.writeText('{{ url()->current() }}').then(() => alert('Link copied!'))"
                            class="text-xs bg-gray-800 hover:bg-gray-700 border border-gray-700 px-3 py-1.5 rounded-lg transition">
                        Copy Link
                    </button>
                </div>
            </div>
            @endauth
        </div>

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Star Rating Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        <div class="fh-personal-panel fh-rating-panel">
            <p class="fh-panel-eyebrow">Your community rating</p>
            <div class="fh-rating-summary">
                <span class="text-3xl font-bold text-yellow-400">
                    {{ $content->averageRating() ?? 'N/A' }}
                </span>
                <div>
                    <p class="text-sm font-medium text-gray-200">out of 5</p>
                    <p class="text-xs text-gray-400">{{ $content->ratingsCount() }} {{ Str::plural('rating', $content->ratingsCount()) }}</p>
                </div>
            </div>

            @auth
            <form method="POST" action="{{ route('ratings.store', $content) }}" class="space-y-3">
                @csrf
                <p class="text-sm font-medium text-gray-200">Your rating</p>
                <div class="fh-rating-stars" role="radiogroup" aria-label="Rate this content">
                    @for ($i = 1; $i <= 5; $i++)
                    <input class="peer sr-only" type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" required @checked((int) old('rating', $userRating ?? 0) === $i)>
                    <label for="rating-{{ $i }}" class="cursor-pointer rounded-md text-3xl leading-none text-gray-600 transition hover:scale-110 hover:text-yellow-300 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-violet-300" aria-label="Rate {{ $i }} {{ Str::plural('star', $i) }}">&#9733;</label>
                    @endfor
                </div>
                @error('rating')<p class="text-sm text-red-300" role="alert">{{ $message }}</p>@enderror
                @if (session('rating_saved'))<p class="text-sm text-green-300" role="status">{{ session('rating_saved') }}</p>@endif
                <button type="submit" class="fh-panel-submit inline-flex min-h-10 items-center justify-center rounded-lg bg-indigo-600 px-5 py-2 text-sm font-bold text-white shadow-lg transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-300">Save rating</button>
            </form>
            @else
            <a href="{{ route('login') }}" class="text-sm text-indigo-400 hover:text-indigo-300 transition">
                Sign in to rate
            </a>
            @endauth
        </div>

        {{-- Ã¢â€â‚¬Ã¢â€â‚¬ Private Note Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
        @auth
        <div class="fh-personal-panel fh-note-panel">
            <p class="fh-panel-eyebrow">My private note</p>
            <p class="fh-note-hint">A personal reminder saved to your account. Only you can see it.</p>
            <form method="POST" action="{{ route('notes.upsert', $content) }}" class="space-y-3">
                @csrf
                <label class="fh-note-label" for="private-note">Your note</label>
                <textarea id="private-note" name="note" rows="4" required maxlength="5000" placeholder="Capture a thought, detail, or moment to remember..." class="fh-note-textarea w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none">{{ old('note', $userNote ?? '') }}</textarea>
                @error('note')<p class="text-sm text-red-300" role="alert">{{ $message }}</p>@enderror
                <div class="fh-note-options">
                    <label class="fh-timestamp-label" for="note-timestamp">Timestamp <span>Optional · seconds</span>
                        <input id="note-timestamp" type="number" name="timestamp_seconds" min="0" value="{{ old('timestamp_seconds', $noteDetails?->timestamp_seconds) }}" placeholder="e.g. 125" class="fh-timestamp-input w-28 rounded bg-gray-800 border border-gray-700 px-2 py-1 text-white">
                    </label>
                    <label class="fh-spoiler-toggle"><input type="checkbox" name="is_spoiler" value="1" @checked(old('is_spoiler', $noteDetails?->is_spoiler))> <span>Contains spoilers</span></label>
                </div>
                @error('timestamp_seconds')<p class="text-sm text-red-300" role="alert">{{ $message }}</p>@enderror
                @if (old('is_spoiler', $noteDetails?->is_spoiler))<p class="text-xs text-amber-300" role="status">Spoiler warning: this note includes story details.</p>@endif
                @if (session('note_saved'))<p class="text-sm text-green-300" role="status">{{ session('note_saved') }}</p>@endif
                <button type="submit" class="fh-panel-submit inline-flex min-h-11 items-center justify-center rounded-lg bg-indigo-600 px-6 py-2.5 text-base font-bold text-white shadow-md transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-300">Save note</button>
            </form>
            @if ($noteDetails)
            <form method="POST" action="{{ route('notes.destroy', $content) }}" class="mt-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm font-semibold text-red-400 transition hover:text-red-300">Delete private note</button>
            </form>
            @endif
        </div>
        @endauth
        @guest
        <div class="rounded-xl border border-gray-800 bg-gray-900 p-5">
            <p class="text-sm text-gray-300">Private notes are only available to signed-in members.</p>
            <a href="{{ route('login') }}" class="mt-3 inline-flex min-h-10 items-center rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white transition hover:bg-indigo-500">Sign in to write a note</a>
        </div>
        @endguest

    </div>
</div>

{{-- Ã¢â€â‚¬Ã¢â€â‚¬ Binge-Style Related Chain Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}
@if ($related->isNotEmpty())
<div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-8 border-t border-gray-800">

    {{-- Play Next CTA --}}
    @if ($playNext)
    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
        <h2 class="text-base sm:text-lg font-semibold text-white">Up Next</h2>
        <a href="{{ route('contents.show', $playNext) }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
            </svg>
            Play Next: {{ Str::limit($playNext->title, 40) }}
        </a>
    </div>
    @endif

    {{-- Horizontal scroll row of related content --}}
    <h2 class="text-base sm:text-lg font-semibold text-white mb-3">More Like This</h2>
    <div class="flex gap-3 overflow-x-auto scroll-smooth pb-2 scrollbar-hide snap-x snap-mandatory">
        @foreach ($related as $item)
        <div class="snap-start flex-shrink-0 w-36 sm:w-44 group relative rounded-lg overflow-hidden bg-gray-800 shadow-lg
                    transition-transform duration-200 hover:scale-105 hover:z-10">
            <div class="aspect-[2/3] overflow-hidden bg-gray-700">
                <x-media-image :src="$item->thumbnailUrl()" :title="$item->title" :category="$item->category?->name ?? $item->type" kind="content" :record-key="$item->id" :alt="$item->title" class="w-full h-full object-cover" />
            </div>
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-2">
                <p class="text-white text-xs font-semibold leading-tight line-clamp-2">{{ $item->title }}</p>
                <p class="text-indigo-300 text-[10px] mt-0.5">{{ $item->category->name }}</p>
            </div>
            <a href="{{ route('contents.show', $item) }}" class="absolute inset-0" aria-label="View {{ $item->title }}"></a>
        </div>
        @endforeach
    </div>
</div>
@endif



@push('scripts')
<script>
function myListWidget(initial, contentId) {
    return {
        inList: initial,
        msg: '',
        async toggle() {
            try {
                const res = await fetch(`/my-list/${contentId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                });
                const data = await res.json();
                if (data.error) { this.msg = data.error; return; }
                this.inList = data.in_list;
                this.msg = data.in_list ? 'Ã¢Å“â€œ Added to My List' : 'Removed from My List';
                setTimeout(() => this.msg = '', 2000);
            } catch {
                this.msg = 'Something went wrong.';
            }
        }
    };
}

document.querySelectorAll('[data-fh-share]').forEach((button) => {
    button.addEventListener('click', () => {
        fetch('{{ route('analytics.track') }}', {
            method: 'POST',
            keepalive: true,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ event_type: 'share_clicked', metadata: { content_id: {{ $content->id }}, platform: button.dataset.fhShare } }),
        }).catch(() => {});
    });
});
</script>
@endpush

@include('layouts.footer')
</body>
</html>
