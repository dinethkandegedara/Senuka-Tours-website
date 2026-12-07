<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TourInquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'converted' => 'Converted',
        'closed' => 'Closed',
    ];

    public const CONTACT_METHODS = [
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
        'phone' => 'Phone Call',
    ];

    protected $fillable = [
        'tour_id',
        'name',
        'email',
        'phone',
        'travel_date',
        'travellers',
        'contact_method',
        'message',
        'consent',
        'status',
        'admin_notes',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'travellers' => 'integer',
            'consent' => 'boolean',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id')->withTrashed();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getContactMethodLabelAttribute(): string
    {
        return self::CONTACT_METHODS[$this->contact_method] ?? ucfirst($this->contact_method);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->phone);
        $tourTitle = $this->tour?->title ?? 'your Sri Lanka tour';
        $text = rawurlencode("Hello {$this->name}, thank you for your inquiry regarding \"{$tourTitle}\" with Senuka Tours!");

        return "https://wa.me/{$digits}?text={$text}";
    }

    public function replies(): MorphMany
    {
        return $this->morphMany(InquiryReply::class, 'repliable')->latest();
    }
}
