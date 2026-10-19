<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Profile;
use App\Services\AnalyticsLogger;
use App\Services\ChatbotAssistant;
use App\Services\LocalChatbotAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    /** GET /chat/history?session_id=xxx — load persisted messages */
    public function history(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'nullable|string|max:64',
        ]);
        $sessionId = trim((string) $request->input('session_id', ''));
        if ($sessionId === '') return response()->json([]);

        $session = ChatSession::where('session_id', $sessionId)->first();
        if (!$session) return response()->json([]);
        abort_unless($this->ownsSession($session, $request), 403);

        $messages = $session->messages()->orderByDesc('id')->limit(40)->get()->reverse()->values();

        return response()->json(
            $messages->map(fn($m) => [
                'id' => $m->id,
                'sender'  => $m->sender,
                'message' => $m->message,
                'time'    => $m->created_at->format('h:i A'),
                'feedback' => $m->feedback,
            ])
        );
    }

    /** POST /chat/message — process user message, return bot reply */
    public function message(Request $request, AnalyticsLogger $logger, LocalChatbotAssistant $localAssistant, ChatbotAssistant $assistant): StreamedResponse
    {
        $request->validate([
            'session_id' => ['required', 'string', 'max:64', 'regex:/\S/'],
            'message'    => ['required', 'string', 'max:1000', 'regex:/\S/'],
        ]);

        $sessionId = trim((string) $request->input('session_id'));
        $userText  = trim((string) $request->input('message'));

        $profile = $this->activeProfile($request);
        $session = ChatSession::firstOrCreate(['session_id' => $sessionId], [
            'user_id' => $request->user()?->id,
            'profile_id' => $profile?->id,
            'title' => mb_substr($userText, 0, 80),
        ]);
        abort_unless($this->ownsSession($session, $request), 403);
        if ($request->user() && ($session->user_id !== $request->user()->id || $session->profile_id !== $profile?->id)) {
            $session->update(['user_id' => $request->user()->id, 'profile_id' => $profile?->id]);
        }

        $session->messages()->create([
            'sender'     => 'user',
            'message'    => $userText,
            'created_at' => now(),
        ]);

        return response()->stream(function () use ($localAssistant, $assistant, $session, $logger, $sessionId, $userText): void {
            try {
                if ($assistant->isConfigured() && config('chatbot.enabled')) {
                    $history = $session->messages()->orderByDesc('id')->limit(12)->get()->reverse()->values();
                    $messages = $history->map(fn ($message) => [
                        'role' => $message->sender === 'bot' ? 'assistant' : 'user',
                        'content' => $message->message,
                    ])->all();
                    $context = 'FanHub+ pages: Explore ' . route('explore', absolute: false)
                        . '; categories ' . route('categories.index', absolute: false)
                        . '; articles ' . route('articles.index', absolute: false)
                        . '; events ' . route('events.index', absolute: false)
                        . '; shop ' . route('merchandise.index', absolute: false)
                        . '; FAQs ' . route('faqs.index', absolute: false)
                        . '. Recommend only titles or items present in the user-provided context. Never invent account data.';
                    $reply = $assistant->reply($messages, $context);
                    $this->logChatEventSafely($logger, 'chatbot_ai_reply', ['session_id' => $sessionId]);
                } else {
                    $reply = $localAssistant->reply($userText);
                    $this->logChatEventSafely($logger, 'chatbot_local_reply', ['session_id' => $sessionId]);
                }
            } catch (\Throwable $exception) {
                Log::warning('Chatbot provider failed; using local reply.', [
                    'exception' => class_basename($exception),
                    'reason' => $exception->getMessage(),
                ]);
                try {
                    $reply = $localAssistant->reply($userText);
                    $this->logChatEventSafely($logger, 'chatbot_local_reply', ['session_id' => $sessionId]);
                } catch (\Throwable $fallbackException) {
                    Log::warning('Chatbot local fallback failed.', ['exception' => class_basename($fallbackException)]);
                    $reply = 'I could not load that answer right now. Please try again shortly.';
                }
            }

            $botMessage = $session->messages()->create(['sender' => 'bot', 'message' => $reply, 'created_at' => now()]);
            preg_match_all('/.{1,60}/us', $reply, $chunks);
            foreach ($chunks[0] as $chunk) {
                echo 'data: ' . json_encode(['delta' => $chunk], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n\n";
                if (ob_get_level() > 0) @ob_flush();
                flush();
            }
            echo 'data: ' . json_encode(['done' => true, 'message_id' => $botMessage->id]) . "\n\n";
            if (ob_get_level() > 0) @ob_flush();
            flush();
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /** POST /chat/clear — delete all messages for a session */
    public function clear(Request $request): JsonResponse
    {
        $request->validate(['session_id' => ['required', 'string', 'max:64', 'regex:/\S/']]);

        $session = ChatSession::where('session_id', trim((string) $request->input('session_id')))->first();
        if ($session) abort_unless($this->ownsSession($session, $request), 403);
        $session?->messages()->delete();

        return response()->json(['ok' => true]);
    }

    public function feedback(Request $request, \App\Models\ChatMessage $message): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'string', 'max:64'],
            'score' => ['required', 'integer', 'in:-1,1'],
        ]);
        $session = ChatSession::where('session_id', $data['session_id'])->firstOrFail();
        abort_unless($this->ownsSession($session, $request), 403);
        abort_unless($message->chat_session_id === $session->id && $message->sender === 'bot', 404);
        $message->update(['feedback' => $data['score']]);
        return response()->json(['ok' => true]);
    }

    private function activeProfile(Request $request): ?Profile
    {
        return $request->user()?->profiles()->whereKey(session('active_profile_id'))->first();
    }

    private function ownsSession(ChatSession $session, Request $request): bool
    {
        return $session->user_id === $request->user()?->id;
    }

    private function logChatEventSafely(AnalyticsLogger $logger, string $event, array $metadata): void
    {
        try {
            $logger->log($event, $metadata);
        } catch (\Throwable $exception) {
            Log::warning('Could not record chatbot analytics event.', [
                'event' => $event,
                'exception' => class_basename($exception),
            ]);
        }
    }

}
