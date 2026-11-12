<div id="fhGlobalSearch" class="fh-global-search" data-search-url="{{ route('search.global') }}" data-search-history-url="{{ route('search.history.index') }}" data-user-id="{{ auth()->id() ?? 'guest' }}" aria-hidden="true" inert>
    <div class="fh-global-search__dialog" role="dialog" aria-modal="true" aria-labelledby="fhGlobalSearchTitle">
        <div class="fh-global-search__heading">
            <div>
                <h2 id="fhGlobalSearchTitle">Search FanHub+</h2>
                <p>@auth Find content, articles, events and merchandise. @else Find videos and their categories. @endauth</p>
            </div>
            <button id="fhGlobalSearchClose" type="button" aria-label="Close search">&times;</button>
        </div>
        <div class="fh-global-search__input-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <input id="fhGlobalSearchInput" type="search" data-fh-search autocomplete="off" placeholder="@auth Search anything… @else Search videos… @endauth" aria-label="@auth Search all FanHub Plus @else Search videos @endauth" aria-controls="fhGlobalSearchResults">
            <button id="fhGlobalSearchClear" class="fh-global-search__clear" type="button" aria-label="Clear search" title="Clear search" hidden>&times;</button>
            <kbd>ESC</kbd>
        </div>
        <div class="fh-global-search__quick" aria-label="Quick searches">
            <span>Try</span>
            <button type="button" data-search-query="anime">Anime</button>
            <button type="button" data-search-query="movies">Movies</button>
            @auth
                <button type="button" data-search-query="events">Events</button>
                <button type="button" data-search-query="merch">Merch</button>
            @endauth
        </div>
        <section id="fhGlobalSearchHistory" class="fh-global-search__history" aria-label="Recent searches" hidden>
            <div class="fh-global-search__history-heading"><span>Recent searches</span><button id="fhGlobalSearchHistoryClear" type="button">Clear history</button></div>
            <div id="fhGlobalSearchHistoryList" class="fh-global-search__history-list"></div>
        </section>
        <nav class="fh-global-search__destinations" id="fhGlobalSearchDestinations" aria-label="Browse main pages and categories">
            <span class="fh-global-search__destination-label">Pages &amp; categories</span>
            <a href="{{ route('home') }}" data-search-destination data-search-terms="home homepage">Home</a>
            <a href="{{ route('explore') }}" data-search-destination data-search-terms="explore discover content">Explore</a>
            <a href="{{ route('categories.index') }}" data-search-destination data-search-terms="categories category all">Categories</a>
            @auth
                <a href="{{ route('articles.index') }}" data-search-destination data-search-terms="articles article stories blog">Articles</a>
                <a href="{{ route('events.index') }}" data-search-destination data-search-terms="events event">Events</a>
                <a href="{{ route('merchandise.index') }}" data-search-destination data-search-terms="shop merch merchandise store">Shop</a>
            @endauth
            @foreach (['Anime', 'Comics', 'Cosplay', 'Gaming', 'Manga', 'Movies', 'TV Series'] as $destinationCategory)
                <a href="{{ route('categories.show', \Illuminate\Support\Str::slug($destinationCategory)) }}" data-search-destination data-search-terms="{{ \Illuminate\Support\Str::lower($destinationCategory) }}">{{ $destinationCategory }}</a>
            @endforeach
        </nav>
        @auth
        <div class="fh-global-search__filters" role="group" aria-label="Filter search results">
            <button type="button" data-search-filter="all" aria-pressed="true">All</button>
            <button type="button" data-search-filter="content" aria-pressed="false">Content</button>
            <button type="button" data-search-filter="article" aria-pressed="false">Articles</button>
            <button type="button" data-search-filter="event" aria-pressed="false">Events</button>
            <button type="button" data-search-filter="merchandise" aria-pressed="false">Shop</button>
        </div>
        @endauth
        <p id="fhGlobalSearchStatus" class="fh-global-search__status" role="status" aria-live="polite">Type at least 2 characters to search.</p>
        <div id="fhGlobalSearchResults" class="fh-global-search__results" role="list"></div>
        <div class="fh-global-search__footer"><span>Searches published items only</span><span><kbd>Ctrl</kbd> <kbd>K</kbd> to open</span></div>
    </div>
</div>
