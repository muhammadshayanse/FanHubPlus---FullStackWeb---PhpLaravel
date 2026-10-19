(() => {
    let dialog;
    let lastTrigger;

    const close = () => {
        if (!dialog?.open) return;
        dialog.close();
        lastTrigger?.focus();
    };

    const getDialog = () => {
        if (dialog) return dialog;

        dialog = document.createElement('dialog');
        dialog.className = 'fh-avatar-lightbox';
        dialog.setAttribute('aria-label', 'Profile picture preview');
        dialog.innerHTML = '<button type="button" class="fh-avatar-lightbox__close" aria-label="Close profile picture"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button><img class="fh-avatar-lightbox__image" alt="">';
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog || event.target.closest('.fh-avatar-lightbox__close')) close();
        });
        dialog.addEventListener('close', () => dialog.querySelector('img').removeAttribute('src'));

        const style = document.createElement('style');
        style.textContent = `
            .fh-avatar-lightbox{position:fixed;inset:0;box-sizing:border-box;width:max-content;max-width:calc(100vw - 24px);max-height:calc(100vh - 24px);padding:12px;border:1px solid rgba(196,181,253,.28);border-radius:1rem;background:#100d19;color:#fff;overflow:visible;box-shadow:0 24px 90px rgba(0,0,0,.65)}
            .fh-avatar-lightbox::backdrop{background:rgba(5,4,10,.88);backdrop-filter:blur(7px)}
            .fh-avatar-lightbox__image{display:block;max-width:min(calc(100vw - 48px),860px);max-height:min(calc(84vh - 24px),860px);width:auto;height:auto;margin:auto;border-radius:.75rem;object-fit:contain}
            .fh-avatar-lightbox__close{position:absolute;z-index:2;top:12px;right:12px;display:grid;box-sizing:border-box;width:40px;height:40px;padding:0;place-items:center;border:1px solid rgba(255,255,255,.35);border-radius:50%;background:#211936;color:#fff;cursor:pointer;box-shadow:0 4px 18px #0008;transition:background .18s,border-color .18s,box-shadow .18s}
            .fh-avatar-lightbox__close:hover{border-color:rgba(255,255,255,.65);background:#3b2c58;box-shadow:0 0 0 3px rgba(167,139,250,.2),0 4px 18px #0008}
            .fh-avatar-lightbox__close:focus-visible{outline:2px solid #c4b5fd;outline-offset:2px}
            .fh-avatar-lightbox__close svg{display:block;width:18px;height:18px;align-self:center;justify-self:center;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round}
            [data-avatar-lightbox],[data-avatar-lightbox-trigger]{cursor:zoom-in}
            @media(max-width:768px){.fh-avatar-lightbox{max-width:calc(100vw - 24px);max-height:calc(100dvh - 24px)}.fh-avatar-lightbox__image{max-width:calc(100vw - 48px);max-height:calc(78dvh - 24px)}}
        `;
        document.head.append(style);
        document.body.append(dialog);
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
        if (!preview.open) preview.showModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dialog?.open) close();
    });
})();
