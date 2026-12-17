<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function storeImage(UploadedFile $file, string $directory): string
    {
        return static::storeFile($file, $directory, 'jpg');
    }

    public static function storeVideo(UploadedFile $file, string $directory = 'products/videos'): string
    {
        return static::storeFile($file, $directory, 'mp4');
    }

    public static function storeFile(UploadedFile $file, string $directory, string $defaultExt = 'bin'): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: $defaultExt);
        $safeName = now()->format('YmdHis') . '_' . Str::random(10) . '.' . $ext;

        return $file->storeAs(trim($directory, '/'), $safeName, 'public');
    }

    public static function url(?string $path, ?string $fallback = null): string
    {
        $target = trim((string) $path);
        if ($target === '') {
            $target = trim((string) $fallback);
        }

        if ($target === '') {
            return '';
        }

        if (preg_match('#^(https?://|data:|//)#i', $target)) {
            return $target;
        }

        $normalized = str_replace('\\', '/', ltrim($target, '/'));
        foreach (['public/storage/', 'storage/', 'public/media/', 'media/', 'public/'] as $prefix) {
            if (str_starts_with($normalized, $prefix)) {
                $normalized = substr($normalized, strlen($prefix));
                break;
            }
        }

        $normalized = ltrim($normalized, '/');

        return asset('media/' . $normalized);
    }

    public static function deleteSafe(?string $path): void
    {
        if (! $path) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        // Preserve shared seed assets so other demo records never break
        if (str_starts_with($normalized, 'seed/')) {
            return;
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
