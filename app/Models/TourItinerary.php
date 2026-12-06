<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourItinerary extends Model
{
    use ResolvesMediaUrl;

    protected $table = 'tour_itinerary';

    protected $fillable = ['tour_id', 'day_number', 'title', 'description', 'image', 'sort_order'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return static::resolveMediaUrl($this->image);
    }
}
