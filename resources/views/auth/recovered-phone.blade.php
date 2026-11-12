<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta title="Your recovered mobile number" robots="noindex, nofollow" />
    <script>(function(){try{var p=localStorage.getItem('fh-theme')||'system';document.documentElement.setAttribute('data-theme',p==='system'?(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'):p)}catch(_){}})();</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('auth.partials.styles')
</head>
<body class="fh-auth-body">
    <div class="fh-auth-bg" aria-hidden="true"><div class="fh-auth-orb fh-auth-orb--1"></div><div class="fh-auth-orb fh-auth-orb--2"></div><div class="fh-auth-orb fh-auth-orb--3"></div></div>
    <main class="fh-auth-card" style="position:relative;z-index:1;margin:8vh auto 2rem">
        <a href="{{ route('home') }}" class="fh-recovery-logo" aria-label="FanHub Plus home"><x-fh-logo-mark /></a>
        <h1 class="fh-auth-heading">Mobile number recovered</h1>
        <p class="fh-auth-subheading">Your mobile number is:</p>
        <p class="mb-5 rounded-lg border border-violet-300 bg-violet-50 px-4 py-3 font-semibold text-violet-900 dark:border-violet-900 dark:bg-violet-950 dark:text-violet-200">{{ $phone }}</p>
        <a href="{{ route('login') }}" class="fh-auth-submit block text-center">Continue to sign in</a>
    </main>
</body>
</html>
