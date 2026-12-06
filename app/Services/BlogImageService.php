<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogImageService
{
    /**
     * Store a blog image on the public disk under an organized directory.
     */
    public function store(UploadedFile $file, string $subdirectory = 'blog/posts'): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;

        return $file->storeAs($subdirectory, $filename, 'public');
    }

    /**
     * Replace an existing image, safely deleting the previous uploaded file if applicable.
     */
    public function replace(UploadedFile $newFile, ?string $oldPath, string $subdirectory = 'blog/posts'): string
    {
        $newPath = $this->store($newFile, $subdirectory);
        $this->delete($oldPath);

        return $newPath;
    }

    /**
     * Safely delete an uploaded image from the public storage disk.
     * Shared static template assets (under assets/...) and external URLs are never deleted.
     */
    public function delete(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        if (Str::startsWith($path, ['assets/', 'http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
