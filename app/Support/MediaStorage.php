<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function storeImage(UploadedFile $file, string $directory): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $safeName = now()->format('YmdHis') . '_' . Str::random(10) . '.' . $ext;

        return $file->storeAs(trim($directory, '/'), $safeName, 'public');
    }

    public static function deleteSafe(?string $path): void
    {
        if (! $path) {
            return;
        }

        $normalized = ltrim($path, '/');

        // Preserve shared seed assets so other demo records never break
        if (str_starts_with($normalized, 'seed/')) {
            return;
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
