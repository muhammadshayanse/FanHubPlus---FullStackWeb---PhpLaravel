(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ── Image lazy-load fade-in ──────────────────────────────────────────────
    document.querySelectorAll('img').forEach((img) => {
        if (img.complete) return;
        img.classList.add('fh-img-fade');
        img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
        img.addEventListener('error', () => img.classList.add('loaded'), { once: true });
    });

    if (reducedMotion) {
        // Make everything visible immediately
        document.querySelectorAll('[data-scroll-reveal], .fh-timeline-item, .fh-premium-footer').forEach(
            (el) => { el.classList.add('is-visible'); el.style.opacity = '1'; }
        );
        return;
    }

    // ── Scroll-reveal selector ───────────────────────────────────────────────
    const selector = [
        '[data-scroll-reveal]',
        'main.fh-app-main > section',
        'main.fh-app-main article',
        '.fh-home-page > section',
        '.fh-content-card',
        '.fh-card',
        '.fh-category-card',
        '.fh-merchandise-card',
        '.fh-event-card',
        '.fh-feature',
        '.fh-stat-card',
        '.fh-quick-action',
        '.fh-char-card',
        '.fh-related-card',
    ].join(',');

    const targets = new Set();

    const reveal = (element) => {
        if (!(element instanceof Element) || element.closest('.fh-admin')) return;
        if (element.matches(selector)) targets.add(element);
        element.querySelectorAll(selector).forEach((t) => targets.add(t));
    };

    reveal(document.documentElement);

    if (!('IntersectionObserver' in window)) {
        targets.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    // ── Main scroll-reveal observer ──────────────────────────────────────────
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -48px 0px', threshold: 0.07 });

    const observeTargets = () => {
        targets.forEach((element) => {
            if (element.classList.contains('fh-scroll-reveal')) return;
            const siblings = Array.from(element.parentElement?.children ?? [])
                .filter((s) => s.matches(selector));
            const idx = siblings.indexOf(element);
            element.style.setProperty('--fh-reveal-delay', `${Math.max(0, idx % 6) * 50}ms`);
            element.classList.add('fh-scroll-reveal');
            observer.observe(element);
        });
        targets.clear();
    };

    observeTargets();

    // ── Timeline items ───────────────────────────────────────────────────────
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (!entry.isIntersecting) return;
            setTimeout(() => entry.target.classList.add('is-visible'), i * 80);
            timelineObserver.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -32px 0px', threshold: 0.1 });

    document.querySelectorAll('.fh-timeline-item').forEach((el) => timelineObserver.observe(el));

    // ── Footer reveal ────────────────────────────────────────────────────────
    const footerObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            footerObserver.unobserve(entry.target);
        });
    }, { threshold: 0.05 });

    document.querySelectorAll('.fh-premium-footer').forEach((el) => footerObserver.observe(el));

    // ── Bookmark micro-interaction ───────────────────────────────────────────
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.fh-content-card__bookmark, .fh-card__add, .mylist-btn');
        if (!btn) return;
        btn.classList.remove('fh-bookmark-popped');
        // Force reflow
        void btn.offsetWidth;
        btn.classList.add('fh-bookmark-popped');
        btn.addEventListener('animationend', () => btn.classList.remove('fh-bookmark-popped'), { once: true });
    });

    // ── Star rating hover cascade ────────────────────────────────────────────
    document.querySelectorAll('label[for^="rating-"]').forEach((label) => {
        label.classList.add('fh-star-label');
    });

    // ── MutationObserver for dynamically added cards ─────────────────────────
    const mutations = new MutationObserver((records) => {
        records.forEach((record) => record.addedNodes.forEach((node) => {
            if (node instanceof Element) reveal(node);
        }));
        observeTargets();
        // Re-scan timeline items added dynamically
        document.querySelectorAll('.fh-timeline-item:not(.is-visible)').forEach(
            (el) => timelineObserver.observe(el)
        );
    });
    mutations.observe(document.body, { childList: true, subtree: true });
})();
