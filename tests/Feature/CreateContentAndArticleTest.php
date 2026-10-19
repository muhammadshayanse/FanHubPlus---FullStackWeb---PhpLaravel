<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateContentAndArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_create_catalog_content(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('contents.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('contents.store'), [])
            ->assertForbidden();

        $this->assertDatabaseMissing('contents', ['user_id' => $user->id]);
    }

    public function test_regular_user_cannot_submit_an_article(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/articles/create')
            ->assertNotFound();

        $this->actingAs($user)
            ->post('/articles', ['title' => 'A blocked submission'])
            ->assertStatus(405);

        $this->assertDatabaseMissing('articles', ['title' => 'A blocked submission']);
    }
}
