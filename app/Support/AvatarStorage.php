<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AvatarStorage
{
    public static function store(UploadedFile $file): string|false
    {
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null,
        };

        if (! $extension) {
            return false;
        }

        $directory = public_path('uploads/avatars');

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        $filename = 'upload-'.Str::uuid().'.'.$extension;
        $file->move($directory, $filename);

        return is_file($directory.DIRECTORY_SEPARATOR.$filename)
            ? 'uploads/avatars/'.$filename
            : false;
    }

    public static function exists(?string $path): bool
    {
        $normalized = self::normalize($path);
        if (! $normalized || ! self::isAvatarPath($normalized)) {
            return false;
        }

        return is_file(public_path($normalized)) || Storage::disk('public')->exists($normalized);
    }

    public static function delete(?string $path): bool
    {
        $normalized = self::normalize($path);
        if (! $normalized || ! self::isAvatarPath($normalized)) {
            return true;
        }

        $deleted = true;
        $publicFile = public_path($normalized);
        if (is_file($publicFile)) {
            $deleted = File::delete($publicFile);
        }

        // Older uploads may exist in both public/ and storage/app/public/.
        // Delete both copies so removing an avatar cannot leave a stale file behind.
        $publicDisk = Storage::disk('public');
        if ($publicDisk->exists($normalized)) {
            $deleted = $publicDisk->delete($normalized) && $deleted;
        }

        return $deleted;
    }

    public static function contents(?string $path): ?string
    {
        $normalized = self::normalize($path);
        if (! $normalized || ! self::isAvatarPath($normalized) || ! self::exists($normalized)) {
            return null;
        }

        return is_file(public_path($normalized))
            ? File::get(public_path($normalized))
            : Storage::disk('public')->get($normalized);
    }

    public static function restore(?string $path, string $contents): bool
    {
        $normalized = self::normalize($path);
        if (! $normalized || ! self::isAvatarPath($normalized)) {
            return false;
        }

        if (str_starts_with($normalized, 'uploads/avatars/') || str_starts_with($normalized, 'uploads/avatar/')) {
            $directory = dirname(public_path($normalized));
            if (! File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true, true);
            }

            return File::put(public_path($normalized), $contents) !== false;
        }

        return Storage::disk('public')->put($normalized, $contents);
    }

    private static function isAvatarPath(string $path): bool
    {
        return str_starts_with($path, 'uploads/avatars/')
            || str_starts_with($path, 'uploads/avatar/')
            || str_starts_with($path, 'profile-pictures/')
            || str_starts_with($path, 'avatars/');
    }

    public static function normalize(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '' || filter_var($path, FILTER_VALIDATE_URL)) {
            return null;
        }

        $path = preg_replace('#^(?:storage/app/public/|app/public/|public/|storage/)#i', '', ltrim($path, '/')) ?? '';
        $segments = array_filter(explode('/', str_replace('\\', '/', $path)), fn ($segment) => $segment !== '');
        if (! $segments || in_array('.', $segments, true) || in_array('..', $segments, true)) {
            return null;
        }

        return implode('/', $segments);
    }
}
