<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
<x-seo-meta title="Sign In" robots="noindex, nofollow" />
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
    .fh-auth-google-primary{display:flex;width:100%;min-height:3.15rem;align-items:center;justify-content:center;gap:.7rem;border:1px solid rgba(255,255,255,.78);border-radius:.75rem;background:#fff;color:#202124;font-size:.9rem;font-weight:700;box-shadow:0 8px 24px rgba(0,0,0,.16);transition:transform .18s,box-shadow .18s,background .18s}
    .fh-auth-google-primary:hover{transform:translateY(-1px);background:#f8f9fa;color:#202124;box-shadow:0 12px 28px rgba(0,0,0,.23)}
    .fh-auth-google-primary:focus-visible{outline:3px solid #c4b5fd;outline-offset:3px}
    .fh-auth-google-primary svg{width:20px;height:20px;flex:none}
    .fh-auth-google-error:not([hidden]){display:flex;align-items:flex-start;gap:.55rem;margin:.2rem 0 .85rem;padding:.72rem .82rem;border:1px solid rgba(248,113,113,.32);border-radius:.75rem;background:rgba(127,29,29,.16);color:#fecaca;font-size:.8rem;line-height:1.5}
    [data-theme="light"] .fh-auth-google-error{color:#b91c1c}
</style>

</head>
<body class="fh-auth-body">

<div class="fh-auth-bg">
    <div class="fh-auth-orb fh-auth-orb--1"></div>
    <div class="fh-auth-orb fh-auth-orb--2"></div>
    <div class="fh-auth-orb fh-auth-orb--3"></div>
</div>

<a href="{{ route('home') }}" class="fh-auth-back" aria-label="Back to home" title="Back to home">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
</a>

<div class="fh-auth-wrap">

    {{-- LEFT: BRAND PANEL --}}
    <div class="fh-auth-brand" aria-hidden="true">
        <div class="fh-auth-brand__orb-a"></div>
        <div class="fh-auth-brand__orb-b"></div>

        <div class="fh-auth-logo">
            <x-fh-logo-mark class="fh-auth-logo__mark" />
        </div>

        <div class="fh-auth-brand__body">
            <p class="fh-auth-brand__tagline">
                Discover, watch &amp;<br>
                <span>share fan-made content</span>
            </p>
            <ul class="fh-auth-features">
                <li>
                    <span class="fh-auth-feat-icon"><x-ui-icon name="film" class="h-5 w-5 text-violet-300" /></span>
                    Movies, TV &amp; Anime
                </li>
                <li>
                    <span class="fh-auth-feat-icon"><x-ui-icon name="palette" class="h-5 w-5 text-violet-300" /></span>
                    Fan-made content
                </li>
                <li>
                    <span class="fh-auth-feat-icon"><x-ui-icon name="calendar" class="h-5 w-5 text-violet-300" /></span>
                    Local events
                </li>
                <li>
                    <span class="fh-auth-feat-icon"><x-ui-icon name="heart" class="h-5 w-5 text-violet-300" /></span>
                    Community driven
                </li>
            </ul>
        </div>

        <p class="fh-auth-brand__footer">© {{ date('Y') }} FanHub Plus</p>
    </div>

    {{-- RIGHT: FORM PANEL --}}
    <div class="fh-auth-form-panel">

        <h1 class="fh-auth-heading">Welcome back</h1>
        <p class="fh-auth-subheading">Sign in to continue to FanHub+</p>

        <p class="fh-auth-error fh-auth-google-error" data-firebase-auth-status role="alert" aria-live="polite" hidden></p>
        <button type="button" class="fh-auth-social-btn fh-auth-google-primary" data-firebase-google-login="{{ route('login.google') }}" aria-label="Sign in with Google">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            <span data-google-auth-label>Continue with Google</span>
        </button>
        <div class="fh-auth-divider">or sign in with email or mobile</div>

        @if (session('status'))
            <div class="fh-auth-status" role="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="fh-login-form" novalidate>
            @csrf

            <div class="fh-auth-field">
                <label for="identifier" class="fh-auth-label">Email address <span style="font-weight:400;color:#8b8798">or mobile number</span></label>
                <div class="fh-auth-input-wrap">
                    <span class="fh-auth-input-icon" aria-hidden="true">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                        </svg>
                    </span>
                    <input
                        id="identifier"
                        type="text"
                        name="identifier"
                        class="fh-auth-input"
                        value="{{ old('identifier') }}"
                        placeholder="Email address or mobile number"
                        required
                        autofocus
                        autocomplete="username"
                        aria-describedby="identifier-error"
                    >
                </div>
                @error('identifier')
                    @if (str_contains(strtolower($message), 'banned'))
                        <div id="identifier-error" class="fh-auth-ban-alert" role="alert" aria-live="assertive">
                            <span class="fh-auth-ban-alert__icon" aria-hidden="true">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                                </svg>
                            </span>
                            <span class="fh-auth-ban-alert__message">{{ $message }}</span>
                        </div>
                    @else
                        <p id="identifier-error" class="fh-auth-error" role="alert">
                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @endif
                @enderror
            </div>

            {{-- Remember + Forgot row --}}
            <div class="fh-auth-row">
                <label class="fh-auth-check-label" for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember" class="fh-auth-check" checked>
                    Remember me
                </label>
                <a href="{{ route('email.recovery.form') }}" class="fh-auth-forgot">Forgot email?</a>
            </div>

            {{-- Password --}}
            <div class="fh-auth-field">
                <label for="password" class="fh-auth-label">Password</label>
                <div class="fh-auth-input-wrap">
                    <span class="fh-auth-input-icon" aria-hidden="true">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="fh-auth-input fh-auth-input--has-trail"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                        aria-describedby="password-error"
                    >
                    <button
                        type="button"
                        class="fh-auth-eye"
                        id="fh-eye-toggle"
                        aria-label="Toggle password visibility"
                        aria-pressed="false"
                    >
                        <svg id="fh-eye-show" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="fh-eye-hide" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="fh-auth-error" role="alert">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="-mt-3 mb-4 flex flex-wrap justify-between gap-2">
                <a href="{{ route('password.request') }}" class="fh-auth-forgot">Forgot password?</a>
                <a href="{{ route('phone.recovery.form') }}" class="fh-auth-forgot">Forgot mobile?</a>
            </div>

            {{-- Submit --}}
            <button type="submit" class="fh-auth-submit fh-auth-submit--login" id="fh-submit-btn">
                <span class="fh-auth-btn-text">Sign in</span>
                <span class="fh-auth-spinner" aria-hidden="true"></span>
            </button>
        </form>

        <p class="fh-auth-footer-links">
            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
        </p>
        <p class="fh-auth-legal">
            By signing in, you agree to our
            <a href="{{ route('terms') }}">Terms</a> &amp; <a href="{{ route('privacy-policy') }}">Privacy</a>
        </p>

    </div>{{-- /form panel --}}
</div>{{-- /wrap --}}

<script>
(function () {
    // Password toggle
    const pwInput = document.getElementById('password');
    const eyeBtn  = document.getElementById('fh-eye-toggle');
    const eyeShow = document.getElementById('fh-eye-show');
    const eyeHide = document.getElementById('fh-eye-hide');
    if (eyeBtn && pwInput) {
        eyeBtn.addEventListener('click', function () {
            const visible = pwInput.type === 'text';
            pwInput.type = visible ? 'password' : 'text';
            eyeShow.style.display = visible ? '' : 'none';
            eyeHide.style.display = visible ? 'none' : '';
            eyeBtn.setAttribute('aria-pressed', String(!visible));
        });
    }

    // Submit loading state + ripple
    const form    = document.getElementById('fh-login-form');
    const submitBtn = document.getElementById('fh-submit-btn');
    if (form && submitBtn) {
        form.addEventListener('submit', function () {
            submitBtn.classList.add('is-loading');
            submitBtn.disabled = true;
        });
        submitBtn.addEventListener('click', function (e) {
            const rect = submitBtn.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.className = 'fh-auth-ripple';
            ripple.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - rect.left - size/2}px;top:${e.clientY - rect.top - size/2}px`;
            submitBtn.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    }
})();
</script>
</body>
</html>
