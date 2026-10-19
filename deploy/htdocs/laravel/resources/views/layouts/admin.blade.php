<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Admin — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="fh-admin font-sans antialiased bg-gray-950 text-white">
<div class="fh-admin-shell flex min-h-screen" x-data="{ sidebarOpen: false }">

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-40 w-60 bg-gray-900 border-r border-gray-800 flex flex-col transform transition-transform duration-200"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        <div class="h-16 flex items-center px-5 border-b border-gray-800 shrink-0">
            <a href="{{ route('admin.dashboard.index') }}" class="flex items-center gap-2 text-lg font-bold text-indigo-400">
                <img src="{{ asset('images/fanhub-plus-logo.png') }}" alt="FanHub+" class="h-10 w-28 object-contain">
                <span class="ml-1 text-xs font-normal text-gray-500">Admin</span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 text-sm">
            @php
                $link = fn($route, $label, $icon) => [
                    'route' => $route, 'label' => $label, 'icon' => $icon,
                    'active' => request()->routeIs($route . '*'),
                ];
                $links = [
                    $link('admin.profile', 'My Profile', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'),
                    ['route' => 'admin.dashboard.index', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'active' => request()->routeIs('admin.dashboard*')],
                    $link('admin.users',       'Users',        'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'),
                    $link('admin.contents',    'Content',      'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'),
                    $link('admin.categories',  'Categories',   'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'),
                    $link('admin.characters',  'Characters',   'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'),
                    $link('admin.articles',    'Articles',     'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'),
                    $link('admin.merchandise', 'Merchandise',  'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'),
                    $link('admin.events',      'Events',       'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'),
                    ['route' => 'admin.contact.index', 'label' => 'Contact', 'icon' => 'M4 5h16v11H8l-4 4V5zm4 4h8m-8 3h5', 'active' => request()->routeIs('admin.contact.*'), 'badge' => $adminSidebarCounts['contact'] ?? 0, 'badge_label' => 'new contact messages'],
                    ['route' => 'admin.comments.index', 'label' => 'Comments', 'icon' => 'M21 11.5a8.5 8.5 0 01-12.13 7.68L3 21l1.82-5.46A8.5 8.5 0 1121 11.5zM8 11h8m-8 4h5', 'active' => request()->routeIs('admin.comments.*'), 'badge' => $adminSidebarCounts['comments'] ?? 0, 'badge_label' => 'comments'],
                    $link('admin.faqs',        'FAQs',         'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'),
                    ['route' => 'admin.analytics', 'label' => 'Analytics', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'active' => request()->routeIs('admin.analytics*') || request()->routeIs('admin.feedback.analytics') || request()->routeIs('admin.chatbot.analytics')],
                    $link('admin.settings',      'Settings',     'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'),
                    $link('admin.activity-log',  'Activity Log', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'),
                ];
            @endphp

            @foreach ($links as $l)
                @php
                    $href = $l['url'] ?? (str_ends_with($l['route'], '.index')
                        ? route($l['route'])
                        : route($l['route'] . '.index'));
                @endphp
                <a href="{{ $href }}"
                   class="fh-admin__nav-link flex items-center gap-3 px-3 py-2 rounded-lg transition
                          {{ $l['active'] ? 'bg-indigo-600/20 text-indigo-300' : 'text-gray-400 hover:text-white hover:bg-gray-800' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $l['icon'] }}"/>
                    </svg>
                    <span>{{ $l['label'] }}</span>
                    @if (($l['badge'] ?? 0) > 0)
                        <span class="fh-admin__nav-badge" title="{{ number_format($l['badge']) }} {{ $l['badge_label'] ?? 'updates' }}">
                            {{ $l['badge'] > 99 ? '99+' : $l['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="border-t border-gray-800 p-4 text-xs text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-white transition">← Back to site</a>
        </div>
    </aside>

    {{-- Overlay --}}
    <div class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

    {{-- Main --}}
    <div class="flex-1 flex flex-col lg:ml-60 min-w-0">
        <header class="fh-admin__topbar h-16 bg-gray-900 border-b border-gray-800 flex items-center justify-between px-4 sm:px-6 shrink-0">
            <button @click="sidebarOpen=true" class="fh-admin__menu-toggle lg:hidden text-gray-400 hover:text-white" aria-label="Open admin navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="fh-admin__page-title flex-1 lg:flex-none min-w-0">
                {{ $header ?? '' }}
            </div>
            <div class="fh-admin__topbar-actions flex items-center gap-3 text-sm text-gray-400">
                <a href="{{ route('home') }}" class="fh-admin__view-site inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-violet-400/25 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-200 transition hover:border-violet-300/50 hover:bg-violet-500/20 hover:text-white" aria-label="View the public website">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6"/></svg>
                    <span>View site</span>
                </a>
                <button id="fhThemeBtn" type="button" class="fh-admin__theme-toggle" aria-label="Toggle theme" title="Change theme">
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
                    <span class="fh-admin__theme-label">Theme</span>
                </button>
                <x-notification-menu />
                <img src="{{ Auth::user()->avatarUrl() }}" alt="" class="fh-admin__avatar h-7 w-7 rounded-full object-cover">
                <span class="fh-admin__user-name hidden sm:inline">{{ Auth::user()->displayName() }}</span>
                <x-user-role-badge :user="Auth::user()" class="fh-admin__role" />
                <form method="POST" action="{{ route('logout', absolute: false) }}">
                    @csrf
                    <button type="submit" class="fh-admin__logout hover:text-white transition" aria-label="Logout"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/></svg><span>Logout</span></button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 overflow-auto">
            @if (session('success'))
                <div class="mb-5 px-4 py-3 bg-green-500/10 border border-green-500/30 text-green-300 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-5 px-4 py-3 bg-red-500/10 border border-red-500/30 text-red-300 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
