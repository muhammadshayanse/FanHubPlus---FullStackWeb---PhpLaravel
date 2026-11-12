<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo-meta title="Verify your identity" robots="noindex, nofollow" />
    <script>
        (function () { try { var p=localStorage.getItem('fh-theme')||'system'; document.documentElement.setAttribute('data-theme',p==='system'?(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'):p); } catch (_) {} })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('auth.partials.styles')
    <style>
        body.fh-auth-body{align-items:flex-start;overflow-y:auto}
        .fh-recovery-page{position:relative;z-index:1;width:min(100% - 2rem,480px);margin:clamp(1.25rem,6vh,3rem) auto 2rem}
        .fh-recovery-logo{display:flex;justify-content:center;margin:0 auto 1rem}
        .fh-recovery-logo svg,.fh-recovery-logo img{display:block;width:148px;height:68px;object-fit:contain}
        .fh-recovery-card{border:1px solid rgba(255,255,255,.08);border-radius:1.25rem;background:var(--fh-card);padding:2rem;box-shadow:0 28px 70px rgba(0,0,0,.4)}
        .fh-recovery-card .fh-auth-subheading{line-height:1.6;margin-bottom:1.15rem}
        .fh-recovery-meta{display:flex;align-items:center;gap:.55rem;margin:0 0 1.4rem;padding:.65rem .8rem;border:1px solid rgba(167,139,250,.22);border-radius:.75rem;background:rgba(139,92,246,.08);color:#c4b5fd;font-size:.78rem}
        .fh-recovery-step{display:flex;align-items:center;gap:.65rem;margin-bottom:.7rem;color:#a78bfa;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        .fh-recovery-step::before{content:"";width:2rem;height:3px;border-radius:9px;background:linear-gradient(90deg,#8b5cf6,#ec4899)}
        .fh-recovery-question{margin-bottom:1.15rem}
        .fh-recovery-card .fh-auth-input{padding-left:.9rem}
        .fh-recovery-error{margin:.6rem 0 1rem;padding:.7rem .85rem;border:1px solid rgba(248,113,113,.25);border-radius:.7rem;background:rgba(239,68,68,.08);color:#fca5a5;font-size:.8rem}
        .fh-recovery-footer{margin-top:1.2rem;text-align:center}
        [data-theme="light"] .fh-recovery-card{border-color:#e2e8f0;box-shadow:0 24px 60px rgba(31,41,55,.13)}
        [data-theme="light"] .fh-recovery-meta{border-color:#ddd6fe;background:#f5f3ff;color:#5b21b6}
        [data-theme="light"] .fh-recovery-error{background:#fef2f2;color:#b91c1c}
        @media(max-width:520px){.fh-recovery-page{width:min(100% - 1rem,480px);margin:1rem auto 1.5rem}.fh-recovery-card{padding:1.4rem 1.15rem;border-radius:1rem}.fh-recovery-logo{margin-bottom:.6rem}}
    </style>
</head>
<body class="fh-auth-body">
    <div class="fh-auth-bg" aria-hidden="true"><div class="fh-auth-orb fh-auth-orb--1"></div><div class="fh-auth-orb fh-auth-orb--2"></div><div class="fh-auth-orb fh-auth-orb--3"></div></div>
    <a href="{{ route('login') }}" class="fh-auth-back" aria-label="Back to sign in" title="Back to sign in"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
    <main class="fh-recovery-page">
        <a href="{{ route('home') }}" class="fh-recovery-logo" aria-label="FanHub Plus home"><x-fh-logo-mark /></a>
        <section class="fh-recovery-card" aria-labelledby="recovery-heading">
            <p class="fh-recovery-step">Identity check · Step 1 of 2</p>
            <h1 class="fh-auth-heading" id="recovery-heading">Verify your identity</h1>
            <p class="fh-auth-subheading">Answer the two recovery questions saved on your account to continue with {{ $purpose === 'email' ? 'email recovery' : ($purpose === 'phone' ? 'mobile number recovery' : 'password recovery') }}.</p>
            <div class="fh-recovery-meta" aria-label="Account being verified"><span aria-hidden="true">◆</span><span>{{ $accountHint }}</span></div>

            @if($errors->has('answer_1') || $errors->has('answer_2'))
                <div class="fh-recovery-error" role="alert">{{ $errors->first('answer_1') ?: $errors->first('answer_2') }}</div>
            @endif

            <form method="POST" action="{{ route('password.security.verify') }}">
                @csrf
                @foreach($questions as $index => $question)
                    <div class="fh-recovery-question">
                        <label for="answer_{{ $index + 1 }}" class="fh-auth-label">{{ $question['label'] }}</label>
                        <input id="answer_{{ $index + 1 }}" name="answer_{{ $index + 1 }}" type="text" required maxlength="255" autocomplete="off" class="fh-auth-input" @if($index === 0) autofocus @endif>
                    </div>
                @endforeach
                <button type="submit" class="fh-auth-submit"><span class="fh-auth-btn-text">Verify answers</span></button>
            </form>
            <p class="fh-recovery-footer"><a href="{{ route('login') }}" class="fh-auth-forgot">Back to sign in</a></p>
            <p class="mt-3 text-center text-xs text-gray-500">For your security, this recovery session expires in 10 minutes.</p>
        </section>
    </main>
</body>
</html>
