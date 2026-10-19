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

        return response()->file($file);
    }
}
