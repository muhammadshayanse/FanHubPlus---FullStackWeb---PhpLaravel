<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FirebaseIdentityTokenVerifier
{
    private const CERTIFICATES_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';
    private const CERTIFICATES_CACHE_KEY = 'firebase.securetoken.certificates';

    /** @return array{uid: string, email: string, email_verified: bool, name: string, picture: ?string} | null */
    public function verify(string $token): ?array
    {
        $projectId = (string) config('services.firebase.project_id');
        if ($projectId === '') {
            throw new RuntimeException('Firebase project ID is not configured.');
        }

        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        $header = $this->decodeJson($parts[0]);
        $claims = $this->decodeJson($parts[1]);
        $signature = $this->decodeBase64Url($parts[2]);
        $keyId = $header['kid'] ?? null;

        if (($header['alg'] ?? null) !== 'RS256' || ! is_string($keyId) || $keyId === '' || $signature === null) {
            return null;
        }

        $certificates = $this->certificates();
        if (! isset($certificates[$keyId])) {
            Cache::forget(self::CERTIFICATES_CACHE_KEY);
            $certificates = $this->certificates();
        }

        if (! isset($certificates[$keyId])) {
            return null;
        }

        $publicKey = openssl_pkey_get_public($certificates[$keyId]);
        if ($publicKey === false) {
            return null;
        }

        $validSignature = openssl_verify($parts[0].'.'.$parts[1], $signature, $publicKey, OPENSSL_ALGO_SHA256) === 1;
        openssl_free_key($publicKey);

        if (! $validSignature || ! $this->hasValidClaims($claims, $projectId)) {
            return null;
        }

        $email = strtolower(trim((string) ($claims['email'] ?? '')));
        $uid = (string) ($claims['sub'] ?? '');

        if ($email === '' || strlen($email) > 254 || ! filter_var($email, FILTER_VALIDATE_EMAIL) || $uid === '' || strlen($uid) > 128) {
            return null;
        }

        return [
            'uid' => $uid,
            'email' => $email,
            'email_verified' => true,
            'name' => trim((string) ($claims['name'] ?? '')) ?: strtok($email, '@'),
            'picture' => is_string($claims['picture'] ?? null) ? $claims['picture'] : null,
        ];
    }

    /** @return array<string, string> */
    private function certificates(): array
    {
        $certificates = Cache::get(self::CERTIFICATES_CACHE_KEY);
        if (is_array($certificates) && $certificates !== []) {
            return $certificates;
        }

        $request = Http::acceptJson()->timeout(8);
        $caBundle = config('services.firebase.ca_bundle');

        if (is_string($caBundle) && $caBundle !== '') {
            if (! is_file($caBundle) || ! is_readable($caBundle)) {
                throw new RuntimeException('Configured Firebase CA bundle is unavailable.');
            }

            $request = $request->withOptions(['verify' => $caBundle]);
        }

        $response = $request->get(self::CERTIFICATES_URL);
        if (! $response->successful() || ! is_array($response->json())) {
            throw new RuntimeException('Firebase signing certificates could not be retrieved.');
        }

        $certificates = $response->json();
        $cacheControl = (string) $response->header('Cache-Control');
        preg_match('/max-age=(\d+)/i', $cacheControl, $matches);
        $ttl = max(1, min(86400, (int) ($matches[1] ?? 300)));
        Cache::put(self::CERTIFICATES_CACHE_KEY, $certificates, now()->addSeconds($ttl));

        return $certificates;
    }

    private function hasValidClaims(array $claims, string $projectId): bool
    {
        $now = now()->timestamp;
        $issuer = 'https://securetoken.google.com/'.$projectId;
        $firebase = $claims['firebase'] ?? [];

        return ($claims['aud'] ?? null) === $projectId
            && ($claims['iss'] ?? null) === $issuer
            && is_string($claims['sub'] ?? null)
            && $claims['sub'] !== ''
            && (int) ($claims['exp'] ?? 0) > $now
            && (int) ($claims['iat'] ?? PHP_INT_MAX) <= $now
            && (int) ($claims['auth_time'] ?? PHP_INT_MAX) <= $now
            && ($claims['email_verified'] ?? false) === true
            && is_array($firebase)
            && ($firebase['sign_in_provider'] ?? null) === 'google.com';
    }

    private function decodeJson(string $segment): array
    {
        $decoded = $this->decodeBase64Url($segment);
        if ($decoded === null) {
            return [];
        }

        $json = json_decode($decoded, true);

        return is_array($json) ? $json : [];
    }

    private function decodeBase64Url(string $value): ?string
    {
        $padding = (4 - strlen($value) % 4) % 4;
        $decoded = base64_decode(strtr($value, '-_', '+/').str_repeat('=', $padding), true);

        return $decoded === false ? null : $decoded;
    }
}
