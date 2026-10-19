<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta title="Set a new password" robots="noindex, nofollow" />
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
        .fh-recovery-step{display:flex;align-items:center;gap:.65rem;margin-bottom:.7rem;color:#a78bfa;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        .fh-recovery-step::before{content:"";width:2rem;height:3px;border-radius:9px;background:linear-gradient(90deg,#8b5cf6,#ec4899)}
        .fh-recovery-password{position:relative;display:flex;align-items:center}
        .fh-recovery-password .fh-auth-input{padding-left:.9rem;padding-right:3rem}
        .fh-recovery-password .fh-auth-eye{right:.7rem}
        .fh-recovery-error{margin:.5rem 0 0;color:#fca5a5;font-size:.78rem}
        .fh-recovery-password-hint{margin-top:.45rem;color:#858195;font-size:.72rem}
        .fh-recovery-footer{margin-top:1.2rem;text-align:center}
        [data-theme="light"] .fh-recovery-card{border-color:#e2e8f0;box-shadow:0 24px 60px rgba(31,41,55,.13)}
        [data-theme="light"] .fh-recovery-password-hint{color:#64748b}
        @media(max-width:520px){.fh-recovery-page{width:min(100% - 1rem,480px);margin:4.25rem auto 1rem}.fh-recovery-card{padding:1.4rem 1.15rem;border-radius:1rem}.fh-recovery-logo{margin-bottom:.6rem}}
    </style>
</head>
<body class="fh-auth-body">
    <div class="fh-auth-bg" aria-hidden="true"><div class="fh-auth-orb fh-auth-orb--1"></div><div class="fh-auth-orb fh-auth-orb--2"></div><div class="fh-auth-orb fh-auth-orb--3"></div></div>
    <a href="{{ route('login') }}" class="fh-auth-back" aria-label="Back to sign in" title="Back to sign in"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
    <main class="fh-recovery-page">
        <a href="{{ route('home') }}" class="fh-recovery-logo" aria-label="FanHub Plus home"><x-fh-logo-mark /></a>
        <section class="fh-recovery-card" aria-labelledby="recovery-heading">
            <p class="fh-recovery-step">Password recovery · Step 2 of 2</p>
            <h1 class="fh-auth-heading" id="recovery-heading">Choose a new password</h1>
            <p class="fh-auth-subheading">Your recovery answers are verified. Create a strong password to secure your account.</p>
            <form method="POST" action="{{ route('password.recovery.update') }}">
                @csrf
                <div class="fh-auth-field">
                    <label for="password" class="fh-auth-label">New password</label>
                    <div class="fh-recovery-password">
                        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters" class="fh-auth-input">
                        <button type="button" class="fh-auth-eye" data-password-toggle="password" aria-label="Show new password" aria-pressed="false">
                            <svg data-eye-show fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/></svg>
                            <svg data-eye-hide fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.9 5.2A10.6 10.6 0 0 1 12 5c4.5 0 8.3 2.9 9.5 7a10.6 10.6 0 0 1-3 4.4M6.2 6.2A10.7 10.7 0 0 0 2.5 12c1.3 4.1 5.1 7 9.5 7 1 0 2-.2 2.9-.5"/></svg>
                        </button>
                    </div>
                    <p class="fh-recovery-password-hint">Use at least 8 characters. A mix of letters, numbers, and symbols is safer.</p>
                    @error('password')<p class="fh-recovery-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="fh-auth-field">
                    <label for="password_confirmation" class="fh-auth-label">Confirm new password</label>
                    <div class="fh-recovery-password">
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Re-enter your new password" class="fh-auth-input">
                        <button type="button" class="fh-auth-eye" data-password-toggle="password_confirmation" aria-label="Show password confirmation" aria-pressed="false">
                            <svg data-eye-show fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/></svg>
                            <svg data-eye-hide fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.9 5.2A10.6 10.6 0 0 1 12 5c4.5 0 8.3 2.9 9.5 7a10.6 10.6 0 0 1-3 4.4M6.2 6.2A10.7 10.7 0 0 0 2.5 12c1.3 4.1 5.1 7 9.5 7 1 0 2-.2 2.9-.5"/></svg>
                        </button>
                    </div>
                    @error('password_confirmation')<p class="fh-recovery-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="fh-auth-submit"><span class="fh-auth-btn-text">Update password</span></button>
            </form>
            <p class="fh-recovery-footer"><a href="{{ route('login') }}" class="fh-auth-forgot">Back to sign in</a></p>
        </section>
    </main>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);
                const visible = input.type === 'text';
                input.type = visible ? 'password' : 'text';
                button.querySelector('[data-eye-show]').style.display = visible ? '' : 'none';
                button.querySelector('[data-eye-hide]').style.display = visible ? 'none' : '';
                button.setAttribute('aria-pressed', String(!visible));
            });
        });
    </script>
</body>
</html>
