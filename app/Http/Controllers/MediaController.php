<?php

namespace App\Http\Controllers;

use App\Support\AvatarStorage;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function serve(string $path): \Symfony\Component\HttpFoundation\Response
    {
        $normalized = AvatarStorage::normalize($path);
        abort_unless($normalized, 404);

        $publicDisk = Storage::disk('public');
        $publicRoot = realpath($publicDisk->path(''));
        $file = realpath($publicDisk->path($normalized));
        abort_unless(
            $publicRoot
                && $file
                && is_file($file)
                && str_starts_with($file, rtrim($publicRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR),
            404
        );

        $contents = file_get_contents($file);
        abort_if($contents === false, 404);

        return response($contents, 200, [
            'Content-Type' => mime_content_type($file) ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
