<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Content;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\AnalyticsEvent;
use App\Models\Merchandise;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date', 'required_with:to'],
            'to' => ['nullable', 'date', 'after_or_equal:from', 'required_with:from'],
        ]);
        $from = isset($filters['from']) ? \Illuminate\Support\Carbon::parse($filters['from'])->startOfDay() : now()->subDays(29)->startOfDay();
        $to = isset($filters['to']) ? \Illuminate\Support\Carbon::parse($filters['to'])->endOfDay() : now()->endOfDay();

        // Summary cards
        $summary = [
            'users'       => User::count(),
            'contents'    => Content::count(),
            'articles'    => Article::count(),
            'merchandise' => Merchandise::count(),
            'events'      => Event::count(),
            'feedback'    => Feedback::where('channel', 'contact')->where('status', 'new')->count(),
        ];

        // 1. User growth (registrations per day in range)
        $userGrowthByDate = User::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('date')->orderBy('date')
            ->pluck('total', 'date');
        $userGrowth = collect();
        $contentViews = collect();
        for ($day = $from->copy()->startOfDay(); $day->lte($to); $day->addDay()) {
            $key = $day->toDateString();
            $userGrowth->put($key, (int) $userGrowthByDate->get($key, 0));
        }

        // 2. Content by category
        $contentByCategory = Category::withCount('contents')->having('contents_count', '>', 0)->orderByDesc('contents_count')->get()
            ->map(fn($c) => ['label' => $c->name, 'value' => $c->contents_count]);
        $uncategorizedCount = Content::whereNull('category_id')->count();
        if ($uncategorizedCount > 0) {
            $contentByCategory->push(['label' => 'Uncategorized', 'value' => $uncategorizedCount]);
        }

        // 3. Most viewed content (top 10)
        $mostViewed = Content::select('title', 'views_count')->where('views_count', '>', 0)
            ->orderByDesc('views_count')->limit(10)->get()
            ->map(fn($c) => ['label' => str($c->title)->limit(30), 'value' => $c->views_count]);

        // 4. Ratings distribution (1–5)
        $ratingsDistribution = Rating::select('rating', DB::raw('COUNT(*) as total'))
            ->groupBy('rating')->orderBy('rating')
            ->pluck('total', 'rating');

        // Daily content view events reflect actual activity in the selected date range.
        $contentViewsByDate = AnalyticsEvent::query()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->where('event_type', 'content_view')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('date')->orderBy('date')
            ->pluck('total', 'date');
        for ($day = $from->copy()->startOfDay(); $day->lte($to); $day->addDay()) {
            $key = $day->toDateString();
            $contentViews->put($key, (int) $contentViewsByDate->get($key, 0));
        }

        return view('admin.dashboard.index', compact(
            'summary', 'userGrowth', 'contentByCategory',
            'mostViewed', 'ratingsDistribution', 'contentViews',
            'from', 'to'
        ));
    }
}
