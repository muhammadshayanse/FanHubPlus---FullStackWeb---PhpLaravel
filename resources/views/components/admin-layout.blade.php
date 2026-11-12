@props(['header' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <title>Admin — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <style>
        body.fh-admin .fh-admin__profile-menu{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif}
        body.fh-admin .fh-admin__profile-name{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;font-size:1.08rem;font-weight:700;letter-spacing:.015em}
        body.fh-admin .fh-admin__profile-email{font-family:'DM Sans',ui-sans-serif,system-ui,sans-serif;letter-spacing:.01em}
        body.fh-admin .fh-admin__profile-link{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;font-size:.94rem;font-weight:500;letter-spacing:.015em}
        body.fh-admin .fh-admin__user-name{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;letter-spacing:.01em}
        body.fh-admin .fh-admin-shell>aside{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif}
        body.fh-admin .fh-admin-shell>aside nav{font-size:.94rem;letter-spacing:.012em}
        body.fh-admin .fh-admin-shell>aside nav a{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;font-size:.94rem;font-weight:500;letter-spacing:.012em}
        body.fh-admin .fh-admin-shell>aside>div:first-child a{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif}
        body.fh-admin .fh-admin-shell>aside>div:first-child a span{font-size:.68rem;font-weight:600;letter-spacing:.09em;text-transform:uppercase}
        body.fh-admin .fh-admin-shell>aside>div:last-child{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;letter-spacing:.015em}
        .fh-admin-search-wrap{position:relative;flex:1;min-width:0}
        .fh-admin-search-wrap>input{width:100%}
        .fh-admin-search-clear{position:absolute;right:.55rem;top:50%;transform:translateY(-50%);padding:.15rem .45rem;border-radius:.4rem;color:#9ca3af;background:#1f2937;font-size:.8rem}
        .fh-admin-search-clear:hover{color:#fff;background:#374151}
        .fh-admin-suggestions{position:absolute;z-index:60;top:calc(100% + .4rem);left:0;right:0;overflow:hidden;border:1px solid rgba(139,92,246,.45);border-radius:.75rem;background:#151827;box-shadow:0 16px 35px rgba(0,0,0,.45);opacity:0;transform:translateY(-5px) scale(.99);transform-origin:top center;transition:opacity .16s ease,transform .16s ease}
        .fh-admin-suggestions.is-open{opacity:1;transform:translateY(0) scale(1)}
        .fh-admin-suggestion{display:block;width:100%;padding:.65rem .85rem;text-align:left;color:#e5e7eb;font-size:.875rem}
        .fh-admin-suggestion:hover,.fh-admin-suggestion[aria-selected="true"]{background:rgba(124,58,237,.2);color:#fff}
        .fh-admin-suggestion-empty{padding:.65rem .85rem;color:#9ca3af;font-size:.8rem}
        .fh-admin__theme-toggle{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;min-height:2.4rem;padding:.45rem .7rem;border:1px solid #c4b5fd;border-radius:.7rem;background:#f3edff;color:#5b21b6;font:inherit;font-size:.78rem;font-weight:700;white-space:nowrap;cursor:pointer}
        .fh-admin__theme-toggle svg{width:1rem;height:1rem}
        .fh-admin__theme-toggle .icon-sun{display:none}
        .fh-admin__theme-toggle .icon-moon{display:block}
        .fh-admin__user-name{display:inline-block;max-width:none!important;overflow:visible!important;color:#172033!important;font-size:.88rem;font-weight:750;text-overflow:clip!important;white-space:nowrap}
        [data-theme="dark"] .fh-admin__theme-toggle{border-color:rgba(167,139,250,.35);background:rgba(139,92,246,.12);color:#ddd6fe}
        [data-theme="dark"] .fh-admin__theme-toggle .icon-sun{display:block}
        [data-theme="dark"] .fh-admin__theme-toggle .icon-moon{display:none}
        [data-theme="dark"] .fh-admin__user-name{color:#fff!important}
        [data-theme="light"] body.fh-admin{background:#f3f4f8!important;color:#172033!important}
        [data-theme="light"] body.fh-admin aside{background:#fff!important;border-color:#e2e8f0!important;box-shadow:8px 0 24px rgba(15,23,42,.08)!important}
        [data-theme="light"] body.fh-admin aside>div:first-child{background:#fff!important;border-color:#e2e8f0!important}
        [data-theme="light"] body.fh-admin aside nav a{color:#475569!important}
        [data-theme="light"] body.fh-admin aside nav a:hover{background:#f1edfa!important;color:#4c1d95!important}
        [data-theme="light"] body.fh-admin aside nav a[class*="bg-indigo-600/20"]{background:#eee7ff!important;border-color:#d8c8fb!important;color:#5b21b6!important}
        [data-theme="light"] body.fh-admin aside>div:last-child{background:#fff!important;border-color:#e2e8f0!important;color:#64748b!important}
        [data-theme="light"] body.fh-admin aside>div:last-child a{color:#475569!important}
        [data-theme="light"] body.fh-admin .fh-admin__topbar{background:#fff!important;border-color:#e2e8f0!important;color:#334155!important}
        [data-theme="light"] body.fh-admin .fh-admin__topbar-actions{color:#334155!important}
        [data-theme="light"] body.fh-admin .fh-admin__logout{color:#334155!important}
        [data-theme="light"] body.fh-admin .fh-admin__view-site{background:#f3edff!important;border-color:#ddd0f6!important;color:#5b21b6!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-trigger{background:#f5f3ff!important;border-color:#c4b5fd!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-menu{background:#fff!important;border-color:#ddd6fe!important;box-shadow:0 20px 44px rgba(15,23,42,.2)!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-summary{border-color:#e5e7eb!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-name{color:#172033!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-name--owner{color:#854d0e!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-email{color:#64748b!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-link{color:#334155!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-link:hover{background:#f3edff!important;color:#4c1d95!important}
        [data-theme="light"] body.fh-admin .fh-admin__profile-divider{background:#e5e7eb!important}
        [data-theme="light"] body.fh-admin main{color:#1f2937!important}
        [data-theme="light"] body.fh-admin main .bg-gray-900,[data-theme="light"] body.fh-admin main .bg-gray-800{background:#fff!important;border-color:#e5e7eb!important}
        [data-theme="light"] body.fh-admin main :where(th,td){border-color:#e5e7eb!important}
        [data-theme="light"] body.fh-admin main thead{background:#f3f1f8!important}
        [data-theme="light"] body.fh-admin main label{color:#374151!important}
        [data-theme="light"] body.fh-admin main :where(input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),select,textarea){background:#fff!important;color:#111827!important;border-color:#cbd5e1!important}
        [data-theme="light"] body.fh-admin main :where(input,textarea)::placeholder{color:#64748b!important;opacity:1!important}
        [data-theme="light"] .fh-admin__theme-toggle .icon-sun{display:block}
        [data-theme="light"] .fh-admin__theme-toggle .icon-moon{display:none}
        @media(max-width:640px){.fh-admin__theme-toggle{width:2.4rem;padding:.5rem}.fh-admin__theme-label{display:none}.fh-admin__topbar-actions{gap:.45rem!important}}
        @media(max-width:1023px){
            body.fh-admin .fh-admin__topbar{position:sticky!important;top:0;inset:auto;z-index:2002;display:flex;height:4.4rem!important;min-height:4.4rem;flex-wrap:nowrap;align-content:center;gap:.25rem .4rem;}
            body.fh-admin .fh-admin__page-title{flex:1 1 0!important;min-width:0;}
            body.fh-admin .fh-admin__page-title p{display:none;}
            body.fh-admin .fh-admin-shell>div.flex-1.flex.flex-col{padding-top:0!important;}
            body.fh-admin .fh-admin-shell>aside{inset:4.4rem auto 0 0!important;height:auto!important;}
            body.fh-admin .fh-admin-shell>aside>div:first-child{display:none!important;}
            body.fh-admin .fh-admin-shell>div.fixed.inset-0.z-30{top:4.4rem!important;}
            body.fh-admin .fh-admin__topbar-actions{flex:0 0 auto;width:auto;justify-content:flex-end;margin:0;padding:0;border:0;gap:.35rem!important;}
        }
        @media(max-width:480px){
            body.fh-admin .fh-admin__topbar{height:6.6rem!important;min-height:6.6rem;flex-wrap:wrap;align-content:center;}
            body.fh-admin .fh-admin__page-title{flex:1 1 calc(100% - 3rem)!important;}
            body.fh-admin .fh-admin__topbar-actions{flex:1 0 100%;width:100%;justify-content:flex-end;margin:0;padding-top:.25rem;border-top:1px solid rgba(148,163,184,.13);}
            body.fh-admin .fh-admin-shell>aside{inset-block-start:6.6rem!important;}
            body.fh-admin .fh-admin-shell>div.fixed.inset-0.z-30{top:6.6rem!important;}
        }
        @media(max-width:380px){
            body.fh-admin .fh-admin__user-name{display:none!important;}
            body.fh-admin .fh-admin__topbar-actions{gap:.3rem!important;}
            body.fh-admin .fh-admin__topbar{padding-inline:.55rem!important;}
        }
    </style>
</head>
<body class="fh-admin font-sans antialiased bg-gray-950 text-white">
@php
    $sidebarCommentCount = auth()->user()->unreadNotifications()->where('data->kind', 'comment')->count();
    $sidebarContactCount = auth()->user()->unreadNotifications()->where('data->kind', 'feedback')->count();
@endphp
<div class="fh-admin-shell flex min-h-screen" x-data="{ sidebarOpen: false, notificationCounts: { comment: {{ $sidebarCommentCount ?? 0 }}, feedback: {{ $sidebarContactCount ?? 0 }} }, updateNotificationCount(event) { const {kind, count} = event.detail || {}; if (kind in this.notificationCounts) this.notificationCounts[kind] = Number(count) || 0; } }" @admin-notification-count.window="updateNotificationCount($event)" @keydown.escape.window="if (sidebarOpen) { sidebarOpen=false; $nextTick(() => $refs.adminMenuToggle.focus()) }">

    {{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
    <aside id="fh-admin-sidebar" x-ref="adminSidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-gray-900 border-r border-gray-800 flex flex-col transform transition-transform duration-200"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        <div class="h-16 flex items-center px-5 border-b border-gray-800 shrink-0">
            <a href="{{ route('admin.dashboard.index') }}" class="flex items-center gap-2 text-lg font-bold text-indigo-400">
                <img src="{{ asset('images/fanhub-plus-logo.png') }}" alt="FanHub+" class="h-10 w-28 object-contain">
                <span class="ml-1 text-xs font-normal text-gray-500">Admin</span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5 text-sm">
            @php
                $navLinks = [
                    ['route' => 'admin.profile.index', 'label' => 'My Profile', 'active' => request()->routeIs('admin.profile*'),
                     'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['route' => 'admin.dashboard.index', 'label' => 'Dashboard',   'active' => request()->routeIs('admin.dashboard*'),
                     'icon'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'admin.users.index',     'label' => 'Users',        'active' => request()->routeIs('admin.users*'),
                     'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'admin.contents.index',  'label' => 'Videos',      'active' => request()->routeIs('admin.contents*'),
                     'icon'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['route' => 'admin.categories.index','label' => 'Categories',   'active' => request()->routeIs('admin.categories*'),
                     'icon'  => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                    ['route' => 'admin.merchandise.index', 'label' => 'Shop / Merchandise', 'active' => request()->routeIs('admin.merchandise*'),
                     'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['route' => 'admin.events.index',    'label' => 'Events',       'active' => request()->routeIs('admin.events*'),
                     'icon'  => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['route' => 'admin.resources.index', 'label' => 'Resources', 'active' => request()->routeIs('admin.resources*'),
                     'icon' => 'M4 5h16M4 12h16M4 19h16'],
                    ['route' => 'admin.comments.index', 'label' => 'Comments', 'active' => request()->routeIs('admin.comments*', 'admin.reviews*'),
                     'badge' => $sidebarCommentCount,
                     'notification_kind' => 'comment',
                     'icon' => 'M7 8h10M7 12h10M7 16h6M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z'],
                    ['route' => 'admin.contact.index',  'label' => 'Contact',      'active' => request()->routeIs('admin.contact*'),
                     'badge' => $sidebarContactCount,
                     'notification_kind' => 'feedback',
                     'icon'  => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
                    ['route' => 'admin.faqs.index',      'label' => 'FAQs',         'active' => request()->routeIs('admin.faqs*'),
                     'icon'  => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'admin.analytics.index', 'label' => 'Analytics',    'active' => request()->routeIs('admin.analytics*') || request()->routeIs('admin.feedback.analytics') || request()->routeIs('admin.chatbot.analytics'),
                     'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['route' => 'admin.settings.index',  'label' => 'Settings',     'active' => request()->routeIs('admin.settings*'),
                     'icon'  => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'admin.activity-log.index', 'label' => 'Audit Log', 'active' => request()->routeIs('admin.activity-log*'),
                     'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                ];
            @endphp

            @foreach ($navLinks as $l)
                <a href="{{ route($l['route']) }}"
                   class="fh-admin__nav-link flex items-center gap-3 px-3 py-2 rounded-lg transition
                          {{ $l['active'] ? 'bg-indigo-600/20 text-indigo-300' : (!empty($l['badge']) && $l['badge'] > 0 ? 'bg-emerald-500/10 text-emerald-200 hover:text-emerald-100 hover:bg-emerald-500/15' : 'text-gray-400 hover:text-white hover:bg-gray-800') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $l['icon'] }}"/>
                    </svg>
                    <span class="min-w-0 flex-1">{{ $l['label'] }}</span>
                    @if (isset($l['notification_kind']))
                        <span x-show="notificationCounts['{{ $l['notification_kind'] }}'] > 0" x-cloak x-text="notificationCounts['{{ $l['notification_kind'] }}'] > 99 ? '99+' : notificationCounts['{{ $l['notification_kind'] }}']" class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 px-1.5 text-[10px] font-bold leading-none text-white shadow-sm shadow-emerald-950/30" :aria-label="notificationCounts['{{ $l['notification_kind'] }}'] + ' unread {{ strtolower($l['label']) }}'"></span>
                    @elseif (!empty($l['badge']) && $l['badge'] > 0)
                        <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 px-1.5 text-[10px] font-bold leading-none text-white shadow-sm shadow-emerald-950/30" aria-label="{{ $l['badge'] }} new {{ strtolower($l['label']) }}">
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

    {{-- Overlay (mobile) --}}
    <div class="fixed inset-0 z-30 bg-black/50 lg:hidden"
         x-show="sidebarOpen" @click="sidebarOpen=false; $nextTick(() => $refs.adminMenuToggle.focus())"
         x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak></div>

    {{-- ── Main content ─────────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col lg:ml-60 min-w-0">

        {{-- Top bar --}}
        <header class="fh-admin__topbar h-16 bg-gray-900 border-b border-gray-800 flex items-center justify-between px-4 sm:px-6 shrink-0 relative z-20">
            {{-- Hamburger (mobile) --}}
            <button x-ref="adminMenuToggle" @click="sidebarOpen=true; $nextTick(() => $refs.adminSidebar.querySelector('a[href]')?.focus())" :aria-expanded="sidebarOpen" aria-controls="fh-admin-sidebar" class="fh-admin__menu-toggle lg:hidden text-gray-400 hover:text-white" aria-label="Open admin navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Page header slot --}}
            <div class="fh-admin__page-title flex-1 lg:flex-none min-w-0">
                {{ $header ?? '' }}
            </div>

            {{-- Top-right: avatar + name + logout --}}
            <div class="fh-admin__topbar-actions flex items-center gap-3 text-sm text-gray-400">
                <a href="{{ route('home') }}" class="fh-admin__view-site inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-violet-400/25 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-200 transition hover:border-violet-300/50 hover:bg-violet-500/20 hover:text-white" aria-label="View the public website">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10.5 12 3l9 7.5M5.25 9v11.25h13.5V9M9 20.25v-6h6v6"/></svg>
                    <span>View site</span>
                </a>
                <button id="fhThemeBtn" type="button" class="fh-admin__theme-toggle" aria-label="Change theme" title="Change theme">
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
                    <span class="fh-admin__theme-label">Theme</span>
                </button>
                <div class="fh-admin__profile-wrap" x-data="{ profileMenuOpen: false, profileCloseTimer: null }" @mouseenter="clearTimeout(profileCloseTimer); profileMenuOpen = true" @mouseleave="profileCloseTimer = setTimeout(() => profileMenuOpen = false, 220)" @focusin="clearTimeout(profileCloseTimer); profileMenuOpen = true" @focusout="if (!$el.contains($event.relatedTarget)) profileCloseTimer = setTimeout(() => profileMenuOpen = false, 120)" @click.outside="clearTimeout(profileCloseTimer); profileMenuOpen = false" @keydown.escape.window="if (profileMenuOpen) { clearTimeout(profileCloseTimer); profileMenuOpen = false; $refs.adminProfileTrigger.focus() }" @keydown.arrow-down.prevent="profileMenuOpen = true; $nextTick(() => $refs.adminProfileMenu.querySelector('a[href],button')?.focus())" @pageshow.window="clearTimeout(profileCloseTimer); profileMenuOpen = false">
                    <div class="fh-admin__profile-actions">
                        <button x-ref="adminProfileTrigger" type="button" class="fh-admin__profile-trigger group" @click="profileMenuOpen = !profileMenuOpen" :aria-expanded="profileMenuOpen" aria-controls="fh-admin-profile-menu" aria-haspopup="menu" aria-label="Open account menu" title="Open account menu">
                            <img id="admin-header-avatar" src="{{ Auth::user()->avatarUrl() }}" data-fallback-avatar="{{ Auth::user()->defaultAvatarUrl() }}" onerror="this.onerror=null;this.src=this.dataset.fallbackAvatar" alt="" class="fh-admin__avatar h-7 w-7 rounded-full object-cover">
                        </button>
                    </div>
                    <div id="fh-admin-profile-menu" x-ref="adminProfileMenu" class="fh-admin__profile-menu" x-show="profileMenuOpen" @mouseenter="clearTimeout(profileCloseTimer)" @keydown.arrow-down.prevent.stop="const items=[...$refs.adminProfileMenu.querySelectorAll('a[href],button:not([disabled])')]; const i=items.indexOf(document.activeElement); items[(i+1)%items.length]?.focus()" @keydown.arrow-up.prevent.stop="const items=[...$refs.adminProfileMenu.querySelectorAll('a[href],button:not([disabled])')]; const i=items.indexOf(document.activeElement); items[(i-1+items.length)%items.length]?.focus()" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2 scale-[.98]" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-2 scale-[.98]" x-cloak>
                        <div class="fh-admin__profile-summary {{ Auth::user()->isSuperAdmin() ? 'fh-admin__profile-summary--owner' : '' }}">
                            <div class="fh-admin__profile-identity">
                                <button type="button" class="fh-admin__profile-photo" data-avatar-lightbox-trigger data-avatar-src="{{ Auth::user()->avatarUrl() }}" data-avatar-alt="{{ Auth::user()->name }} profile photo" aria-label="Zoom profile photo" title="Zoom profile photo">
                                    <img src="{{ Auth::user()->avatarUrl() }}" alt="">
                                    <span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4.5 4.5M10.8 8.5v4.6m-2.3-2.3h4.6"/></svg></span>
                                </button>
                                <div class="fh-admin__profile-identity-copy">
                                    <div class="fh-admin__profile-name {{ Auth::user()->isSuperAdmin() ? 'fh-admin__profile-name--owner' : '' }}">{{ Auth::user()->displayName() }}</div>
                                    <div class="fh-admin__profile-email">{{ Auth::user()->email }}</div>
                                    <x-user-role-badge :user="Auth::user()" class="mt-2" />
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7M5 9v11h14V9m-9 11v-6h4v6"/></svg>Dashboard</a>
                        <a href="{{ route('articles.index') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>Articles</a>
                        <a href="{{ route('profile.edit') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 21a7 7 0 0 1 14 0"/></svg>Profile</a>
                        <a href="{{ route('bookmarks.index') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12v17l-6-3.5L6 21V4Z"/></svg>Bookmarks</a>
                        <a href="{{ route('contact.create') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 11.5a7.5 7.5 0 0 1-8 7.5 8.4 8.4 0 0 1-3.3-.7L4 20l1.5-3.8A7.2 7.2 0 0 1 4 11.5 7.5 7.5 0 0 1 12 4a7.5 7.5 0 0 1 8 7.5Z"/><path stroke-linecap="round" d="M8 12h.01M12 12h.01M16 12h.01"/></svg>Contact support</a>
                        <a href="{{ route('feedback.mine') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>My messages</a>
                        <div class="fh-admin__profile-divider"></div>
                        <a href="{{ route('home') }}" class="fh-admin__profile-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6m-10 4L20 4M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6"/></svg>View public site</a>
                        <div class="fh-admin__profile-divider"></div>
                        <form method="POST" action="{{ route('logout', absolute: false) }}">
                            @csrf
                            <button type="submit" class="fh-admin__profile-link fh-admin__profile-link--logout"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>Log Out</button>
                        </form>
                    </div>
                </div>
                <span class="fh-admin__user-name hidden sm:inline {{ Auth::user()->isSuperAdmin() ? 'fh-admin__owner-name' : '' }}">{{ Auth::user()->displayName() }}</span>
                <x-user-role-badge :user="Auth::user()" class="fh-admin__role" />
                <form method="POST" action="{{ route('logout', absolute: false) }}">
                    @csrf
                    <button type="submit" class="fh-admin__logout hover:text-white transition" aria-label="Logout"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/></svg><span>Logout</span></button>
                </form>
            </div>
        </header>

        {{-- Page body --}}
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
<script>
(() => {
    const endpoint = @json(route('admin.search.suggestions'));
    const allowed = new Set(['users', 'contents', 'articles', 'events', 'merchandise', 'categories', 'characters', 'feedback']);

    document.querySelectorAll('.fh-admin main form[method="GET"] input[name="search"]').forEach((input) => {
        const pathParts = location.pathname.split('/');
        const scope = pathParts[2] === 'analytics' && pathParts[3] === 'feedback' ? 'feedback' : pathParts[2];
        if (!allowed.has(scope)) return;

        const form = input.form;
        const wrapper = document.createElement('div');
        wrapper.className = 'fh-admin-search-wrap';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.append(input);

        const clear = document.createElement('button');
        clear.type = 'button';
        clear.className = 'fh-admin-search-clear';
        clear.textContent = 'Clear';
        clear.setAttribute('aria-label', 'Clear search and show all records');
        clear.hidden = !input.value;
        wrapper.append(clear);

        const list = document.createElement('div');
        list.className = 'fh-admin-suggestions';
        list.hidden = true;
        list.setAttribute('role', 'listbox');
        list.id = `fh-admin-suggestions-${scope}`;
        list.setAttribute('aria-label', 'Search suggestions');
        wrapper.append(list);
        input.setAttribute('aria-controls', list.id);
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-expanded', 'false');

        let timer;
        let hideTimer;
        let requestNumber = 0;
        let activeIndex = -1;
        const close = () => {
            activeIndex = -1;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            list.setAttribute('aria-hidden', 'true');
            list.inert = true;
            list.classList.remove('is-open');
            window.clearTimeout(hideTimer);
            if (!list.hidden) hideTimer = window.setTimeout(() => { list.hidden = true; }, 170);
        };
        const selectItem = (value) => {
            input.value = value;
            close();
            form.requestSubmit();
        };

        const render = (items) => {
            list.replaceChildren();
            if (!items.length) {
                const empty = document.createElement('div');
                empty.className = 'fh-admin-suggestion-empty';
                empty.textContent = 'No matching suggestions';
                list.append(empty);
            } else {
                items.forEach((item, index) => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.id = `${list.id}-option-${index}`;
                    option.className = 'fh-admin-suggestion';
                    option.setAttribute('role', 'option');
                    option.setAttribute('aria-selected', 'false');
                    option.textContent = item.label;
                    option.addEventListener('mousedown', (event) => event.preventDefault());
                    option.addEventListener('click', () => selectItem(item.value));
                    list.append(option);
                });
            }
            window.clearTimeout(hideTimer);
            list.hidden = false;
            list.inert = false;
            list.setAttribute('aria-hidden', 'false');
            input.setAttribute('aria-expanded', 'true');
            requestAnimationFrame(() => list.classList.add('is-open'));
        };

        input.addEventListener('input', () => {
            clear.hidden = !input.value;
            window.clearTimeout(timer);
            const query = input.value.trim();
            if (!query) {
                close();
                if (input.dataset.hadSearch === '1') {
                    form.querySelectorAll('select').forEach((select) => { select.selectedIndex = 0; });
                    form.requestSubmit();
                }
                return;
            }
            input.dataset.hadSearch = '1';
            timer = window.setTimeout(async () => {
                const current = ++requestNumber;
                try {
                    const url = new URL(endpoint, window.location.origin);
                    url.searchParams.set('scope', scope);
                    url.searchParams.set('q', query);
                    const response = await fetch(url, { headers: { Accept: 'application/json' } });
                    if (!response.ok || current !== requestNumber) return;
                    render(await response.json());
                } catch (_) { close(); }
            }, 180);
        });

        input.addEventListener('keydown', (event) => {
            const options = [...list.querySelectorAll('[role="option"]')];
            if (event.key === 'Escape') { close(); return; }
            if (list.hidden || !options.length) return;
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                activeIndex = (activeIndex + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
                options.forEach((option, index) => option.setAttribute('aria-selected', String(index === activeIndex)));
                input.setAttribute('aria-activedescendant', options[activeIndex].id);
            } else if (event.key === 'Enter' && activeIndex >= 0) {
                event.preventDefault();
                options[activeIndex].click();
            }
        });

        clear.addEventListener('click', () => {
            input.value = '';
            input.dataset.hadSearch = '1';
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.focus();
        });
        input.addEventListener('blur', () => window.setTimeout(close, 120));
        if (input.value) input.dataset.hadSearch = '1';
    });
})();
</script>
</body>
</html>
