<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('data-firebase-google-login')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertDontSee('GitHub');
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '03351234567',
            'security_question_1' => 'pet_name',
            'security_answer_1' => 'Milo',
            'security_question_2' => 'childhood_friend',
            'security_answer_2' => 'Sam',
            'password' => 'A-strong-test-password-123',
            'password_confirmation' => 'A-strong-test-password-123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'phone' => '03351234567']);
        $user = \App\Models\User::where('email', 'test@example.com')->firstOrFail();
        $this->assertSame(2, $user->securityQuestions()->count());
        $this->assertNotSame('Milo', $user->securityQuestions()->where('question_key', 'pet_name')->value('answer_hash'));
    }

    public function test_registration_requires_mobile_and_both_recovery_questions(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'A-strong-test-password-123',
            'password_confirmation' => 'A-strong-test-password-123',
        ]);

        $response->assertRedirect('/register')
            ->assertSessionHasErrors(['phone', 'security_question_1', 'security_answer_1', 'security_question_2', 'security_answer_2']);
        $this->assertGuest();
    }
}
