<?php

namespace App\Services;

use App\Mail\AdminVerificationCodeMail;
use App\Models\AdminVerificationCode;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminOtpService
{
    public function issue(User $user, string $purpose, ?string $ip = null): AdminVerificationCode
    {
        // Invalidate any previous unused codes for this user + purpose
        AdminVerificationCode::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $ttl = max(3, (int) config('services.admin_2fa.ttl_minutes', 10));
        $plainCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $record = AdminVerificationCode::create([
            'user_id' => $user->id,
            'purpose' => $purpose,
            'code_hash' => Hash::make($plainCode),
            'attempts' => 0,
            'expires_at' => now()->addMinutes($ttl),
            'ip_address' => $ip,
        ]);

        Mail::to($user->email)->send(new AdminVerificationCodeMail(
            adminName: $user->name,
            code: $plainCode,
            purpose: $purpose,
            ttlMinutes: $ttl,
        ));

        return $record;
    }

    /**
     * Verify a 6-digit OTP for the given user & purpose.
     *
     * @return array{ok: bool, error: ?string}
     */
    public function verify(User $user, string $purpose, string $inputCode): array
    {
        $clean = preg_replace('/\D+/', '', trim($inputCode));

        $record = AdminVerificationCode::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$record) {
            return ['ok' => false, 'error' => 'No active verification code was found. Please request a new code.'];
        }

        if ($record->isExpired()) {
            $record->update(['used_at' => now()]);
            return ['ok' => false, 'error' => 'This verification code has expired. Please request a new code.'];
        }

        if ($record->attempts >= AdminVerificationCode::MAX_ATTEMPTS) {
            $record->update(['used_at' => now()]);
            return ['ok' => false, 'error' => 'Too many incorrect attempts. Please request a new verification code.'];
        }

        if (strlen($clean) !== 6 || !Hash::check($clean, $record->code_hash)) {
            $record->increment('attempts');
            $remaining = max(0, AdminVerificationCode::MAX_ATTEMPTS - $record->attempts);

            if ($remaining === 0) {
                $record->update(['used_at' => now()]);
                return ['ok' => false, 'error' => 'Too many incorrect attempts. Please request a new verification code.'];
            }

            return ['ok' => false, 'error' => "Invalid verification code. {$remaining} attempt(s) remaining."];
        }

        $record->update(['used_at' => now()]);

        return ['ok' => true, 'error' => null];
    }
}
