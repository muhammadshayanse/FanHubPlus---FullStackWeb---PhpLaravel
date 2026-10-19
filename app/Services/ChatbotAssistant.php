<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ChatbotAssistant
{
    public function isConfigured(): bool
    {
        return match (config('chatbot.provider', 'openai')) {
            'openai' => filled(config('services.openai.key')),
            'gemini' => filled(config('services.gemini.key')),
            'claude', 'anthropic' => filled(config('services.anthropic.key')),
            default => false,
        };
    }

    public function reply(array $messages, string $context): string
    {
        abort_unless(config('chatbot.enabled'), 503, 'Chatbot is currently disabled.');

        $provider = config('chatbot.provider', 'openai');
        $system = 'You are FanHub+, the website guide and fan discovery assistant. Reply in the same language and style as the user, including Roman Urdu when they use it. Answer the exact question directly in the first sentence; do not give generic instructions when the user asks for a link. Understand the full intent, including negation and corrections. Never recommend content when the user says they do not want recommendations or do not want to watch anything. Do not infer that a random word or insult is a request to search for a title; acknowledge confusion politely and ask what they meant. If the user says your previous answer was wrong or irrelevant, apologize briefly and address their actual question without repeating the irrelevant answer. Whenever you mention a FanHub+ page, format it as a clickable Markdown link using only the exact path supplied in context, for example [Shop](/merchandise). Never invent a URL, output an undefined/placeholder link, or tell users to type a URL. For shop product questions, verify names against Active shop inventory in context: link only to a matching listed item; if no matching item exists, clearly say you could not find it and optionally link to the Shop page. Never claim a product exists based only on the user wording. Cover content discovery, categories, videos, articles, events and RSVPs, merchandise, search, ratings and reviews, bookmarks, profiles and profile pictures, account settings, FAQs, and feedback. For account-specific questions, use only the supplied user context; never invent saved items, bookings, or actions. Recommend only content present in the supplied FanHub context and only when the user asks for suggestions. Ask one short follow-up only when required to answer. Be clear when you do not know something. Context: ' . $context;
        $timeout = config('chatbot.timeout', 45);

        $reply = match ($provider) {
            'openai' => $this->openAi($messages, $system, $timeout),
            'gemini' => $this->gemini($messages, $system, $timeout),
            'claude', 'anthropic' => $this->anthropic($messages, $system, $timeout),
            default => throw new RuntimeException('Unsupported chatbot provider.'),
        };

        $reply = trim($reply);
        if ($reply === '') {
            throw new RuntimeException('The AI provider returned an empty response.');
        }

        return $reply;
    }

    private function openAi(array $messages, string $system, int $timeout): string
    {
        $key = config('services.openai.key');
        if (! $key) throw new RuntimeException('OPENAI_API_KEY is not configured.');

        $baseUrl = rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/');
        $response = Http::withToken($key)->acceptJson()->connectTimeout(min(8, $timeout))->timeout($timeout)->post(
            $baseUrl . '/chat/completions',
            [
                'model' => config('services.openai.model', config('chatbot.models.openai', 'gpt-4o-mini')),
                'messages' => [['role' => 'system', 'content' => $system], ...$messages],
                'temperature' => 0.7,
            ]
        )->throw();

        return (string) $response->json('choices.0.message.content', '');
    }

    private function gemini(array $messages, string $system, int $timeout): string
    {
        $key = config('services.gemini.key');
        if (! $key) throw new RuntimeException('GEMINI_API_KEY is not configured.');

        $contents = array_map(fn ($message) => [
            'role' => $message['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $message['content']]],
        ], $messages);
        $response = Http::withHeaders(['x-goog-api-key' => $key])->acceptJson()->connectTimeout(min(8, $timeout))->timeout($timeout)->post(
            'https://generativelanguage.googleapis.com/v1beta/models/' . config('chatbot.models.gemini') . ':generateContent',
            [
                'systemInstruction' => ['parts' => [['text' => $system]]],
                'contents' => $contents,
                'generationConfig' => ['temperature' => 0.7],
            ]
        )->throw();

        return collect($response->json('candidates.0.content.parts', []))
            ->pluck('text')->filter()->implode('');
    }

    private function anthropic(array $messages, string $system, int $timeout): string
    {
        $key = config('services.anthropic.key');
        if (! $key) throw new RuntimeException('ANTHROPIC_API_KEY is not configured.');

        $response = Http::withHeaders([
            'x-api-key' => $key,
            'anthropic-version' => '2023-06-01',
        ])->acceptJson()->connectTimeout(min(8, $timeout))->timeout($timeout)->post('https://api.anthropic.com/v1/messages', [
            'model' => config('chatbot.models.anthropic'),
            'max_tokens' => 1200,
            'system' => $system,
            'messages' => $messages,
        ])->throw();

        return collect($response->json('content', []))->pluck('text')->filter()->implode('');
    }
}
