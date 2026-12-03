<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploadService
{
    public static function upload(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        $safeFolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $folder) ?: 'general';
        $targetDir = public_path('uploads/' . $safeFolder);

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = now()->format('YmdHis') . '_' . Str::random(8) . '.' . $extension;

        $file->move($targetDir, $filename);

        if ($oldPath) {
            self::deleteIfUploaded($oldPath);
        }

        return 'uploads/' . $safeFolder . '/' . $filename;
    }

    public static function deleteIfUploaded(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'uploads/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
