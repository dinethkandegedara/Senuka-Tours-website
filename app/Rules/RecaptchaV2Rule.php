<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaV2Rule implements ValidationRule
{
    public static function isEnabled(): bool
    {
        return (bool) config('services.recaptcha.enabled', false)
            && filled(config('services.recaptcha.site_key'))
            && filled(config('services.recaptcha.secret_key'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!self::isEnabled()) {
            return;
        }

        $token = trim((string) $value);
        if ($token === '') {
            $fail('Please complete the "I\'m not a robot" reCAPTCHA verification.');
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $token,
                    'remoteip' => request()->ip(),
                ]);

            if (!$response->ok() || !($response->json('success') === true)) {
                $fail('reCAPTCHA verification failed. Please try again.');
            }
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification request failed: ' . $e->getMessage());
            $fail('Unable to verify reCAPTCHA right now. Please try again.');
        }
    }
}
