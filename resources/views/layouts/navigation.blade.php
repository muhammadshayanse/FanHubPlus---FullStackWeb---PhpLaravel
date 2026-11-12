<style>
.fh-nav{position:fixed;top:0;left:0;right:0;z-index:1000;font-family:ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
    background:rgba(10,10,18,.82);backdrop-filter:blur(20px) saturate(180%);
    -webkit-backdrop-filter:blur(20px) saturate(180%);
    transition:background .3s,box-shadow .3s}
.fh-nav::after{content:'';position:absolute;left:0;right:0;bottom:0;height:1px;
    background:linear-gradient(90deg,transparent,rgba(139,92,246,.5) 25%,rgba(236,72,153,.7) 50%,rgba(139,92,246,.5) 75%,transparent);opacity:.6}
.fh-nav.scrolled{background:rgba(10,10,18,.97);box-shadow:0 12px 40px -22px rgba(139,92,246,.6)}
.fh-nav__inner{max-width:1320px;margin:0 auto;padding:0 1.5rem;height:68px;
    display:flex;align-items:center;justify-content:space-between;gap:1rem}
.fh-brand{display:inline-flex;align-items:center;gap:.6rem;
    font-weight:700;letter-spacing:-.01em;color:#fff;text-decoration:none;transition:transform .3s}
.fh-brand:hover{transform:translateY(-1px)}
.fh-brand__logo{display:block;width:158px;height:62px;object-fit:contain;flex-shrink:0}
.fh-nav__links{display:none;align-items:center;gap:.1rem;margin-left:.55rem}
.fh-nav__link{position:relative;padding:.5rem .68rem;font-size:15px;font-weight:600;letter-spacing:.01em;
    color:#e2e8f0;border-radius:8px;transition:color .2s;text-decoration:none}
button.fh-nav__link{display:inline-flex;align-items:center;gap:.25rem;border:0;
    background:transparent;font:inherit;font-size:15px;font-weight:600;cursor:pointer}
button.fh-nav__link>svg{color:#cbd5e1;stroke-width:2.25}
.fh-nav__link:hover{color:#fff}
.fh-nav__link::after{content:'';position:absolute;left:1rem;right:1rem;bottom:.15rem;
    height:2px;border-radius:2px;background:#fff;transform:scaleX(0);transform-origin:left;
    transition:transform .3s cubic-bezier(.22,.68,0,1.01)}
.fh-nav__link:hover::after,.fh-nav__link.is-active::after{transform:scaleX(1)}
.fh-nav__link.is-active{color:#fff;font-weight:600}
[data-theme="light"] .fh-nav__link{color:#111827!important}
[data-theme="light"] .fh-nav__link:hover{color:#6b7280!important}
[data-theme="light"] .fh-nav__link.is-active{color:#111827!important}
[data-theme="light"] button.fh-nav__link>svg{color:#64748b}
[data-theme="light"] button.fh-nav__link:hover>svg,[data-theme="light"] button.fh-nav__link:focus-visible>svg{color:#4c1d95}
.fh-nav__actions{display:flex;align-items:center;gap:.5rem}
.fh-nav__guest-actions{display:flex;align-items:center;gap:.35rem;flex:0 0 auto}
.fh-nav__search{position:relative;display:flex;align-items:center;gap:.45rem;width:clamp(138px,15vw,218px);min-width:0;flex:0 0 clamp(138px,15vw,218px);height:38px;padding:0 .65rem;border:1px solid rgba(167,139,250,.28);border-radius:999px;background:rgba(255,255,255,.055);color:#a78bfa;transition:border-color .2s,background .2s,box-shadow .2s}
.fh-nav__search:focus-within{border-color:rgba(167,139,250,.75);background:rgba(139,92,246,.1);box-shadow:0 0 0 3px rgba(139,92,246,.12)}
.fh-nav__search svg{width:16px;height:16px;flex:none}
.fh-nav__search input{width:100%;min-width:0;padding:0;border:0;outline:0;background:transparent;color:#f9fafb;font:inherit;font-size:.78rem}
.fh-nav__search input:focus,.fh-nav__search input:focus-visible{outline:none!important;border:0!important;box-shadow:none!important}
.fh-nav__search input::placeholder{color:#a1a1aa}
.fh-nav__search button{display:grid;width:26px;height:26px;flex:none;place-items:center;border:0;border-radius:50%;background:transparent;color:#c4b5fd;cursor:pointer}
.fh-nav__search button:hover{background:rgba(167,139,250,.18);color:#fff}
.fh-nav__search button svg{width:15px;height:15px}
.fh-nav__btn{display:inline-flex;align-items:center;gap:.4rem;font-size:.84rem;
    font-weight:600;padding:.55rem 1.1rem;border-radius:999px;transition:all .25s;
    text-decoration:none;border:none;cursor:pointer;font-family:inherit}
.fh-nav__btn--ghost{color:#d1d5db;background:transparent}
.fh-nav__btn--ghost:hover{color:#fff;background:rgba(255,255,255,.06)}
.fh-nav__btn--primary{color:#fff;background:linear-gradient(135deg,#8b5cf6,#a855f7);
    box-shadow:0 10px 24px -10px rgba(139,92,246,.9)}
.fh-nav__btn--primary:hover{transform:translateY(-1px);box-shadow:0 14px 30px -10px rgba(139,92,246,1)}
.fh-nav__icon-btn{position:relative;width:38px;height:38px;display:inline-flex;
    align-items:center;justify-content:center;border-radius:999px;color:#9ca3af;
    background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
    transition:all .25s;text-decoration:none;flex-shrink:0}
.fh-nav__icon-btn:hover{color:#fff;background:rgba(139,92,246,.15);border-color:rgba(139,92,246,.4)}
.fh-nav__icon-btn svg{width:17px;height:17px}
.fh-nav__profile-control{position:relative;display:flex;align-items:center;gap:.25rem;flex:0 0 auto}
.fh-nav__profile-control::after{content:"";position:absolute;top:100%;right:0;left:0;height:.55rem}
.fh-nav__profile-preview{position:relative;display:grid;width:40px;height:40px;flex:0 0 40px;place-items:center;padding:2px;border:1px solid rgba(167,139,250,.5);border-radius:50%;background:transparent;color:inherit;cursor:pointer;transition:border-color .2s,background .2s,box-shadow .2s}
.fh-nav__profile-preview:hover,.fh-nav__profile-preview:focus-visible{border-color:rgba(196,181,253,.9);background:rgba(139,92,246,.08);box-shadow:0 0 0 2px rgba(139,92,246,.12);outline:none}
.fh-nav__profile-preview img{display:block;width:34px;height:34px;border:0;border-radius:50%;object-fit:cover;flex-shrink:0}
.fh-nav__profile-preview .fh-nav__avatar-preview-overlay{position:absolute;inset:.3rem;display:grid;place-items:center;border-radius:50%;background:rgba(12,10,20,.58);color:#fff;opacity:0;transition:opacity .18s;pointer-events:none}
.fh-nav__profile-preview:hover .fh-nav__avatar-preview-overlay,.fh-nav__profile-preview:focus-visible .fh-nav__avatar-preview-overlay{opacity:1}
.fh-nav__profile-preview .fh-nav__avatar-preview-overlay svg{width:1.05rem;height:1.05rem}
.fh-nav__profile-preview--empty{cursor:default;border-color:rgba(167,139,250,.32);background:rgba(139,92,246,.08)}
.fh-nav__profile-preview--empty .fh-nav__avatar-preview-overlay{display:none}
.fh-nav__profile-placeholder,.fh-nav__mobile-avatar-placeholder{display:grid;place-items:center;border-radius:50%;background:linear-gradient(145deg,rgba(139,92,246,.3),rgba(20,16,35,.96));color:#d8c8ff}
.fh-nav__profile-placeholder{width:34px;height:34px}
.fh-nav__profile-placeholder svg{width:20px;height:20px}
.fh-nav__mobile-avatar-placeholder{width:36px;height:36px;flex:0 0 36px;border:1px solid rgba(196,181,253,.3)}
.fh-nav__mobile-avatar-placeholder svg{width:21px;height:21px}
.fh-nav__dropdown--profile{box-sizing:border-box;width:min(320px,calc(100vw - 24px));min-width:min(280px,calc(100vw - 24px));max-height:min(78vh,36rem);max-height:min(78dvh,36rem);overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:rgba(167,139,250,.35) transparent;padding:.55rem}
.fh-nav__dropdown--profile{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif}
.fh-nav__dropdown--profile .fh-nav__dd-item{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;font-size:.94rem;font-weight:500;letter-spacing:.015em}
.fh-nav__dropdown--profile .fh-nav__dd-user-name{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;font-size:1rem;font-weight:650;letter-spacing:.01em}
.fh-nav__dropdown--profile .fh-nav__dd-user-email{font-family:'DM Sans',ui-sans-serif,system-ui,sans-serif;letter-spacing:.01em}
.fh-nav__dropdown--profile::before{content:"";position:absolute;right:0;bottom:100%;left:0;height:.55rem}
.fh-nav__dd-profile-head{display:flex;align-items:center;gap:.75rem;padding:.75rem .7rem .9rem;border-bottom:1px solid rgba(255,255,255,.08);margin-bottom:.4rem}
.fh-nav__dd-photo{position:relative;display:grid;width:50px;height:50px;flex:0 0 50px;place-items:center;padding:2px;border:1px solid rgba(167,139,250,.5);border-radius:50%;background:#171322;cursor:zoom-in;transition:transform .18s ease,border-color .18s,box-shadow .18s}
.fh-nav__dd-photo:hover,.fh-nav__dd-photo:focus-visible{transform:scale(1.04);border-color:#c4b5fd;box-shadow:0 0 0 3px rgba(139,92,246,.16);outline:none}
.fh-nav__dd-photo img{width:44px;height:44px;border-radius:50%;object-fit:cover}
.fh-nav__dd-photo > .fh-avatar-hover-indicator{position:absolute!important;inset:auto!important;right:-2px!important;bottom:-2px!important;display:grid!important;width:20px!important;height:20px!important;place-items:center!important;border:2px solid #171322!important;border-radius:50%!important;background:linear-gradient(145deg,#8b5cf6,#6d28d9)!important;color:#fff!important;opacity:0!important;pointer-events:none!important;transition:opacity .16s ease!important;z-index:2}
.fh-nav__dd-photo:hover > .fh-avatar-hover-indicator,.fh-nav__dd-photo:focus-visible > .fh-avatar-hover-indicator{opacity:1!important}
.fh-nav__dd-photo > .fh-avatar-hover-indicator svg{position:static!important;display:block!important;width:11px!important;height:11px!important;padding:0!important;border:0!important;border-radius:0!important;background:transparent!important;filter:none!important;transform:none!important}
.fh-nav__dd-identity{min-width:0}
.fh-nav__dd-identity{flex:1 1 auto}
.fh-nav__dd-identity .fh-nav__dd-user-name,.fh-nav__dd-identity .fh-nav__dd-user-email{max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.fh-nav__dd-user-name.fh-nav__dd-user-name--owner{font-family:'Outfit','Trebuchet MS',ui-sans-serif,sans-serif;font-size:1.12rem;font-weight:700;line-height:1.2;letter-spacing:.015em;color:#f4d58a;text-shadow:0 0 16px rgba(234,179,8,.16);font-feature-settings:'kern' 1}
.fh-nav__mobile-user img.fh-nav__owner-logo{padding:3px;object-fit:contain;background:linear-gradient(145deg,rgba(139,92,246,.2),rgba(20,16,35,.96));border:1px solid rgba(196,161,255,.72);box-shadow:0 0 12px rgba(139,92,246,.35)}
.fh-nav__mobile-user-name.fh-nav__mobile-user-name--owner{font-family:Georgia,'Times New Roman',serif;font-weight:700;letter-spacing:.045em;color:#f4d58a}
.fh-nav__avatar-btn>span,.fh-nav__avatar-btn>svg{display:none!important}
.fh-nav__avatar-btn svg{width:14px;height:14px;color:#9ca3af}
.fh-nav__dropdown{position:absolute;top:calc(100% + .5rem);right:0;min-width:200px;
    background:#1a1d2e;border:1px solid rgba(255,255,255,.08);border-radius:.85rem;
    box-shadow:0 20px 40px -10px rgba(0,0,0,.6);padding:.4rem;z-index:100;
    animation:fh-nav-dd-in .18s cubic-bezier(.22,.68,0,1.01) both}
.fh-nav__dropdown--owner{width:260px;min-width:260px;padding:.5rem;border-color:rgba(251,191,36,.24);background:linear-gradient(145deg,rgba(28,25,35,.98),rgba(18,17,27,.99));box-shadow:0 20px 44px -12px rgba(0,0,0,.68),0 0 24px -15px rgba(251,191,36,.36)}
.fh-nav__dropdown--owner .fh-nav__dd-item{font-family:'Outfit','DM Sans',ui-sans-serif,system-ui,sans-serif;font-size:.94rem;font-weight:500;letter-spacing:.015em}
.fh-nav__dropdown--owner .fh-nav__dd-user-email{font-family:'DM Sans','Segoe UI',ui-sans-serif,system-ui,sans-serif;letter-spacing:.015em}
.fh-nav__dropdown--owner .fh-role-badge--owner{font-family:'DM Sans','Segoe UI',ui-sans-serif,system-ui,sans-serif;font-size:.7rem;font-weight:700;letter-spacing:.015em}
.fh-nav__dropdown--profile.fh-nav__dropdown--owner{box-sizing:border-box;width:min(320px,calc(100vw - 24px));min-width:min(280px,calc(100vw - 24px));max-height:min(78vh,36rem);max-height:min(78dvh,36rem);overflow-y:auto;overscroll-behavior:contain}
.fh-nav__dropdown--more{top:100%;right:0;left:auto;width:236px;padding:.5rem;border-color:rgba(167,139,250,.2);background:linear-gradient(145deg,rgba(31,25,49,.97),rgba(14,13,24,.98));backdrop-filter:blur(20px);box-shadow:0 20px 48px -20px rgba(0,0,0,.85),0 0 24px -14px rgba(139,92,246,.5)}
.fh-nav__dropdown--more .fh-nav__category-item{min-height:42px;gap:.7rem;padding:.4rem .5rem;border:1px solid transparent;border-radius:.72rem;color:#d1d5db;font-size:.84rem;font-weight:550;transition:color .18s,background .18s,border-color .18s,transform .18s}
.fh-nav__dropdown--more .fh-nav__category-item:hover,.fh-nav__dropdown--more .fh-nav__category-item:focus-visible{color:#fff;border-color:rgba(167,139,250,.2);background:linear-gradient(100deg,rgba(139,92,246,.2),rgba(139,92,246,.07));transform:translateX(2px);outline:none}
.fh-nav__dropdown--more .fh-nav__category-icon{width:28px;height:28px;flex-basis:28px}
.fh-nav__dropdown--more .fh-nav__category-icon svg{width:15px;height:15px}
.fh-nav__mobile-more-link{display:flex!important;align-items:center;gap:.7rem}
.fh-nav__mobile-more-link .fh-nav__category-icon{width:27px;height:27px;flex-basis:27px}
.fh-nav__mobile-more-link .fh-nav__category-icon svg{width:14px;height:14px}
.fh-nav__dropdown--categories{top:100%;width:252px;min-width:252px;padding:.55rem;
    overflow:hidden;border:1px solid rgba(167,139,250,.24);border-radius:1rem;
    background:linear-gradient(145deg,rgba(31,25,49,.96),rgba(14,13,24,.97));
    -webkit-backdrop-filter:blur(22px) saturate(170%);backdrop-filter:blur(22px) saturate(170%);
    box-shadow:0 22px 55px -24px rgba(0,0,0,.9),0 0 24px -12px rgba(139,92,246,.45),inset 0 1px 0 rgba(255,255,255,.06);
    animation:fh-categories-menu-in .2s cubic-bezier(.22,.68,0,1.01) both}
@keyframes fh-categories-menu-in{from{opacity:0;transform:translateY(-7px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}
.fh-nav__dropdown--categories .fh-nav__category-item{min-height:40px;gap:.7rem;padding:.4rem .5rem;border:1px solid transparent;
    border-radius:.72rem;color:#d1d5db;font-size:.84rem;font-weight:550;letter-spacing:.005em;
    transition:color .18s ease,background .18s ease,border-color .18s ease,transform .18s ease}
.fh-nav__dropdown--categories .fh-nav__category-item+.fh-nav__category-item{margin-top:.1rem}
.fh-nav__dropdown--categories .fh-nav__category-item:hover,.fh-nav__dropdown--categories .fh-nav__category-item:focus-visible{color:#fff;
    border-color:rgba(167,139,250,.19);background:linear-gradient(100deg,rgba(139,92,246,.2),rgba(139,92,246,.07));
    transform:translateX(2px);outline:none}
.fh-nav__category-icon{display:grid;width:29px;height:29px;flex:0 0 29px;place-items:center;
    border:1px solid rgba(167,139,250,.2);border-radius:.58rem;
    background:linear-gradient(145deg,rgba(139,92,246,.22),rgba(236,72,153,.09));color:#c4b5fd;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.06);transition:color .18s,border-color .18s,background .18s}
.fh-nav__category-icon svg{width:15px;height:15px}
.fh-nav__category-item:hover .fh-nav__category-icon,.fh-nav__category-item:focus-visible .fh-nav__category-icon{
    color:#fff;border-color:rgba(196,181,253,.42);background:linear-gradient(145deg,rgba(139,92,246,.42),rgba(236,72,153,.2))}
.fh-nav__category-arrow{width:13px;height:13px;margin-left:auto;color:#77718a;opacity:0;transform:translateX(-3px);
    transition:opacity .18s,transform .18s,color .18s}
.fh-nav__category-item:hover .fh-nav__category-arrow,.fh-nav__category-item:focus-visible .fh-nav__category-arrow{
    color:#c4b5fd;opacity:1;transform:translateX(0)}
/* Theme-aware dropdown surfaces: these rules live beside the dropdown styles
   so their specificity/order can override the menu's dark gradients in light mode. */
[data-theme="light"] .fh-nav__dropdown{background:#fff;border-color:#e5e7eb;color:#1f2937;box-shadow:0 18px 42px -16px rgba(15,23,42,.24)}
[data-theme="light"] .fh-nav__dropdown--owner{background:linear-gradient(145deg,#fffdf5,#fff);border-color:rgba(202,138,4,.3);box-shadow:0 18px 42px -16px rgba(15,23,42,.22),0 0 20px -14px rgba(202,138,4,.35)}
[data-theme="light"] .fh-nav__dropdown--more,[data-theme="light"] .fh-nav__dropdown--categories{background:linear-gradient(145deg,#fff,#faf9ff);border-color:#e5e0f2;backdrop-filter:blur(18px);box-shadow:0 18px 42px -16px rgba(15,23,42,.22),0 0 20px -16px rgba(109,40,217,.28)}
[data-theme="light"] .fh-nav__dropdown--more .fh-nav__category-item,[data-theme="light"] .fh-nav__dropdown--categories .fh-nav__category-item{color:#374151}
[data-theme="light"] .fh-nav__dropdown--more .fh-nav__category-item:hover,[data-theme="light"] .fh-nav__dropdown--more .fh-nav__category-item:focus-visible,[data-theme="light"] .fh-nav__dropdown--categories .fh-nav__category-item:hover,[data-theme="light"] .fh-nav__dropdown--categories .fh-nav__category-item:focus-visible{color:#4c1d95;border-color:#e9d5ff;background:linear-gradient(100deg,#f5f3ff,#fff);outline:none}
[data-theme="light"] .fh-nav__category-icon{border-color:#e9d5ff;background:linear-gradient(145deg,#f5f3ff,#fdf2f8);color:#6d28d9;box-shadow:inset 0 1px #fff}
[data-theme="light"] .fh-nav__category-item:hover .fh-nav__category-icon,[data-theme="light"] .fh-nav__category-item:focus-visible .fh-nav__category-icon{border-color:#c4b5fd;background:linear-gradient(145deg,#ede9fe,#fce7f3);color:#5b21b6}
[data-theme="light"] .fh-nav__category-arrow{color:#7c3aed}
[data-theme="light"] .fh-nav__dd-item{color:#374151}
[data-theme="light"] .fh-nav__dd-item:hover{background:rgba(139,92,246,.09);color:#4c1d95}
[data-theme="light"] .fh-nav__dd-user{border-color:#e5e7eb}
[data-theme="light"] .fh-nav__dd-user-name{color:#111827}
[data-theme="light"] .fh-nav__dd-user-name.fh-nav__dd-user-name--owner{color:#854d0e;text-shadow:none}
[data-theme="light"] .fh-nav__dd-user-email{color:#6b7280}
[data-theme="light"] .fh-nav__dd-sep{background:rgba(15,23,42,.1)}
[data-theme="light"] .fh-nav__font-sizer{border-color:#e5e7eb}
[data-theme="light"] .fh-nav__font-btn{color:#6b7280}
[data-theme="light"] .fh-nav__font-btn:hover,[data-theme="light"] .fh-nav__font-btn.is-active{color:#4c1d95;background:#f3f0ff}
@keyframes fh-nav-dd-in{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.fh-nav__dd-item{display:flex;align-items:center;gap:.6rem;padding:.6rem .85rem;
    border-radius:.6rem;font-size:.84rem;color:#d1d5db;text-decoration:none;
    transition:background .15s,color .15s;cursor:pointer;width:100%;
    background:none;border:none;font-family:inherit;text-align:left}
.fh-nav__dd-item:hover{background:rgba(139,92,246,.12);color:#fff}
.fh-nav__dd-item svg{width:15px;height:15px;color:#8b5cf6;flex-shrink:0}
.fh-nav__dd-sep{height:1px;background:rgba(255,255,255,.06);margin:.3rem .5rem}
.fh-nav__dd-user{padding:.65rem .85rem .5rem;border-bottom:1px solid rgba(255,255,255,.06);margin-bottom:.3rem}
.fh-nav__dd-user--owner{padding:.85rem .9rem .8rem;border:1px solid rgba(251,191,36,.2);border-radius:.75rem;background:linear-gradient(120deg,rgba(251,191,36,.075),rgba(139,92,246,.055));margin:.1rem .05rem .45rem}
.fh-nav__dd-user-name{font-size:.85rem;font-weight:600;color:#fff}
.fh-nav__dd-user-email{font-size:.72rem;color:#6b7280;margin-top:.1rem;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:160px}
.fh-nav__dd-user--owner .fh-nav__dd-user-email{max-width:220px;color:#a1a1aa;font-size:.76rem}
.fh-nav__font-sizer{display:flex;align-items:center;gap:.15rem;
    border:1px solid rgba(255,255,255,.1);border-radius:.5rem;padding:.2rem .3rem}
.fh-nav__font-btn{background:none;border:none;cursor:pointer;color:#9ca3af;
    padding:.2rem .4rem;border-radius:.35rem;transition:all .2s;font-family:inherit;line-height:1}
.fh-nav__font-btn:hover,.fh-nav__font-btn.is-active{color:#fff;background:rgba(255,255,255,.1)}
.fh-nav__theme-btn{position:relative;width:38px;height:38px;display:inline-flex;
    align-items:center;justify-content:center;border-radius:999px;color:#9ca3af;
    background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
    cursor:pointer;transition:all .25s;flex-shrink:0}
.fh-nav__theme-btn:hover{color:#fff;background:rgba(139,92,246,.15);border-color:rgba(139,92,246,.4)}
.fh-nav__theme-btn svg{width:17px;height:17px;position:absolute;
    transition:opacity .2s,transform .3s cubic-bezier(.22,.68,0,1.01)}
.fh-nav__theme-btn .icon-sun{opacity:0;transform:rotate(-90deg) scale(.7)}
.fh-nav__theme-btn .icon-moon{opacity:0;transform:rotate(90deg) scale(.7)}
.fh-nav__theme-btn .icon-system{opacity:0;transform:scale(.7)}
[data-theme="dark"] .fh-nav__theme-btn .icon-moon{opacity:1;transform:rotate(0) scale(1)}
[data-theme="light"] .fh-nav__theme-btn .icon-sun{opacity:1;transform:rotate(0) scale(1)}
[data-theme="light"] .fh-nav__theme-btn{color:#475569;background:rgba(15,23,42,.045);border-color:rgba(71,85,105,.22)}
[data-theme="light"] .fh-nav__theme-btn:hover{color:#4c1d95;background:rgba(139,92,246,.12);border-color:rgba(109,40,217,.4)}
[data-theme="light"] .fh-nav__theme-btn .icon-sun{color:#b45309}
.fh-nav__theme-btn.is-system .icon-moon{opacity:0 !important}
.fh-nav__theme-btn.is-system .icon-system{opacity:1 !important;transform:scale(1) !important}
.fh-nav__theme-tooltip{position:absolute;top:calc(100% + .4rem);left:50%;
    transform:translateX(-50%);font-size:.7rem;font-weight:600;color:#fff;
    background:#1a1d2e;border:1px solid rgba(255,255,255,.1);border-radius:.4rem;
    padding:.2rem .5rem;white-space:nowrap;pointer-events:none;
    opacity:0;transition:opacity .15s;z-index:10}
.fh-nav__theme-btn:hover .fh-nav__theme-tooltip{opacity:1}
.fh-nav__hamburger{display:flex;align-items:center;justify-content:center;
    width:38px;height:38px;border-radius:8px;background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.08);color:#9ca3af;cursor:pointer;
    transition:all .25s}
.fh-nav__hamburger:hover{color:#fff;background:rgba(139,92,246,.12);border-color:rgba(139,92,246,.3)}
.fh-nav__hamburger svg{width:20px;height:20px}
.fh-nav__mobile{position:fixed;top:68px;left:0;right:0;z-index:60;
    background:#0c0d16;backdrop-filter:blur(20px);
    -webkit-backdrop-filter:blur(20px);
    border-bottom:1px solid rgba(167,139,250,.24);
    box-shadow:0 20px 45px rgba(0,0,0,.55);
    max-height:calc(100vh - 68px);max-height:calc(100dvh - 68px);overflow-y:auto;overscroll-behavior:contain;
    padding:1rem 1.5rem 1.5rem;
    animation:fh-nav-mobile-in .2s cubic-bezier(.22,.68,0,1.01) both}
@keyframes fh-nav-mobile-in{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.fh-nav__mobile-link{display:block;padding:.7rem .85rem;border-radius:.65rem;
    font-size:.9rem;font-weight:500;color:#d1d5db;text-decoration:none;transition:all .2s}
.fh-nav__mobile-link:hover,.fh-nav__mobile-link.is-active{color:#fff;background:rgba(139,92,246,.1)}
.fh-nav__mobile-sep{height:1px;background:rgba(255,255,255,.06);margin:.6rem 0}
.fh-nav__mobile-user{display:flex;align-items:center;gap:.75rem;padding:.7rem .85rem;border:1px solid rgba(251,191,36,.2);border-radius:.85rem;background:linear-gradient(120deg,rgba(251,191,36,.07),rgba(139,92,246,.05));margin:.25rem .2rem .65rem}
.fh-nav__mobile-user img{width:36px;height:36px;border-radius:999px;object-fit:cover}
.fh-nav__mobile-user-name{font-size:.88rem;font-weight:600;color:#fff}
.fh-nav__mobile-user-email{font-size:.75rem;color:#6b7280}
[x-cloak]{display:none!important}
/* Keep the full navigation usable from phones through compact laptops. */
.fh-nav__brand-area{display:flex;align-items:center;min-width:0;flex:1 1 auto}
@media(max-width:1199px){
    .fh-nav__links{display:none!important}
    .fh-nav__hamburger{display:inline-flex!important;flex:0 0 38px}
    nav#fhNav .fh-nav__profile-preview{width:36px;height:36px;flex-basis:36px;padding:2px}
    nav#fhNav .fh-nav__profile-preview img{width:30px;height:30px}
    nav#fhNav .fh-nav__icon-btn[aria-label="Bookmarks"]{display:none!important}
    .fh-nav__mobile{display:block}
}
@media(min-width:1200px){
    .fh-nav__links{display:inline-flex!important}
    .fh-nav__hamburger{display:none!important}
    .fh-nav__mobile{display:none!important}
}
@media(max-width:767px){
    nav#fhNav .fh-nav__inner{height:60px;padding-inline:clamp(.55rem,3vw,1rem);gap:.5rem;width:100%;box-sizing:border-box;justify-content:space-between}
    nav#fhNav .fh-nav__brand-area{min-width:0;flex:1 1 auto}
    nav#fhNav .fh-brand{min-width:0;flex:0 1 auto}
    .fh-brand__logo{width:clamp(96px,30vw,132px);height:54px}
    nav#fhNav .fh-nav__actions{min-width:max-content;flex:0 0 auto;gap:clamp(.22rem,1.2vw,.45rem)}
    .fh-nav__search{width:clamp(112px,28vw,180px);min-width:clamp(112px,28vw,180px);flex:0 0 clamp(112px,28vw,180px);height:36px;gap:.3rem;padding-inline:.55rem}
    .fh-nav__icon-btn,.fh-nav__theme-btn{width:34px;height:34px;flex:0 0 34px}
    .fh-nav__profile-preview{min-width:34px;width:34px;height:34px;flex-basis:34px;padding:2px}
    .fh-nav__profile-preview img{width:28px;height:28px}
    nav#fhNav .fh-nav__icon-btn[aria-label="Bookmarks"]{display:none!important}
    .fh-nav__guest-actions{gap:clamp(.2rem,1vw,.35rem)}
    .fh-nav__guest-actions .fh-nav__btn{min-height:34px;padding:.42rem clamp(.42rem,1.5vw,.65rem);font-size:clamp(.66rem,2.2vw,.75rem);white-space:nowrap}
    .fh-nav__mobile{top:60px;padding: .75rem max(1rem,env(safe-area-inset-left)) calc(1rem + env(safe-area-inset-bottom));max-height:calc(100vh - 60px);max-height:calc(100dvh - 60px)}
}
@media(max-width:640px){
    .fh-nav__search{width:36px;min-width:36px;flex:0 0 36px;justify-content:center;padding:0;border-radius:50%}
    .fh-nav__search input{display:none}
    .fh-nav__search button{position:absolute;inset:0;width:100%;height:100%;opacity:0}
    .fh-nav__search>svg{width:17px;height:17px}
    .fh-nav__search:focus-within{outline:2px solid rgba(167,139,250,.8);outline-offset:2px}
}
@media(max-width:390px){
    nav#fhNav .fh-nav__inner{padding-inline:.45rem;gap:.35rem}
    .fh-brand__logo{width:92px;height:50px}
    nav#fhNav .fh-nav__actions{gap:.2rem}
    .fh-nav__search{width:36px;min-width:36px;flex:0 0 36px;height:36px}
    .fh-nav__search>svg{width:17px;height:17px}
    .fh-nav__icon-btn,.fh-nav__theme-btn{width:36px;height:36px;flex-basis:36px}
    .fh-nav__profile-preview{width:36px;height:36px;min-width:36px;flex-basis:36px}
    .fh-nav__profile-preview img{width:30px;height:30px}
    .fh-nav__hamburger{width:36px;height:36px;flex-basis:36px}
    .fh-nav__guest-actions{gap:.15rem}
    .fh-nav__guest-actions .fh-nav__btn{padding-inline:.4rem;font-size:.68rem}
}
@media(max-width:350px){
    .fh-nav__inner{padding-inline:.35rem;gap:.15rem}
    .fh-brand__logo{width:82px;height:46px}
    .fh-nav__actions{gap:.12rem}
    .fh-nav__theme-btn{display:none!important}
    .fh-nav__icon-btn,.fh-nav__profile-preview{width:34px;height:34px;flex-basis:34px;min-width:34px}
    .fh-nav__profile-preview img{width:28px;height:28px}
    .fh-nav__hamburger{width:36px;height:36px;flex-basis:36px}
    .fh-nav__guest-actions .fh-nav__btn{padding-inline:.32rem;font-size:.64rem}
}
@media(max-width:1199px){
    nav#fhNav .fh-nav__profile-preview{box-sizing:border-box;padding:3px;border:2px solid rgba(196,181,253,.82);box-shadow:0 0 0 2px rgba(10,10,18,.92),0 0 0 3px rgba(167,139,250,.42)}
    nav#fhNav .fh-nav__profile-preview img{display:block;width:100%;height:100%;min-width:0;border:0;border-radius:50%;object-fit:cover}
}
[data-theme="light"] .fh-nav__links .fh-nav__link,
[data-theme="light"] .fh-nav__dropdown .fh-nav__dd-item,
[data-theme="light"] .fh-nav__dropdown .fh-nav__category-item,
[data-theme="light"] .fh-nav__mobile-link{color:#111827!important}
[data-theme="light"] .fh-nav__links .fh-nav__link:hover,
[data-theme="light"] .fh-nav__links .fh-nav__link:focus-visible,
[data-theme="light"] .fh-nav__dropdown .fh-nav__dd-item:hover,
[data-theme="light"] .fh-nav__dropdown .fh-nav__dd-item:focus-visible,
[data-theme="light"] .fh-nav__dropdown .fh-nav__category-item:hover,
[data-theme="light"] .fh-nav__dropdown .fh-nav__category-item:focus-visible,
[data-theme="light"] .fh-nav__mobile-link:hover,
[data-theme="light"] .fh-nav__mobile-link:focus-visible{color:#6b7280!important}
[data-theme="light"] .fh-nav__links .fh-nav__link.is-active{color:#111827!important}
[data-theme="light"] .fh-nav__mobile{background:#f8f9fc!important;border-color:rgba(0,0,0,.1);box-shadow:0 20px 45px rgba(15,23,42,.18)}
[data-theme="light"] .fh-nav__mobile-link{color:#1f2937!important}
[data-theme="light"] .fh-nav__mobile-link:hover,
[data-theme="light"] .fh-nav__mobile-link:focus-visible,
[data-theme="light"] .fh-nav__mobile-link.is-active{color:#111827!important;background:rgba(139,92,246,.1)}
[data-theme="light"] button.fh-nav__mobile-link>svg{color:#64748b}
[data-theme="light"] button.fh-nav__mobile-link:hover>svg,[data-theme="light"] button.fh-nav__mobile-link:focus-visible>svg{color:#4c1d95}
[data-theme="light"] .fh-nav__mobile-sep{background:rgba(15,23,42,.12)}
[data-theme="light"] .fh-nav__mobile-user{border-color:rgba(180,130,20,.25);background:linear-gradient(120deg,rgba(251,191,36,.1),rgba(139,92,246,.07))}
[data-theme="light"] .fh-nav__mobile-user-name{color:#1f2937}
[data-theme="light"] .fh-nav__mobile-user-email{color:#64748b}
[data-theme="light"] .fh-nav__search{border-color:#d6c9f5;background:#fff;color:#6d28d9}
[data-theme="light"] .fh-nav__search input{color:#111827!important;-webkit-text-fill-color:#111827}
[data-theme="light"] .fh-nav__search input::placeholder{color:#64748b!important;opacity:1;-webkit-text-fill-color:#64748b}
[data-theme="light"] .fh-nav__search button{color:#6d28d9}
[data-theme="light"] .fh-nav__search button:hover{background:#f3e8ff;color:#4c1d95}
[data-theme="light"] .fh-nav__btn--ghost{color:#1f2937!important}
[data-theme="light"] .fh-nav__btn--ghost:hover{color:#111827!important;background:rgba(15,23,42,.07)!important}
@keyframes fh-nav-enter{from{opacity:0;translate:0 -10px}to{opacity:1;translate:0 0}}
.fh-nav{animation:fh-nav-enter .48s cubic-bezier(.2,.7,.2,1) both}
.fh-brand__logo{filter:drop-shadow(0 0 0 rgba(139,92,246,0));transition:filter .28s ease,transform .28s ease}
.fh-brand:hover .fh-brand__logo,.fh-brand:focus-visible .fh-brand__logo{filter:drop-shadow(0 0 12px rgba(168,85,247,.48));transform:scale(1.025)}
.fh-nav__link{transition:color .2s,translate .2s ease}
.fh-nav__link:hover,.fh-nav__link:focus-visible{translate:0 -1px}
.fh-nav__link::after{background:linear-gradient(90deg,#a78bfa,#e879f9)}
.fh-nav__icon-btn,.fh-nav__theme-btn,.fh-nav__hamburger{transition:color .22s,background .22s,border-color .22s,box-shadow .22s,transform .22s}
.fh-nav__icon-btn:hover,.fh-nav__theme-btn:hover,.fh-nav__hamburger:hover{transform:translateY(-2px);box-shadow:0 8px 20px -12px rgba(168,85,247,.85)}
.fh-nav__search{transition:width .28s cubic-bezier(.2,.7,.2,1),flex-basis .28s cubic-bezier(.2,.7,.2,1),border-color .2s,background .2s,box-shadow .2s}
@media(min-width:768px){.fh-nav__search:focus-within{width:min(270px,24vw);flex-basis:min(270px,24vw)}}
.fh-nav__dropdown{animation:none;transform-origin:top right}
.fh-nav__dropdown--categories{animation:none}
.fh-nav__dropdown--profile{border-color:rgba(167,139,250,.28);background:linear-gradient(145deg,rgba(23,21,38,.97),rgba(12,14,25,.98));backdrop-filter:blur(22px) saturate(165%);box-shadow:0 24px 58px -22px rgba(0,0,0,.8),0 0 30px -18px rgba(139,92,246,.62),inset 0 1px rgba(255,255,255,.05)}
.fh-nav__dd-item:hover svg,.fh-nav__dd-item:focus-visible svg{transform:translateX(2px);color:#c4b5fd}
.fh-nav__dd-item svg{transition:transform .18s ease,color .18s ease}
.fh-nav__mobile{animation:none}
.fh-nav__mobile-link{transition:color .2s,background .2s,transform .2s,border-color .2s}
.fh-nav__mobile-link:hover,.fh-nav__mobile-link:focus-visible{transform:translateX(3px)}
[data-theme="light"] .fh-nav__dropdown--profile{background:linear-gradient(145deg,rgba(255,255,255,.98),rgba(248,247,255,.98));border-color:#ddd6fe;box-shadow:0 24px 54px -24px rgba(15,23,42,.32),0 0 26px -20px rgba(109,40,217,.4)}
@media(prefers-reduced-motion:reduce){.fh-nav,.fh-brand__logo,.fh-nav__link,.fh-nav__icon-btn,.fh-nav__theme-btn,.fh-nav__hamburger,.fh-nav__search,.fh-nav__dropdown,.fh-nav__mobile,.fh-nav__mobile-link{animation:none!important;transition:none!important}.fh-brand:hover .fh-brand__logo,.fh-nav__icon-btn:hover,.fh-nav__theme-btn:hover,.fh-nav__hamburger:hover,.fh-nav__mobile-link:hover{transform:none!important;translate:none!important}}
</style>

<nav class="fh-nav" id="fhNav" x-data="{ mobileOpen: false, activeDropdown: null, _ddTimer: null, focusMenuItem(menuId, direction) { const items = document.getElementById(menuId)?.querySelectorAll('a[href],button:not([disabled])'); if (!items?.length) return; const index = [...items].indexOf(document.activeElement); items[(index + direction + items.length) % items.length]?.focus(); } }" @keydown.escape.window="activeDropdown = null; mobileOpen = false" @pageshow.window="activeDropdown = null; mobileOpen = false" @click.outside="activeDropdown = null">
    <div class="fh-nav__inner">

        {{-- Brand + Links --}}
    <div class="fh-nav__brand-area">
            <a href="{{ route('home') }}" class="fh-brand">
                <x-fh-logo-mark class="fh-brand__logo" />
            </a>
            <div class="fh-nav__links" aria-label="Primary navigation">
                <a href="{{ route('home') }}"
                   class="fh-nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('explore') }}"
                   class="fh-nav__link {{ request()->routeIs('explore') ? 'is-active' : '' }}">Explore</a>
                <a href="{{ route('events.index') }}"
                   class="fh-nav__link {{ request()->routeIs('events.*') ? 'is-active' : '' }}">Events</a>
                <a href="{{ route('merchandise.index') }}"
                   class="fh-nav__link {{ request()->routeIs('merchandise.*') ? 'is-active' : '' }}">Shop</a>
                <div class="relative" @mouseenter="clearTimeout(_ddTimer); activeDropdown = 'categories'" @mouseleave="_ddTimer = setTimeout(() => { if (activeDropdown === 'categories') activeDropdown = null }, 150)">
                    <button id="fhCategoriesToggle" type="button" @click.stop="activeDropdown = activeDropdown === 'categories' ? null : 'categories'"
                            @keydown.arrow-down.prevent="activeDropdown = 'categories'; $nextTick(() => focusMenuItem('fhCategoriesMenu', 1))"
                            aria-haspopup="true" aria-controls="fhCategoriesMenu"
                            class="fh-nav__link inline-flex items-center gap-1 border-0 bg-transparent font-sans cursor-pointer {{ request()->routeIs('categories.*') ? 'is-active' : '' }}" :aria-expanded="(activeDropdown === 'categories').toString()">
                        Categories
                        <svg class="w-3 h-3" style="transition:transform .2s ease" :style="activeDropdown === 'categories' ? 'transform:rotate(180deg)' : 'transform:rotate(0deg)'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="fhCategoriesMenu" x-show="activeDropdown === 'categories'" @click="activeDropdown = null" @keydown.escape.stop.prevent="activeDropdown = null; document.getElementById('fhCategoriesToggle')?.focus()" @keydown.arrow-down.prevent="focusMenuItem('fhCategoriesMenu', 1)" @keydown.arrow-up.prevent="focusMenuItem('fhCategoriesMenu', -1)" x-cloak role="group" aria-label="Categories"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                         class="fh-nav__dropdown fh-nav__dropdown--categories" style="left:0;right:auto">
                        @foreach (['Anime', 'Comics', 'Cosplay', 'Gaming', 'Manga', 'Movies', 'TV Series'] as $categoryName)
                            <a href="{{ route('categories.show', \Illuminate\Support\Str::slug($categoryName)) }}" class="fh-nav__dd-item fh-nav__category-item">
                                <span class="fh-nav__category-icon" aria-hidden="true">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        @switch($categoryName)
                                            @case('Anime')<circle cx="12" cy="12" r="8.5"/><path d="m10 8.5 5 3.5-5 3.5z"/>@break
                                            @case('Comics')<path d="M5 4.5h14v15H5zM9 4.5v15M12 9h4M12 12h4M12 15h3"/>@break
                                            @case('Cosplay')<path d="M4.5 8.5c2.2-2.7 4.7-4 7.5-4s5.3 1.3 7.5 4l-1.2 8.2c-.2 1.2-1.1 2-2.2 2h-8c-1.1 0-2-.8-2.2-2zM8 12h.01M16 12h.01M9.5 15c1.5 1 3.5 1 5 0"/>@break
                                            @case('Gaming')<path d="M7 9h10a3 3 0 0 1 2.8 2l1 3.2a2 2 0 0 1-3.3 2l-2-1.7h-5l-2 1.7a2 2 0 0 1-3.3-2l1-3.2A3 3 0 0 1 7 9zM8 11v3M6.5 12.5h3M16.5 12h.01M18 14h.01"/>@break
                                            @case('Manga')<path d="M4.5 5.5h6a2 2 0 0 1 2 2v11h-6a2 2 0 0 0-2 1zM19.5 5.5h-5a2 2 0 0 0-2 2v11h5a2 2 0 0 1 2 1z"/>@break
                                            @case('Movies')<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M7.5 5.5v3M12 5.5v3M16.5 5.5v3M7.5 15.5v3M12 15.5v3M16.5 15.5v3"/>@break
                                            @default<rect x="3.5" y="5" width="17" height="13" rx="2"/><path d="M8 21h8M12 18v3M9 9l2 2-2 2M13 13h2"/>
                                        @endswitch
                                    </svg>
                                </span>
                                <span>{{ $categoryName }}</span>
                                <svg class="fh-nav__category-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="relative" @mouseenter="clearTimeout(_ddTimer); activeDropdown = 'more'" @mouseleave="_ddTimer = setTimeout(() => { if (activeDropdown === 'more') activeDropdown = null }, 150)">
                    <button id="fhMoreToggle" type="button" @click.stop="activeDropdown = activeDropdown === 'more' ? null : 'more'"
                            @keydown.arrow-down.prevent="activeDropdown = 'more'; $nextTick(() => focusMenuItem('fhMoreMenu', 1))"
                            class="fh-nav__link inline-flex items-center gap-1 border-0 bg-transparent font-sans cursor-pointer {{ request()->routeIs('about', 'faqs.*', 'contact.*', 'feedback.mine', 'privacy-policy', 'terms') ? 'is-active' : '' }}"
                            aria-haspopup="true" aria-controls="fhMoreMenu" :aria-expanded="(activeDropdown === 'more').toString()">
                        More
                        <svg class="w-3 h-3" style="transition:transform .2s ease" :style="activeDropdown === 'more' ? 'transform:rotate(180deg)' : 'transform:rotate(0deg)'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="fhMoreMenu" x-show="activeDropdown === 'more'" @click="activeDropdown = null" @keydown.escape.stop.prevent="activeDropdown = null; document.getElementById('fhMoreToggle')?.focus()" @keydown.arrow-down.prevent="focusMenuItem('fhMoreMenu', 1)" @keydown.arrow-up.prevent="focusMenuItem('fhMoreMenu', -1)" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                         class="fh-nav__dropdown fh-nav__dropdown--more" aria-label="More links">
                        <a href="{{ route('about') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg></span><span>About</span></a>
                        @guest
                            <a href="{{ route('contact.create') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span><span>Contact</span></a>
                        @endguest
                        @guest
                            <a href="{{ route('faqs.index') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.35 2.35 0 1 1 3.9 1.75c-1 .85-1.6 1.15-1.6 2.75m0 3h.01"/></svg></span><span>FAQ</span></a>
                            <a href="{{ route('feedback.mine') }}" class="fh-nav__dd-item fh-nav__category-item {{ request()->routeIs('feedback.mine') ? 'is-active' : '' }}"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v12H8l-4 3V5Z"/><path d="M8 9h8M8 13h5"/></svg></span><span>My support requests</span></a>
                        @endguest
                        @auth
                            <a href="{{ route('contact.create') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span><span>Contact</span></a>
                            <a href="{{ route('faqs.index') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.35 2.35 0 1 1 3.9 1.75c-1 .85-1.6 1.15-1.6 2.75m0 3h.01"/></svg></span><span>FAQ</span></a>
                            <a href="{{ route('feedback.mine') }}" class="fh-nav__dd-item fh-nav__category-item {{ request()->routeIs('feedback.mine') ? 'is-active' : '' }}"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v12H8l-4 3V5Z"/><path d="M8 9h8M8 13h5"/></svg></span><span>My support requests</span></a>
                        @endauth
                        <div class="fh-nav__dd-sep"></div>
                        <a href="{{ route('privacy-policy') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 20 6v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span><span>Privacy Policy</span></a>
                        <a href="{{ route('terms') }}" class="fh-nav__dd-item fh-nav__category-item"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h5M9 12h6M9 16h6"/></svg></span><span>Terms</span></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right actions --}}
        <div class="fh-nav__actions">

            <form class="fh-nav__search" data-fh-search-form role="search" aria-label="Search FanHub+">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke-width="2"/>
                    <path d="m20 20-4-4" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <input type="search" data-fh-search-query name="q" autocomplete="off" placeholder="Search..." aria-label="Search anime, movies, events and more">
                <button id="fhGlobalSearchOpen" type="submit" aria-label="Submit search" title="Search"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </form>

            {{-- Theme toggle (desktop) --}}
            <button id="fhThemeBtn" class="fh-nav__theme-btn hidden sm:inline-flex"
                    aria-label="Toggle theme" title="">
                {{-- Sun: light mode --}}
                <svg class="icon-sun" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                </svg>
                {{-- Moon: dark mode --}}
                <svg class="icon-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                {{-- Monitor: system mode --}}
                <svg class="icon-system" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="fh-nav__theme-tooltip" id="fhThemeTip">Dark</span>
            </button>

            <x-notification-menu />

            @auth
                {{-- Bookmarks --}}
                <a href="{{ route('bookmarks.index') }}" class="fh-nav__icon-btn hidden sm:inline-flex"
                   aria-label="Bookmarks">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </a>

                {{-- User dropdown --}}
                <div class="fh-nav__profile-control" x-data="{ ddOpen: false, ddCloseTimer: null }" @mouseenter="clearTimeout(ddCloseTimer); ddOpen = true" @mouseleave="ddCloseTimer = setTimeout(() => ddOpen = false, 220)" @click.outside="clearTimeout(ddCloseTimer); ddOpen = false">
                    @if (Auth::user()->hasAvatarPhoto())
                        <button x-ref="profileTrigger" type="button" class="fh-nav__profile-preview" @click="ddOpen = !ddOpen" @keydown.arrow-down.prevent="ddOpen = true; $nextTick(() => $refs.profileMenu?.querySelector('a,button')?.focus())" :aria-expanded="ddOpen" aria-controls="fhProfileMenu" aria-haspopup="true" aria-label="Open profile menu" title="Profile menu">
                            <img id="fh-user-header-avatar" src="{{ Auth::user()->avatarUrl() }}" data-auth-avatar data-default-avatar="{{ Auth::user()->defaultAvatarUrl() }}" alt="{{ Auth::user()->name }}" onerror="this.onerror=null;this.src=this.dataset.defaultAvatar">
                        </button>
                    @else
                        <button x-ref="profileTrigger" type="button" class="fh-nav__profile-preview fh-nav__profile-preview--empty" @click="ddOpen = !ddOpen" @keydown.arrow-down.prevent="ddOpen = true; $nextTick(() => $refs.profileMenu?.querySelector('a,button')?.focus())" :aria-expanded="ddOpen" aria-controls="fhProfileMenu" aria-haspopup="true" aria-label="Open profile menu" title="Profile menu">
                            <span class="fh-nav__profile-placeholder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M4.8 20c.7-3.5 3.3-5.5 7.2-5.5s6.5 2 7.2 5.5"/></svg></span>
                        </button>
                    @endif

                    <div id="fhProfileMenu" x-ref="profileMenu" x-show="ddOpen" @mouseenter="clearTimeout(ddCloseTimer)" @click.outside="clearTimeout(ddCloseTimer); ddOpen = false" @keydown.escape.stop.prevent="clearTimeout(ddCloseTimer); ddOpen = false; $refs.profileTrigger.focus()" @keydown.arrow-down.prevent="focusMenuItem('fhProfileMenu', 1)" @keydown.arrow-up.prevent="focusMenuItem('fhProfileMenu', -1)" x-cloak
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2 scale-[.98]" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-2 scale-[.98]"
                         class="fh-nav__dropdown fh-nav__dropdown--profile {{ Auth::user()->isSuperAdmin() ? 'fh-nav__dropdown--owner' : '' }}" aria-label="Profile menu">
                         <div class="fh-nav__dd-profile-head">
                            <button type="button" class="fh-nav__dd-photo" data-avatar-lightbox-trigger data-avatar-src="{{ Auth::user()->avatarUrl() }}" data-avatar-alt="{{ Auth::user()->name }} profile photo" aria-label="Zoom profile photo" title="Zoom profile photo">
                                <img src="{{ Auth::user()->avatarUrl() }}" alt="">
                                <span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3"/><path d="M9 9 4 4m11 5 5-5M9 15l-5 5m11-5 5 5"/></svg></span>
                            </button>
                            <div class="fh-nav__dd-identity">
                                <div class="fh-nav__dd-user-name {{ Auth::user()->isSuperAdmin() ? 'fh-nav__dd-user-name--owner' : '' }}">{{ Auth::user()->displayName() }}</div>
                                <div class="fh-nav__dd-user-email">{{ Auth::user()->email }}</div>
                                <x-user-role-badge :user="Auth::user()" class="mt-2" />
                            </div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="fh-nav__dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('articles.index') }}" class="fh-nav__dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                            Articles
                        </a>
                        <a href="{{ route('profile.edit') }}" class="fh-nav__dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profile
                        </a>
                        <a href="{{ route('bookmarks.index') }}" class="fh-nav__dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            Bookmarks
                        </a>
                        <a href="{{ route('contact.create') }}" class="fh-nav__dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Contact support
                        </a>
                        <a href="{{ route('feedback.mine') }}" class="fh-nav__dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/></svg>
                            My messages
                        </a>
                        @if(Auth::user()->isAdmin())
                            <div class="fh-nav__dd-sep"></div>
                            <a href="{{ route('admin.dashboard.index') }}" class="fh-nav__dd-item"
                               style="color:#a78bfa">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Admin Panel
                            </a>
                        @endif
                        <div class="fh-nav__dd-sep"></div>
                        <form method="POST" action="{{ route('logout', absolute: false) }}">
                            @csrf
                            <button type="submit" class="fh-nav__dd-item" style="color:#f87171">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>

            @else
                {{-- Guest buttons --}}
                <div class="fh-nav__guest-actions" aria-label="Account actions">
                    <a href="{{ route('login') }}" class="fh-nav__btn fh-nav__btn--ghost">Sign in</a>
                    <a href="{{ route('register') }}" class="fh-nav__btn fh-nav__btn--primary">Join Free</a>
                </div>
            @endauth

            {{-- Mobile hamburger --}}
            <button x-ref="mobileToggle" @click="mobileOpen = !mobileOpen" class="fh-nav__hamburger"
                    :aria-expanded="mobileOpen" aria-controls="fhMobileMenu" aria-label="Toggle menu">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="fhMobileMenu" x-show="mobileOpen" @click.outside="mobileOpen = false" @keydown.escape.stop.prevent="mobileOpen = false; $refs.mobileToggle.focus()" x-cloak
         x-transition:enter="transition ease-out duration-180" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-130" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
         class="fh-nav__mobile">

        @guest
            <div class="flex gap-2 px-2 pb-2">
                <a href="{{ route('login') }}" class="fh-nav__btn fh-nav__btn--ghost" style="flex:1;justify-content:center">Sign in</a>
                <a href="{{ route('register') }}" class="fh-nav__btn fh-nav__btn--primary" style="flex:1;justify-content:center">Join Free</a>
            </div>
            <div class="fh-nav__mobile-sep"></div>
        @endguest

        @auth
            <div class="fh-nav__mobile-user">
                @if (Auth::user()->hasAvatarPhoto())
                    <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}">
                @else
                    <span class="fh-nav__mobile-avatar-placeholder" role="img" aria-label="No profile photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M4.8 20c.7-3.5 3.3-5.5 7.2-5.5s6.5 2 7.2 5.5"/></svg></span>
                @endif
                <div>
                    <div class="fh-nav__mobile-user-name {{ Auth::user()->isSuperAdmin() ? 'fh-nav__mobile-user-name--owner' : '' }}">{{ Auth::user()->displayName() }}</div>
                    <div class="fh-nav__mobile-user-email">{{ Auth::user()->email }}</div>
                    <x-user-role-badge :user="Auth::user()" class="mt-1" />
                </div>
            </div>
            <div class="fh-nav__mobile-sep"></div>
        @endauth

        <a href="{{ route('home') }}"
           class="fh-nav__mobile-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
        <a href="{{ route('explore') }}"
           class="fh-nav__mobile-link {{ request()->routeIs('explore') ? 'is-active' : '' }}">Explore</a>
        <a href="{{ route('events.index') }}"
           class="fh-nav__mobile-link {{ request()->routeIs('events.*') ? 'is-active' : '' }}">Events</a>
        <a href="{{ route('merchandise.index') }}"
           class="fh-nav__mobile-link {{ request()->routeIs('merchandise.*') ? 'is-active' : '' }}">Shop</a>
        <div>
            <button id="fhMobileCategoriesToggle" type="button" @click.stop="activeDropdown = activeDropdown === 'categories' ? null : 'categories'"
                    aria-haspopup="true" aria-controls="fhMobileCategoriesMenu" class="fh-nav__mobile-link w-full text-left flex items-center justify-between" :aria-expanded="(activeDropdown === 'categories').toString()">
                Categories
                <svg class="w-3 h-3 transition-transform" :class="activeDropdown === 'categories' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
            </button>
            <div id="fhMobileCategoriesMenu" x-show="activeDropdown === 'categories'" @click="activeDropdown = null" @keydown.escape.stop.prevent="activeDropdown = null; document.getElementById('fhMobileCategoriesToggle')?.focus()" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1" class="pl-4">
                @foreach (['Anime', 'Comics', 'Cosplay', 'Gaming', 'Manga', 'Movies', 'TV Series'] as $categoryName)
                    <a href="{{ route('categories.show', \Illuminate\Support\Str::slug($categoryName)) }}"
                       class="fh-nav__mobile-link fh-nav__mobile-more-link">
                        <span class="fh-nav__category-icon" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                @switch($categoryName)
                                    @case('Anime')<circle cx="12" cy="12" r="8.5"/><path d="m10 8.5 5 3.5-5 3.5z"/>@break
                                    @case('Comics')<path d="M5 4.5h14v15H5zM9 4.5v15M12 9h4M12 12h4M12 15h3"/>@break
                                    @case('Cosplay')<path d="M4.5 8.5c2.2-2.7 4.7-4 7.5-4s5.3 1.3 7.5 4l-1.2 8.2c-.2 1.2-1.1 2-2.2 2h-8c-1.1 0-2-.8-2.2-2zM8 12h.01M16 12h.01M9.5 15c1.5 1 3.5 1 5 0"/>@break
                                    @case('Gaming')<path d="M7 9h10a3 3 0 0 1 2.8 2l1 3.2a2 2 0 0 1-3.3 2l-2-1.7h-5l-2 1.7a2 2 0 0 1-3.3-2l1-3.2A3 3 0 0 1 7 9zM8 11v3M6.5 12.5h3M16.5 12h.01M18 14h.01"/>@break
                                    @case('Manga')<path d="M4.5 5.5h6a2 2 0 0 1 2 2v11h-6a2 2 0 0 0-2 1zM19.5 5.5h-5a2 2 0 0 0-2 2v11h5a2 2 0 0 1 2 1z"/>@break
                                    @case('Movies')<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M7.5 5.5v3M12 5.5v3M16.5 5.5v3M7.5 15.5v3M12 15.5v3M16.5 15.5v3"/>@break
                                    @default<rect x="3.5" y="5" width="17" height="13" rx="2"/><path d="M8 21h8M12 18v3M9 9l2 2-2 2M13 13h2"/>
                                @endswitch
                            </svg>
                        </span>
                        <span>{{ $categoryName }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="fh-nav__mobile-sep"></div>
        <div>
            <button id="fhMobileMoreToggle" type="button" @click.stop="activeDropdown = activeDropdown === 'more' ? null : 'more'" aria-haspopup="true" aria-controls="fhMobileMoreMenu"
                    class="fh-nav__mobile-link w-full text-left flex items-center justify-between" :aria-expanded="(activeDropdown === 'more').toString()">
                More
                <svg class="w-3 h-3 transition-transform" :class="activeDropdown === 'more' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
            </button>
            <div id="fhMobileMoreMenu" x-show="activeDropdown === 'more'" @click="activeDropdown = null" @keydown.escape.stop.prevent="activeDropdown = null; document.getElementById('fhMobileMoreToggle')?.focus()" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1" class="pl-4">
                <a href="{{ route('about') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link {{ request()->routeIs('about') ? 'is-active' : '' }}"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg></span>About</a>
                @guest
                    <a href="{{ route('contact.create') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span>Contact</a>
                    <a href="{{ route('faqs.index') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.35 2.35 0 1 1 3.9 1.75c-1 .85-1.6 1.15-1.6 2.75m0 3h.01"/></svg></span>FAQ</a>
                    <a href="{{ route('feedback.mine') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link {{ request()->routeIs('feedback.mine') ? 'is-active' : '' }}"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 5h16v12H8l-4 3V5Z"/><path d="M8 9h8M8 13h5"/></svg></span>My support requests</a>
                @endguest
                @auth
                    <a href="{{ route('contact.create') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span>Contact</a>
                    <a href="{{ route('faqs.index') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.35 2.35 0 1 1 3.9 1.75c-1 .85-1.6 1.15-1.6 2.75m0 3h.01"/></svg></span>FAQ</a>
                    <a href="{{ route('feedback.mine') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link {{ request()->routeIs('feedback.mine') ? 'is-active' : '' }}"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 5h16v12H8l-4 3V5Z"/><path d="M8 9h8M8 13h5"/></svg></span>My support requests</a>
                @endauth
                <a href="{{ route('privacy-policy') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span>Privacy Policy</a>
                <a href="{{ route('terms') }}" class="fh-nav__mobile-link fh-nav__mobile-more-link"><span class="fh-nav__category-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h5M9 12h6M9 16h6"/></svg></span>Terms</a>
            </div>
        </div>

        @auth
            <a href="{{ route('dashboard') }}"
               class="fh-nav__mobile-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Dashboard</a>
            <a href="{{ route('articles.index') }}"
               class="fh-nav__mobile-link {{ request()->routeIs('articles.*') ? 'is-active' : '' }}">Articles</a>
            <a href="{{ route('bookmarks.index') }}"
               class="fh-nav__mobile-link {{ request()->routeIs('bookmarks.*') ? 'is-active' : '' }}">Bookmarks</a>
            <a href="{{ route('profile.edit') }}"
               class="fh-nav__mobile-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">Profile</a>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard.index') }}"
                   class="fh-nav__mobile-link" style="color:#a78bfa">Admin Panel</a>
            @endif
            <div class="fh-nav__mobile-sep"></div>
            <form method="POST" action="{{ route('logout', absolute: false) }}">
                @csrf
                <button type="submit" class="fh-nav__mobile-link" style="color:#f87171;width:100%;text-align:left">
                    Log Out
                </button>
            </form>
        @else
            <div class="fh-nav__mobile-sep"></div>
        @endauth
    </div>
</nav>
<x-global-search />

<script>
function fhFontSizer() {
    return {
        current: localStorage.getItem('fh_fontSize') || 'md',
        init() { this.apply(this.current); },
        set(size) {
            this.current = size;
            localStorage.setItem('fh_fontSize', size);
            this.apply(size);
        },
        apply(size) {
            const map = { sm: '14px', md: '16px', lg: '18px' };
            document.documentElement.style.fontSize = map[size] || '16px';
        }
    };
}


// ── Navbar scroll effect ──────────────────────────────────────────────────────
(function(){
    const nav = document.getElementById('fhNav');
    if (!nav) return;
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 12);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
})();
</script>
