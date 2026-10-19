<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

final class UploadStorage
{
    public static function store(UploadedFile $file, string $directory, string $disk, string $field): string
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                $field => 'The file upload failed. Please choose the file again.',
            ]);
        }

        $path = false;

        try {
            $path = $file->store($directory, $disk);

            if ($path && Storage::disk($disk)->exists($path)) {
                return $path;
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        if ($path) {
            try {
                Storage::disk($disk)->delete($path);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        throw ValidationException::withMessages([
            $field => 'The file could not be saved. Please try again.',
        ]);
    }
}
