<?php

namespace App\Http\Controllers;

use App\Mail\TourInquiryAdminNotification;
use App\Mail\TourInquiryCustomerAcknowledgement;
use App\Models\Tour;
use App\Models\TourInquiry;
use App\Rules\RecaptchaV2Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class TourInquiryController extends Controller
{
    /**
     * Handle public Tour Inquiry submission for a specific published tour.
     */
    public function store(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $tour = Tour::published()->where('slug', $slug)->firstOrFail();

        // Honeypot spam trap: if filled by a bot, return silent success without saving
        if (filled($request->input('website_url'))) {
            $msg = 'Thank you! Your inquiry has been received. Our team will contact you shortly.';

            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $msg])
                : back()->with('inquiry_success', $msg);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:180'],
            'phone' => ['required', 'string', 'max:50'],
            'travel_date' => ['nullable', 'date', 'after_or_equal:today'],
            'travellers' => ['nullable', 'integer', 'min:1', 'max:100'],
            'contact_method' => ['required', 'string', Rule::in(array_keys(TourInquiry::CONTACT_METHODS))],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
            'g-recaptcha-response' => RecaptchaV2Rule::isEnabled() ? ['required', new RecaptchaV2Rule()] : ['nullable'],
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone or WhatsApp number.',
            'travel_date.after_or_equal' => 'Preferred travel date cannot be in the past.',
            'consent.accepted' => 'Please confirm that Senuka Tours may contact you regarding this inquiry.',
            'g-recaptcha-response.required' => 'Please complete the "I\'m not a robot" reCAPTCHA verification.',
        ]);

        // Guard against accidental rapid duplicate submissions (same tour + email within 60 seconds)
        $recentDuplicate = TourInquiry::where('tour_id', $tour->id)
            ->where('email', $validated['email'])
            ->where('created_at', '>=', now()->subSeconds(60))
            ->first();

        if ($recentDuplicate) {
            $msg = "We already received your inquiry for \"{$tour->title}\". Our travel specialist will reach out to you shortly.";

            return $request->expectsJson()
                ? response()->json(['success' => true, 'duplicate' => true, 'message' => $msg])
                : back()->with('inquiry_success', $msg);
        }

        $inquiry = TourInquiry::create([
            'tour_id' => $tour->id,
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'travel_date' => $validated['travel_date'] ?? null,
            'travellers' => $validated['travellers'] ?? null,
            'contact_method' => $validated['contact_method'],
            'message' => isset($validated['message']) ? trim($validated['message']) : null,
            'consent' => true,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $inquiry->load('tour');

        // Send Admin notification & Customer acknowledgement emails
        $adminEmail = config('mail.admin_email') ?: config('mail.from.address');
        try {
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new TourInquiryAdminNotification($inquiry));
            }
            Mail::to($inquiry->email)->send(new TourInquiryCustomerAcknowledgement($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Tour inquiry email delivery failed: ' . $e->getMessage(), [
                'inquiry_id' => $inquiry->id,
                'tour_id' => $tour->id,
            ]);
        }

        $successMessage = "Thank you, {$inquiry->name}! Your inquiry for \"{$tour->title}\" has been sent. Our travel specialist will contact you via {$inquiry->contact_method_label} shortly.";

        return $request->expectsJson()
            ? response()->json([
                'success' => true,
                'message' => $successMessage,
                'inquiry_id' => $inquiry->id,
            ], 201)
            : back()->with('inquiry_success', $successMessage);
    }
}
