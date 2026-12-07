<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    private const CACHE_KEY = 'senuka.site_settings.all';

    protected $fillable = ['key', 'value'];

    /**
     * Load all site settings once per cache window (5 minutes), invalidated on write.
     *
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            if (!Schema::hasTable('site_settings')) {
                return [];
            }

            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value !== null ? (string) $value : null]
        );

        self::clearCache();
    }

    public static function whatsappConfig(): array
    {
        $all = self::allCached();

        $enabled = ($all['whatsapp_enabled'] ?? '0') === '1';
        $phone = trim((string) ($all['whatsapp_phone'] ?? ''));
        $digits = preg_replace('/[^0-9]/', '', $phone);
        $message = trim((string) ($all['whatsapp_message'] ?? ''));
        $label = trim((string) ($all['whatsapp_label'] ?? 'Chat on WhatsApp')) ?: 'Chat on WhatsApp';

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
