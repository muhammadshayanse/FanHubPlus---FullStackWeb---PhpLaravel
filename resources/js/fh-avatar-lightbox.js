(() => {
    let dialog;
    let lastTrigger;
    let zoom = 1;
    let hoverStyleInstalled = false;

    const installHoverAffordance = () => {
        if (!hoverStyleInstalled) {
            const style = document.createElement('style');
            style.textContent = `
                .fh-avatar-hoverable{position:relative}
                .fh-avatar-hoverable>.fh-avatar-hover-indicator{position:absolute!important;inset:0!important;display:grid!important;place-items:center!important;border-radius:inherit!important;background:linear-gradient(145deg,rgba(12,10,20,.12),rgba(12,10,20,.46))!important;color:#fff!important;opacity:0!important;pointer-events:none!important;transition:opacity .16s ease!important;z-index:2}
                .fh-avatar-hoverable:hover>.fh-avatar-hover-indicator,.fh-avatar-hoverable:focus-visible>.fh-avatar-hover-indicator{opacity:1!important}
                .fh-avatar-hoverable>.fh-avatar-hover-indicator svg{box-sizing:content-box!important;display:block!important;width:16px!important;height:16px!important;padding:6px!important;border:1px solid rgba(221,214,254,.82)!important;border-radius:50%!important;background:rgba(20,15,34,.9)!important;filter:drop-shadow(0 2px 5px rgba(0,0,0,.45))}
                @media(prefers-reduced-motion:reduce){.fh-avatar-hover-indicator{transition:none!important}}
            `;
            style.dataset.avatarHoverStyles = '';
            document.head.append(style);
            hoverStyleInstalled = true;
        }

        document.querySelectorAll('[data-avatar-lightbox-trigger], [data-avatar-lightbox], [data-avatar-hover-effect]').forEach((trigger) => {
            if (trigger.matches('img') || !trigger.querySelector('img')) return;
            trigger.classList.add('fh-avatar-hoverable');
            let indicator = Array.from(trigger.children).find((child) => child.matches('span[aria-hidden="true"]') && child.querySelector('svg'));
            if (!indicator) {
                indicator = document.createElement('span');
                indicator.setAttribute('aria-hidden', 'true');
                indicator.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3"/><path d="M9 9 4 4m11 5 5-5M9 15l-5 5m11-5 5 5"/></svg>';
                trigger.append(indicator);
            }
            indicator.classList.add('fh-avatar-hover-indicator');
        });
    };

    installHoverAffordance();

    const updateZoom = () => {
        if (!dialog) return;
        const image = dialog.querySelector('.fh-avatar-lightbox__image');
        const zoomLevel = dialog.querySelector('[data-avatar-zoom-level]');
        const stage = dialog.querySelector('.fh-avatar-lightbox__stage');
        const maxImageSize = Math.max(120, Math.min(stage.clientWidth - 24, stage.clientHeight - 24));
        const baseImageSize = Math.min(280, maxImageSize / 1.5);
        image.style.width = `${Math.round(baseImageSize * zoom)}px`;
        zoomLevel.value = `${Math.round(zoom * 100)}%`;
        zoomLevel.textContent = `${Math.round(zoom * 100)}%`;
        dialog.querySelector('[data-avatar-zoom="out"]').disabled = zoom <= 1;
        dialog.querySelector('[data-avatar-zoom="in"]').disabled = zoom >= 1.5;
        dialog.querySelector('[data-avatar-zoom="reset"]').disabled = zoom === 1;
    };

    const close = () => {
        if (dialog?.open) dialog.close();
    };

    const getDialog = () => {
        if (dialog) return dialog;

        dialog = document.createElement('dialog');
        dialog.className = 'fh-avatar-lightbox';
        dialog.setAttribute('aria-label', 'Profile photo preview');
        dialog.innerHTML = '<div class="fh-avatar-lightbox__heading"><div><p class="fh-avatar-lightbox__eyebrow">PROFILE PHOTO</p><p class="fh-avatar-lightbox__caption">Use the controls to zoom in or out</p></div><button type="button" class="fh-avatar-lightbox__close" aria-label="Close profile photo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div><div class="fh-avatar-lightbox__stage"><img class="fh-avatar-lightbox__image" alt=""></div><div class="fh-avatar-lightbox__zoom" aria-label="Photo zoom controls"><button type="button" data-avatar-zoom="out" aria-label="Zoom out" title="Zoom out"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg></button><output data-avatar-zoom-level aria-live="polite">100%</output><button type="button" data-avatar-zoom="in" aria-label="Zoom in" title="Zoom in"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><button type="button" data-avatar-zoom="reset" class="fh-avatar-lightbox__reset">Reset</button></div>';
        const image = dialog.querySelector('img');

        dialog.addEventListener('click', (event) => {
            const zoomButton = event.target.closest('[data-avatar-zoom]');
            if (zoomButton) {
                if (zoomButton.dataset.avatarZoom === 'in') zoom = Math.min(1.5, zoom + .25);
                if (zoomButton.dataset.avatarZoom === 'out') zoom = Math.max(1, zoom - .25);
                if (zoomButton.dataset.avatarZoom === 'reset') zoom = 1;
                updateZoom();
                return;
            }
            if (event.target === dialog || event.target.closest('.fh-avatar-lightbox__close')) close();
        });
        dialog.addEventListener('close', () => {
            image.removeAttribute('src');
            zoom = 1;
            updateZoom();
            lastTrigger?.focus();
        });

        const style = document.createElement('style');
        style.textContent = `
            .fh-avatar-lightbox{position:fixed;inset:0;box-sizing:border-box;width:min(520px,calc(100vw - 32px));max-width:calc(100vw - 32px);max-height:calc(100vh - 32px);margin:auto;padding:16px;border:1px solid rgba(196,181,253,.24);border-radius:1.2rem;background:radial-gradient(ellipse at 50% 0,rgba(139,92,246,.16),transparent 58%),linear-gradient(155deg,#171422,#0d0c14 75%);color:#fff;overflow:auto;box-shadow:0 24px 76px rgba(0,0,0,.52),0 0 34px rgba(139,92,246,.1)}
            .fh-avatar-lightbox::backdrop{background:rgba(5,4,10,.56)}
            .fh-avatar-lightbox__heading{display:flex;align-items:center;justify-content:space-between;gap:.65rem;padding:2px 2px 12px}
            .fh-avatar-lightbox__eyebrow{margin:0;color:#c4b5fd;font-size:.67rem;font-weight:750;letter-spacing:.16em}
            .fh-avatar-lightbox__caption{margin:.3rem 0 0;color:#a7a2b3;font-size:.82rem}
            .fh-avatar-lightbox__stage{display:grid;height:440px;min-height:0;place-items:center;overflow:hidden;padding:8px;border:1px solid rgba(196,181,253,.1);border-radius:1rem;background:rgba(5,4,10,.34)}
            .fh-avatar-lightbox__image{display:block;width:280px;max-width:none;aspect-ratio:1;max-height:none;height:auto;flex:none;margin:0;border:3px solid #171422;border-radius:50%;background:#100d19;object-fit:cover;box-shadow:0 0 0 1px rgba(196,181,253,.55),0 0 0 5px rgba(139,92,246,.12),0 12px 30px rgba(0,0,0,.3);transition:width .16s ease}
            .fh-avatar-lightbox__zoom{display:grid;grid-template-columns:42px 52px 42px 68px;align-items:center;justify-content:center;gap:10px;margin:12px auto 0;width:100%}
            .fh-avatar-lightbox__zoom button{position:relative;display:block;box-sizing:border-box;width:42px;min-width:42px;height:42px;padding:0;border:1px solid rgba(196,181,253,.2);border-radius:.72rem;background:rgba(255,255,255,.055);color:#f4f0ff;line-height:0;cursor:pointer;transition:background .16s,border-color .16s}
            .fh-avatar-lightbox__zoom button svg{position:absolute;top:50%;left:50%;display:block;width:18px;height:18px;margin:0;fill:none;stroke:currentColor;stroke-width:2.25;stroke-linecap:round;stroke-linejoin:round;transform:translate(-50%,-50%);pointer-events:none}
            .fh-avatar-lightbox__zoom button:hover:not(:disabled){border-color:rgba(196,181,253,.52);background:rgba(139,92,246,.2)}
            .fh-avatar-lightbox__zoom button:focus-visible{outline:2px solid #c4b5fd;outline-offset:2px}
            .fh-avatar-lightbox__zoom button:disabled{cursor:not-allowed;opacity:.62}
            .fh-avatar-lightbox__zoom output{display:grid;width:52px;height:42px;place-items:center;color:#d8d1e7;font-size:.76rem;font-variant-numeric:tabular-nums;text-align:center}
            .fh-avatar-lightbox__zoom .fh-avatar-lightbox__reset{display:flex;box-sizing:border-box;width:68px;min-width:68px;height:42px;align-items:center;justify-content:center;padding:0 .4rem;margin:0;font-family:inherit;font-size:.74rem;font-weight:600;line-height:1;white-space:nowrap}
            .fh-avatar-lightbox__close{display:grid;flex:0 0 38px;box-sizing:border-box;width:38px;height:38px;padding:0;place-items:center;border:1px solid rgba(255,255,255,.14);border-radius:50%;background:rgba(255,255,255,.06);color:#e9e5f2;cursor:pointer;transition:background .18s,border-color .18s,transform .18s}
            .fh-avatar-lightbox__close:hover{transform:rotate(90deg);border-color:rgba(196,181,253,.48);background:rgba(139,92,246,.2)}
            .fh-avatar-lightbox__close:focus-visible{outline:2px solid #c4b5fd;outline-offset:3px}
            .fh-avatar-lightbox__close svg{display:block;width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round}
            :root[data-theme="light"] .fh-avatar-lightbox{border-color:rgba(124,58,237,.2);background:radial-gradient(ellipse at 50% 0,rgba(196,181,253,.3),transparent 62%),linear-gradient(155deg,#fff,#f7f5fc 78%);color:#1f2937;box-shadow:0 24px 76px rgba(15,23,42,.24),0 0 30px rgba(124,58,237,.1)}
            :root[data-theme="light"] .fh-avatar-lightbox::backdrop{background:rgba(15,23,42,.38)}
            :root[data-theme="light"] .fh-avatar-lightbox__eyebrow{color:#6d28d9}
            :root[data-theme="light"] .fh-avatar-lightbox__caption{color:#64748b}
            :root[data-theme="light"] .fh-avatar-lightbox__stage{border-color:#e9e3f3;background:rgba(255,255,255,.76)}
            :root[data-theme="light"] .fh-avatar-lightbox__image{border-color:#fff;background:#fff;box-shadow:0 0 0 1px rgba(124,58,237,.42),0 0 0 5px rgba(139,92,246,.1),0 12px 30px rgba(15,23,42,.14)}
            :root[data-theme="light"] .fh-avatar-lightbox__zoom button{border-color:#ddd6e8;background:#fff;color:#4b3b63}
            :root[data-theme="light"] .fh-avatar-lightbox__zoom button:hover:not(:disabled){border-color:#a78bfa;background:#f3edff}
            :root[data-theme="light"] .fh-avatar-lightbox__zoom output{color:#475569}
            :root[data-theme="light"] .fh-avatar-lightbox__close{border-color:#e2dbea;background:rgba(255,255,255,.78);color:#4b5563}
            :root[data-theme="light"] .fh-avatar-lightbox__close:hover{border-color:#c4b5fd;background:#f3edff;color:#5b21b6}
            [data-avatar-lightbox],[data-avatar-lightbox-trigger]{cursor:zoom-in}
            @media(max-width:768px){.fh-avatar-lightbox{width:min(400px,calc(100vw - 24px));max-width:calc(100vw - 24px);max-height:calc(100dvh - 24px);padding:13px}.fh-avatar-lightbox__stage{height:min(380px,calc(100dvh - 220px))}.fh-avatar-lightbox__zoom{grid-template-columns:36px 46px 36px 60px;gap:clamp(5px,2vw,8px)}.fh-avatar-lightbox__zoom button{width:36px;min-width:36px;height:36px}.fh-avatar-lightbox__zoom output{width:46px;height:36px;min-width:0}.fh-avatar-lightbox__zoom .fh-avatar-lightbox__reset{width:60px;min-width:60px;height:36px;padding-inline:.3rem}}
        `;
        document.head.append(style);
        document.body.append(dialog);
        updateZoom();
        return dialog;
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-avatar-lightbox], [data-avatar-lightbox-trigger]');
        if (!trigger) return;

        const sourceImage = trigger.matches('img')
            ? trigger
            : trigger.dataset.avatarTarget
                ? document.querySelector(trigger.dataset.avatarTarget)
                : null;
        const imageSource = trigger.dataset.avatarSrc || sourceImage?.currentSrc || sourceImage?.src;
        if (!imageSource) return;

        const preview = getDialog();
        lastTrigger = trigger;
        const image = preview.querySelector('img');
        image.src = imageSource;
        image.alt = sourceImage?.alt || trigger.dataset.avatarAlt || trigger.getAttribute('aria-label') || 'Profile picture';
        zoom = 1;
        if (!preview.open) preview.showModal();
        updateZoom();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dialog?.open) close();
    });
})();
