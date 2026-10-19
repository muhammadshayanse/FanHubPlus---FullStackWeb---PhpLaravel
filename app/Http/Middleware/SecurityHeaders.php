<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Origin-Agent-Cluster', '?1');

        // Restrict executable content and embedded resources to the app and
        // the CDN hosts currently used by maps, calendars, and chart pages.
        // Inline scripts/styles are still needed by existing Blade views.
        if (app()->environment('production')) {
            $response->headers->set('Content-Security-Policy', implode('; ', [
                "default-src 'self'",
                "base-uri 'self'",
                "object-src 'none'",
                "frame-ancestors 'self'",
                "form-action 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://unpkg.com/leaflet@1.9.4/dist/leaflet.js https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/index.global.min.js https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.15/index.global.min.js https://cdn.jsdelivr.net/npm/@fullcalendar/list@6.1.15/index.global.min.js https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js",
                "style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://unpkg.com https://cdn.jsdelivr.net https://cdn.ckeditor.com",
                "font-src 'self' data: https://fonts.bunny.net https://fonts.gstatic.com https://unpkg.com",
                "img-src 'self' data: blob: https:",
                "media-src 'self' data: blob: https:",
                "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com",
                "connect-src 'self'",
                "upgrade-insecure-requests",
            ]));
        }

        // Authenticated pages can contain account-specific information. Keep
        // browsers and shared proxies from reusing those responses after logout.
        if ($request->user()) {
            $response->headers->set('Cache-Control', 'private, no-store, no-cache, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        // Keep personal and administrative endpoints out of search indexes,
        // including non-HTML responses that cannot carry a meta robots tag.
        if ($request->routeIs(
            'admin.*', 'dashboard', 'profile.*', 'profiles.*', 'bookmarks.*', 'notifications.*',
            'feedback.mine', 'contents.index', 'contents.create', 'contents.edit',
            'articles.index', 'articles.create', 'articles.store', 'articles.edit', 'articles.update', 'articles.destroy',
            'events.create', 'events.edit', 'events.ics', 'events.rsvp',
            'events.filter', 'events.nearby', 'merchandise.create', 'merchandise.edit', 'resources.*',
            'chat.*', 'search.history.*', 'faqs.search', 'contact.*',
            'login', 'register', 'password.*', 'verification.*', 'email.*'
        )) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        if (app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
