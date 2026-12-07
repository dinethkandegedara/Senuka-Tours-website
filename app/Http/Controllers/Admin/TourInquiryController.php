<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminInquiryReplyMail;
use App\Models\Tour;
use App\Models\TourInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TourInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $stats = [
            'total' => TourInquiry::count(),
            'new' => TourInquiry::where('status', 'new')->count(),
            'contacted' => TourInquiry::where('status', 'contacted')->count(),
            'converted' => TourInquiry::where('status', 'converted')->count(),
            'closed' => TourInquiry::where('status', 'closed')->count(),
        ];

        $query = TourInquiry::with('tour')->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($tourId = $request->input('tour_id')) {
            $query->where('tour_id', (int) $tourId);
        }

        if ($status = $request->input('status')) {
            if (array_key_exists($status, TourInquiry::STATUSES)) {
                $query->where('status', $status);
            }
        }

        $inquiries = $query->paginate(15)->withQueryString();
        $tours = Tour::withTrashed()->orderBy('title')->get(['id', 'title']);

        return view('admin.inquiries.index', compact('inquiries', 'stats', 'tours'));
    }

    public function show(TourInquiry $inquiry): View
    {
        $inquiry->load(['tour.category', 'tour.destinations', 'tour.destination', 'replies.admin']);

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function reply(Request $request, TourInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:3', 'max:5000'],
        ]);

        $inquiry->loadMissing('tour');
        $subject = trim($validated['subject']);
        $body = trim($validated['body']);
        $referenceLabel = $inquiry->tour
            ? "Tour Inquiry #{$inquiry->id} — {$inquiry->tour->title}"
            : "Tour Inquiry #{$inquiry->id}";

        $deliveryStatus = 'sent';
        $deliveryError = null;

        try {
            Mail::to($inquiry->email)->send(new AdminInquiryReplyMail(
                customerName: $inquiry->name,
                replySubject: $subject,
                replyBody: $body,
                referenceLabel: $referenceLabel,
            ));
        } catch (\Throwable $e) {
            $deliveryStatus = 'failed';
            $deliveryError = $e->getMessage();
            Log::warning('Admin tour inquiry reply email failed: ' . $e->getMessage(), [
                'inquiry_id' => $inquiry->id,
                'recipient' => $inquiry->email,
            ]);
        }

        $inquiry->replies()->create([
            'admin_user_id' => Auth::id(),
            'recipient_email' => $inquiry->email,
            'subject' => $subject,
            'body' => $body,
            'delivery_status' => $deliveryStatus,
            'delivery_error' => $deliveryError,
            'sent_at' => $deliveryStatus === 'sent' ? now() : null,
        ]);

        if ($deliveryStatus === 'sent' && $inquiry->status === 'new') {
            $inquiry->update(['status' => 'contacted']);
        }

        if ($deliveryStatus === 'failed') {
            return redirect()->route('admin.inquiries.show', $inquiry)
                ->with('warning', "Reply was logged, but email delivery to {$inquiry->email} failed. Please verify your SMTP settings or reply via WhatsApp.");
        }

        return redirect()->route('admin.inquiries.show', $inquiry)
            ->with('success', "Reply email sent to {$inquiry->email} and logged in reply history.");
    }

    public function update(Request $request, TourInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(TourInquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'admin_notes' => isset($validated['admin_notes']) ? trim($validated['admin_notes']) : null,
        ]);

        return redirect()->route('admin.inquiries.show', $inquiry)
            ->with('success', "Inquiry #{$inquiry->id} updated successfully.");
    }

    public function destroy(TourInquiry $inquiry): RedirectResponse
    {
        $id = $inquiry->id;
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', "Inquiry #{$id} deleted successfully.");
    }
}
