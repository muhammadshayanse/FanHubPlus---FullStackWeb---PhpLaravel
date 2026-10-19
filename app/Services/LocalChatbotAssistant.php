<?php

namespace App\Services;

use App\Models\Content;
use App\Models\Article;
use App\Models\Category;
use App\Models\Event;
use App\Models\Merchandise;
use Illuminate\Support\Str;

/** Local, database-backed replies used when no hosted AI provider is configured. */
class LocalChatbotAssistant
{
    public function __construct(private FaqMatcherService $faqs) {}

    /** Answer overview/count questions from the current published database records. */
    private function catalogOverviewReply(string $input): ?string
    {
        $text = Str::lower($input);
        $isOverviewQuestion = preg_match('/\b(how many|count|total|kitna|kitne|kitni|kya kya|kiya kiya|kon kon|list|show all|all items|all content|available|tamam|sab kuch|naam batao|names)\b/u', $text) === 1
            || preg_match('/\bwhat(?:\x27s| is)?\s+(?:in|on|available|inside)|\bkya\s+(?:hai|ha|available)\b/u', $text) === 1;
        if (! $isOverviewQuestion) {
            return null;
        }

        $romanUrdu = preg_match('/\b(ma|mein|kya|kiya|kitna|kitne|kitni|hai|hain|ha|tamam|batao|dikhao)\b/u', $text) === 1;
        $records = null;
        $recordCount = 0;
        $noun = 'items';
        $pageUrl = route('explore');

        if (preg_match('/\b(shop|merchandise|merch|store|product|products|items?)\b/u', $text)) {
            $noun = $romanUrdu ? 'active shop items' : 'active shop items';
            $pageUrl = route('merchandise.index');
            $query = Merchandise::query()->where('status', 'active')->orderBy('title');
            $recordCount = (clone $query)->count();
            $records = $query->limit(25)->get()
                ->map(fn (Merchandise $item) => [
                    'title' => $item->title,
                    'url' => route('merchandise.show', $item),
                    'detail' => $item->formattedPrice(),
                ]);
        } elseif (preg_match('/\b(explore|videos?|content|titles?|anime|manga|movies?|films?|series)\b/u', $text)) {
            $noun = 'published titles';
            $pageUrl = route('explore');
            $query = Content::query()->with('category')
                ->where('status', 'published')->whereNotIn('type', ['music', 'podcast'])
                ->orderBy('title');
            $recordCount = (clone $query)->count();
            $records = $query->limit(25)->get(['id', 'category_id', 'title', 'genre', 'year', 'type'])
                ->map(fn (Content $item) => [
                    'title' => $item->title,
                    'url' => route('contents.show', $item),
                    'detail' => collect([$item->category?->name, $item->year])->filter()->implode(' · '),
                ]);
        } elseif (preg_match('/\b(categories|category|genres?)\b/u', $text)) {
            $noun = 'active categories';
            $pageUrl = route('categories.index');
            $query = Category::query()->where('status', 'active')->orderBy('name');
            $recordCount = (clone $query)->count();
            $records = $query->limit(25)->get()
                ->map(fn (Category $category) => [
                    'title' => $category->name,
                    'url' => route('categories.show', $category->slug),
                    'detail' => null,
                ]);
        } elseif (preg_match('/\b(events?|meetups?|conventions?)\b/u', $text)) {
            $noun = 'upcoming events';
            $pageUrl = route('events.index');
            $query = Event::upcoming()->orderBy('start_datetime');
            $recordCount = (clone $query)->count();
            $records = $query->limit(25)->get()
                ->map(fn (Event $event) => [
                    'title' => $event->title,
                    'url' => route('events.show', $event),
                    'detail' => $event->start_datetime?->timezone(config('app.timezone'))->format('M j, Y'),
                ]);
        } elseif (preg_match('/\b(articles?|stories|blogs?)\b/u', $text)) {
            $noun = 'published articles';
            $pageUrl = route('articles.index');
            $query = Article::query()->where('status', 'published')->orderByDesc('published_at');
            $recordCount = (clone $query)->count();
            $records = $query->limit(25)->get()
                ->map(fn (Article $article) => [
                    'title' => $article->title,
                    'url' => route('articles.show', $article),
                    'detail' => $article->published_at?->format('M j, Y'),
                ]);
        }

        if ($records === null) {
            return null;
        }

        $count = $recordCount;
        $shown = $records;
        if ($count === 0) {
            return $romanUrdu
                ? "Abhi {$noun} koi listed nahi. Naye records add hote hi yahan update ho jayenge. [Page kholen]({$pageUrl})."
                : "There are no {$noun} listed right now. This answer updates automatically when new records are added. [Open the page]({$pageUrl}).";
        }

        $list = $shown->map(fn (array $item) => '- ['.$item['title'].']('.$item['url'].')'.($item['detail'] ? ' — '.$item['detail'] : ''))->implode("\n");
        $more = $count > $shown->count()
            ? ($romanUrdu ? "\n\nYeh pehle {$shown->count()} names hain; total count {$count} hai." : "\n\nShowing the first {$shown->count()} names; the total is {$count}.")
            : '';

        return $romanUrdu
            ? "Abhi {$count} {$noun} hain:\n\n{$list}{$more}\n\n[Saari listings page par dekhein]({$pageUrl})."
            : "There are {$count} {$noun} right now:\n\n{$list}{$more}\n\n[Browse all listings]({$pageUrl}).";
    }

    /** Return a database-backed shop answer when the message names or asks about an item. */
    public function shopProductReply(string $input): ?string
    {
        $text = Str::lower($input);
        if ($catalogReply = $this->catalogOverviewReply($input)) {
            return $catalogReply;
        }
        $romanUrdu = preg_match('/\b(kahan|kaha|kidhar|hai|hain|ha|ma|mein|meri|mujhe|mujha|koi|kya|kitna|kitne|kitni|ka|ki|ke|naam|nam|mila|milay|batao|dikhao)\b/u', $text) === 1;
        $hasShopKeyword = preg_match('/\b(shop|merchandise|merch|store|product|item|buy|purchase)\b/u', $text) === 1;
        $asksForItem = preg_match('/\b(do you have|have you got|is there|any|looking for|named|called)\b/u', $text) === 1
            || preg_match('/\b(naam|nam)\b.*\b(ha|hai|hain)\b/u', $text) === 1
            || preg_match('/\bka\b.*\b(ha|hai|hain)\b/u', $text) === 1;

        $noise = [
            'shop', 'merchandise', 'merch', 'store', 'product', 'item', 'buy', 'purchase',
            'have', 'has', 'got', 'any', 'the', 'a', 'an', 'is', 'there', 'do', 'you',
            'looking', 'for', 'named', 'called', 'sell', 'selling', 'available', 'name',
            'naam', 'nam', 'kya', 'koi', 'ka', 'ki', 'ke', 'hai', 'hain', 'ha', 'ma',
            'mein', 'par', 'kuch', 'koch', 'mila', 'milay', 'batao', 'dikhao', 'link',
            'url', 'please',
        ];
        $words = collect(preg_split('/[^\pL\pN]+/u', $text) ?: [])
            ->reject(fn ($word) => in_array($word, $noise, true))
            ->filter(fn ($word) => mb_strlen($word) >= 3)
            ->unique()->take(5)->values();

        // Keep a general anime/content recommendation from being mistaken for
        // a product-name search merely because a shop listing has a matching tag.
        $otherCatalogIntent = preg_match('/\b(recommend|recommendation|suggest|anime|manga|movie|movies|film|series|video|content|article|event|category|genre|watch|read)\b/u', $text) === 1;
        if ($otherCatalogIntent && ! $hasShopKeyword && ! $asksForItem) {
            return null;
        }

        if ($words->isNotEmpty()) {
            // Roman Urdu commonly attaches the possessive "a" to the name.
            $searchTerms = $words->flatMap(fn ($word) => [$word, preg_replace('/a$/u', '', $word)])
                ->filter(fn ($word) => mb_strlen($word) >= 3)->unique()->values();
            $items = Merchandise::query()->with('category')->where('status', 'active')
                ->where(function ($query) use ($searchTerms) {
                    foreach ($searchTerms as $word) {
                        $query->orWhere('title', 'like', '%' . $word . '%')
                            ->orWhereHas('tags', fn ($tags) => $tags->where('name', 'like', '%' . $word . '%'));
                    }
                })->orderByDesc('views_count')->limit(30)->get();

            // Prefer listings that match more of the actual name, rather than
            // letting popularity hide the exact item when a person has a two-part name.
            $items = $items->sortByDesc(fn (Merchandise $item) => $words->sum(
                fn ($word) => str_contains(Str::lower($item->title), $word) ? 1 : 0
            ))->take(5)->values();

            if ($items->isNotEmpty()) {
                $list = $items->map(fn (Merchandise $item) => '- [' . $item->title . '](' . route('merchandise.show', $item) . ')' . ($item->category ? ' - ' . $item->category->name : '') . ' - ' . $item->formattedPrice())->implode("\n");
                return $romanUrdu
                    ? "Shop mein yeh matching items available hain:\n\n{$list}\n\nKisi item par click karke details dekhein, ya tamam items [Shop page](" . route('merchandise.index') . ") par kholen."
                    : "I found these matching shop items:\n\n{$list}\n\nOpen an item for its details, or browse the full [Shop page](" . route('merchandise.index') . ').';
            }
        }

        if ($hasShopKeyword || $asksForItem) {
            if ($words->isNotEmpty()) {
                return $romanUrdu
                    ? 'Shop mein is naam ka koi active item nahi mila. Tamam available items [Shop](' . route('merchandise.index') . ') par dekhein.'
                    : 'I could not find an active shop item with that name. Browse the available items in the [Shop](' . route('merchandise.index') . ').';
            }

            if (preg_match('/\b(link|url|page|open|where|kahan|kaha|kidhar|dikhao|bhejo|do|du)\b/u', $text)) {
                return $romanUrdu
                    ? '[Shop page](' . route('merchandise.index') . ') par tamam available merchandise dekhein.'
                    : 'Browse all available merchandise on the [Shop page](' . route('merchandise.index') . ').';
            }
        }

        return null;
    }

    public function reply(string $input): string
    {
        $text = Str::lower($input);
        if ($catalogReply = $this->catalogOverviewReply($input)) {
            return $catalogReply;
        }
        if ($shopReply = $this->shopProductReply($input)) {
            return $shopReply;
        }
        $romanUrdu = preg_match('/\b(kahan|kaha|kidhar|hai|hain|ha|meri|mera|mujhe|mujha|kaise|kese|banau|banegi|karsakta|karsakti|chahiye|batao|dikhao|karo|koi|konsa|konsi|konse|kaun|kya|kyun|acha|achha|raha|rahe|rahi|mila|milay|doun|dedo)\b/u', $text) === 1;

        // Search live shop listings by name so the assistant never claims an
        // item exists without a real, currently available listing to link to.
        if (preg_match('/\b(shop|merchandise|merch|store|product|item|buy|purchase)\b/u', $text)) {
            $shopWords = collect(preg_split('/[^\pL\pN]+/u', $text) ?: [])
                ->reject(fn ($word) => in_array($word, ['shop', 'merchandise', 'merch', 'store', 'product', 'item', 'buy', 'purchase', 'have', 'has', 'got', 'any', 'the', 'a', 'an', 'is', 'there', 'do', 'you', 'sell', 'selling', 'available', 'name', 'named', 'called', 'naam', 'nam', 'kya', 'koi', 'ka', 'ki', 'ke', 'hai', 'hain', 'ha', 'ma', 'mein', 'par', 'kuch', 'koch', 'mila', 'milay', 'batao', 'dikhao', 'link', 'url', 'please'], true))
                ->filter(fn ($word) => mb_strlen($word) >= 2)
                ->unique()->take(5)->values();

            if ($shopWords->isNotEmpty()) {
                // Roman Urdu often attaches the possessive suffix to a name
                // (for example, "Wasiqa" meaning "Wasiq ka").
                $searchTerms = $shopWords->flatMap(fn ($word) => [$word, preg_replace('/a$/u', '', $word)])
                    ->filter(fn ($word) => mb_strlen($word) >= 2)->unique()->values();
                $items = Merchandise::query()->with('category')->where('status', 'active')
                    ->where(function ($query) use ($searchTerms) {
                        foreach ($searchTerms as $word) {
                            $query->orWhere('title', 'like', '%' . $word . '%')
                                ->orWhereHas('tags', fn ($tags) => $tags->where('name', 'like', '%' . $word . '%'));
                        }
                    })->orderByDesc('views_count')->limit(5)->get();

                if ($items->isNotEmpty()) {
                    $list = $items->map(fn (Merchandise $item) => '- [' . $item->title . '](' . route('merchandise.show', $item) . ')' . ($item->category ? ' — ' . $item->category->name : ''))->implode("\n");
                    return $romanUrdu
                        ? "Shop mein yeh matching items available hain:\n\n{$list}\n\nKisi item par click karke details dekhein."
                        : "I found these matching items in the shop:\n\n{$list}\n\nOpen an item to see its details.";
                }

                return $romanUrdu
                    ? 'Shop mein is naam ka koi active item nahi mila. Aap [Shop](' . route('merchandise.index') . ') par tamam available items dekh sakte hain.'
                    : 'I could not find an active shop item with that name. You can browse all available items in the [Shop](' . route('merchandise.index') . ').';
            }

            if (preg_match('/\b(link|url|page|open|where|kahan|kaha|kidhar|dikhao|bhejo|do|du)\b/u', $text)) {
                return $romanUrdu
                    ? '[Shop page](' . route('merchandise.index') . ') par tamam available merchandise dekhein.'
                    : 'Browse all available merchandise on the [Shop page](' . route('merchandise.index') . ').';
            }
        }

        if (preg_match('/\b(don\x27t want to watch|do not want to watch|not in the mood to watch|nothing to watch|nahi dekhna|nahin dekhna|kuch nahi dekhna|koch nahi dekhna|dekhne ka mood nahi|dekhna nahi chahta|dekhna nahi chahti)\b/u', $text)) {
            return $romanUrdu
                ? 'Samajh gaya—abhi aap kuch dekhna nahi chahte, is liye main recommendations nahi dunga. Jab kisi aur cheez mein help chahiye ho, pooch lena.'
                : 'Got it—you are not looking for something to watch right now, so I will not suggest anything. If you need help with another FanHub+ feature, just ask.';
        }

        if (preg_match('/\b(are you crazy|you crazy|what is wrong with you|that makes no sense|wrong answer|yeh kya jawab|kya bakwas|pagal ho)\b/u', $text)) {
            return $romanUrdu
                ? 'Maaf kijiye, meri pichli reply aapke sawal se match nahi hui. Aap jo poochna chahte hain dobara bata dein—main seedha usi ka jawab dunga.'
                : 'Sorry, my last reply missed what you meant. Tell me what you were asking, and I will answer that directly.';
        }

        // Handle common site-navigation tasks even if no hosted AI provider is available.
        if (preg_match('/\b(create|make|new|sign ?up|register|account|id)\b/u', $text)
            && preg_match('/\b(account|id|register|sign ?up|create|make|ban\p{L}*)\b/u', $text)) {
            return $romanUrdu
                ? 'FanHub+ account banane ke liye [Sign up page](' . route('register') . ') kholen, apna naam, email aur password dein. Pehle se account hai? [Yahan login karein](' . route('login') . ').'
                : 'Create your FanHub+ account from the [Sign up page](' . route('register') . '). Add your name, email, and password, then sign in. Already registered? [Log in here](' . route('login') . ').';
        }

        $pageLinks = [
            '/\b(login|log in|sign in|signin)\b/u' => ['Sign in', route('login')],
            '/\b(register|sign up|signup|create account|new account)\b/u' => ['Create account', route('register')],
            '/\\b(shop|merchandise|merch|store)\\b/u' => ['Shop', route('merchandise.index')],
            '/\\b(events?|meetups?|conventions?)\\b/u' => ['Events', route('events.index')],
            '/\\b(categories|category|genres?)\\b/u' => ['Categories', route('categories.index')],
            '/\\b(articles?|stories|blogs?)\\b/u' => ['Articles', route('articles.index')],
            '/\\b(faqs?|frequently asked questions)\\b/u' => ['FAQs', route('faqs.index')],
            '/\\b(feedback|contact|support)\\b/u' => ['Contact support', route('contact.create')],
            '/\\b(bookmarks?|saved items?)\\b/u' => ['Bookmarks', auth()->check() ? route('bookmarks.index') : route('login')],
            '/\\b(profile|account settings|profile picture|avatar)\\b/u' => ['My Profile', auth()->check() ? route('profile.edit') : route('login')],
            '/\\b(explore|videos?|content|anime|manga|movies?)\\b/u' => ['Explore', route('explore')],
        ];
        $wantsPageLink = preg_match('/\b(link|url|page|open|show|take me|where|find|navigate|go to|want|need|chahiye|kahan|kaha|kidhar|dikhao|bhejo|batao)\b/u', $text) === 1;
        foreach ($pageLinks as $pattern => [$label, $url]) {
            if (preg_match($pattern, $text) && $wantsPageLink) {
                return $romanUrdu
                    ? 'Yeh raha [' . $label . ' ka page](' . $url . ') — link par click karein.'
                    : 'Here is the [ ' . $label . ' page ](' . $url . '). Click the link to open it.';
            }
        }

        if (preg_match('/\b(bookings?|rsvp|reserved|attending|going|event reservation)\b/u', $text)) {
            if (auth()->check()) {
                $rsvps = auth()->user()->eventRsvps()->with('event')->latest('created_at')->limit(5)->get();
                if ($rsvps->isNotEmpty()) {
                    $items = $rsvps->map(fn ($rsvp) => '- [' . $rsvp->event->title . '](' . route('events.show', $rsvp->event) . ') — ' . ucfirst($rsvp->status))->implode("\n");
                    return $romanUrdu
                        ? "Aapki recent event bookings/RSVPs:\n\n{$items}\n\nMazeed events dekhne ke liye [Events page](" . route('events.index') . ') kholen.'
                        : "Your recent event RSVPs are:\n\n{$items}\n\nBrowse all [Events](" . route('events.index') . ') to manage an RSVP.';
                }
                return $romanUrdu
                    ? 'Aapke account par abhi event booking nahi mili. [Events page](' . route('events.index') . ') par event khol kar Going ya Interested select karein.'
                    : 'I could not find any event RSVPs on your account yet. Browse [Events](' . route('events.index') . ') and choose Going or Interested on an event to RSVP.';
            }
            return $romanUrdu
                ? '[Login](' . route('login') . ') karke [Events](' . route('events.index') . ') par jayein, event kholen aur Going ya Interested dabayein. Booking aapke account mein save hogi.'
                : 'Sign in to RSVP to an event. Browse [Events](' . route('events.index') . '), open an event, and select Going or Interested. RSVPs are saved to your account.';
        }

        if (preg_match('/\b(profile|edit my details|change password|password|my account)\b/u', $text)) {
            return auth()->check()
                ? ($romanUrdu ? 'Account details aur password [My Profile](' . route('profile.edit') . ') par update karein. Saved items [Bookmarks](' . route('bookmarks.index') . ') mein hain.' : 'Update your account details and password on [My Profile](' . route('profile.edit') . '). Your saved items are under [Bookmarks](' . route('bookmarks.index') . ').')
                : ($romanUrdu ? 'Profile manage karne ke liye pehle [login](' . route('login') . ') karein ya [account banayein](' . route('register') . ').' : 'Sign in to manage your profile. [Log in](' . route('login') . ') or [create an account](' . route('register') . ').');
        }

        if (preg_match('/\b(bookmarks?|saved|save for later|my list)\b/u', $text)) {
            return auth()->check()
                ? ($romanUrdu ? 'Aapka saved content [Bookmarks page](' . route('bookmarks.index') . ') par hai. Content card ya page par bookmark icon dabakar save karein.' : 'Your saved content is on the [Bookmarks page](' . route('bookmarks.index') . '). Use the bookmark button on a content card or its page to save it.')
                : 'Sign in to save content to your [Bookmarks](' . route('login') . ').';
        }

        if (preg_match('/\b(contact|message admin|send feedback|report a problem)\b/u', $text)) {
            return $romanUrdu
                ? '[Contact support](' . route('contact.create') . ') par private request bhejein. Uska jawab [My Messages](' . (auth()->check() ? route('feedback.mine') : route('login')) . ') mein milega. Public comments har content page ke neeche likhe ja sakte hain.'
                : 'Send a private request through [Contact support](' . route('contact.create') . '). Public comments and FanHub+ replies appear below each content page.';
        }

        if (preg_match('/\b(rate|rating|review|comment|comments|stars?)\b/u', $text)) {
            return auth()->check()
                ? ($romanUrdu
                ? 'Content ka page kholen aur neeche Comments section mein public comment likhein. Star rating alag se di ja sakti hai. Content [Explore](' . route('explore') . ') mein milega.'
                    : 'Open a content page to post a public comment. Star ratings are separate. Browse titles on [Explore](' . route('explore') . ').')
                : ($romanUrdu
                    ? 'Comment karne ke liye [login](' . route('login') . ') karein, phir [Explore](' . route('explore') . ') se content khol kar neeche comment likhein.'
                    : 'Sign in, open a title from [Explore](' . route('explore') . '), then post a comment below its detail page.');
        }

        if (preg_match('/\b(search|find content|filter|genre|category)\b/u', $text)) {
            return $romanUrdu
                ? 'Upar navigation mein Search use karein, ya [Explore](' . route('explore') . ') aur [Categories](' . route('categories.index') . ') se content browse karein.'
                : 'Use Search in the top navigation, or browse and filter titles on [Explore](' . route('explore') . ') and [Categories](' . route('categories.index') . ').';
        }

        if (preg_match('/\b(events?|meetups?|conventions?)\b/u', $text)
            && preg_match('/\b(what|which|show|list|find|coming|upcoming|next|nearby|available|konsay|konse|kab|kaun)\b/u', $text)
            && ! preg_match('/\b(rsvp|booking|bookings|reserved|attending|going)\b/u', $text)) {
            $events = Event::upcoming()->orderBy('start_datetime')->limit(5)->get();
            if ($events->isEmpty()) {
                return $romanUrdu
                    ? 'Abhi koi upcoming event listed nahi hai. Naye events ke liye [Events page](' . route('events.index') . ') dekhte rahen.'
                    : 'There are no upcoming events listed right now. Check the [Events page](' . route('events.index') . ') for new listings.';
            }

            $items = $events->map(fn (Event $event) => '- [' . $event->title . '](' . route('events.show', $event) . ') — ' . $event->start_datetime->timezone(config('app.timezone'))->format('M j, Y g:i A'))
                ->implode("\n");

            return ($romanUrdu ? "Yeh upcoming events hain:\n\n" : "Here are the upcoming events:\n\n")
                . $items . "\n\n" . ($romanUrdu
                    ? '[Events page](' . route('events.index') . ') par tamam details aur RSVP options mil jayenge.'
                    : 'Open the [Events page](' . route('events.index') . ') for details and RSVP options.');
        }

        if (preg_match('/\b(hi|hello|hey|salam|assalam|good morning|good evening)\b/u', $text)) {
            return "Hi! I'm the FanHub assistant. I can help you find content, events, account pages, and answers from the site FAQs. What can I help you with?";
        }

        if (preg_match('/\b(trend|popular|recommend|suggest|anime|manga|movies?|film|tv|series|show|game|gaming)\b/u', $text)) {
            $categorySlug = match (true) {
                preg_match('/\banime\b/u', $text) === 1 => 'anime',
                preg_match('/\bmanga\b/u', $text) === 1 => 'manga',
                preg_match('/\b(movie|movies|film)\b/u', $text) === 1 => 'movies',
                preg_match('/\b(tv|series|show)\b/u', $text) === 1 => 'tv-series',
                preg_match('/\b(game|gaming)\b/u', $text) === 1 => 'gaming',
                default => null,
            };
            $items = Content::where('status', 'published')
                ->when($categorySlug, fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $categorySlug)))
                ->orderByDesc('views_count')->limit(5)->get(['id', 'title', 'genre']);
            if ($items->isNotEmpty()) {
                $list = $items->map(function (Content $item) {
                    $label = $item->title . ($item->genre ? ' (' . $item->genre . ')' : '');
                    return '- [' . $label . '](' . route('contents.show', $item) . ')';
                })->implode("\n");

                return $romanUrdu
                    ? "FanHub+ par yeh popular picks hain:\n\n{$list}\n\nKoi genre ya title batayein to main list chhoti kar doon."
                    : "Here are some popular picks on FanHub+:\n\n{$list}\n\nTell me a genre or title and I'll narrow these down.";
            }

            return $romanUrdu
                ? 'Is category mein abhi published recommendations nahi milin. [Explore](' . route('explore') . ') dekhein ya koi aur genre/title batayein.'
                : 'I could not find published recommendations in that category yet. Browse [Explore](' . route('explore') . ') or tell me another genre or title.';
        }

        [$faqReply, $faqId] = $this->faqs->match($input);
        if ($faqId !== null) {
            return $faqReply;
        }

        if (preg_match('/\b(where|find|which page|page|navigate|website|section|content|videos?|articles|shop|merchandise|events|faq|help|categories|category|kahan|kaha|kidhar)\b/u', $text)) {
            return $romanUrdu
                ? 'FanHub+ ke pages: [Explore/content](' . route('explore') . '), [Categories](' . route('categories.index') . '), [Events](' . route('events.index') . '), [Shop](' . route('merchandise.index') . '), [FAQs](' . route('faqs.index') . '), aur [Contact support](' . route('contact.create') . '). Public comments content pages par hain. Aap kya dhoond rahe hain?'
                : 'Main FanHub+ pages: [Explore content](' . route('explore') . '), [Categories](' . route('categories.index') . '), [Events](' . route('events.index') . '), [Shop](' . route('merchandise.index') . '), [FAQs](' . route('faqs.index') . '), and [Contact support](' . route('contact.create') . '). Public comments are on content pages. What are you looking for?';
        }

        $hasContentIntent = preg_match('/\b(recommend|recommendation|suggest|find|search|looking for|similar to|title|content|video|anime|manga|movie|film|series|show|tell me about|what is|who is|kya hai|ke bare mein)\b/u', $text) === 1;
        $words = collect(preg_split('/[^\pL\pN]+/u', $text) ?: [])
            ->reject(fn ($word) => in_array($word, ['are', 'you', 'the', 'a', 'an', 'i', 'me', 'my', 'is', 'am', 'do', 'does', 'did', 'to', 'for', 'of', 'and', 'or', 'but', 'not', 'nahi', 'nahin', 'mujhe', 'mujha', 'ko', 'kuch', 'koch', 'dekhna', 'please', 'what', 'who', 'tell', 'about', 'hai', 'hain', 'ha'], true))
            ->filter(fn ($word) => mb_strlen($word) >= 3)
            ->unique()->take(6)->values();
        $matches = $hasContentIntent && $words->isNotEmpty()
            ? Content::where('status', 'published')->where(function ($query) use ($words) {
            foreach ($words as $word) {
                $query->orWhere('title', 'like', '%' . $word . '%')
                    ->orWhere('genre', 'like', '%' . $word . '%');
            }
        })->orderByDesc('views_count')->limit(4)->get(['id', 'title', 'genre'])
            : collect();

        if ($matches->isNotEmpty()) {
            $list = $matches->map(fn (Content $item) => '- [' . $item->title . '](' . route('contents.show', $item) . ')')
                ->implode("\n");
            return $romanUrdu
                ? "Aapke sawal se yeh FanHub+ matches mile:\n\n{$list}\n\nKisi khaas genre ki recommendations chahiye?"
                : "I found these FanHub+ matches for you:\n\n{$list}\n\nWant recommendations in a specific genre?";
        }

        return $romanUrdu
            ? 'Main FanHub+ account, bookings, bookmarks, pages, recommendations aur FAQs mein madad kar sakta hoon. Poochhein “meri bookings kahan hain?” ya [Explore](' . route('explore') . ') dekhein.'
            : "I can help with FanHub+ accounts, events and RSVPs, bookmarks, page navigation, recommendations, and FAQs. Try asking “Where are my bookings?” or browse [Explore](" . route('explore') . ').';
    }
}
