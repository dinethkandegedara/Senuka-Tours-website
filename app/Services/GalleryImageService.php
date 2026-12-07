<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryImageService
{
    private const ORIGINALS_DIR = 'gallery/originals';
    private const THUMBS_DIR = 'gallery/thumbs';
    private const THUMB_MAX_WIDTH = 960;

    /**
     * Store an uploaded gallery image with a unique UUID filename, capture its dimensions,
     * and generate an optimized thumbnail using PHP GD (gracefully falls back if GD is absent).
     *
     * @return array{image_path: string, thumbnail_path: ?string, width: ?int, height: ?int}
     */
    public function store(UploadedFile $file): array
    {
        $disk = Storage::disk('public');
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }

        $uuid = (string) Str::uuid();
        $originalName = "{$uuid}.{$ext}";
        $originalPath = $file->storeAs(self::ORIGINALS_DIR, $originalName, 'public');

        $width = null;
        $height = null;
        $sizeInfo = @getimagesize($file->getRealPath());
        if (is_array($sizeInfo)) {
            $width = (int) $sizeInfo[0];
            $height = (int) $sizeInfo[1];
        }

        $thumbnailPath = $this->generateThumbnail($file->getRealPath(), $uuid, $ext, $width, $height);

        return [
            'image_path' => $originalPath,
            'thumbnail_path' => $thumbnailPath,
            'width' => $width,
            'height' => $height,
        ];
    }

    public function deleteFiles(?string $imagePath, ?string $thumbnailPath): void
    {
        $disk = Storage::disk('public');

        if ($imagePath && $disk->exists($imagePath)) {
            $disk->delete($imagePath);
        }

        if ($thumbnailPath && $thumbnailPath !== $imagePath && $disk->exists($thumbnailPath)) {
            $disk->delete($thumbnailPath);
        }
    }

    private function generateThumbnail(string $sourcePath, string $uuid, string $ext, ?int $width, ?int $height): ?string
    {
        if (!extension_loaded('gd') || !$width || !$height) {
            return null;
        }

        $source = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($sourcePath),
            'png' => @imagecreatefrompng($sourcePath),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (!$source) {
            return null;
        }

        $targetWidth = min($width, self::THUMB_MAX_WIDTH);
        $targetHeight = (int) max(1, round($height * ($targetWidth / $width)));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (!$canvas) {
            imagedestroy($source);
            return null;
        }

        if (in_array($ext, ['png', 'webp'], true)) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        $canWebp = function_exists('imagewebp');
        $thumbExt = $canWebp ? 'webp' : ($ext === 'png' ? 'png' : 'jpg');
        $thumbRelPath = self::THUMBS_DIR . "/{$uuid}.{$thumbExt}";

        ob_start();
        if ($canWebp) {
            imagewebp($canvas, null, 82);
        } elseif ($thumbExt === 'png') {
            imagepng($canvas, null, 7);
        } else {
            imagejpeg($canvas, null, 82);
        }
        $binary = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        if (!$binary) {
            return null;
        }

        Storage::disk('public')->put($thumbRelPath, $binary);

        return $thumbRelPath;
    }
}
