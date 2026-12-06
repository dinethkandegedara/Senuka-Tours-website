<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourImageService
{
    public function store(UploadedFile $file, string $subdirectory = 'tours/featured'): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;

        return $file->storeAs($subdirectory, $filename, 'public');
    }

    public function replace(UploadedFile $newFile, ?string $oldPath, string $subdirectory = 'tours/featured'): string
    {
        $newPath = $this->store($newFile, $subdirectory);
        $this->delete($oldPath);

        return $newPath;
    }

    /**
     * Safely delete an uploaded file from public storage without ever touching static template assets.
     */
    public function delete(?string $path): void
    {
        if (empty($path) || Str::startsWith($path, ['assets/', 'http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
