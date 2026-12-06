<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Serve uploaded public media files (such as blog featured images and category images)
     * from the 'public' storage disk safely across all server configurations.
     */
    public function show(string $path): StreamedResponse
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if ($normalized === '' || str_contains($normalized, '..')) {
            abort(404);
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($normalized)) {
            abort(404);
        }

        return $disk->response($normalized, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
