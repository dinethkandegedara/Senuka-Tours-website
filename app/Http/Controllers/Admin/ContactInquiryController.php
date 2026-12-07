<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminInquiryReplyMail;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'total' => ContactInquiry::count(),
            'new' => ContactInquiry::where('status', 'new')->count(),
            'contacted' => ContactInquiry::where('status', 'contacted')->count(),
            'closed' => ContactInquiry::where('status', 'closed')->count(),
        ];

        $query = ContactInquiry::latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if (array_key_exists($status, ContactInquiry::STATUSES)) {
                $query->where('status', $status);
            }
        }

        if ($subject = $request->input('subject')) {
            if (in_array($subject, ContactInquiry::SUBJECTS, true)) {
                $query->where('subject', $subject);
            }
        }

        $inquiries = $query->paginate(15)->withQueryString();

        return view('admin.contact-inquiries.index', compact('inquiries', 'stats'));
    }

    public function show(ContactInquiry $contactInquiry): View
    {
        $contactInquiry->load('replies.admin');

        return view('admin.contact-inquiries.show', [
            'inquiry' => $contactInquiry,
        ]);
    }

    public function reply(Request $request, ContactInquiry $contactInquiry): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        $subject = trim($validated['subject']);
        $body = trim($validated['body']);
        $referenceLabel = "{$contactInquiry->subject} (Ref: {$contactInquiry->reference_number})";

        $deliveryStatus = 'sent';
        $deliveryError = null;

        try {
            Mail::to($contactInquiry->email)->send(new AdminInquiryReplyMail(
                customerName: $contactInquiry->name,
                replySubject: $subject,
                replyBody: $body,
                referenceLabel: $referenceLabel,
            ));
        } catch (\Throwable $e) {
            $deliveryStatus = 'failed';
            $deliveryError = $e->getMessage();
            Log::warning('Admin contact inquiry reply email failed: ' . $e->getMessage(), [
                'contact_inquiry_id' => $contactInquiry->id,
                'reference_number' => $contactInquiry->reference_number,
                'recipient' => $contactInquiry->email,
            ]);
        }

        $contactInquiry->replies()->create([
            'admin_user_id' => Auth::id(),
            'recipient_email' => $contactInquiry->email,
            'subject' => $subject,
            'body' => $body,
            'delivery_status' => $deliveryStatus,
            'delivery_error' => $deliveryError,
            'sent_at' => $deliveryStatus === 'sent' ? now() : null,
        ]);

        if ($deliveryStatus === 'sent' && $contactInquiry->status === 'new') {
            $contactInquiry->update(['status' => 'contacted']);
        }

        if ($deliveryStatus === 'failed') {
            return redirect()->route('admin.contact-inquiries.show', $contactInquiry)
                ->with('warning', "Reply was logged, but email delivery to {$contactInquiry->email} failed. Please verify your SMTP settings or reply via WhatsApp.");
        }

        return redirect()->route('admin.contact-inquiries.show', $contactInquiry)
            ->with('success', "Reply email sent to {$contactInquiry->email} and logged in reply history.");
    }

    public function update(Request $request, ContactInquiry $contactInquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(ContactInquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $contactInquiry->update([
            'status' => $validated['status'],
            'admin_notes' => isset($validated['admin_notes']) ? trim($validated['admin_notes']) : null,
        ]);

        return redirect()->route('admin.contact-inquiries.show', $contactInquiry)
            ->with('success', "Contact enquiry {$contactInquiry->reference_number} updated successfully.");
    }

    public function destroy(ContactInquiry $contactInquiry): RedirectResponse
    {
        $ref = $contactInquiry->reference_number;
        $contactInquiry->delete();

        return redirect()->route('admin.contact-inquiries.index')
            ->with('success', "Contact enquiry {$ref} deleted successfully.");
    }
}
