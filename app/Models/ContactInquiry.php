<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class ContactInquiry extends Model
{
    use HasFactory;

    public const SUBJECTS = [
        'General Enquiry',
        'Tour Packages',
        'Customized Itinerary',
        'Airport Transfers',
        'Private Tourist Transportation',
        'Multi-Day Tours',
        'Other',
    ];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'reference_number',
        'name',
        'email',
        'phone',
        'subject',
        'travel_date',
        'travellers',
        'message',
        'consent',
        'status',
        'admin_notes',
        'ip_address',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'travellers' => 'integer',
        'consent' => 'boolean',
    ];

    public static function generateReferenceNumber(): string
    {
        do {
            $ref = 'ST-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (self::where('reference_number', $ref)->exists());

        return $ref;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->phone);
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '94' . substr($digits, 1);
        }

        $text = rawurlencode("Hello {$this->name}, thank you for contacting Senuka Tours (Ref: {$this->reference_number}) regarding {$this->subject}.");

        return "https://wa.me/{$digits}?text={$text}";
    }

    public function replies(): MorphMany
    {
        return $this->morphMany(InquiryReply::class, 'repliable')->latest();
    }
}
