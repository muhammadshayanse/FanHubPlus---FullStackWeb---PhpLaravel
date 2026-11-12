<?php

namespace App\Services;

use App\Support\AvatarStorage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleProfilePhotoStorage
{
    private const MAX_BYTES = 5_000_000;

    public function store(?string $url): ?string
    {
        if (! $this->isTrustedGooglePhotoUrl($url)) {
            return null;
        }

        try {
            $url = preg_replace('/=s\d+(?:-[a-z0-9-]+)?(?=$|[?#])/i', '=s512-c', $url) ?? $url;
            $request = Http::timeout(5)->connectTimeout(3)->withHeaders([
                'Accept' => 'image/jpeg,image/png,image/webp',
            ])->withOptions(['allow_redirects' => false]);
            $caBundle = config('services.firebase.ca_bundle');

            if (is_string($caBundle) && $caBundle !== '' && is_file($caBundle) && is_readable($caBundle)) {
                $request = $request->withOptions(['verify' => $caBundle]);
            }

            $response = $request->get($url);
            if (! $response->successful()) {
                return null;
            }

            $contentLength = $response->header('Content-Length');
            if (is_string($contentLength) && ctype_digit($contentLength) && (int) $contentLength > self::MAX_BYTES) {
                return null;
            }

            $contents = $response->body();
            if ($contents === '' || strlen($contents) > self::MAX_BYTES) {
                return null;
            }

            $image = @getimagesizefromstring($contents);
            $extension = match ($image['mime'] ?? null) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => null,
            };

            if (! $extension) {
                return null;
            }

            $path = 'uploads/avatars/google-'.Str::uuid().'.'.$extension;

            return AvatarStorage::restore($path, $contents) ? $path : null;
        } catch (\Throwable) {
            // A profile photo is optional; an image host hiccup must not block login.
            return null;
        }
    }

    private function isTrustedGooglePhotoUrl(?string $url): bool
    {
        if (! is_string($url) || strlen($url) > 2048) {
            return false;
        }

        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');

        return ($parts['scheme'] ?? null) === 'https'
            && isset($parts['host'])
            && ! isset($parts['user'])
            && ! isset($parts['pass'])
            && ! isset($parts['port'])
            && ($host === 'googleusercontent.com' || str_ends_with($host, '.googleusercontent.com'));
    }
}
