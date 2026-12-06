<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Tour extends Model
{
    use HasFactory, SoftDeletes, ResolvesMediaUrl;

    public const PRICE_LABELS = [
        'per_person' => 'Per Person',
        'per_couple' => 'Per Couple',
        'per_group' => 'Per Group',
        'starting_from' => 'Starting From',
    ];

    public const DIFFICULTIES = [
        'easy' => 'Easy',
        'moderate' => 'Moderate',
        'challenging' => 'Challenging',
    ];

    protected $fillable = [
        'category_id',
        'destination_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'description',
        'featured_image',
        'duration_days',
        'duration_nights',
        'duration_label',
        'regular_price',
        'discounted_price',
        'currency',
        'price_label',
        'difficulty',
        'min_group_size',
        'max_group_size',
        'recommended_age',
        'languages',
        'transportation',
        'accommodation',
        'meeting_point',
        'cancellation_policy',
        'important_notes',
        'status',
        'is_featured',
        'seo_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'discounted_price' => 'decimal:2',
            'duration_days' => 'integer',
            'duration_nights' => 'integer',
            'min_group_size' => 'integer',
            'max_group_size' => 'integer',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class, 'category_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'destination_tour', 'tour_id', 'destination_id')
            ->withTimestamps()
            ->orderBy('destinations.name');
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'activity_tour', 'tour_id', 'activity_id')
            ->withTimestamps()
            ->orderBy('activities.name');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(TourInquiry::class, 'tour_id')->latest();
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }

    public function itinerary(): HasMany
    {
        return $this->hasMany(TourItinerary::class, 'tour_id')
            ->orderBy('sort_order')
            ->orderBy('day_number');
    }

    public function images(): HasMany
    {
        return $this->hasMany(TourImage::class, 'tour_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(TourInclusion::class, 'tour_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function exclusions(): HasMany
    {
        return $this->hasMany(TourExclusion::class, 'tour_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function highlights(): HasMany
    {
        return $this->hasMany(TourHighlight::class, 'tour_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(TourFaq::class, 'tour_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function slugRedirects(): HasMany
    {
        return $this->hasMany(TourSlugRedirect::class, 'tour_id');
    }

    /**
     * Scope to publicly visible published tours whose publication date has arrived
     * and whose category is active.
     */
    public function scopePublished(Builder $query): Builder
    {
        $now = now();

        return $query
            ->whereHas('category', fn (Builder $q) => $q->where('status', 'active'))
            ->where(function (Builder $q) use ($now) {
                $q->where(function (Builder $pub) use ($now) {
                    $pub->where('status', 'published')
                        ->where(function (Builder $d) use ($now) {
                            $d->whereNull('published_at')
                                ->orWhere('published_at', '<=', $now);
                        });
                })->orWhere(function (Builder $sched) use ($now) {
                    $sched->where('status', 'scheduled')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', $now);
                });
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isPubliclyVisible(): bool
    {
        if ($this->trashed()) {
            return false;
        }

        if ($this->category && !$this->category->isActive()) {
            return false;
        }

        if ($this->status === 'published') {
            return $this->published_at === null || $this->published_at->lte(now());
        }

        if ($this->status === 'scheduled') {
            return $this->published_at !== null && $this->published_at->lte(now());
        }

        return false;
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === 'scheduled' && $this->published_at && $this->published_at->lte(now())) {
            return 'published';
        }

        if ($this->status === 'published' && $this->published_at && $this->published_at->gt(now())) {
            return 'scheduled';
        }

        return $this->status;
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->featured_image, 'assets/img/tour/01.jpg');
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->has_discount) {
            return (float) $this->discounted_price;
        }

        return (float) $this->regular_price;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discounted_price !== null
            && (float) $this->discounted_price > 0
            && (float) $this->discounted_price < (float) $this->regular_price;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->has_discount || (float) $this->regular_price <= 0) {
            return null;
        }

        return (int) round((1 - ((float) $this->discounted_price / (float) $this->regular_price)) * 100);
    }

    public function getFormattedPriceAttribute(): string
    {
        $amount = number_format($this->effective_price, 0);
        return trim(($this->currency ?: 'LKR') . ' ' . $amount);
    }

    public function getFormattedRegularPriceAttribute(): string
    {
        $amount = number_format((float) $this->regular_price, 0);
        return trim(($this->currency ?: 'LKR') . ' ' . $amount);
    }

    public function getPriceLabelTextAttribute(): string
    {
        return self::PRICE_LABELS[$this->price_label] ?? ucwords(str_replace('_', ' ', (string) $this->price_label));
    }

    public function getDurationTextAttribute(): string
    {
        if (!empty($this->duration_label)) {
            return $this->duration_label;
        }

        $days = max(1, (int) $this->duration_days);
        $nights = max(0, (int) $this->duration_nights);

        if ($days === 1 && $nights === 0) {
            return 'Full Day Trip';
        }

        $dayLabel = $days === 1 ? '1 Day' : "{$days} Days";
        if ($nights > 0) {
            $nightLabel = $nights === 1 ? '1 Night' : "{$nights} Nights";
            return "{$dayLabel} / {$nightLabel}";
        }

        return $dayLabel;
    }

    public function getShortDurationBadgeAttribute(): string
    {
        $days = max(1, (int) $this->duration_days);
        $nights = max(0, (int) $this->duration_nights);

        return $nights > 0 ? "{$days}D/{$nights}N" : "{$days}D";
    }

    public function getEffectiveSeoTitleAttribute(): string
    {
        return $this->seo_title ?: "{$this->title} | Senuka Tours";
    }

    public function getEffectiveMetaDescriptionAttribute(): string
    {
        if (!empty($this->meta_description)) {
            return $this->meta_description;
        }

        $fallback = trim(preg_replace('/\s+/', ' ', strip_tags($this->excerpt ?: $this->description)));
        return Str::limit($fallback, 160, '');
    }

    public function getEffectiveCanonicalUrlAttribute(): string
    {
        return $this->canonical_url ?: route('tours.show', $this->slug);
    }

    public static function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'tour';
        $slug = $base;
        $counter = 2;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
