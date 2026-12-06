<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $inquiry->load(['tour.category', 'tour.destinations', 'tour.destination']);

        return view('admin.inquiries.show', compact('inquiry'));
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
