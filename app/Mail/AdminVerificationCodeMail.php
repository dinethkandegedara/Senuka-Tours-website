<?php

namespace App\Mail;

use App\Models\AdminVerificationCode;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminVerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $adminName,
        public string $code,
        public string $purpose,
        public int $ttlMinutes = 10,
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = match ($this->purpose) {
            AdminVerificationCode::PURPOSE_PASSWORD_RESET => 'Senuka Tours Admin — Password Reset Verification Code',
            AdminVerificationCode::PURPOSE_ACCOUNT_PASSWORD_CHANGE => 'Senuka Tours Admin — Confirm Password Change Code',
            default => 'Senuka Tours Admin — 2-Step Login Verification Code',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin-verification-code');
    }
}
