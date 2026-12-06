<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourImage extends Model
{
    use ResolvesMediaUrl;

    protected $fillable = ['tour_id', 'image_path', 'alt_text', 'sort_order'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->image_path, 'assets/img/tour/01.jpg');
    }
}
