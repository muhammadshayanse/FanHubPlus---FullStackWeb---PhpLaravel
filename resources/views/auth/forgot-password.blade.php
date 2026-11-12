<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta title="Recover your account" robots="noindex, nofollow" />
    <script>
        (function () { try { var p=localStorage.getItem('fh-theme')||'system'; document.documentElement.setAttribute('data-theme',p==='system'?(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'):p); } catch (_) {} })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('auth.partials.styles')
    <style>
        .fh-recovery-page{position:relative;z-index:1;width:min(100% - 2rem,480px);margin:5rem auto 2rem}
        .fh-recovery-logo{display:flex;justify-content:center;margin:0 auto 1rem}
        .fh-recovery-logo svg,.fh-recovery-logo img{display:block;width:148px;height:68px;object-fit:contain}
        .fh-recovery-card{border:1px solid rgba(255,255,255,.08);border-radius:1.25rem;background:var(--fh-card);padding:2rem;box-shadow:0 28px 70px rgba(0,0,0,.4)}
        .fh-recovery-card .fh-auth-subheading{line-height:1.6;margin-bottom:1.4rem}
        .fh-recovery-card .fh-auth-input{padding-left:.9rem}
        .fh-recovery-legacy{margin-top:1.25rem;padding-top:1.1rem;border-top:1px solid rgba(255,255,255,.1)}
        .fh-recovery-legacy summary{color:#a78bfa;font-size:.82rem;cursor:pointer}
        .fh-recovery-footer{margin-top:1.2rem;text-align:center}
        [data-theme="light"] .fh-recovery-card{border-color:#e2e8f0;box-shadow:0 24px 60px rgba(31,41,55,.13)}
        [data-theme="light"] .fh-recovery-legacy{border-color:#e2e8f0}
        @media(max-width:520px){.fh-recovery-page{width:min(100% - 1rem,480px);margin:4.25rem auto 1rem}.fh-recovery-card{padding:1.4rem 1.15rem;border-radius:1rem}.fh-recovery-logo{margin-bottom:.6rem}}
    </style>
</head>
<body class="fh-auth-body">
    <div class="fh-auth-bg" aria-hidden="true"><div class="fh-auth-orb fh-auth-orb--1"></div><div class="fh-auth-orb fh-auth-orb--2"></div><div class="fh-auth-orb fh-auth-orb--3"></div></div>
    <a href="{{ route('login') }}" class="fh-auth-back" aria-label="Back to sign in" title="Back to sign in"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
    <main class="fh-recovery-page">
        <a href="{{ route('home') }}" class="fh-recovery-logo" aria-label="FanHub Plus home"><x-fh-logo-mark /></a>
        <section class="fh-recovery-card" aria-labelledby="recovery-heading">
            <h1 class="fh-auth-heading" id="recovery-heading">Recover your account</h1>
            <p class="fh-auth-subheading">Enter your email address or mobile number. We’ll verify your recovery questions before you reset your password.</p>

            @if (session('status'))<div class="fh-auth-status" role="status">{{ session('status') }}</div>@endif
            @error('identifier')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror

            <form method="POST" action="{{ route('password.security.lookup') }}">
                @csrf
                <div class="fh-auth-field">
                    <label for="identifier" class="fh-auth-label">Email address or mobile number</label>
                    <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus autocomplete="username" placeholder="Email or mobile number" class="fh-auth-input">
                </div>
                <button type="submit" class="fh-auth-submit"><span class="fh-auth-btn-text">Continue</span></button>
            </form>

            @if(session('legacy_email'))
                <details class="fh-recovery-legacy" open>
                    <summary>Use email reset link for this older account</summary>
                    <form method="POST" action="{{ route('password.email') }}" style="margin-top:1rem">
                        @csrf
                        <div class="fh-auth-field">
                            <label for="email" class="fh-auth-label">Email address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="fh-auth-input" pattern="[^@\s]+@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+(?:[A-Za-z]{2,63}|xn--[A-Za-z0-9-]{2,59})" title="Enter an email address with a dotted domain, such as name@example.com.">
                            @error('email')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="fh-auth-submit"><span class="fh-auth-btn-text">Email reset link</span></button>
                    </form>
                </details>
            @endif
            <p class="fh-recovery-footer"><a href="{{ route('email.recovery.form') }}" class="fh-auth-forgot">Forgot email?</a> <span aria-hidden="true">·</span> <a href="{{ route('phone.recovery.form') }}" class="fh-auth-forgot">Forgot mobile?</a> <span aria-hidden="true">·</span> <a href="{{ route('login') }}" class="fh-auth-forgot">Back to sign in</a></p>
        </section>
    </main>
</body>
</html>
