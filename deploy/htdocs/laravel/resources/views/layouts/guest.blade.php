<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <x-seo-meta />
    <script>
        (function () {
            try {
                var preference = localStorage.getItem('fh-theme') || 'system';
                var theme = preference === 'system'
                    ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark')
                    : preference;
                document.documentElement.setAttribute('data-theme', theme);
            } catch (_) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('auth.partials.styles')
    <style>
        .fh-guest-page{position:relative;z-index:1;width:min(100% - 2rem,480px);margin:5rem auto 2rem}
        .fh-guest-logo{display:flex;justify-content:center;margin:0 auto 1rem}
        .fh-guest-logo svg,.fh-guest-logo img{display:block;width:148px;height:68px;object-fit:contain}
        .fh-guest-card{border:1px solid rgba(255,255,255,.08);border-radius:1.25rem;background:var(--fh-card);padding:2rem;box-shadow:0 28px 70px rgba(0,0,0,.4);color:#e5e7eb}
        .fh-guest-card .text-gray-600,.fh-guest-card .text-gray-500{color:#9ca3af!important}
        .fh-guest-card label{display:block;margin-bottom:.45rem;color:#d1d5db;font-size:.82rem;font-weight:600}
        .fh-guest-card input:not([type="checkbox"]):not([type="radio"]),.fh-guest-card textarea,.fh-guest-card select{display:block;width:100%;border:1px solid rgba(255,255,255,.12);border-radius:.75rem;background:#191b27;padding:.72rem .9rem;color:#f3f4f6;font:inherit;outline:none}
        .fh-guest-card input:focus,.fh-guest-card textarea:focus,.fh-guest-card select:focus{border-color:#8b5cf6;box-shadow:0 0 0 3px rgba(139,92,246,.18)}
        .fh-guest-card button[type="submit"],.fh-guest-card a[role="button"]{min-height:2.6rem;border:0;border-radius:.7rem;background:linear-gradient(135deg,#8b5cf6,#a855f7);padding:.65rem 1rem;color:#fff;font-size:.82rem;font-weight:700;cursor:pointer}
        .fh-guest-card a{color:#a78bfa}
        .fh-guest-card .text-green-600{color:#34d399!important}
        [data-theme="light"] .fh-guest-card{border-color:#e2e8f0;box-shadow:0 24px 60px rgba(31,41,55,.13);color:#1f2937}
        [data-theme="light"] .fh-guest-card .text-gray-600,[data-theme="light"] .fh-guest-card .text-gray-500{color:#64748b!important}
        [data-theme="light"] .fh-guest-card label{color:#334155}
        [data-theme="light"] .fh-guest-card input:not([type="checkbox"]):not([type="radio"]),[data-theme="light"] .fh-guest-card textarea,[data-theme="light"] .fh-guest-card select{border-color:#cbd5e1;background:#fff;color:#111827;color-scheme:light}
        [data-theme="light"] .fh-guest-card .text-green-600{color:#047857!important}
        @media(max-width:520px){.fh-guest-page{width:min(100% - 1rem,480px);margin:4.25rem auto 1rem}.fh-guest-card{padding:1.4rem 1.15rem;border-radius:1rem}.fh-guest-logo{margin-bottom:.6rem}}
    </style>
</head>
<body class="fh-auth-body">
    <div class="fh-auth-bg" aria-hidden="true"><div class="fh-auth-orb fh-auth-orb--1"></div><div class="fh-auth-orb fh-auth-orb--2"></div><div class="fh-auth-orb fh-auth-orb--3"></div></div>
    <a href="{{ route('login') }}" class="fh-auth-back" aria-label="Back to sign in" title="Back to sign in"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
    <main class="fh-guest-page">
        <a href="{{ route('home') }}" class="fh-guest-logo" aria-label="FanHub Plus home"><x-fh-logo-mark /></a>
        <section class="fh-guest-card">{{ $slot }}</section>
    </main>
</body>
</html>
