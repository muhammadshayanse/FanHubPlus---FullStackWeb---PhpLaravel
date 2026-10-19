<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Content;
use App\Models\Article;
use App\Models\Event;
use App\Models\Merchandise;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $base = rtrim((string) config('app.url'), '/');

        return response("User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /dashboard\nDisallow: /profile\nDisallow: /profiles\nDisallow: /notifications\nDisallow: /bookmarks\nDisallow: /my-list\nDisallow: /my-messages\nDisallow: /chat/\nDisallow: /search/\nDisallow: /api/\nDisallow: /feedback/\nDisallow: /articles/create\nDisallow: /articles/*/edit\nDisallow: /resources\nDisallow: /events/*/ics\n\nSitemap: {$base}/sitemap.xml\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $base = rtrim((string) config('app.url'), '/');
        $urls = Cache::remember('seo:sitemap:v4:'.$base, now()->addHour(), function () use ($base) {
            // Only include pages that anonymous visitors and crawlers can open.
            // Sitemap URLs must resolve to useful, indexable pages.
            $urls = collect([
                ['loc' => $base.'/', 'lastmod' => now(), 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => $base.'/explore', 'lastmod' => now(), 'changefreq' => 'daily', 'priority' => '0.9'],
                ['loc' => $base.'/categories', 'lastmod' => now(), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => $base.'/events', 'lastmod' => now(), 'changefreq' => 'daily', 'priority' => '0.8'],
                ['loc' => $base.'/merchandise', 'lastmod' => now(), 'changefreq' => 'daily', 'priority' => '0.8'],
                ['loc' => $base.'/faqs', 'lastmod' => now(), 'changefreq' => 'monthly', 'priority' => '0.5'],
                ['loc' => $base.'/about', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.5'],
                ['loc' => $base.'/privacy-policy', 'lastmod' => null, 'changefreq' => 'yearly', 'priority' => '0.2'],
                ['loc' => $base.'/terms', 'lastmod' => null, 'changefreq' => 'yearly', 'priority' => '0.2'],
            ]);

            $remaining = max(0, 50000 - $urls->count());
            Article::query()->where('status', 'published')->orderByDesc('updated_at')->limit($remaining)->get(['id', 'updated_at'])
                ->each(function (Article $article) use ($urls, $base): void {
                    $urls->push(['loc' => $base.'/articles/'.$article->id, 'lastmod' => $article->updated_at, 'changefreq' => 'monthly', 'priority' => '0.7']);
                });

            $remaining = max(0, 50000 - $urls->count());
            Event::query()->upcoming()->orderByDesc('updated_at')->limit($remaining)->get(['slug', 'updated_at'])
                ->each(function (Event $event) use ($urls, $base): void {
                    $urls->push(['loc' => $base.'/events/'.$event->slug, 'lastmod' => $event->updated_at, 'changefreq' => 'weekly', 'priority' => '0.7']);
                });

            $remaining = max(0, 50000 - $urls->count());
            Merchandise::query()->where('status', 'active')->orderByDesc('updated_at')->limit($remaining)->get(['slug', 'updated_at'])
                ->each(function (Merchandise $merchandise) use ($urls, $base): void {
                    $urls->push(['loc' => $base.'/merchandise/'.$merchandise->slug, 'lastmod' => $merchandise->updated_at, 'changefreq' => 'weekly', 'priority' => '0.7']);
                });

            $remaining = max(0, 50000 - $urls->count());
            Category::query()->where('status', 'active')
                ->whereHas('contents', fn ($query) => $query->where('status', 'published')->whereNotIn('type', ['music', 'podcast']))
                ->orderBy('slug')->limit($remaining)->get(['slug', 'updated_at'])
                ->each(function (Category $category) use ($urls, $base): void {
                    $urls->push(['loc' => $base.'/category/'.$category->slug, 'lastmod' => $category->updated_at, 'changefreq' => 'weekly', 'priority' => '0.7']);
                });

            $remaining = max(0, 50000 - $urls->count());
            Content::query()->where('status', 'published')->whereNotIn('type', ['music', 'podcast'])
                ->orderByDesc('updated_at')->limit($remaining)->get(['id', 'updated_at'])
                ->each(function (Content $content) use ($urls, $base): void {
                    $urls->push(['loc' => $base.'/contents/'.$content->id, 'lastmod' => $content->updated_at, 'changefreq' => 'weekly', 'priority' => '0.7']);
                });

            return $urls;
        });

        return response()->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600, s-maxage=3600');
    }
}
