@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
    'type' => null,
    'robots' => null,
    'structuredData' => null,
])

@php
    $route = request()->route();
    $routeName = $route?->getName() ?? '';
    $content = $route?->parameter('content');
    $article = $route?->parameter('article');
    $event = $route?->parameter('event');
    $merchandise = $route?->parameter('merchandise');
    $category = $route?->parameter('category');

    $pageTitle = $title ?: match (true) {
        $content instanceof \App\Models\Content => $content->title,
        $article instanceof \App\Models\Article => $article->title,
        $event instanceof \App\Models\Event => $event->title,
        $merchandise instanceof \App\Models\Merchandise => $merchandise->title,
        $category instanceof \App\Models\Category => $category->name.' Fandom',
        $routeName === 'home' => 'Discover Fandom Stories, Videos & Community',
        $routeName === 'explore' => 'Explore Fandom Videos, Reviews & Stories',
        $routeName === 'categories.index' => 'Explore Fandom Categories',
        $routeName === 'events.index' => 'Fandom Events & Conventions',
        $routeName === 'articles.index' => 'My Articles',
        $routeName === 'merchandise.index' => 'Fandom Merchandise & Collectibles',
        $routeName === 'faqs.index' => 'FanHub Plus FAQs',
        $routeName === 'contact.create' => 'Contact FanHub Plus Support',
        $routeName === 'about' => 'About FanHub Plus',
        $routeName === 'privacy-policy' => 'Privacy Policy',
        $routeName === 'terms' => 'Terms of Service',
        default => \Illuminate\Support\Str::headline($routeName ?: request()->path()),
    };
    $pageTitle = \Illuminate\Support\Str::limit(trim($pageTitle).' | '.config('app.name', 'FanHub Plus'), 65, '');

    $pageDescription = $description ?: match (true) {
        $content instanceof \App\Models\Content => \Illuminate\Support\Str::limit(trim(strip_tags((string) $content->body)), 160, ''),
        $article instanceof \App\Models\Article => \Illuminate\Support\Str::limit(trim(strip_tags((string) ($article->excerpt ?: $article->body))), 160, ''),
        $event instanceof \App\Models\Event => \Illuminate\Support\Str::limit(trim(strip_tags((string) $event->description)), 160, ''),
        $merchandise instanceof \App\Models\Merchandise => \Illuminate\Support\Str::limit(trim(strip_tags((string) $merchandise->description)), 160, ''),
        $category instanceof \App\Models\Category => \Illuminate\Support\Str::limit(trim(strip_tags((string) $category->description)), 160, ''),
        $routeName === 'home' => 'Discover fan-made videos, reviews, articles, events and fandom communities on FanHub Plus.',
        $routeName === 'explore' => 'Explore fan-made videos, reviews and stories across your favorite fandoms. Find something new on FanHub Plus.',
        $routeName === 'categories.index' => 'Browse anime, gaming, movies, manga, comics and more fandom categories on FanHub Plus.',
        $routeName === 'events.index' => 'Find fandom conventions, screenings and community events near you.',
        $routeName === 'articles.index' => 'Manage your published and draft articles on FanHub Plus.',
        $routeName === 'merchandise.index' => 'Browse fandom merchandise, collectibles and fan-made creations on FanHub Plus.',
        $routeName === 'faqs.index' => 'Get answers about FanHub Plus accounts, community features, events, merchandise and support.',
        $routeName === 'contact.create' => 'Contact the FanHub Plus support team, review help options and track a support request.',
        $routeName === 'privacy-policy' => 'Read how FanHub Plus handles your account information, privacy and site data.',
        $routeName === 'terms' => 'Review the terms for using FanHub Plus and participating in its fandom community.',
        default => 'Discover fandom stories, videos, reviews and community events on FanHub Plus.',
    };
    $pageDescription = \Illuminate\Support\Str::limit(trim(strip_tags($pageDescription)), 160, '');
    if ($pageDescription === '') {
        $pageDescription = 'Discover fandom stories, videos, reviews and community events on FanHub Plus.';
    }

    $pageImage = $image ?: match (true) {
        $content instanceof \App\Models\Content => $content->thumbnailUrl(),
        $article instanceof \App\Models\Article => $article->coverImageUrl(),
        $event instanceof \App\Models\Event => $event->coverImageUrl(),
        $merchandise instanceof \App\Models\Merchandise => $merchandise->imageUrl(),
        default => asset('images/fanhub-plus-logo.png'),
    };
    if ($pageImage && ! str_starts_with($pageImage, 'data:') && ! filter_var($pageImage, FILTER_VALIDATE_URL)) {
        $pageImage = url(ltrim($pageImage, '/'));
    }
    $canonicalBase = rtrim((string) config('app.url'), '/');
    $canonicalPath = trim((string) request()->path(), '/');
    $pageCanonical = $canonical ?: ($canonicalBase.'/'.($canonicalPath !== '' ? $canonicalPath : ''));
    $pageNumber = request()->query('page');
    if (! $canonical && is_scalar($pageNumber) && ctype_digit((string) $pageNumber) && (int) $pageNumber > 1) {
        $pageCanonical .= '?page='.(int) $pageNumber;
    }
    $isPrivate = request()->routeIs(
        'admin.*', 'dashboard', 'profile.*', 'profiles.*', 'bookmarks.*', 'notifications.*',
        'feedback.mine', 'contents.index', 'contents.create', 'contents.edit',
        'articles.index', 'articles.create', 'articles.store', 'articles.edit', 'articles.update', 'articles.destroy',
        'events.create', 'events.edit', 'events.ics', 'events.rsvp', 'events.filter', 'events.nearby',
        'merchandise.create', 'merchandise.edit',
        'resources.download', 'login', 'register', 'password.*', 'verification.*', 'email.*'
    ) || request()->routeIs('resources.*', 'faqs.search', 'contact.*')
        || (($content instanceof \App\Models\Content || $article instanceof \App\Models\Article)
        && ! ($content?->isPublished() ?? $article?->isPublished()));
    $robotsContent = $robots ?: ($isPrivate ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
    $openGraphType = $type ?: (($article instanceof \App\Models\Article || $content instanceof \App\Models\Content) ? 'article' : 'website');

    if (! $structuredData && $routeName === 'home') {
        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'Organization', '@id' => url('/').'#organization', 'name' => config('app.name', 'FanHub Plus'), 'url' => url('/'), 'logo' => asset('images/fanhub-plus-logo.png')],
                ['@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => config('app.name', 'FanHub Plus'), 'publisher' => ['@id' => url('/').'#organization'], 'potentialAction' => ['@type' => 'SearchAction', 'target' => route('explore').'?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
            ],
        ];
    } elseif (! $structuredData && $article instanceof \App\Models\Article && $article->isPublished()) {
        $structuredData = ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $article->title, 'description' => $pageDescription, 'image' => [$pageImage], 'datePublished' => $article->published_at?->toIso8601String(), 'dateModified' => $article->updated_at?->toIso8601String(), 'author' => ['@type' => 'Person', 'name' => $article->user?->displayName() ?? config('app.name')], 'publisher' => ['@type' => 'Organization', 'name' => config('app.name'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/fanhub-plus-logo.png')]], 'mainEntityOfPage' => $pageCanonical];
    } elseif (! $structuredData && $event instanceof \App\Models\Event) {
        $structuredData = ['@context' => 'https://schema.org', '@type' => 'Event', 'name' => $event->title, 'description' => $pageDescription, 'image' => [$pageImage], 'startDate' => $event->start_datetime?->toIso8601String(), 'endDate' => $event->end_datetime?->toIso8601String(), 'location' => ['@type' => 'Place', 'name' => $event->venue_name ?: $event->city, 'address' => ['@type' => 'PostalAddress', 'addressLocality' => $event->city, 'addressCountry' => $event->country]], 'url' => $pageCanonical];
    } elseif (! $structuredData && $merchandise instanceof \App\Models\Merchandise && $merchandise->isActive()) {
        $structuredData = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $merchandise->title, 'description' => $pageDescription, 'image' => [$pageImage], 'offers' => ['@type' => 'Offer', 'url' => $pageCanonical, 'price' => number_format((float) $merchandise->price, 2, '.', ''), 'priceCurrency' => $merchandise->currency, 'availability' => 'https://schema.org/InStock']];
    } elseif (! $structuredData && $content instanceof \App\Models\Content && $content->isPublished()) {
        $structuredData = ['@context' => 'https://schema.org', '@type' => 'CreativeWork', 'name' => $content->title, 'description' => $pageDescription, 'image' => [$pageImage], 'datePublished' => $content->created_at?->toIso8601String(), 'dateModified' => $content->updated_at?->toIso8601String(), 'genre' => $content->genre, 'url' => $pageCanonical];
    }
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta name="robots" content="{{ $robotsContent }}">
<meta name="googlebot" content="{{ $robotsContent }}">
<link rel="canonical" href="{{ $pageCanonical }}">
<meta property="og:site_name" content="{{ config('app.name', 'FanHub Plus') }}">
<meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
<meta property="og:type" content="{{ $openGraphType }}">
<meta property="og:url" content="{{ $pageCanonical }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:image" content="{{ $pageImage }}">
<meta property="og:image:alt" content="{{ $pageTitle }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
<meta name="twitter:image" content="{{ $pageImage }}">
@if($structuredData)
    <script type="application/ld+json">@json($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
@endif
