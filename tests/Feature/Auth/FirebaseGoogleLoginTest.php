<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Support\AvatarStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use OpenSSLAsymmetricKey;
use Tests\TestCase;

class FirebaseGoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    private const PROJECT_ID = 'fanhubplus-30677';
    private const CERTIFICATES_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';
    private const TEST_PRIVATE_KEY = <<<'PEM'
-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDArRQJdxvqlG/q
d4+s+YeZL8tYzzbO0uIDg8Al5I0luGNssnmGfAD2G/MY/exgvPBP99X+hZJ0BCcF
llkWaIUXkdxqlJTrqlIEQEWpKABD+EGDoHSoDKUtZmDhiq4/zJVrETlV3Ti01p1S
E8yldXmURmX0ACoQveCstzdcQX8Qtf0UTdV2snrTRJ/E+ex6wFMww23bjnZnn/d6
i9s3qnszq+ksCJK+ENdeItZFhMHe0LT9pchm+jinIhIQd6b6tHF+lAhSYdB4a5V9
ppvGZ/E1lZs4i7mhRDQB6KhKM6IgKPPl9sFvmsVDG9SaqLTumBNfoc2FgUb4GP6w
6g1b1oN9AgMBAAECggEAWa11AP7OIH2cJW4mkiTF5xemtpwjb1oZ1fbxbPGWfHL4
27Op+l0m+WWC3SP6bAAkfaPllwRGaPcxzlju+A4HvDOoenbTZWitqcrcYWH71abr
nz8EbN8N1jarau5oMcuf0+h9XiiL5ydoq7YJbw1hXBD0DQAyk/48X0cbXjYh1P1+
9Ha+WPnB6IHtTRZczcRmZP2OKypfKqyKVmOnVxGKPzbOrqNwLCtoByxrjBaOuHO/
p3pWTFvLdC5aio5KdKfdTXVTl3kWgazfT+Daf8wncRMACCC0v80kcPD6Gs8BOTa3
FJHFHwFyiowzZXVe/2XE8XKYMbj/Gw7qS7o/QXM0ZQKBgQD8Ry8OvfU35qri1Nx/
G94FtJmYhHdc9kecDzm2IgtaQZ05zQPrtEUmxDGrKXOP9ZrOO/GH1CxjExlMvAhp
9+4pEKCHmnbEaE79EkFVL5R59Cdm5y4PMKi0VTYyH2C2LX3O98qWl8CkDNiU6aTJ
975frkY9Z+QCiMdHU53Gyhk//wKBgQDDhMlqob4eUmESnBL4j6S1OQ50jxKmBMo
ChE5HM+lb1q4g/JarOJivroI0HFOS4zkBehK8+tJEZQMVPJeup9zvWPkGVKC2wQQ5
LH3Wd3uGp3Sw42y/k50qtQCWjDxxGE9X5XZV5Aqxdtzib4EmDNuYhios52V7qGWw
DracOhU8gwKBgQCT1BaUGeXOuwEZ6EfIyAii6UAz6jOTqtEtdpKH0o06d0Ztb2BD
xx/aZo8AUEriabYr8V5IDKFx8OgbWffIOLs7Hv4iV/YOg1z92KumAjqL9/D60K7h
wc6p1WDroA1o02FsXTE+a3A78Tcck4i3vM+2e4W3R+CJR6MWfb3vlc+T+wKBgDxh
Mo6CmqLkj+PeXSFzwsrQbv1h/cFVc0kpsL7eci+Rcb7wIluII+cFPmJ3aPvQvhcN
quG/l9XVWAlj5/fhESK9WFIzKlql6vb5HXdw+K3R4wCJi1jybjP1J9RWRIgsmLwt
Ock2nnLFoVswUjL8/4fvzvCFGVsB2z1unchLS6mfAoGADaWfBwiDDvK8YuB/nD10
pUvYNL1R+wU+fmF25xH/ba8mXJow9400ac5HNoJSAXt3rlPocem8Evsse01mlOHP
vBnIZhcs14pGZUGr50YLhACv2eflpW6wzMA+0/6Flwj0Rb/gKVwDbZtgkr+RRLb3
tMnQgJ7VNVpJJgkibKTqZNg=
-----END PRIVATE KEY-----
PEM;
    private const TEST_PUBLIC_KEY = <<<'PEM'
-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAwK0UCXcb6pRv6nePrPmH
mS/LWM82ztLiA4PAJeSNJbhjbLJ5hnwA9hvzGP3sYLzwT/fV/oWSdAQnBZZZFmiF
F5HcapSU66pSBEBFqSgAQ/hBg6B0qAylLWZg4YquP8yVaxE5Vd04tNadUhPMpXV5
lEZl9AAqEL3grLc3XEF/ELX9FE3VdrJ600SfxPnsesBTMMNt2452Z5/3eovbN6p7
M6vpLAiSvhDXXiLWRYTB3tC0/aXIZvo4pyISEHem+rRxfpQIUmHQeGuVfaabxmfx
NZWbOIu5oUQ0AeioSjOiICjz5fbBb5rFQxvUmqi07pgTX6HNhYFG+Bj+sOoNW9aD
fQIDAQAB
-----END PUBLIC KEY-----
PEM;

    private OpenSSLAsymmetricKey $signingKey;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.firebase.project_id' => self::PROJECT_ID]);
        Cache::flush();

        $this->signingKey = openssl_pkey_get_private(self::TEST_PRIVATE_KEY);

        Http::fake([
            self::CERTIFICATES_URL => Http::response(
                ['firebase-test-key' => self::TEST_PUBLIC_KEY],
                200,
                ['Cache-Control' => 'public, max-age=3600'],
            ),
            'https://lh3.googleusercontent.com/*' => Http::response(
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/pWQAAAAASUVORK5CYII='),
                200,
                ['Content-Type' => 'image/png'],
            ),
        ]);
    }

    public function test_login_and_registration_pages_offer_google_sign_in(): void
    {
        $this->get('/login')->assertOk()->assertSee('data-firebase-google-login');
        $this->get('/register')->assertOk()->assertSee('data-firebase-google-login');
    }

    public function test_google_login_creates_a_verified_user_and_laravel_session(): void
    {
        $response = $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(),
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'google.member@example.com',
            'firebase_uid' => 'firebase-user-123',
            'phone' => null,
            'password' => null,
        ]);
        $user = User::where('firebase_uid', 'firebase-user-123')->firstOrFail();
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('Google Member', $user->name);
    }

    public function test_google_photo_is_saved_locally_and_used_as_the_users_avatar(): void
    {
        $response = $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(['picture' => 'https://lh3.googleusercontent.com/a/google-photo=s96-c']),
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $user = User::where('firebase_uid', 'firebase-user-123')->firstOrFail();

        $this->assertStringStartsWith('uploads/avatars/', $user->avatar);
        $this->assertTrue(AvatarStorage::exists($user->avatar));
        $this->assertStringContainsString(basename($user->avatar), $user->avatarUrl());

        AvatarStorage::delete($user->avatar);
    }

    public function test_existing_manual_avatar_is_preserved_when_linking_google_account(): void
    {
        $user = User::factory()->create([
            'email' => 'google.member@example.com',
            'avatar' => 'uploads/avatars/manual-choice.jpg',
            'name' => 'My Chosen Name',
        ]);

        $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(['picture' => 'https://lh3.googleusercontent.com/a/google-photo=s96-c']),
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertSame('uploads/avatars/manual-choice.jpg', $user->fresh()->avatar);
        $this->assertSame('My Chosen Name', $user->fresh()->name);
    }

    public function test_google_user_can_log_out_and_sign_in_again(): void
    {
        $this->postJson(route('login.google'), ['id_token' => $this->idToken()])
            ->assertRedirect(route('dashboard', absolute: false));
        $user = User::where('firebase_uid', 'firebase-user-123')->firstOrFail();

        $this->post(route('logout'))->assertRedirect(route('home', absolute: false));
        $this->assertGuest();

        $this->postJson(route('login.google'), ['id_token' => $this->idToken()])
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_returning_google_user_email_is_refreshed_without_creating_a_duplicate(): void
    {
        $user = User::factory()->create([
            'email' => 'old.google.member@example.com',
            'firebase_uid' => 'firebase-user-123',
            'name' => 'Keep My Display Name',
            'phone' => null,
        ]);

        $this->postJson(route('login.google'), ['id_token' => $this->idToken()])
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertSame('google.member@example.com', $user->fresh()->email);
        $this->assertSame('Keep My Display Name', $user->fresh()->name);
    }

    public function test_google_login_links_a_verified_email_to_the_existing_account_without_changing_roles(): void
    {
        $user = User::factory()->create([
            'name' => 'Existing Admin',
            'email' => 'google.member@example.com',
            'email_verified_at' => null,
            'is_admin' => true,
            'role' => 'admin',
        ]);

        $response = $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(),
        ]);

        $response->assertRedirect(route('admin.dashboard.index', absolute: false));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'firebase_uid' => 'firebase-user-123',
            'is_admin' => true,
            'role' => 'admin',
        ]);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_firebase_project_id_is_validated(): void
    {
        $response = $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(['aud' => 'another-project']),
        ]);

        $response->assertUnprocessable();
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_token_signature_must_match_a_firebase_signing_key(): void
    {
        $parts = explode('.', $this->idToken());
        $parts[2] = $this->base64Url('not-a-valid-rsa-signature');

        $this->postJson(route('login.google'), [
            'id_token' => implode('.', $parts),
        ])->assertUnprocessable();

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_only_verified_google_provider_tokens_are_accepted(): void
    {
        foreach ([
            ['email_verified' => false],
            ['firebase' => ['sign_in_provider' => 'password']],
            ['exp' => time() - 5],
            ['sub' => str_repeat('x', 129)],
        ] as $claims) {
            $this->postJson(route('login.google'), [
                'id_token' => $this->idToken($claims),
            ])->assertUnprocessable();
            $this->assertGuest();
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_email_already_linked_to_another_firebase_uid_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'google.member@example.com',
            'firebase_uid' => 'different-firebase-user',
        ]);

        $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(),
        ])->assertForbidden();

        $this->assertGuest();
        $this->assertSame('different-firebase-user', $user->fresh()->firebase_uid);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_banned_or_deleted_accounts_cannot_use_google_login(): void
    {
        $banned = User::factory()->create([
            'email' => 'google.member@example.com',
            'banned_at' => now(),
        ]);

        $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(),
        ])->assertForbidden();
        $this->assertGuest();

        $banned->forceDelete();
        $deleted = User::factory()->create([
            'email' => 'google.member@example.com',
        ]);
        $deleted->delete();

        $this->postJson(route('login.google'), [
            'id_token' => $this->idToken(),
        ])->assertForbidden();
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    private function idToken(array $overrides = []): string
    {
        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT', 'kid' => 'firebase-test-key'];
        $claims = array_replace([
            'iss' => 'https://securetoken.google.com/'.self::PROJECT_ID,
            'aud' => self::PROJECT_ID,
            'auth_time' => $now - 20,
            'user_id' => 'firebase-user-123',
            'sub' => 'firebase-user-123',
            'iat' => $now - 10,
            'exp' => $now + 3600,
            'email' => 'google.member@example.com',
            'email_verified' => true,
            'name' => 'Google Member',
            'firebase' => ['sign_in_provider' => 'google.com'],
        ], $overrides);

        $unsigned = $this->base64Url(json_encode($header, JSON_THROW_ON_ERROR))
            .'.'.$this->base64Url(json_encode($claims, JSON_THROW_ON_ERROR));
        openssl_sign($unsigned, $signature, $this->signingKey, OPENSSL_ALGO_SHA256);

        return $unsigned.'.'.$this->base64Url($signature);
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
