<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryImage extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'draft' => 'Draft',
        'published' => 'Published',
    ];

    protected $fillable = [
        'gallery_category_id',
        'title',
        'caption',
        'alt_text',
        'image_path',
        'thumbnail_path',
        'width',
        'height',
        'is_featured',
        'status',
        'display_order',
        'uploaded_by',
    ];

    protected $casts = [
        'width' => 'integer',
        'height' => 'integer',
        'is_featured' => 'boolean',
        'display_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->orderByDesc('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return asset('assets/img/about/hero-sri-lanka.jpg');
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return route('media.public', ['path' => ltrim($this->image_path, '/')]);
    }

    public function getThumbnailUrlAttribute(): string
    {
        $path = $this->thumbnail_path ?: $this->image_path;

        if (empty($path)) {
            return asset('assets/img/about/hero-sri-lanka.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return route('media.public', ['path' => ltrim($path, '/')]);
    }

    public function getOrientationAttribute(): string
    {
        if (!$this->width || !$this->height) {
            return 'landscape';
        }
        $ratio = $this->width / max(1, $this->height);
        if ($ratio < 0.88) {
            return 'portrait';
        }
        if ($ratio <= 1.15) {
            return 'square';
        }

        return 'landscape';
    }

    /**
     * Strictly sanitized public representation for AJAX feed (never exposes admin fields).
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'caption' => $this->caption,
            'alt_text' => $this->alt_text,
            'image_url' => $this->image_url,
            'thumbnail_url' => $this->thumbnail_url,
            'width' => $this->width,
            'height' => $this->height,
            'orientation' => $this->orientation,
            'is_featured' => $this->is_featured,
            'category' => $this->category ? [
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,
        ];
    }
}
