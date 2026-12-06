<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'seo_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'status',
        'is_featured',
        'allow_comments',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'allow_comments' => 'boolean',
        ];
    }

    /**
     * Category relationship.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    /**
     * Author relationship (includes soft-deleted admin accounts for historical attribution).
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id')->withTrashed();
    }

    /**
     * Tags associated with this post.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tag')
            ->withTimestamps()
            ->orderBy('name');
    }

    /**
     * Active tags associated with this post (for public display).
     */
    public function activeTags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tag')
            ->where('blog_tags.status', 'active')
            ->withTimestamps()
            ->orderBy('name');
    }

    /**
     * Scope to publicly visible published posts whose publication date has arrived
     * and whose category is active.
     */
    public function scopePublished(Builder $query): Builder
    {
        $now = now();

        return $query
            ->whereHas('category', fn (Builder $catQuery) => $catQuery->where('status', 'active'))
            ->where(function (Builder $q) use ($now) {
                $q->where(function (Builder $pub) use ($now) {
                    $pub->where('status', 'published')
                        ->where(function (Builder $dateQuery) use ($now) {
                            $dateQuery->whereNull('published_at')
                                ->orWhere('published_at', '<=', $now);
                        });
                })->orWhere(function (Builder $sched) use ($now) {
                    $sched->where('status', 'scheduled')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', $now);
                });
            });
    }

    /**
     * Determine whether this post is currently visible to the public.
     */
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

    /**
     * Human-readable display status (accounts for scheduled posts whose date has arrived).
     */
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

    /**
     * Resolve featured image URL across static template assets, full URLs, or uploaded storage paths.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        if (empty($this->featured_image)) {
            return asset('assets/img/blog/three/thumb.jpg');
        }

        if (Str::startsWith($this->featured_image, ['http://', 'https://'])) {
            return $this->featured_image;
        }

        if (Str::startsWith($this->featured_image, 'assets/')) {
            return asset($this->featured_image);
        }

        return route('media.public', ['path' => $this->featured_image]);
    }

    /**
     * Estimated reading time label (e.g., "4 Min").
     */
    public function getReadingTimeAttribute(): string
    {
        $words = str_word_count(strip_tags((string) $this->content));
        $minutes = max(1, (int) ceil($words / 200));

        return "{$minutes} Min";
    }

    /**
     * Effective SEO title.
     */
    public function getEffectiveSeoTitleAttribute(): string
    {
        return $this->seo_title ?: "{$this->title} | Senuka Tours";
    }

    /**
     * Effective meta description.
     */
    public function getEffectiveMetaDescriptionAttribute(): string
    {
        if (!empty($this->meta_description)) {
            return $this->meta_description;
        }

        $fallback = trim(preg_replace('/\s+/', ' ', strip_tags($this->excerpt ?: $this->content)));
        return Str::limit($fallback, 160, '');
    }

    /**
     * Effective canonical URL.
     */
    public function getEffectiveCanonicalUrlAttribute(): string
    {
        return $this->canonical_url ?: route('blog.show', $this->slug);
    }

    /**
     * Generate a collision-free unique slug (checking soft-deleted posts too).
     */
    public static function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'post';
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
