<?php

namespace App\Mail;

use App\Models\TourInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TourInquiryAdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly TourInquiry $inquiry
    ) {}

    public function envelope(): Envelope
    {
        $tourTitle = $this->inquiry->tour?->title ?? 'Tour Package';

        return new Envelope(
            subject: "New Tour Inquiry: {$tourTitle} — {$this->inquiry->name}",
            replyTo: [$this->inquiry->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiries.admin-notification',
        );
    }
}
