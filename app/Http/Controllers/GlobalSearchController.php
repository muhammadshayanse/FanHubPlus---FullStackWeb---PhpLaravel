<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Content;
use App\Models\Event;
use App\Models\Merchandise;
use App\Models\SearchHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GlobalSearchController extends Controller
{
    public function history(Request $request): JsonResponse
    {
        return response()->json([
            'history' => SearchHistory::query()
                ->where('user_id', $request->user()->id)
                ->orderByDesc('last_searched_at')
                ->limit(8)
                ->get(['id', 'query', 'last_searched_at']),
        ]);
    }

    public function storeHistory(Request $request): JsonResponse
    {
        $validated = $request->validate(['q' => ['required', 'string', 'min:2', 'max:80']]);
        $term = trim($validated['q']);
        abort_if(mb_strlen($term) < 2, 422, 'Enter at least 2 characters to save a search.');
        $normalized = mb_strtolower($term);

        SearchHistory::query()->updateOrCreate(
            ['user_id' => $request->user()->id, 'normalized_query' => $normalized],
            ['query' => $term, 'last_searched_at' => now()]
        );

        $staleIds = SearchHistory::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('last_searched_at')
            ->orderByDesc('id')
            ->skip(10)
            ->take(1000)
            ->pluck('id');
        if ($staleIds->isNotEmpty()) {
            SearchHistory::query()->whereIn('id', $staleIds)->delete();
        }

        return response()->json(['saved' => true]);
    }

    public function clearHistory(Request $request): JsonResponse
    {
        SearchHistory::query()->where('user_id', $request->user()->id)->delete();

        return response()->json(['cleared' => true]);
    }

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:80'],
        ]);
        $term = trim($validated['q']);
        abort_if(mb_strlen($term) < 2, 422, 'Enter at least 2 characters to search.');
        $like = '%'.$term.'%';

        $contents = Content::query()->with('category')->where('status', 'published')->whereNotIn('type', ['music', 'podcast'])
            ->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('body', 'like', $like))
            ->orderByDesc('views_count')->limit(5)->get()
            ->map(fn (Content $item) => $this->result(
                'Content', $item->title, $item->category?->name ?? ucfirst((string) $item->type),
                route('contents.show', $item), $this->storedImage($item->thumbnail),
                $item->year ? (string) $item->year : Str::limit(strip_tags($item->body), 90)
            ));

        // Guests may use search only to discover playable content. Other site
        // sections become available after sign-in.
        if (! $request->user()) {
            return response()->json(['results' => $contents->values()]);
        }

        $articles = Article::query()->with('category')->where('status', 'published')
            ->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->orWhere('body', 'like', $like))
            ->orderByDesc('published_at')->limit(5)->get()
            ->map(fn (Article $item) => $this->result(
                'Article', $item->title, $item->category?->name ?? 'Editorial',
                route('articles.show', $item), $this->storedImage($item->cover_image), $item->excerpt
            ));

        $events = Event::query()->with('category')->where('start_datetime', '>=', now())
            ->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('description', 'like', $like)->orWhere('venue_name', 'like', $like)->orWhere('city', 'like', $like))
            ->orderBy('start_datetime')->limit(5)->get()
            ->map(fn (Event $item) => $this->result(
                'Event', $item->title, $item->category?->name ?? trim($item->city.', '.$item->country, ', '),
                route('events.show', $item), $this->storedImage($item->cover_image), $item->start_datetime?->format('d M Y, h:i A')
            ));

        $merchandise = Merchandise::query()->with('category')->where('status', 'active')
            ->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('description', 'like', $like))
            ->orderByDesc('views_count')->limit(5)->get()
            ->map(fn (Merchandise $item) => $this->result(
                'Merchandise', $item->title, $item->category?->name ?? $item->item_type ?? 'Shop',
                route('merchandise.show', $item), $this->storedImage($item->image), $item->formattedPrice()
            ));

        return response()->json([
            'results' => $contents->concat($articles)->concat($events)->concat($merchandise)->values(),
        ]);
    }

    private function result(string $type, string $title, string $category, string $url, ?string $image, ?string $detail): array
    {
        return [
            'type' => $type,
            'title' => $title,
            'category' => $category,
            'url' => $url,
            'image' => $image,
            'detail' => $detail ? Str::limit(trim(strip_tags($detail)), 100) : null,
        ];
    }

    private function storedImage(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') return null;
        if (\App\Support\ImageArtwork::isGeneratedSource($path)) return null;

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return in_array(strtolower((string) parse_url($path, PHP_URL_SCHEME)), ['http', 'https'], true) ? $path : null;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($normalized, 'storage/')) $normalized = substr($normalized, 8);
        return Storage::disk('public')->exists($normalized)
            ? route('media.public', ['path' => $normalized])
            : null;
    }
}
