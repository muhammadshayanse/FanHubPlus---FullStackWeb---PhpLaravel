<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AvatarStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_profile_avatar_upload_is_saved_under_the_public_uploads_directory(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $path = $user->fresh()->avatar;
        $this->assertStringStartsWith('uploads/avatars/', $path);
        $this->assertTrue(is_file(public_path($path)));
        $this->assertStringContainsString('/'.$path, $user->fresh()->avatarUrl());

        AvatarStorage::delete($path);
    }

    public function test_legacy_public_disk_avatar_is_served_without_a_storage_symlink(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/legacy.jpg', 'image-bytes');
        $user = User::factory()->create(['avatar' => 'avatars/legacy.jpg']);

        $url = $user->avatarUrl();
        $path = parse_url($url, PHP_URL_PATH);

        $this->assertStringContainsString('/media/avatars/legacy.jpg', $path);
        $this->get($path)->assertOk()->assertSee('image-bytes');
    }

    public function test_media_route_never_reads_from_the_private_disk(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('local')->put('private/secret.jpg', 'private-bytes');

        $this->get('/media/private/secret.jpg')->assertNotFound();
    }

    public function test_avatar_path_normalization_rejects_traversal_segments(): void
    {
        $this->assertNull(AvatarStorage::normalize('avatars/../../.env'));
        $this->assertNull(AvatarStorage::normalize('avatars/..\\..\\.env'));
    }

    public function test_missing_existing_avatar_path_uses_the_default_without_changing_the_database(): void
    {
        $user = User::factory()->create(['avatar' => 'uploads/avatar/previously-uploaded.jpg']);

        $this->assertSame($user->defaultAvatarUrl(), $user->avatarUrl());
        $this->assertSame('uploads/avatar/previously-uploaded.jpg', $user->fresh()->avatar);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'account_email' => $user->email,
                'account_password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'account_email' => $user->email,
                'account_password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'account_password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_account_deletion_requires_the_saved_phone_number(): void
    {
        $user = User::factory()->create(['phone' => '03351234567']);

        $response = $this->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'account_email' => $user->email,
                'account_phone' => '03000000000',
                'account_password' => 'password',
            ]);

        $response->assertSessionHasErrorsIn('userDeletion', 'account_phone')
            ->assertRedirect('/profile');
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }
}
