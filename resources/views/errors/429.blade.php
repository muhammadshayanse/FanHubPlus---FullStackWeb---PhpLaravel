<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080a14">
    <title>Slow down a moment | FanHub+</title>
    <style>
        :root { color-scheme: dark; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; color: #f5f3ff; background: radial-gradient(ellipse at 50% 0%, #24143c 0, #0d1020 42%, #070912 78%); }
        main { width: min(100%, 520px); padding: 40px; text-align: center; border: 1px solid #34314e; border-radius: 24px; background: rgba(17, 19, 33, .94); box-shadow: 0 24px 80px rgba(0, 0, 0, .38); }
        .icon { width: 64px; height: 64px; margin: 0 auto 22px; display: grid; place-items: center; border: 1px solid #594194; border-radius: 20px; color: #c5a5ff; background: #211835; }
        .code { margin: 0 0 8px; color: #b99aff; font-size: .78rem; font-weight: 750; letter-spacing: .14em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(1.55rem, 5vw, 2rem); letter-spacing: -.035em; }
        p { margin: 14px 0 26px; color: #a5a8b8; line-height: 1.65; }
        .actions { display: flex; justify-content: center; flex-wrap: wrap; gap: 12px; }
        a, button { min-height: 44px; display: inline-flex; align-items: center; justify-content: center; padding: 0 18px; border: 1px solid #45415e; border-radius: 12px; color: #e8e2f8; background: #171827; font: inherit; font-weight: 650; text-decoration: none; cursor: pointer; }
        a.primary { border-color: transparent; color: #fff; background: linear-gradient(110deg, #7839ec, #a52ccc); }
        a:hover, button:hover { filter: brightness(1.12); }
        :focus-visible { outline: 3px solid #c5a5ff; outline-offset: 3px; }
        @media (max-width: 480px) { main { padding: 30px 22px; } .actions { flex-direction: column; } .actions > * { width: 100%; } }
    </style>
</head>
<body>
    <main>
        <div class="icon" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>
            </svg>
        </div>
        <p class="code">Error 429 · Too many requests</p>
        <h1>Please wait a moment</h1>
        <p>We received several requests in a short time. Give it a little while, then try again.</p>
        <div class="actions">
            <a href="{{ url()->previous(route('home', absolute: false)) }}">Go back</a>
            <a class="primary" href="{{ route('home', absolute: false) }}">Back to FanHub+</a>
        </div>
    </main>
</body>
</html>
