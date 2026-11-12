<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_reports_missing_openai_key_instead_of_faking_an_ai_reply(): void
    {
        config([
            'chatbot.enabled' => true,
            'chatbot.provider' => 'openai',
            'services.openai.key' => null,
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->post(route('chat.message'), [
                'session_id' => 'test-session-123',
                'message' => 'hello',
            ]);

        $response->assertOk();
        $this->assertStringContainsString('AI assistant is not configured', $response->streamedContent());
        $this->assertDatabaseHas('chat_messages', ['sender' => 'user', 'message' => 'hello']);
        $this->assertDatabaseMissing('chat_messages', ['sender' => 'bot']);
    }

    public function test_chatbot_calls_openai_and_persists_the_real_provider_reply(): void
    {
        config(['chatbot.enabled' => true, 'chatbot.provider' => 'openai', 'services.openai.key' => 'test-secret-key']);
        Http::fake(['api.openai.com/v1/chat/completions' => Http::response([
            'choices' => [['message' => ['content' => 'A real provider response.']]],
        ])]);

        $user = User::factory()->create();
        $response = $this->actingAs($user)->post(route('chat.message'), [
            'session_id' => 'openai-session-123', 'message' => 'How do I find anime?',
        ]);

        $response->assertOk();
        $this->assertStringContainsString('A real provider response.', $response->streamedContent());
        $this->assertDatabaseHas('chat_messages', ['sender' => 'bot', 'message' => 'A real provider response.']);
        $this->assertDatabaseHas('chat_sessions', ['session_id' => 'openai-session-123', 'user_id' => $user->id]);
        Http::assertSent(fn (ClientRequest $request) => $request->hasHeader('Authorization', 'Bearer test-secret-key')
            && $request['stream'] === true
            && str_contains($request['messages'][0]['content'], 'Available categories:'));
    }

    public function test_regenerating_a_reply_reuses_the_existing_user_turn(): void
    {
        config(['chatbot.enabled' => true, 'chatbot.provider' => 'openai', 'services.openai.key' => 'test-secret-key']);
        Http::fake(['api.openai.com/v1/chat/completions' => Http::sequence()
            ->push(['choices' => [['message' => ['content' => 'First answer.']]]])
            ->push(['choices' => [['message' => ['content' => 'Regenerated answer.']]]])]);

        $user = User::factory()->create();
        $first = $this->actingAs($user)->post(route('chat.message'), ['session_id' => 'regenerate-session', 'message' => 'Tell me about anime.']);
        $first->assertOk();
        $this->assertStringContainsString('First answer.', $first->streamedContent());
        $response = $this->post(route('chat.message'), [
            'session_id' => 'regenerate-session', 'message' => 'Tell me about anime.', 'regenerate' => true,
        ]);

        $response->assertOk();
        $this->assertStringContainsString('Regenerated answer.', $response->streamedContent());
        $this->assertDatabaseCount('chat_messages', 2);
        $this->assertDatabaseHas('chat_messages', ['sender' => 'user', 'message' => 'Tell me about anime.']);
        $this->assertDatabaseHas('chat_messages', ['sender' => 'bot', 'message' => 'Regenerated answer.']);
    }

    public function test_users_can_restore_rename_and_delete_only_their_own_conversations(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $session = ChatSession::create(['session_id' => 'owned-session', 'user_id' => $owner->id, 'title' => 'Old title']);
        ChatMessage::create(['chat_session_id' => $session->id, 'sender' => 'user', 'message' => 'Saved question', 'created_at' => now()]);

        $this->actingAs($owner)->getJson(route('chat.conversations'))->assertOk()->assertJsonFragment([
            'session_id' => 'owned-session', 'title' => 'Old title',
        ]);
        $this->actingAs($other)->getJson(route('chat.conversations'))->assertOk()->assertJsonMissing([
            'session_id' => 'owned-session',
        ]);
        $this->actingAs($other)->patchJson(route('chat.conversations.rename', 'owned-session'), ['title' => 'Stolen'])->assertNotFound();
        $this->actingAs($owner)->patchJson(route('chat.conversations.rename', 'owned-session'), ['title' => 'Anime ideas'])->assertOk();
        $this->actingAs($other)->deleteJson(route('chat.conversations.destroy', 'owned-session'))->assertNotFound();
        $this->actingAs($owner)->deleteJson(route('chat.conversations.destroy', 'owned-session'))->assertOk();
        $this->assertDatabaseMissing('chat_sessions', ['session_id' => 'owned-session']);
    }

    public function test_guest_cannot_send_a_chatbot_message(): void
    {
        $this->postJson(route('chat.message'), [
            'session_id' => 'guest-session-123',
            'message' => 'hello',
        ])->assertUnauthorized();

        $this->assertDatabaseMissing('chat_sessions', ['session_id' => 'guest-session-123']);
    }

    public function test_authenticated_user_cannot_read_another_users_chat_history(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $session = ChatSession::create([
            'session_id' => 'private-chat-session',
            'user_id' => $owner->id,
        ]);
        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender' => 'bot',
            'message' => 'Private reply',
            'created_at' => now(),
        ]);

        $this->actingAs($otherUser)
            ->getJson(route('chat.history', ['session_id' => $session->session_id]))
            ->assertForbidden();
    }
}
