<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\ContactInquiryAdminNotification;
use App\Mail\ContactInquiryCustomerAcknowledgement;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact', [
            'subjects' => ContactInquiry::SUBJECTS,
        ]);
    }

    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        // Honeypot spam trap: return silent success without saving if filled by a bot
        if (filled($request->input('website_url'))) {
            return redirect()->route('contact.index')
                ->withFragment('contact-form-section')
                ->with('contact_success', 'Thank you for your enquiry! Our team will get back to you shortly.');
        }

        $validated = $request->validated();

        // Prevent accidental duplicate submissions (same email + subject within 60 seconds)
        $recentDuplicate = ContactInquiry::where('email', trim($validated['email']))
            ->where('subject', $validated['subject'])
            ->where('created_at', '>=', now()->subSeconds(60))
            ->first();

        if ($recentDuplicate) {
            return redirect()->route('contact.index')
                ->withFragment('contact-form-section')
                ->with('contact_success', "We already received your enquiry (Reference: {$recentDuplicate->reference_number}). Our team will get back to you shortly.")
                ->with('contact_reference', $recentDuplicate->reference_number);
        }

        $inquiry = ContactInquiry::create([
            'reference_number' => ContactInquiry::generateReferenceNumber(),
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'subject' => $validated['subject'],
            'travel_date' => $validated['travel_date'] ?? null,
            'travellers' => isset($validated['travellers']) && $validated['travellers'] !== '' ? (int) $validated['travellers'] : null,
            'message' => trim($validated['message']),
            'consent' => true,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        // Send company notification and customer acknowledgement (never block DB storage if mail fails)
        $recipientEmail = config('mail.admin_email') ?: config('mail.from.address');
        try {
            if ($recipientEmail) {
                Mail::to($recipientEmail)->send(new ContactInquiryAdminNotification($inquiry));
            }
            Mail::to($inquiry->email)->send(new ContactInquiryCustomerAcknowledgement($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Contact inquiry email delivery failed: ' . $e->getMessage(), [
                'contact_inquiry_id' => $inquiry->id,
                'reference_number' => $inquiry->reference_number,
            ]);
        }

        return redirect()->route('contact.index')
            ->withFragment('contact-form-section')
            ->with('contact_success', "Thank you, {$inquiry->name}! Your enquiry has been received (Reference: {$inquiry->reference_number}). Our team will respond as soon as possible.")
            ->with('contact_reference', $inquiry->reference_number);
    }
}
