const FhGlobalSearch = (() => {
    const modal = document.getElementById('fhGlobalSearch');
    if (!modal) return;

    const input = document.getElementById('fhGlobalSearchInput');
    const status = document.getElementById('fhGlobalSearchStatus');
    const results = document.getElementById('fhGlobalSearchResults');
    const closeButton = document.getElementById('fhGlobalSearchClose');
    const clearButton = document.getElementById('fhGlobalSearchClear');
    const destinations = document.getElementById('fhGlobalSearchDestinations');
    const historyPanel = document.getElementById('fhGlobalSearchHistory');
    const historyList = document.getElementById('fhGlobalSearchHistoryList');
    const historyClearButton = document.getElementById('fhGlobalSearchHistoryClear');
    const historyUrl = modal.dataset.searchHistoryUrl;
    const historyStorageKey = `fanhub.searchHistory.${modal.dataset.userId || 'guest'}`;
    let debounceTimer = null;
    let requestController = null;
    let lastFocused = null;
    let restoringFocus = false;
    let allItems = [];
    let activeFilter = 'all';
    let lastQuery = '';
    let savedHistory = [];

    function readLocalHistory() {
        try {
            const history = JSON.parse(localStorage.getItem(historyStorageKey) || '[]');
            return Array.isArray(history) ? history : [];
        } catch (_) {
            return [];
        }
    }

    function renderHistory(history) {
        savedHistory = history;
        historyList?.replaceChildren();
        const visibleHistory = !input.value.trim() ? history.slice(0, 8) : [];
        if (!historyPanel || !historyList) return;
        historyPanel.hidden = visibleHistory.length === 0;
        visibleHistory.forEach(item => {
            const query = typeof item === 'string' ? item : item.query;
            if (!query) return;
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'fh-global-search__history-item';
            button.textContent = query;
            button.addEventListener('click', () => {
                input.value = query;
                updateClearButton();
                filterDestinations(query);
                search();
                input.focus();
            });
            historyList.appendChild(button);
        });
        historyPanel.hidden = historyList.childElementCount === 0;
    }

    async function loadHistory() {
        if (modal.dataset.userId === 'guest') {
            renderHistory(readLocalHistory());
            return;
        }
        try {
            const response = await fetch(historyUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            if (!response.ok) return;
            const data = await response.json();
            renderHistory(Array.isArray(data.history) ? data.history : []);
        } catch (_) {
            // Search remains usable if history cannot be loaded.
        }
    }

    async function saveHistory(query) {
        const normalized = query.trim().toLocaleLowerCase();
        if (normalized.length < 2) return;
        if (modal.dataset.userId === 'guest') {
            const history = [query.trim(), ...readLocalHistory().filter(item => item.toLocaleLowerCase() !== normalized)].slice(0, 8);
            try { localStorage.setItem(historyStorageKey, JSON.stringify(history)); } catch (_) { /* Ignore unavailable storage. */ }
            renderHistory(history);
            return;
        }
        try {
            const response = await fetch(historyUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify({ q: query.trim() }),
                keepalive: true,
            });
            if (response.ok) loadHistory();
        } catch (_) {
            // A history save failure must not interrupt search.
        }
    }

    async function clearHistory() {
        if (modal.dataset.userId === 'guest') {
            try { localStorage.removeItem(historyStorageKey); } catch (_) { /* Ignore unavailable storage. */ }
            renderHistory([]);
            return;
        }
        try {
            const response = await fetch(historyUrl, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });
            if (response.ok) renderHistory([]);
        } catch (_) {
            // Leave the displayed history intact if clearing fails.
        }
    }

    function visibleLinks() {
        return [...modal.querySelectorAll('.fh-global-search__destinations a[href]:not([hidden]), .fh-global-search__item:not([hidden]) a[href]')];
    }

    function updateClearButton() {
        clearButton.hidden = !input.value;
    }

    function filterDestinations(query = '') {
        const term = query.trim().toLocaleLowerCase();
        let visible = 0;
        destinations?.querySelectorAll('[data-search-destination]').forEach(link => {
            const terms = `${link.textContent} ${link.dataset.searchTerms || ''}`.toLocaleLowerCase();
            link.hidden = Boolean(term) && !terms.includes(term);
            if (!link.hidden) visible++;
        });
        const label = destinations?.querySelector('.fh-global-search__destination-label');
        if (label) label.hidden = visible === 0;
    }

    function setFilter(filter) {
        activeFilter = filter;
        modal.querySelectorAll('[data-search-filter]').forEach(button => {
            const active = button.dataset.searchFilter === filter;
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        let shown = 0;
        results.querySelectorAll('.fh-global-search__item').forEach(row => {
            row.hidden = filter !== 'all' && row.dataset.type !== filter;
            if (!row.hidden) shown++;
        });

        if (allItems.length) {
            status.textContent = shown
                ? `${shown} ${filter === 'all' ? '' : `${filter} `}result${shown === 1 ? '' : 's'}${filter === 'all' ? '' : ` · ${allItems.length} total`}.`
                : `No ${filter} results. Choose another filter.`;
            status.dataset.state = shown ? 'results' : 'empty';
        }
    }

    function open(query = '') {
        const wasOpen = modal.classList.contains('is-open');
        if (!wasOpen) {
            lastFocused = document.activeElement;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            modal.inert = false;
            document.body.classList.add('fh-global-search-open');
            loadHistory();
        }

        if (typeof query === 'string' && query.trim()) {
            input.value = query.trim().slice(0, 80);
            updateClearButton();
            filterDestinations(input.value);
            renderHistory(savedHistory);
            window.clearTimeout(debounceTimer);
            window.setTimeout(() => {
                input.focus();
                search();
            }, wasOpen ? 0 : 20);
        } else {
            filterDestinations(input.value);
            window.setTimeout(() => input.focus(), 20);
        }
    }

    function close() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        modal.inert = true;
        document.body.classList.remove('fh-global-search-open');
        requestController?.abort();
        window.clearTimeout(debounceTimer);
        input.value = '';
        filterDestinations();
        results.replaceChildren();
        allItems = [];
        lastQuery = '';
        setFilter('all');
        updateClearButton();
        renderHistory(savedHistory);
        status.textContent = 'Type at least 2 characters to search.';
        status.dataset.state = 'idle';
        status.setAttribute('aria-busy', 'false');
        if (lastFocused instanceof HTMLElement) {
            restoringFocus = true;
            lastFocused.focus({ preventScroll: true });
            restoringFocus = false;
        }
    }

    function render(items) {
        const fragment = document.createDocumentFragment();
        items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'fh-global-search__item';
            row.dataset.type = String(item.type || '').toLowerCase();
            row.setAttribute('role', 'listitem');

            const link = document.createElement('a');
            link.className = 'fh-global-search__result';
            link.href = item.url;

            if (item.image) {
                const image = document.createElement('img');
                image.src = item.image;
                image.alt = '';
                image.loading = 'lazy';
                image.addEventListener('error', () => image.remove(), { once: true });
                link.appendChild(image);
            }

            const copy = document.createElement('span');
            copy.className = 'fh-global-search__copy';
            const title = document.createElement('strong');
            title.textContent = item.title || 'Untitled';
            const detail = document.createElement('span');
            detail.textContent = [item.type, item.category, item.detail].filter(Boolean).join(' · ');
            copy.append(title, detail);

            const arrow = document.createElement('span');
            arrow.className = 'fh-global-search__arrow';
            arrow.setAttribute('aria-hidden', 'true');
            arrow.textContent = '↗';
            link.append(copy, arrow);
            row.appendChild(link);
            fragment.appendChild(row);
        });
        results.replaceChildren(fragment);
        setFilter(activeFilter);
    }

    async function search() {
        const query = input.value.trim();
        filterDestinations(query);
        requestController?.abort();
        if (query.length < 2) {
            results.replaceChildren();
            allItems = [];
            lastQuery = '';
            status.textContent = query.length === 1
                ? 'Matching pages and categories are ready below. Type one more character for content results.'
                : 'Type to find content, or choose a page or category below.';
            status.dataset.state = 'idle';
            status.setAttribute('aria-busy', 'false');
            renderHistory(savedHistory);
            return;
        }

        requestController = new AbortController();
        lastQuery = query;
        allItems = [];
        results.replaceChildren();
        status.textContent = 'Searching…';
        status.dataset.state = 'loading';
        status.setAttribute('aria-busy', 'true');
        try {
            const url = new URL(modal.dataset.searchUrl, window.location.origin);
            url.searchParams.set('q', query);
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: requestController.signal,
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Search is temporarily unavailable.');
            allItems = Array.isArray(data.results) ? data.results : [];
            render(allItems);
            if (!allItems.length) status.textContent = 'No matches found. Try another search.';
            status.dataset.state = allItems.length ? 'results' : 'empty';
            status.setAttribute('aria-busy', 'false');
        } catch (error) {
            if (error.name !== 'AbortError') {
                status.textContent = error.message || 'Search is temporarily unavailable.';
                status.dataset.state = 'error';
                status.setAttribute('aria-busy', 'false');
            }
        }
    }

    document.querySelectorAll('[data-fh-search-form]').forEach(form => {
        const queryInput = form.querySelector('[data-fh-search-query]');
        form.querySelector('svg')?.addEventListener('click', () => {
            const query = queryInput?.value || '';
            if (query.trim().length >= 2) saveHistory(query);
            open(query);
        });
        queryInput?.addEventListener('focus', () => {
            if (!restoringFocus && !modal.classList.contains('is-open')) open(queryInput.value || '');
        });
        form.addEventListener('submit', event => {
            event.preventDefault();
            const query = queryInput?.value || '';
            if (query.trim().length >= 2) saveHistory(query);
            open(query);
        });
    });
    document.querySelectorAll('[data-fh-search-suggestion]').forEach(button => {
        button.addEventListener('click', () => {
            const query = button.dataset.fhSearchSuggestion || '';
            if (query.trim().length >= 2) saveHistory(query);
            open(query);
        });
    });
    closeButton?.addEventListener('click', close);
    input.addEventListener('input', () => {
        updateClearButton();
        renderHistory(savedHistory);
        filterDestinations(input.value);
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(search, 250);
    });
    input.addEventListener('keydown', event => {
        if (event.key === 'ArrowDown') {
            const first = visibleLinks()[0];
            if (first) { event.preventDefault(); first.focus(); }
        } else if (event.key === 'Enter') {
            window.clearTimeout(debounceTimer);
            const query = input.value.trim();
            if (query.length >= 2) saveHistory(query);
            if (input.value.trim().length >= 2 && input.value.trim() !== lastQuery) {
                event.preventDefault();
                search();
                return;
            }
            const first = visibleLinks()[0];
            if (first) { event.preventDefault(); first.click(); }
        }
    });
    clearButton?.addEventListener('click', () => {
        input.value = '';
        updateClearButton();
        allItems = [];
        lastQuery = '';
        results.replaceChildren();
        setFilter('all');
        status.textContent = 'Type at least 2 characters to search.';
        status.dataset.state = 'idle';
        status.setAttribute('aria-busy', 'false');
        filterDestinations();
        requestController?.abort();
        window.clearTimeout(debounceTimer);
        renderHistory(savedHistory);
        input.focus();
    });
    historyClearButton?.addEventListener('click', clearHistory);
    results.addEventListener('click', event => {
        if (event.target.closest('a[href]')) saveHistory(input.value.trim());
    });
    modal.querySelectorAll('[data-search-query]').forEach(button => {
        button.addEventListener('click', () => {
            input.value = button.dataset.searchQuery || '';
            saveHistory(input.value.trim());
            updateClearButton();
            window.clearTimeout(debounceTimer);
            search();
            input.focus();
        });
    });
    modal.querySelectorAll('[data-search-filter]').forEach(button => {
        button.addEventListener('click', () => setFilter(button.dataset.searchFilter || 'all'));
    });
    results.addEventListener('keydown', event => {
        if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
        const links = visibleLinks();
        if (!links.length) return;
        const current = links.indexOf(document.activeElement);
        let next = current;
        if (event.key === 'ArrowDown') next = current < 0 ? 0 : (current + 1) % links.length;
        if (event.key === 'ArrowUp') next = current < 0 ? links.length - 1 : (current - 1 + links.length) % links.length;
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = links.length - 1;
        event.preventDefault();
        links[next].focus();
    });
    modal.addEventListener('click', event => { if (event.target === modal) close(); });
    document.addEventListener('fh:open-global-search', event => open(event.detail?.query || ''));
    document.addEventListener('keydown', event => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            open();
        } else if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            close();
        } else if (event.key === 'Tab' && modal.classList.contains('is-open')) {
            const focusable = [...modal.querySelectorAll('button:not([hidden]), input, a[href]')]
                .filter(element => !element.disabled && element.getClientRects().length);
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
        }
    });

    return { open, close };
})();

window.FhGlobalSearch = FhGlobalSearch;
