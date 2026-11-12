<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <x-seo-meta title="Create your account" robots="noindex, nofollow" />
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
        .fh-auth-google-primary{display:flex;width:100%;min-height:3.15rem;align-items:center;justify-content:center;gap:.7rem;margin-bottom:1rem;border:1px solid rgba(255,255,255,.78);border-radius:.75rem;background:#fff;color:#202124;font-size:.9rem;font-weight:700;box-shadow:0 8px 24px rgba(0,0,0,.16);transition:transform .18s,box-shadow .18s,background .18s}
        .fh-auth-google-primary:hover{transform:translateY(-1px);background:#f8f9fa;color:#202124;box-shadow:0 12px 28px rgba(0,0,0,.23)}
        .fh-auth-google-primary:focus-visible{outline:3px solid #c4b5fd;outline-offset:3px}
        .fh-auth-google-primary svg{width:20px;height:20px;flex:none}
        .fh-auth-google-note{margin:-.2rem 0 1rem;color:#888398;font-size:.74rem;line-height:1.5;text-align:center}
        .fh-register-avatar{display:flex;align-items:center;gap:.9rem;padding:.8rem;border:1px solid rgba(196,181,253,.14);border-radius:1rem;background:linear-gradient(135deg,rgba(139,92,246,.08),rgba(255,255,255,.02));transition:border-color .2s,box-shadow .2s,transform .2s}
        .fh-register-avatar:hover{border-color:rgba(168,85,247,.38);box-shadow:0 8px 24px -16px rgba(139,92,246,.65);transform:translateY(-1px)}
        .fh-register-avatar__preview{width:3.8rem;height:3.8rem;flex:none;border:2px solid rgba(196,181,253,.4);border-radius:50%;object-fit:cover;background:#211936;box-shadow:0 0 0 4px rgba(139,92,246,.1),0 0 22px rgba(139,92,246,.2);transition:box-shadow .2s,transform .2s}
        .fh-register-avatar:hover .fh-register-avatar__preview{transform:scale(1.04);box-shadow:0 0 0 4px rgba(139,92,246,.16),0 0 28px rgba(236,72,153,.24)}
        .fh-register-avatar__copy{min-width:0;flex:1}.fh-register-avatar__title{color:#e9e4f3;font-size:.8rem;font-weight:600}.fh-register-avatar__hint{margin-top:.18rem;color:#888398;font-size:.7rem;line-height:1.4}
        .fh-register-avatar__input{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .fh-register-avatar__control{position:relative;display:inline-flex;align-items:center;justify-content:center;min-height:2.25rem;padding:.48rem .72rem;border:1px solid rgba(168,85,247,.3);border-radius:.65rem;background:rgba(139,92,246,.13);color:#ddd2ff;font-size:.72rem;font-weight:600;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s,box-shadow .2s}
        .fh-register-avatar__control:hover{background:rgba(139,92,246,.23);border-color:rgba(192,132,252,.65);color:#fff}.fh-register-avatar__input:focus-visible + .fh-register-avatar__control{outline:none;box-shadow:0 0 0 3px rgba(139,92,246,.24)}
        .fh-register-avatar__input[aria-invalid="true"] + .fh-register-avatar__control{border-color:rgba(248,113,113,.75)}
        [data-theme="light"] .fh-register-avatar{border-color:#e2e8f0;background:linear-gradient(135deg,#faf9ff,#fff)}
        [data-theme="light"] .fh-register-avatar__title{color:#334155}
        [data-theme="light"] .fh-register-avatar__hint{color:#64748b}
        [data-theme="light"] .fh-register-avatar__control{border-color:#c4b5fd;background:#f5f3ff;color:#5b21b6}
        [data-theme="light"] .fh-register-avatar__control:hover{border-color:#8b5cf6;background:#ede9fe;color:#4c1d95}
        .fh-auth-body--register .fh-auth-brand{justify-content:flex-start;gap:clamp(2rem,6vh,4.5rem);background-image:radial-gradient(ellipse at 50% 48%,rgba(139,92,246,.16),transparent 34%),radial-gradient(ellipse at 18% 74%,rgba(236,72,153,.13),transparent 36%),radial-gradient(circle at 50% 48%,transparent 0 92px,rgba(196,181,253,.085) 93px 94px,transparent 95px),radial-gradient(circle at 50% 48%,transparent 0 148px,rgba(196,181,253,.05) 149px 150px,transparent 151px),linear-gradient(145deg,#0f0f1e 0%,#13102a 50%,#0f0f1e 100%)}
        /* Let the brand panel stretch beside the full registration form. */
        @media(min-width:1076px){
            .fh-auth-body--register .fh-auth-wrap{overflow:visible}
            .fh-auth-body--register .fh-auth-brand{position:relative;top:auto;height:auto;min-height:100%;align-self:stretch;justify-content:flex-start;gap:2rem;border-radius:1.25rem 0 0 1.25rem}
            .fh-auth-body--register .fh-auth-brand__body{position:relative;display:flex;flex:1;flex-direction:column}
            .fh-auth-body--register .fh-register-art{position:relative;top:auto;right:auto;left:auto;flex:1;min-height:clamp(300px,38vh,560px);margin:1.4rem 0 0;transform:none;border-color:rgba(196,181,253,.2);background:radial-gradient(ellipse at 50% 92%,rgba(139,92,246,.32),transparent 55%),linear-gradient(155deg,rgba(255,255,255,.065),rgba(255,255,255,.012) 70%)}
            .fh-auth-body--register .fh-register-art::before,.fh-auth-body--register .fh-register-art::after{width:132px;height:176px}
            .fh-auth-body--register .fh-register-art__center{width:102px;height:132px}
            .fh-auth-body--register .fh-register-art__caption{bottom:1.15rem;font-size:.67rem;letter-spacing:.23em}
            .fh-auth-body--register .fh-register-art__eyebrow{position:absolute;top:1.15rem;right:1rem;left:1rem;color:#c4b5fd;font-size:.62rem;font-weight:700;letter-spacing:.2em;text-align:center;text-transform:uppercase}
            .fh-auth-body--register .fh-register-art__note{position:absolute;right:1rem;bottom:2.55rem;left:1rem;margin:0;color:#b8b1cb;font-size:.78rem;line-height:1.55;text-align:center}
        }
        .fh-auth-body--register .fh-auth-brand__body{flex:1;display:flex;flex-direction:column;padding:0;justify-content:flex-start}
        .fh-auth-body--register .fh-auth-brand__tagline{margin-bottom:1rem}
        .fh-auth-body--register .fh-auth-brand__description{margin-bottom:1.25rem;color:#9ca3af;font-size:.875rem;line-height:1.65}
        .fh-auth-body--register .fh-auth-features{gap:.7rem}
        .fh-auth-body--register .fh-register-art{min-height:120px;margin-top:1.1rem}
        .fh-auth-body--register .fh-auth-brand__footer{margin-top:auto;padding-top:1.5rem}
        [data-theme="light"] .fh-auth-body--register .fh-auth-brand{border-right-color:#e9e5f2;background-color:#fff;background-image:radial-gradient(ellipse at 50% 48%,rgba(139,92,246,.08),transparent 36%),radial-gradient(ellipse at 18% 74%,rgba(236,72,153,.07),transparent 38%),radial-gradient(circle at 50% 48%,transparent 0 92px,rgba(124,58,237,.07) 93px 94px,transparent 95px),radial-gradient(circle at 50% 48%,transparent 0 148px,rgba(124,58,237,.045) 149px 150px,transparent 151px),linear-gradient(145deg,#fff,#f7f4ff 58%,#fdf2f8)}
        [data-theme="light"] .fh-auth-body--register .fh-auth-brand__tagline{color:#111827}
        [data-theme="light"] .fh-auth-body--register .fh-auth-brand__description{color:#475569}
        [data-theme="light"] .fh-auth-body--register .fh-auth-features li{color:#374151}
        [data-theme="light"] .fh-auth-body--register .fh-auth-feat-icon{border-color:#ddd6fe;background:linear-gradient(145deg,#f5f3ff,#fdf2f8);color:#6d28d9}
        [data-theme="light"] .fh-auth-body--register .fh-register-art{border-color:#ddd6fe;background:radial-gradient(ellipse at 50% 92%,rgba(139,92,246,.16),transparent 58%),linear-gradient(155deg,#faf9ff,#f3effb 70%)}
        [data-theme="light"] .fh-auth-body--register .fh-register-art__center{border-color:#ddd6fe;background:linear-gradient(145deg,#fff,#f4efff);box-shadow:0 18px 42px rgba(71,50,110,.14),0 0 26px rgba(139,92,246,.12);color:#7c3aed}
        [data-theme="light"] .fh-auth-body--register .fh-register-art__eyebrow{color:#6d28d9}
        [data-theme="light"] .fh-auth-body--register .fh-register-art__note{color:#475569}
        [data-theme="light"] .fh-auth-google-note{color:#64748b}
        @media(min-width:1076px) and (max-width:1200px){.fh-auth-body--register .fh-auth-brand{padding:2rem 1.5rem;gap:2.5rem}.fh-auth-body--register .fh-auth-brand__tagline{font-size:1.35rem}.fh-auth-body--register .fh-auth-features li{font-size:.82rem}}
        @media(max-width:520px){.fh-register-avatar{display:grid;grid-template-columns:auto minmax(0,1fr);gap:.7rem;padding:.7rem}.fh-register-avatar__copy{align-self:center}.fh-register-avatar__control{grid-column:1/-1;width:100%;min-height:2.6rem;white-space:normal;text-align:center}.fh-register-avatar__preview{width:3.5rem;height:3.5rem}}
        @media(max-width:390px){.fh-register-avatar{gap:.65rem;padding:.65rem}.fh-register-avatar__preview{width:3.25rem;height:3.25rem}.fh-register-avatar__control{padding:.45rem .55rem;font-size:.68rem}}
        @media(prefers-reduced-motion:reduce){.fh-register-avatar,.fh-register-avatar__preview,.fh-register-avatar__control{transition-duration:.01ms!important}}
    </style>
</head>
<body class="fh-auth-body fh-auth-body--register">
    <div class="fh-auth-bg" aria-hidden="true">
        <div class="fh-auth-orb fh-auth-orb--1"></div>
        <div class="fh-auth-orb fh-auth-orb--2"></div>
        <div class="fh-auth-orb fh-auth-orb--3"></div>
    </div>

    <a href="{{ route('home') }}" class="fh-auth-back" aria-label="Back to FanHub Plus home" title="Back to home">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>

    <main class="fh-auth-wrap" aria-labelledby="register-heading">
        <aside class="fh-auth-brand" aria-label="About FanHub Plus">
            <div class="fh-auth-brand__orb-a" aria-hidden="true"></div>
            <div class="fh-auth-brand__orb-b" aria-hidden="true"></div>
            <a href="{{ route('home') }}" class="fh-auth-logo" aria-label="FanHub Plus home">
                <x-fh-logo-mark class="fh-auth-logo__mark" />
            </a>

            <div class="fh-auth-brand__body">
                <p class="fh-auth-brand__tagline">Find your next<br><span>favorite fandom.</span></p>
                <p class="fh-auth-brand__description">Join a community built around the stories, worlds, and creativity you love.</p>
                <ul class="fh-auth-features">
                    <li><span class="fh-auth-feat-icon" aria-hidden="true">✦</span>Discover entertainment across fandoms</li>
                    <li><span class="fh-auth-feat-icon" aria-hidden="true">♡</span>Save and rate the titles you love</li>
                    <li><span class="fh-auth-feat-icon" aria-hidden="true">⌁</span>Find community events and fan creations</li>
                </ul>
                <div class="fh-register-art" aria-hidden="true">
                    <span class="fh-register-art__eyebrow">A universe of stories</span>
                    <span class="fh-register-art__center"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 2.8 14.2 9l6.5.2-5.1 4 1.8 6.3-5.4-3.7-5.4 3.7 1.8-6.3-5.1-4L9.8 9 12 2.8Z"/></svg></span>
                    <p class="fh-register-art__note">Find the stories you love, save your favorites, and meet the fans who love them too.</p>
                    <span class="fh-register-art__caption">YOUR FANDOM · YOUR HUB</span>
                </div>
            </div>
            <p class="fh-auth-brand__footer">&copy; {{ date('Y') }} FanHub Plus</p>
        </aside>

        <section class="fh-auth-form-panel fh-auth-form-panel--register">
            <h1 class="fh-auth-heading" id="register-heading">Create your account</h1>
            <p class="fh-auth-subheading">Welcome to FanHub+. Your next great discovery starts here.</p>

            <p class="fh-auth-error fh-auth-google-error" data-firebase-auth-status role="alert" aria-live="polite" hidden></p>
            <button type="button" class="fh-auth-social-btn fh-auth-google-primary" data-firebase-google-login="{{ route('login.google') }}" aria-label="Create an account with Google">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                <span data-google-auth-label>Continue with Google</span>
            </button>
            <p class="fh-auth-google-note">Create your account instantly with your verified Google profile.</p>
            <div class="fh-auth-divider">or sign up with email</div>

            <form method="POST" action="{{ route('register') }}" id="fh-register-form" enctype="multipart/form-data">
                @csrf

                <div class="fh-auth-field">
                    <label for="avatar" class="fh-auth-label">Profile picture <span style="font-weight:400;color:#777286">(optional)</span></label>
                    <div class="fh-register-avatar" id="fh-register-avatar-control">
                        <img id="fh-register-avatar-preview" class="fh-register-avatar__preview" src="{{ asset('images/fanhub-avatar.svg') }}" data-original-src="{{ asset('images/fanhub-avatar.svg') }}" alt="Profile picture preview">
                        <div class="fh-register-avatar__copy">
                            <p class="fh-register-avatar__title">Make your profile yours</p>
                            <p class="fh-register-avatar__hint" id="avatar-help">JPG, PNG, or WebP · up to 2 MB</p>
                        </div>
                        <input class="fh-register-avatar__input" id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-avatar-crop-input data-crop-preview-target="#fh-register-avatar-preview" data-crop-status-target="#fh-register-avatar-status" aria-describedby="avatar-help avatar-error fh-register-avatar-status" aria-invalid="{{ $errors->has('avatar') ? 'true' : 'false' }}">
                        <label for="avatar" class="fh-register-avatar__control">Choose profile picture</label>
                    </div>
                    <span id="fh-register-avatar-status" class="fh-register-avatar__hint" role="status" aria-live="polite"></span>
                    <p id="avatar-error" class="fh-auth-error" role="alert" aria-live="polite" @if (! $errors->has('avatar')) hidden @endif>@error('avatar'){{ $message }}@enderror</p>
                </div>

                <div class="fh-auth-field">
                    <label for="name" class="fh-auth-label">Name</label>
                    <div class="fh-auth-input-wrap">
                        <span class="fh-auth-input-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg></span>
                        <input id="name" type="text" name="name" class="fh-auth-input @error('name') border-red-400 @enderror" value="{{ old('name') }}" placeholder="Your name" required autofocus autocomplete="name" maxlength="255" aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" aria-describedby="name-error">
                    </div>
                    @error('name')<p id="name-error" class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                <div class="fh-auth-field">
                    <label for="email" class="fh-auth-label">Email address</label>
                    <div class="fh-auth-input-wrap">
                        <span class="fh-auth-input-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 0 0 2.22 0L21 8M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/></svg></span>
                        <input id="email" type="email" name="email" class="fh-auth-input" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="username" maxlength="255" pattern="[^@\s]+@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+(?:[A-Za-z]{2,63}|xn--[A-Za-z0-9-]{2,59})" title="Enter an email address with a dotted domain, such as name@example.com." aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="email-error">
                    </div>
                    @error('email')<p id="email-error" class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                <div class="fh-auth-field">
                    <label for="phone" class="fh-auth-label">Mobile number</label>
                    <div class="fh-auth-input-wrap">
                        <span class="fh-auth-input-icon" aria-hidden="true">+ </span>
                        <input id="phone" type="tel" name="phone" class="fh-auth-input @error('phone') border-red-400 @enderror" value="{{ old('phone') }}" placeholder="03XXXXXXXXX" required autocomplete="tel" inputmode="tel" maxlength="16" aria-describedby="phone-error">
                    </div>
                    <p class="fh-auth-hint">Enter 11 digits. The +92 format is also accepted.</p>
                    @error('phone')<p id="phone-error" class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                @php($securityQuestions = ['pet_name' => 'What was your first pet’s name?', 'favorite_teacher' => 'What was your favorite teacher’s name?', 'first_school' => 'What was the name of your first school?', 'childhood_friend' => 'What was your childhood friend’s name?', 'birth_city' => 'In which city were you born?'])
                <div class="fh-auth-field">
                    <label for="security_question_1" class="fh-auth-label">Security question 1</label>
                    <select id="security_question_1" name="security_question_1" class="fh-auth-input" required>
                        <option value="">Choose a recovery question</option>
                        @foreach($securityQuestions as $key => $question)<option value="{{ $key }}" @selected(old('security_question_1') === $key)>{{ $question }}</option>@endforeach
                    </select>
                    @error('security_question_1')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                    <label for="security_answer_1" class="fh-auth-label" style="margin-top:.65rem">Your answer</label>
                    <input id="security_answer_1" type="text" name="security_answer_1" class="fh-auth-input" placeholder="Type your answer here" required maxlength="255" autocomplete="off">
                    @error('security_answer_1')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                <div class="fh-auth-field">
                    <label for="security_question_2" class="fh-auth-label">Security question 2</label>
                    <select id="security_question_2" name="security_question_2" class="fh-auth-input" required>
                        <option value="">Choose a different recovery question</option>
                        @foreach($securityQuestions as $key => $question)<option value="{{ $key }}" @selected(old('security_question_2') === $key)>{{ $question }}</option>@endforeach
                    </select>
                    @error('security_question_2')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                    <label for="security_answer_2" class="fh-auth-label" style="margin-top:.65rem">Your answer</label>
                    <input id="security_answer_2" type="text" name="security_answer_2" class="fh-auth-input" placeholder="Type your answer here" required maxlength="255" autocomplete="off">
                    @error('security_answer_2')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                <div class="fh-auth-field">
                    <label for="password" class="fh-auth-label">Password</label>
                    <div class="fh-auth-input-wrap">
                        <span class="fh-auth-input-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4h8Z"/></svg></span>
                        <input id="password" type="password" name="password" class="fh-auth-input fh-auth-input--has-trail" placeholder="At least 8 characters" required minlength="8" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" aria-describedby="password-strength password-error">
                        <button type="button" class="fh-auth-eye" data-auth-password-toggle="password" aria-label="Show password" aria-pressed="false">
                            <svg data-eye-show fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/></svg>
                            <svg data-eye-hide fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.9 5.2A10.6 10.6 0 0 1 12 5c4.5 0 8.3 2.9 9.5 7a10.6 10.6 0 0 1-3 4.4M6.2 6.2A10.7 10.7 0 0 0 2.5 12c1.3 4.1 5.1 7 9.5 7 1 0 2-.2 2.9-.5"/></svg>
                        </button>
                    </div>
                    <div class="fh-auth-strength" id="password-strength" data-strength="0" role="meter" aria-label="Password strength" aria-valuemin="0" aria-valuemax="4" aria-valuenow="0">
                        <div class="fh-auth-strength__track" aria-hidden="true"><span class="fh-auth-strength__segment"></span><span class="fh-auth-strength__segment"></span><span class="fh-auth-strength__segment"></span><span class="fh-auth-strength__segment"></span></div>
                        <span class="fh-auth-strength__label" id="password-strength-label">Enter a password</span>
                    </div>
                    @error('password')<p id="password-error" class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                <div class="fh-auth-field">
                    <label for="password_confirmation" class="fh-auth-label">Confirm password</label>
                    <div class="fh-auth-input-wrap">
                        <span class="fh-auth-input-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.5 11 14.5l4-5m5-1.5v4a8 8 0 0 1-16 0v-4a8 8 0 0 1 16 0Z"/></svg></span>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="fh-auth-input fh-auth-input--has-trail" placeholder="Re-enter your password" required minlength="8" autocomplete="new-password" aria-describedby="password-match">
                        <button type="button" class="fh-auth-eye" data-auth-password-toggle="password_confirmation" aria-label="Show confirmation password" aria-pressed="false">
                            <svg data-eye-show fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/></svg>
                            <svg data-eye-hide fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.9 5.2A10.6 10.6 0 0 1 12 5c4.5 0 8.3 2.9 9.5 7a10.6 10.6 0 0 1-3 4.4M6.2 6.2A10.7 10.7 0 0 0 2.5 12c1.3 4.1 5.1 7 9.5 7 1 0 2-.2 2.9-.5"/></svg>
                        </button>
                    </div>
                    <p class="fh-auth-match" id="password-match" aria-live="polite"></p>
                    @error('password_confirmation')<p class="fh-auth-error" role="alert">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="fh-auth-submit" id="fh-register-submit">
                    <span class="fh-auth-btn-text">Create account</span>
                    <span class="fh-auth-spinner" aria-hidden="true"></span>
                </button>
            </form>

            <p class="fh-auth-footer-links">Already registered? <a href="{{ route('login') }}">Login</a></p>
            <p class="fh-auth-legal">By creating an account, you agree to our <a href="{{ route('terms') }}">Terms</a> &amp; <a href="{{ route('privacy-policy') }}">Privacy Policy</a>.</p>
        </section>
    </main>

    <x-avatar-cropper />

    <script>
        (() => {
            document.querySelectorAll('[data-auth-password-toggle]').forEach((button) => {
                const input = document.getElementById(button.dataset.authPasswordToggle);
                const show = button.querySelector('[data-eye-show]');
                const hide = button.querySelector('[data-eye-hide]');
                button.addEventListener('click', () => {
                    const visible = input.type === 'password';
                    input.type = visible ? 'text' : 'password';
                    show.style.display = visible ? 'none' : '';
                    hide.style.display = visible ? '' : 'none';
                    button.setAttribute('aria-pressed', String(visible));
                    button.setAttribute('aria-label', `${visible ? 'Hide' : 'Show'} ${input.id === 'password' ? 'password' : 'confirmation password'}`);
                });
            });

            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');
            const meter = document.getElementById('password-strength');
            const meterLabel = document.getElementById('password-strength-label');
            const matchLabel = document.getElementById('password-match');
            const segments = [...meter.querySelectorAll('.fh-auth-strength__segment')];
            const updateStrength = () => {
                const value = password.value;
                let score = 0;
                if (value.length >= 8) {
                    score = 1;
                    if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
                    if (/\d/.test(value)) score++;
                    if (/[^A-Za-z0-9]/.test(value) || value.length >= 14) score++;
                }
                meter.dataset.strength = String(score);
                meter.setAttribute('aria-valuenow', String(score));
                meterLabel.textContent = value.length === 0 ? 'Enter a password' : ['Too short', 'Weak', 'Fair', 'Good', 'Strong'][score];
                segments.forEach((segment, index) => segment.classList.toggle('is-active', index < score));
                updateMatch();
            };
            const updateMatch = () => {
                matchLabel.classList.remove('is-match', 'is-mismatch');
                if (!confirmation.value) { matchLabel.textContent = ''; return; }
                const matches = password.value === confirmation.value;
                matchLabel.textContent = matches ? 'Passwords match' : 'Passwords do not match yet';
                matchLabel.classList.add(matches ? 'is-match' : 'is-mismatch');
            };
            password.addEventListener('input', updateStrength);
            confirmation.addEventListener('input', updateMatch);

            const avatarInput = document.getElementById('avatar');
            const avatarPreview = document.getElementById('fh-register-avatar-preview');
            const avatarError = document.getElementById('avatar-error');
            const defaultAvatar = @json(asset('images/fanhub-avatar.svg'));
            let avatarPreviewUrl = null;
            avatarInput.addEventListener('change', () => {
                const file = avatarInput.files?.[0];
                avatarError.textContent = '';
                avatarError.hidden = true;
                avatarInput.setAttribute('aria-invalid', 'false');
                if (avatarPreviewUrl) URL.revokeObjectURL(avatarPreviewUrl);
                avatarPreviewUrl = null;

                if (!file) {
                    avatarPreview.src = defaultAvatar;
                    return;
                }

                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                const error = !allowedTypes.includes(file.type)
                    ? 'Choose a JPG, JPEG, PNG, or WebP image.'
                    : file.size > 2 * 1024 * 1024
                        ? 'Choose an image smaller than 2 MB.'
                        : null;

                if (error) {
                    avatarInput.value = '';
                    avatarInput.setAttribute('aria-invalid', 'true');
                    avatarPreview.src = defaultAvatar;
                    avatarError.textContent = error;
                    avatarError.hidden = false;
                    return;
                }

                avatarPreviewUrl = URL.createObjectURL(file);
                avatarPreview.src = avatarPreviewUrl;
            });
            avatarPreview.addEventListener('error', () => { avatarPreview.src = defaultAvatar; });

            const form = document.getElementById('fh-register-form');
            const submit = document.getElementById('fh-register-submit');
            form.addEventListener('submit', () => {
                if (!form.checkValidity()) return;
                submit.classList.add('is-loading');
                submit.disabled = true;
                submit.setAttribute('aria-busy', 'true');
            });
        })();
    </script>
</body>
</html>
