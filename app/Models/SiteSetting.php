<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        if (!Schema::hasTable('site_settings')) {
            return $default;
        }

        $record = static::where('key', $key)->first();

        return $record !== null ? $record->value : $default;
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value !== null ? (string) $value : null]
        );
    }

    public static function whatsappConfig(): array
    {
        if (!Schema::hasTable('site_settings')) {
            return [
                'enabled' => false,
                'phone' => '',
                'digits' => '',
                'message' => '',
                'label' => 'Chat on WhatsApp',
                'url' => null,
            ];
        }

        $rows = static::whereIn('key', [
            'whatsapp_enabled',
            'whatsapp_phone',
            'whatsapp_message',
            'whatsapp_label',
        ])->pluck('value', 'key');

        $enabled = ($rows['whatsapp_enabled'] ?? '0') === '1';
        $phone = trim((string) ($rows['whatsapp_phone'] ?? ''));
        $digits = preg_replace('/[^0-9]/', '', $phone);
        $message = trim((string) ($rows['whatsapp_message'] ?? ''));
        $label = trim((string) ($rows['whatsapp_label'] ?? 'Chat on WhatsApp')) ?: 'Chat on WhatsApp';

        $url = null;
        if ($digits !== '') {
            $url = "https://wa.me/{$digits}" . ($message !== '' ? '?text=' . rawurlencode($message) : '');
        }

        return [
            'enabled' => $enabled && $url !== null,
            'raw_enabled' => $enabled,
            'phone' => $phone,
            'digits' => $digits,
            'message' => $message,
            'label' => $label,
            'url' => $url,
        ];
    }
}
