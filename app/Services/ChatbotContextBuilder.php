<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Content;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Merchandise;
use App\Models\Article;
use Illuminate\Support\Str;

class ChatbotContextBuilder
{
    public function forMessage(string $message): string
    {
        $terms = collect(preg_split('/[^\pL\pN]+/u', Str::lower($message)) ?: [])
            ->filter(fn (string $term) => mb_strlen($term) >= 3)
            ->reject(fn (string $term) => in_array($term, ['the', 'and', 'for', 'with', 'about', 'please', 'what', 'where', 'how', 'can', 'you', 'from', 'this', 'that'], true))
            ->unique()->take(5)->values();

        $matchTerms = static function ($query) use ($terms): void {
            if ($terms->isEmpty()) {
                $query->whereRaw('1 = 0');
                return;
            }
            foreach ($terms as $term) $query->orWhere('title', 'like', '%'.$term.'%');
        };

        $content = Content::query()->with('category:id,name,slug')->where('status', 'published')
            ->excludeAudioContent()
            ->where($matchTerms)->latest()->limit(6)->get(['id', 'title', 'slug', 'category_id']);

        $articles = Article::query()->where('status', 'published')->where($matchTerms)
            ->latest()->limit(5)->get(['id', 'title']);

        $products = Merchandise::query()->where('status', 'active')
            ->where($matchTerms)->latest()->limit(6)->get(['id', 'title', 'slug']);

        $events = Event::query()->upcoming()
            ->where($matchTerms)->orderBy('start_datetime')->limit(5)->get(['title', 'slug', 'city', 'start_datetime']);

        $faqs = Faq::published()->limit(8)->get(['question', 'answer']);
        $categories = Category::query()->where('status', 'active')->orderBy('name')->get(['name', 'slug']);

        return collect([
            'FanHub+ pages: Explore /explore; categories /categories; articles /articles; events /events; shop /merchandise; FAQs /faqs; feedback /contact; profile /profile.',
            'Available categories: '.$categories->map(fn ($category) => $category->name.' (/category/'.$category->slug.')')->implode(', '),
            'Matching published content: '.($content->isEmpty() ? 'none found for this question' : $content->map(fn ($item) => $item->title.' (/contents/'.$item->id.')'.($item->category ? ' — '.$item->category->name : ''))->implode('; ')),
            'Matching published articles: '.($articles->isEmpty() ? 'none found for this question' : $articles->map(fn ($article) => $article->title.' (/articles/'.$article->id.')')->implode('; ')),
            'Matching active shop inventory: '.($products->isEmpty() ? 'none found for this question' : $products->map(fn ($item) => $item->title.' (/merchandise/'.$item->slug.')')->implode('; ')),
            'Matching upcoming events: '.($events->isEmpty() ? 'none found for this question' : $events->map(fn ($item) => $item->title.' in '.$item->city.' on '.$item->start_datetime?->toDateString().' (/events/'.$item->slug.')')->implode('; ')),
            'Published FAQs: '.$faqs->map(fn ($faq) => $faq->question.' — '.Str::limit(strip_tags($faq->answer), 240))->implode('; '),
            'Privacy: no personal user profile, saved content, bookings, or account details have been supplied. Never infer or claim access to private account data.',
        ])->implode("\n");
    }
}
