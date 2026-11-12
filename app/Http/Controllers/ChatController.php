<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Profile;
use App\Services\AnalyticsLogger;
use App\Services\ChatbotContextBuilder;
use App\Services\ChatbotAssistant;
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

    /** Return the signed-in account's persisted conversations. */
    public function conversations(Request $request): JsonResponse
    {
        $sessions = ChatSession::query()->where('user_id', $request->user()->id)
            ->withCount('messages')->latest('updated_at')->limit(100)->get();

        return response()->json($sessions->map(fn (ChatSession $session) => [
            'session_id' => $session->session_id,
            'title' => $session->title ?: 'New chat',
            'messages_count' => $session->messages_count,
            'updated_at' => $session->updated_at?->toISOString(),
        ]));
    }

    public function rename(Request $request, string $sessionId): JsonResponse
    {
        $data = $request->validate(['title' => ['required', 'string', 'min:1', 'max:80']]);
        $session = ChatSession::query()->where('session_id', $sessionId)
            ->where('user_id', $request->user()->id)->firstOrFail();
        $session->update(['title' => trim($data['title'])]);

        return response()->json(['ok' => true, 'title' => $session->title]);
    }

    public function destroy(Request $request, string $sessionId): JsonResponse
    {
        $session = ChatSession::query()->where('session_id', $sessionId)
            ->where('user_id', $request->user()->id)->firstOrFail();
        $session->delete();

        return response()->json(['ok' => true]);
    }

    /** POST /chat/message — process user message, return bot reply */
    public function message(Request $request, AnalyticsLogger $logger, ChatbotAssistant $assistant, ChatbotContextBuilder $contextBuilder): StreamedResponse
    {
        $isRegenerate = $request->boolean('regenerate');
        $request->validate([
            'session_id' => ['required', 'string', 'max:64', 'regex:/\S/'],
            'message'    => [$isRegenerate ? 'nullable' : 'required', 'string', 'max:1000', 'regex:/\S/'],
            'regenerate' => ['sometimes', 'boolean'],
        ]);

        $sessionId = trim((string) $request->input('session_id'));
        $profile = $this->activeProfile($request);
        $session = $isRegenerate
            ? ChatSession::where('session_id', $sessionId)->firstOrFail()
            : ChatSession::firstOrCreate(['session_id' => $sessionId], [
                'user_id' => $request->user()?->id,
                'profile_id' => $profile?->id,
                'title' => mb_substr(trim((string) $request->input('message')), 0, 80),
            ]);
        abort_unless($this->ownsSession($session, $request), 403);
        if ($request->user() && ($session->user_id !== $request->user()->id || $session->profile_id !== $profile?->id)) {
            $session->update(['user_id' => $request->user()->id, 'profile_id' => $profile?->id]);
        }

        if ($isRegenerate) {
            $lastUser = $session->messages()->where('sender', 'user')->latest('id')->firstOrFail();
            $session->messages()->where('sender', 'bot')->where('id', '>', $lastUser->id)->delete();
            $userText = $lastUser->message;
        } else {
            $userText = trim((string) $request->input('message'));
            $session->messages()->create([
                'sender' => 'user',
                'message' => $userText,
                'created_at' => now(),
            ]);
        }
        $session->touch();

        return response()->stream(function () use ($assistant, $contextBuilder, $session, $logger, $sessionId, $userText): void {
            ignore_user_abort(true);
            try {
                if (! config('chatbot.enabled')) throw new \RuntimeException('Chatbot is disabled.');
                if (! $assistant->isConfigured()) throw new \RuntimeException('AI provider is not configured.');

                $history = $session->messages()->orderByDesc('id')->limit(12)->get()->reverse()->values();
                $messages = $history->map(fn ($message) => [
                    'role' => $message->sender === 'bot' ? 'assistant' : 'user',
                    'content' => $message->message,
                ])->all();
                $reply = $assistant->streamReply($messages, $contextBuilder->forMessage($userText), function (string $delta): bool {
                    echo 'data: ' . json_encode(['delta' => $delta], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n\n";
                    if (ob_get_level() > 0) @ob_flush();
                    flush();
                    return connection_aborted() === 0;
                });
                $this->logChatEventSafely($logger, 'chatbot_ai_reply', ['session_id' => $sessionId]);
            } catch (\Throwable $exception) {
                Log::warning('Chatbot AI provider failed.', [
                    'exception' => class_basename($exception),
                ]);
                $error = ! $assistant->isConfigured()
                    ? 'The AI assistant is not configured yet. Please add a valid OpenAI API key and try again.'
                    : 'The AI assistant is temporarily unavailable. Please try again shortly.';
                echo 'data: ' . json_encode(['error' => $error], JSON_UNESCAPED_UNICODE) . "\n\n";
                if (ob_get_level() > 0) @ob_flush();
                flush();
                return;
            }

            $botMessage = $session->messages()->create(['sender' => 'bot', 'message' => $reply, 'created_at' => now()]);
            $session->touch();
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
