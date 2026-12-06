<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait ResolvesMediaUrl
{
    /**
     * Resolve an image reference to a public URL.
     * Supports bundled template assets (assets/...), absolute URLs, and uploaded files on the public disk.
     */
    protected static function resolveMediaUrl(?string $path, ?string $fallbackAsset = null): ?string
    {
        if (empty($path)) {
            return $fallbackAsset ? asset($fallbackAsset) : null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'assets/')) {
            return asset($path);
        }

        return route('media.public', ['path' => $path]);
    }
}
