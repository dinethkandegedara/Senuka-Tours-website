<?php

namespace App\Mail;

use App\Models\TourInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TourInquiryCustomerAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly TourInquiry $inquiry
    ) {}

    public function envelope(): Envelope
    {
        $tourTitle = $this->inquiry->tour?->title ?? 'Sri Lanka Tour';

        return new Envelope(
            subject: "We Received Your Tour Inquiry: {$tourTitle} | Senuka Tours",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiries.customer-acknowledgement',
        );
    }
}
