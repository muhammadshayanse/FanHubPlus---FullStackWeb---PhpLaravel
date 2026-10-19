<?php

namespace App\Services;

use App\Models\AnalyticsEvent;
use App\Models\ChatMessage;
use App\Models\Content;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Faq;
use App\Models\Feedback;
use App\Models\MyList;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AnalyticsService
{
    // â”€â”€ Feedback Stats â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Feedback totals by type and status, plus average resolution time.
     * Cached 10 minutes â€” these are expensive GROUP BY queries.
     */
    public function getFeedbackStats(Carbon $from, Carbon $to): array
    {
        $cacheKey = "analytics.feedback.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            // Count by type (bug/suggestion/general/report)
            $byType = Feedback::whereBetween('created_at', [$from, $to])
                ->selectRaw('type, COUNT(*) as total')
                ->groupBy('type')
                ->pluck('total', 'type');

            // Count by status (new/reviewed/resolved/dismissed)
            $byStatus = Feedback::whereBetween('created_at', [$from, $to])
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            // Average resolution time in hours: time from created_at â†’ updated_at for resolved items.
            // Calculate in PHP so the metric works on both MySQL and SQLite.
            $avgResolutionHours = Feedback::whereBetween('created_at', [$from, $to])
                ->where('status', 'resolved')
                ->get(['created_at', 'updated_at'])
                ->filter(fn (Feedback $feedback) => $feedback->created_at && $feedback->updated_at)
                ->map(fn (Feedback $feedback) => max(0, $feedback->created_at->diffInHours($feedback->updated_at)))
                ->avg();

            return [
                'by_type'              => $byType,
                'by_status'            => $byStatus,
                'avg_resolution_hours' => $avgResolutionHours ? round($avgResolutionHours, 1) : null,
                'total'                => $byType->sum(),
            ];
        });
    }

    /**
     * Daily feedback submission counts over the date range (for line chart).
     * Returns a Collection keyed by date string 'Y-m-d' â†’ count.
     */
    public function getFeedbackTrend(Carbon $from, Carbon $to): Collection
    {
        $cacheKey = "analytics.feedback_trend.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            $rows = Feedback::whereBetween('created_at', [$from, $to])
                ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
                ->groupBy('day')
                ->orderBy('day')
                ->pluck('total', 'day');

            // Fill in zero-count days so the chart has a continuous x-axis
            return $this->fillDateRange($from, $to, $rows);
        });
    }

    // â”€â”€ Chatbot Stats â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Chatbot usage stats:
     *  - total_conversations: distinct chat sessions with at least one user message
     *  - top_faqs: top 5 FAQ questions matched (from metadata.faq_id in analytics_events)
     *  - fallback_rate: % of bot replies that were fallback (no FAQ matched)
     *
     * Fallback detection: bot messages containing the contact support link are fallbacks.
     * We track this via analytics_events with event_type = 'chatbot_fallback'.
     */
    public function getChatbotStats(Carbon $from, Carbon $to): array
    {
        $cacheKey = "analytics.chatbot.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            // Total unique sessions that sent at least one message in range
            $totalConversations = ChatMessage::whereBetween('created_at', [$from, $to])
                ->where('sender', 'user')
                ->distinct('chat_session_id')
                ->count('chat_session_id');

            // Total bot replies in range
            $totalBotReplies = ChatMessage::whereBetween('created_at', [$from, $to])
                ->where('sender', 'bot')
                ->count();

            // Fallback replies = bot messages containing the contact support URL
            $fallbackCount = ChatMessage::whereBetween('created_at', [$from, $to])
                ->where('sender', 'bot')
                ->where('message', 'like', '%feedback%')
                ->count();

            // Fallback rate as a percentage
            $fallbackRate = $totalBotReplies > 0
                ? round(($fallbackCount / $totalBotReplies) * 100, 1)
                : 0;

            // Top 5 matched FAQs from analytics_events metadata. Aggregate in PHP
            // because JSON extraction functions differ between MySQL and SQLite.
            $faqHits = [];
            AnalyticsEvent::whereBetween('created_at', [$from, $to])
                ->where('event_type', 'chatbot_faq_matched')
                ->select(['id', 'metadata'])
                ->chunkById(1000, function ($events) use (&$faqHits): void {
                    foreach ($events as $event) {
                        $faqId = (int) data_get($event->metadata, 'faq_id');
                        if ($faqId > 0) $faqHits[$faqId] = ($faqHits[$faqId] ?? 0) + 1;
                    }
                });
            $topFaqHits = collect($faqHits)->sortDesc()->take(5);
            $matchedFaqs = Faq::whereIn('id', $topFaqHits->keys())->get()->keyBy('id');
            $topFaqs = $topFaqHits->map(fn ($hits, $faqId) => [
                'question' => $matchedFaqs->get($faqId)?->question ?? 'Unknown FAQ',
                'hits'     => $hits,
            ])->values();

            // Unmatched messages (fallback triggered) â€” last 50 for the insights table
            $unmatchedMessages = ChatMessage::whereBetween('created_at', [$from, $to])
                ->where('sender', 'bot')
                ->where('message', 'like', '%feedback%')
                ->with('session')
                ->latest('created_at')
                ->limit(50)
                ->get()
                ->map(function ($botMsg) {
                    // Find the user message that preceded this bot reply in the same session
                    $userMsg = ChatMessage::where('chat_session_id', $botMsg->chat_session_id)
                        ->where('sender', 'user')
                        ->where('id', '<', $botMsg->id)
                        ->latest('id')
                        ->value('message');
                    return [
                        'user_message' => $userMsg ?? '(unknown)',
                        'at'           => $botMsg->created_at,
                    ];
                });

            return [
                'total_conversations' => $totalConversations,
                'total_bot_replies'   => $totalBotReplies,
                'fallback_count'      => $fallbackCount,
                'fallback_rate'       => $fallbackRate,
                'top_faqs'            => $topFaqs,
                'unmatched_messages'  => $unmatchedMessages,
            ];
        });
    }

    /**
     * FAQ match frequency table â€” all FAQs with their hit count, sorted by most-used.
     */
    public function getFaqMatchStats(Carbon $from, Carbon $to): Collection
    {
        $cacheKey = "analytics.faq_matches.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            // Aggregate hits per faq_id from analytics_events in PHP for
            // consistent JSON handling across supported database drivers.
            $hits = [];
            AnalyticsEvent::whereBetween('created_at', [$from, $to])
                ->where('event_type', 'chatbot_faq_matched')
                ->select(['id', 'metadata', 'created_at'])
                ->chunkById(1000, function ($events) use (&$hits): void {
                    foreach ($events as $event) {
                        $faqId = (int) data_get($event->metadata, 'faq_id');
                        if ($faqId <= 0) continue;

                        $hits[$faqId] ??= ['hits' => 0, 'last_matched' => null];
                        $hits[$faqId]['hits']++;
                        if (! $hits[$faqId]['last_matched'] || $event->created_at > $hits[$faqId]['last_matched']) {
                            $hits[$faqId]['last_matched'] = $event->created_at;
                        }
                    }
                });
            $hits = collect($hits);

            // Join with all FAQs so zero-hit FAQs still appear
            return Faq::orderBy('sort_order')->get()->map(function ($faq) use ($hits) {
                $row = $hits->get($faq->id);
                return [
                    'id'           => $faq->id,
                    'question'     => $faq->question,
                    'hits'         => $row['hits'] ?? 0,
                    'last_matched' => $row['last_matched'] ?? null,
                    'is_published' => $faq->is_published,
                ];
            })->sortByDesc('hits')->values();
        });
    }

    // â”€â”€ Content Engagement â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Content engagement stats:
     *  - most_viewed: top 10 by views_count
     *  - most_listed: top 10 most added to My List
     *  - most_trailer_hover: top 10 trailer hover events from analytics_events
     */
    public function getContentEngagement(Carbon $from, Carbon $to): array
    {
        $cacheKey = "analytics.content.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            // Most viewed â€” views_count is a running total, not date-filtered
            $mostViewed = Content::where('status', 'published')
                ->orderByDesc('views_count')
                ->limit(10)
                ->get(['id', 'title', 'views_count']);

            // Most added to My List in date range
            $mostListed = MyList::whereBetween('added_at', [$from, $to])
                ->selectRaw('content_id, COUNT(*) as list_count')
                ->groupBy('content_id')
                ->orderByDesc('list_count')
                ->limit(10)
                ->with('content:id,title')
                ->get()
                ->map(fn($r) => [
                    'title'      => $r->content?->title ?? 'Deleted',
                    'list_count' => $r->list_count,
                ]);

            // Trailer hover events from analytics_events. Aggregate in PHP so
            // JSON extraction works on both MySQL and SQLite.
            $hoverHits = [];
            AnalyticsEvent::whereBetween('created_at', [$from, $to])
                ->where('event_type', 'trailer_hover')
                ->select(['id', 'metadata'])
                ->chunkById(1000, function ($events) use (&$hoverHits): void {
                    foreach ($events as $event) {
                        $contentId = (int) data_get($event->metadata, 'content_id');
                        if ($contentId > 0) $hoverHits[$contentId] = ($hoverHits[$contentId] ?? 0) + 1;
                    }
                });
            $trailerHoverHits = collect($hoverHits)->sortDesc()->take(10);
            $hoverContents = Content::whereIn('id', $trailerHoverHits->keys())->get()->keyBy('id');
            $trailerHovers = $trailerHoverHits->map(fn ($hoverCount, $contentId) => [
                'title'       => $hoverContents->get($contentId)?->title ?? 'Deleted',
                'hover_count' => $hoverCount,
            ])->values();

            return [
                'most_viewed'    => $mostViewed,
                'most_listed'    => $mostListed,
                'trailer_hovers' => $trailerHovers,
            ];
        });
    }

    // â”€â”€ Event Engagement â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Event RSVP stats:
     *  - most_rsvpd: top 10 events by total RSVP count
     *  - conversion_rate: % of 'interested' RSVPs that upgraded to 'going'
     *    (approximated as going_count / (going_count + interested_count) * 100)
     */
    public function getEventEngagement(Carbon $from, Carbon $to): array
    {
        $cacheKey = "analytics.events.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            // Most RSVP'd events in date range
            $mostRsvpd = EventRsvp::whereBetween('created_at', [$from, $to])
                ->selectRaw('event_id, COUNT(*) as rsvp_count,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as going_count,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as interested_count', ['going', 'interested'])
                ->groupBy('event_id')
                ->orderByDesc('rsvp_count')
                ->limit(10)
                ->with('event:id,title,start_datetime')
                ->get()
                ->map(fn($r) => [
                    'title'            => $r->event?->title ?? 'Deleted',
                    'date'             => $r->event?->start_datetime?->format('d M Y'),
                    'rsvp_count'       => $r->rsvp_count,
                    'going_count'      => $r->going_count,
                    'interested_count' => $r->interested_count,
                ]);

            // Overall conversion rate: going / (going + interested) across all RSVPs in range
            $totals = EventRsvp::whereBetween('created_at', [$from, $to])
                ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as going,
                    SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as interested', ['going', 'interested'])
                ->first();

            $total = ($totals->going ?? 0) + ($totals->interested ?? 0);
            $conversionRate = $total > 0
                ? round(($totals->going / $total) * 100, 1)
                : 0;

            return [
                'most_rsvpd'      => $mostRsvpd,
                'conversion_rate' => $conversionRate,
                'total_going'     => $totals->going ?? 0,
                'total_interested'=> $totals->interested ?? 0,
            ];
        });
    }

    // â”€â”€ Site Activity â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Daily unique sessions and page views over the date range.
     * Returns ['sessions' => Collection, 'page_views' => Collection] keyed by date.
     */
    public function getSiteActivity(Carbon $from, Carbon $to): array
    {
        $cacheKey = "analytics.activity.{$from->toDateString()}.{$to->toDateString()}";

        return Cache::remember($cacheKey, 600, function () use ($from, $to) {
            // Daily unique session_ids (proxy for daily active users)
            $sessions = AnalyticsEvent::whereBetween('created_at', [$from, $to])
                ->whereNotNull('session_id')
                ->selectRaw('DATE(created_at) as day, COUNT(DISTINCT session_id) as total')
                ->groupBy('day')
                ->orderBy('day')
                ->pluck('total', 'day');

            // Daily page_view events
            $pageViews = AnalyticsEvent::whereBetween('created_at', [$from, $to])
                ->where('event_type', 'page_view')
                ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
                ->groupBy('day')
                ->orderBy('day')
                ->pluck('total', 'day');

            return [
                'sessions'   => $this->fillDateRange($from, $to, $sessions),
                'page_views' => $this->fillDateRange($from, $to, $pageViews),
            ];
        });
    }

    // â”€â”€ Trending Content (homepage widget) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Most content_view + my_list_added events in last 7 days.
     * Used for the "Trending Now" homepage widget.
     * Cached 10 minutes.
     */
    public function getTrendingContent(int $limit = 6): Collection
    {
        return Cache::remember('analytics.trending', 600, function () use ($limit) {
            $from = now()->subDays(7);

            // Score = content_views + (my_list_adds * 3) â€” list adds weighted higher.
            // Aggregate in PHP so this works consistently on MySQL and SQLite.
            $scores = AnalyticsEvent::where('created_at', '>=', $from)
                ->whereIn('event_type', ['content_view', 'my_list_added'])
                ->get(['event_type', 'metadata'])
                ->map(function ($event) {
                    $contentId = data_get($event->metadata, 'content_id');

                    if (blank($contentId)) {
                        return null;
                    }

                    return [
                        'content_id' => (string) $contentId,
                        'score'      => $event->event_type === 'content_view' ? 1 : 3,
                    ];
                })
                ->filter()
                ->groupBy('content_id')
                ->map->sum('score')
                ->sortByDesc(fn ($score) => $score)
                ->take($limit)
                ->keys()
                ->map(fn ($contentId) => (int) $contentId)
                ->values();

            if ($scores->isEmpty()) {
                // Fallback: most viewed content overall
                return Content::with('category')
                    ->where('status', 'published')
                    ->whereNotIn('type', ['music', 'podcast'])
                    ->orderByDesc('views_count')
                    ->limit($limit)
                    ->get();
            }

            return Content::with('category')
                ->whereIn('id', $scores)
                ->where('status', 'published')
                ->whereNotIn('type', ['music', 'podcast'])
                ->get()
                ->sortBy(fn($c) => array_search($c->id, $scores->toArray()))
                ->values();
        });
    }

    // â”€â”€ CSV Export â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Build a flat array of rows for CSV export of the main dashboard.
     */
    public function exportDashboardCsv(Carbon $from, Carbon $to): array
    {
        $feedback = $this->getFeedbackStats($from, $to);
        $chatbot  = $this->getChatbotStats($from, $to);
        $events   = $this->getEventEngagement($from, $to);

        $rows = [['Section', 'Metric', 'Value']];

        foreach ($feedback['by_type'] as $type => $count) {
            $rows[] = ['Feedback', "Type: {$type}", $count];
        }
        foreach ($feedback['by_status'] as $status => $count) {
            $rows[] = ['Feedback', "Status: {$status}", $count];
        }
        $rows[] = ['Feedback', 'Avg Resolution (hours)', $feedback['avg_resolution_hours'] ?? 'N/A'];
        $rows[] = ['Chatbot', 'Total Conversations', $chatbot['total_conversations']];
        $rows[] = ['Chatbot', 'Fallback Rate (%)', $chatbot['fallback_rate']];
        $rows[] = ['Events', 'RSVP Conversion Rate (%)', $events['conversion_rate']];
        $rows[] = ['Events', 'Total Going', $events['total_going']];
        $rows[] = ['Events', 'Total Interested', $events['total_interested']];

        return $rows;
    }

    // â”€â”€ Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Fill a date-keyed collection with zeros for missing days.
     * Ensures charts always have a continuous x-axis.
     */
    private function fillDateRange(Carbon $from, Carbon $to, $data): Collection
    {
        $filled = collect();
        $cursor = $from->copy()->startOfDay();

        while ($cursor->lte($to)) {
            $key = $cursor->toDateString();
            $filled[$key] = $data[$key] ?? 0;
            $cursor->addDay();
        }

        return $filled;
    }
}
