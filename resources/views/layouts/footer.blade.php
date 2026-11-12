<style>
    .fh-premium-footer{position:relative;isolation:isolate;overflow:hidden;margin-top:3rem;border-top:1px solid rgba(167,139,250,.24);background:radial-gradient(ellipse at 12% 0%,rgba(124,58,237,.18),transparent 42%),radial-gradient(ellipse at 88% 100%,rgba(219,39,119,.08),transparent 38%),linear-gradient(180deg,#0b0a13,#0e0d18);color:#9ca3af;font-family:"DM Sans",ui-sans-serif,system-ui,sans-serif}
    .fh-premium-footer,.fh-premium-footer *{font-family:"DM Sans",ui-sans-serif,system-ui,sans-serif!important}
    .fh-premium-footer::before{content:"";position:absolute;z-index:-1;inset:0 0 auto;height:1px;background:linear-gradient(90deg,transparent,rgba(139,92,246,.8),rgba(236,72,153,.65),transparent)}
    .fh-premium-footer__inner{max-width:1320px;margin:auto;padding:3.25rem 1.5rem 1.25rem}
    .fh-footer-search{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:.8rem 1.5rem;margin:0 0 2.5rem;padding:1.25rem 1.4rem;border:1px solid rgba(167,139,250,.2);border-radius:1rem;background:linear-gradient(115deg,rgba(139,92,246,.12),rgba(255,255,255,.025) 60%)}
    .fh-footer-search__intro{min-width:0}.fh-footer-search__intro strong{display:block;color:#f9fafb;font-size:1.12rem;font-weight:650;letter-spacing:.01em}.fh-footer-search__intro span{display:block;margin-top:.3rem;color:#9ca3af;font-size:.84rem;line-height:1.6}
    .fh-footer-search__controls{display:grid;grid-template-columns:minmax(0,1fr) 6.25rem;width:min(100%,34rem);min-width:min(34rem,100%);height:46px;overflow:hidden;border:1px solid rgba(167,139,250,.34);border-radius:.75rem;background:#090a12;transition:border-color .2s,box-shadow .2s}
    .fh-footer-search__controls:focus-within{border-color:rgba(167,139,250,.8);box-shadow:0 0 0 3px rgba(139,92,246,.14)}
    .fh-footer-search__controls input{box-sizing:border-box;display:block;width:100%;min-width:0;height:100%;margin:0;padding:0 .9rem;border:0!important;border-radius:0;background:transparent!important;box-shadow:none!important;outline:0!important;color:#f9fafb;-webkit-text-fill-color:#f9fafb;font:inherit;font-size:.9rem;letter-spacing:.005em;appearance:none}
    .fh-footer-search__controls input:focus,.fh-footer-search__controls input:focus-visible{border:0!important;background:transparent!important;box-shadow:none!important;outline:0!important}
    .fh-footer-search__controls input::placeholder{color:#aaa6bb;opacity:1;-webkit-text-fill-color:#aaa6bb}
    .fh-footer-search__controls button{box-sizing:border-box;display:flex;width:calc(100% - .5rem);min-width:0;align-items:center;justify-content:center;gap:.35rem;margin:.25rem;padding:0 .4rem;border:0;border-radius:.55rem;background:linear-gradient(135deg,#7c3aed,#a855f7);color:white;font:inherit;font-size:.82rem;font-weight:600;letter-spacing:.01em;white-space:nowrap;cursor:pointer;transition:filter .2s,transform .2s}.fh-footer-search__controls button:hover{filter:brightness(1.12)}.fh-footer-search__controls button:active{transform:scale(.97)}.fh-footer-search__controls button svg{width:16px;height:16px;flex:0 0 16px}
    .fh-footer-search__controls button:focus-visible,.fh-footer-search__suggestions button:focus-visible{outline:2px solid #c4b5fd;outline-offset:2px}
    .fh-footer-search__suggestions{display:flex;grid-column:1/-1;flex-wrap:wrap;align-items:center;gap:.45rem;color:#858294;font-size:.73rem}
    .fh-footer-search__suggestions button{min-height:2.25rem;padding:.35rem .7rem;border:1px solid rgba(167,139,250,.2);border-radius:999px;background:rgba(139,92,246,.07);color:#c4b5fd;font:inherit;cursor:pointer;transition:background .18s,border-color .18s,color .18s}.fh-footer-search__suggestions button:hover{border-color:rgba(167,139,250,.55);background:rgba(139,92,246,.2);color:#fff}
    .fh-premium-footer__grid{display:grid;grid-template-columns:1.5fr repeat(3,minmax(0,1fr));gap:2.5rem}
    .fh-premium-footer__brand{display:inline-flex;align-items:center;color:#fff;text-decoration:none}
    .fh-premium-footer__logo{display:block;width:220px;height:90px;object-fit:contain}
    .fh-premium-footer__brand-column{scroll-margin-top:84px}
    .fh-premium-footer__description{max-width:290px;margin:.7rem 0 1rem;color:#9ca3af;font-size:.9rem;line-height:1.75}
    .fh-premium-footer__title{margin:0 0 1rem;color:#f3f4f6;font-family:"Outfit","DM Sans",sans-serif!important;font-size:.9rem;font-weight:700;letter-spacing:.025em;text-transform:none}
    .fh-premium-footer__list{list-style:none;margin:0;padding:0}
    .fh-premium-footer__list li+li{margin-top:.65rem}
    .fh-premium-footer__list a{display:inline-flex;color:#b4b5c3;text-decoration:none;font-size:.9rem;font-weight:500;letter-spacing:.005em;transition:color .2s,transform .2s}
    .fh-premium-footer__list a:hover{color:#d8b4fe;transform:translateX(3px)}
    .fh-premium-footer a:focus-visible{outline:2px solid #c084fc;outline-offset:4px;border-radius:3px}
    .fh-premium-footer__social{display:flex;gap:.55rem;margin-top:1.15rem}
    .fh-premium-footer__social a{display:grid;width:36px;height:36px;place-items:center;border:1px solid rgba(255,255,255,.1);border-radius:11px;background:rgba(255,255,255,.035);color:#a78bfa;transition:transform .2s,border-color .2s,background .2s,color .2s}
    .fh-premium-footer__social a[aria-label^="GitHub"]{order:1}
    .fh-premium-footer__social a[aria-label^="LinkedIn"]{order:2}
    .fh-premium-footer__social a[aria-label^="WhatsApp"]{order:3}
    .fh-premium-footer__social a[aria-label^="Facebook"]{order:4}
    .fh-premium-footer__social a[aria-label^="Instagram"]{order:5}
    .fh-premium-footer__social a:hover{transform:translateY(-2px);border-color:rgba(167,139,250,.55);background:rgba(139,92,246,.16);color:#fff}
    .fh-premium-footer__social svg{width:17px;height:17px;fill:currentColor}
    .fh-premium-footer__bottom{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.65rem 1.5rem;margin-top:2.2rem;padding-top:1.15rem;border-top:1px solid rgba(255,255,255,.08);font-size:.76rem;color:#777487}
    .fh-premium-footer__creator{display:grid;gap:.2rem;text-align:right}
    .fh-premium-footer__creator a{color:inherit;text-decoration:none;transition:color .2s}
    .fh-premium-footer__creator a:hover{color:#c4b5fd}
    .fh-premium-footer__legal{display:flex;flex-wrap:wrap;gap:.75rem 1rem}
    .fh-premium-footer__legal a{color:inherit;text-decoration:none;transition:color .2s}
    .fh-premium-footer__legal a:hover{color:#c4b5fd}
    [data-theme="light"] .fh-premium-footer{background:radial-gradient(ellipse at 12% 0%,rgba(124,58,237,.1),transparent 42%),linear-gradient(180deg,#f2f0f8,#e8e7f1);border-color:rgba(139,92,246,.24)}
    [data-theme="light"] .fh-premium-footer__brand,[data-theme="light"] .fh-premium-footer__title{color:#171521}
    [data-theme="light"] .fh-premium-footer__description,[data-theme="light"] .fh-premium-footer__bottom{color:#374151}
    [data-theme="light"] .fh-premium-footer__list a{color:#1f2937;font-weight:500}
    [data-theme="light"] .fh-premium-footer__list a:hover{color:#5b21b6}
    [data-theme="light"] .fh-premium-footer__social a{border-color:rgba(0,0,0,.1);background:rgba(0,0,0,.035);color:#6d42bd}
    [data-theme="light"] .fh-footer-search{border-color:#ddd6fe;background:linear-gradient(115deg,#f5f3ff,#fff);box-shadow:0 12px 30px rgba(31,41,55,.06)}
    [data-theme="light"] .fh-footer-search__intro strong{color:#171521}
    [data-theme="light"] .fh-footer-search__intro span{color:#475569}
    [data-theme="light"] .fh-footer-search__controls{border-color:#cbd5e1;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.04)}
    [data-theme="light"] .fh-footer-search__controls:focus-within{border-color:#8b5cf6;box-shadow:0 0 0 3px rgba(139,92,246,.14)}
    [data-theme="light"] .fh-footer-search__controls input{color:#171521;-webkit-text-fill-color:#171521}
    [data-theme="light"] .fh-footer-search__controls input:focus,[data-theme="light"] .fh-footer-search__controls input:focus-visible{border:0!important;background:transparent!important;box-shadow:none!important;outline:0!important}
    [data-theme="light"] .fh-footer-search__controls input::placeholder{color:#64748b;opacity:1;-webkit-text-fill-color:#64748b}
    [data-theme="light"] .fh-footer-search__suggestions{color:#475569}
    [data-theme="light"] .fh-footer-search__suggestions button{border-color:#c4b5fd;background:#fff;color:#5b21b6;font-weight:650}
    [data-theme="light"] .fh-footer-search__suggestions button:hover{border-color:#7c3aed;background:#f3e8ff;color:#4c1d95}
    @media(max-width:900px){.fh-footer-search{grid-template-columns:minmax(0,1fr);gap:.8rem}.fh-footer-search__controls{width:100%;min-width:0}.fh-footer-search__suggestions{grid-column:auto}}
    @media(max-width:767px){.fh-premium-footer__grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:1.75rem 1.25rem}.fh-premium-footer__brand-column{grid-column:1/-1}.fh-premium-footer__inner{padding:2rem 1.25rem 1rem}}
    @media(max-width:420px){.fh-premium-footer__list a{font-size:.8rem}}
    @media(max-width:767px){
        .fh-footer-search{grid-template-columns:minmax(0,1fr);gap:.8rem;margin-bottom:2rem;padding:1rem}
        .fh-footer-search__controls{width:100%;min-width:0}
        .fh-footer-search__suggestions{grid-column:auto}
        .fh-premium-footer{overflow-wrap:anywhere}
        .fh-premium-footer__inner{padding-left:max(1rem,env(safe-area-inset-left));padding-right:max(1rem,env(safe-area-inset-right))}
        .fh-premium-footer__logo{width:min(220px,75vw);height:auto;max-height:82px}
        .fh-premium-footer__grid>nav{min-width:0}
        .fh-premium-footer__list a{display:inline;line-height:1.55}
        .fh-premium-footer__bottom{align-items:flex-start;flex-direction:column;gap:.65rem}
        .fh-premium-footer__creator{text-align:left}
        .fh-premium-footer__legal{gap:.6rem 1rem}
        .fh-premium-footer__social a{width:40px;height:40px}
    }
    @media(max-width:360px){.fh-premium-footer__grid{column-gap:.85rem}.fh-premium-footer__title{font-size:.82rem}.fh-premium-footer__list a{font-size:.76rem}}
</style>
<footer class="fh-premium-footer" aria-label="Site footer">
    <div class="fh-premium-footer__inner">
        <form class="fh-footer-search" data-fh-search-form role="search" aria-label="Search FanHub Plus">
            <div class="fh-footer-search__intro"><strong>Find your next favorite</strong><span>Search anime, movies, stories, events and merch.</span></div>
            <div class="fh-footer-search__controls">
                <input type="search" data-fh-search-query name="q" autocomplete="off" placeholder="Search FanHub+" aria-label="Search all FanHub Plus">
                <button type="submit"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="m20 20-4-4" stroke-width="2" stroke-linecap="round"/></svg><span>Search</span></button>
            </div>
            <div class="fh-footer-search__suggestions" aria-label="Popular searches"><span>Popular:</span>
                @foreach (['Anime', 'Movies', 'Events', 'Merch'] as $searchSuggestion)
                    <button type="button" data-fh-search-suggestion="{{ $searchSuggestion }}">{{ $searchSuggestion }}</button>
                @endforeach
            </div>
        </form>
        <div class="fh-premium-footer__grid">
            <div class="fh-premium-footer__brand-column">
                <a class="fh-premium-footer__brand" href="{{ route('home') }}" aria-label="FanHub Plus home">
                    <img src="{{ asset('images/fanhub-plus-logo.png') }}" alt="FanHub+" class="fh-premium-footer__logo">
                </a>
                <p class="fh-premium-footer__description">Your home for fandom. Discover stories, meet your community, and celebrate what you love.</p>
                <div class="fh-premium-footer__social" aria-label="Share FanHub Plus">
                    <a href="https://wa.me/923352697296" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Muhammad Shayan"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 3.5A11.8 11.8 0 0 0 2 17.7L.5 23.5l6-1.6A11.8 11.8 0 1 0 20.5 3.5ZM12 21a9.1 9.1 0 0 1-4.6-1.2l-.3-.2-3.5.9.9-3.4-.2-.4A9.1 9.1 0 1 1 12 21Zm5-6.8c-.3-.2-1.7-.9-2-.9s-.5-.2-.7.2-.8.9-1 1.1-.4.2-.7.1a7.5 7.5 0 0 1-2.2-1.4 8.2 8.2 0 0 1-1.5-1.9c-.2-.3 0-.5.1-.6l.5-.6.2-.5c.1-.2 0-.4 0-.6l-.9-2.1c-.2-.5-.5-.4-.7-.4h-.6a1.2 1.2 0 0 0-.8.4 3.3 3.3 0 0 0-1 2.4 5.7 5.7 0 0 0 1.2 3c.2.3 1.8 2.8 4.4 3.9 2.2 1 3.1 1 4.2.8.7-.1 1.7-.7 1.9-1.4.3-.7.3-1.3.2-1.4s-.3-.2-.6-.4Z"/></svg></a>
                    <a href="https://www.linkedin.com/in/shayandeveloper01" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn shayandeveloper01"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 2H3.55A1.55 1.55 0 0 0 2 3.55v16.9A1.55 1.55 0 0 0 3.55 22h16.9A1.55 1.55 0 0 0 22 20.45V3.55A1.55 1.55 0 0 0 20.45 2ZM8 19H4.9V9H8v10ZM6.45 7.63a1.8 1.8 0 1 1 0-3.6 1.8 1.8 0 0 1 0 3.6ZM19.1 19H16v-4.86c0-1.16-.02-2.65-1.62-2.65-1.62 0-1.87 1.27-1.87 2.57V19H9.4V9h2.98v1.37h.04a3.27 3.27 0 0 1 2.95-1.62c3.15 0 3.73 2.07 3.73 4.76V19Z"/></svg></a>
                    <a href="https://github.com/shayandeveloper01-afk" target="_blank" rel="noopener noreferrer" aria-label="GitHub shayandeveloper01-afk"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .8a11.2 11.2 0 0 0-3.54 21.83c.56.1.76-.24.76-.54v-2.1c-3.1.67-3.76-1.32-3.76-1.32-.51-1.3-1.25-1.65-1.25-1.65-1.02-.7.08-.69.08-.69 1.13.08 1.72 1.16 1.72 1.16 1 .1.73 2.23 3.26 1.58.1-.73.4-1.23.7-1.51-2.48-.28-5.09-1.25-5.09-5.54 0-1.22.44-2.22 1.16-3-.12-.28-.5-1.43.11-2.97 0 0 .95-.3 3.08 1.15a10.7 10.7 0 0 1 5.6 0c2.13-1.45 3.07-1.15 3.07-1.15.62 1.54.23 2.69.12 2.97.72.78 1.15 1.78 1.15 3 0 4.3-2.61 5.25-5.1 5.53.4.35.75 1.03.75 2.08v3.08c0 .3.2.65.76.54A11.2 11.2 0 0 0 12 .8Z"/></svg></a>
                </div>
            </div>
            <nav aria-label="Explore links"><h2 class="fh-premium-footer__title">Explore</h2><ul class="fh-premium-footer__list">
                <li><a href="{{ route('home') }}">Home</a></li><li><a href="{{ route('explore') }}">Explore</a></li><li><a href="{{ route('events.index') }}">Events</a></li><li><a href="{{ route('merchandise.index') }}">Shop</a></li>
            </ul></nav>
            <nav aria-label="Category links"><h2 class="fh-premium-footer__title">Categories</h2><ul class="fh-premium-footer__list">
                @foreach (['Anime', 'Comics', 'Cosplay', 'Gaming', 'Manga', 'Movies', 'TV Series'] as $categoryName)
                    <li><a href="{{ route('categories.show', \Illuminate\Support\Str::slug($categoryName)) }}">{{ $categoryName }}</a></li>
                @endforeach
            </ul></nav>
            <nav aria-label="Quick links"><h2 class="fh-premium-footer__title">Quick Links</h2><ul class="fh-premium-footer__list">
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact.create') }}">Contact</a></li>
                <li><a href="{{ route('faqs.index') }}">FAQ</a></li>
                <li><a href="{{ route('feedback.mine') }}">My support requests</a></li>
                <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('terms') }}">Terms</a></li>
            </ul></nav>
        </div>
        <div class="fh-premium-footer__bottom">
            <span>&copy; {{ date('Y') }} FanHub Plus. All rights reserved.</span>
            <div class="fh-premium-footer__legal" aria-label="Legal links">
                <a href="{{ route('privacy-policy') }}">Privacy</a>
                <a href="{{ route('terms') }}">Terms</a>
            </div>
            <div class="fh-premium-footer__creator">
                <span>Created by Shayan Developer</span>
                <a href="mailto:shayandeveloper01@gmail.com">shayandeveloper01@gmail.com</a>
            </div>
        </div>
    </div>
</footer>
{{-- Retired footer markup. The shared premium footer is rendered above.
    <div class="fh-site-footer__inner">
        <div class="fh-site-footer__grid">
            <div>
                <a class="fh-site-footer__brand" href="{{ route('home') }}">FanHub+</a>
                <p>Discover, watch, and share fan-made content.</p>
            </div>
            <div>
                <h2>Explore</h2>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('explore') }}">Explore</a>
                <a href="{{ route('events.index') }}">Cosplay Events</a>
                <a href="{{ route('merchandise.index') }}">Shop</a>
            </div>
            <div>
                <h3>Categories</h3>
                @foreach (['Anime', 'Comics', 'Cosplay', 'Gaming', 'Manga', 'Movies', 'TV Series'] as $categoryName)
                    <a href="{{ route('categories.show', \Illuminate\Support\Str::slug($categoryName)) }}">{{ $categoryName }}</a>
                @endforeach
            </div>
        </div>
        <div class="fh-site-footer__bottom">© {{ date('Y') }} FanHub Plus · Built with Laravel</div>
    </div>
</footer>
--}}
