<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use ResolvesMediaUrl;

    public const SOURCES = [
        'Google Reviews' => 'Google Reviews',
        'TripAdvisor' => 'TripAdvisor',
        'Trustpilot' => 'Trustpilot',
        'Verified Traveler' => 'Verified Traveler',
    ];

    protected $fillable = [
        'tour_id',
        'customer_name',
        'customer_location',
        'rating',
        'review',
        'source',
        'avatar',
        'is_featured',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id')->withTrashed();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return static::resolveMediaUrl($this->avatar);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->customer_name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'ST';
    }
}
