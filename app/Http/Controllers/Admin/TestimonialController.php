<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Services\TourImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(
        private readonly TourImageService $imageService
    ) {}

    public function index(Request $request): View
    {
        $stats = [
            'total' => Testimonial::count(),
            'published' => Testimonial::where('status', 'published')->count(),
            'draft' => Testimonial::where('status', 'draft')->count(),
            'featured' => Testimonial::where('is_featured', true)->count(),
        ];

        $query = Testimonial::with('tour')->ordered();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_location', 'like', "%{$search}%")
                    ->orWhere('review', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['published', 'draft'], true)) {
                $query->where('status', $status);
            }
        }

        if ($rating = $request->input('rating')) {
            $query->where('rating', (int) $rating);
        }

        $testimonials = $query->paginate(12)->withQueryString();

        return view('admin.testimonials.index', compact('testimonials', 'stats'));
    }

    public function create(): View
    {
        $tours = Tour::orderBy('title')->get(['id', 'title']);

        return view('admin.testimonials.create', compact('tours'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);

        $avatarPath = $request->hasFile('avatar')
            ? $this->imageService->store($request->file('avatar'), 'testimonials/avatars')
            : null;

        $testimonial = Testimonial::create([
            'tour_id' => $validated['tour_id'] ?? null,
            'customer_name' => trim($validated['customer_name']),
            'customer_location' => isset($validated['customer_location']) ? trim($validated['customer_location']) : null,
            'rating' => (int) $validated['rating'],
            'review' => trim($validated['review']),
            'source' => $validated['source'] ?? 'Verified Traveler',
            'avatar' => $avatarPath,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', "Testimonial from '{$testimonial->customer_name}' added successfully.");
    }

    public function edit(Testimonial $testimonial): View
    {
        $tours = Tour::orderBy('title')->get(['id', 'title']);

        return view('admin.testimonials.edit', compact('testimonial', 'tours'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $this->validateRequest($request);

        $avatarPath = $testimonial->avatar;
        if ($request->boolean('remove_avatar') && !$request->hasFile('avatar')) {
            $this->imageService->delete($testimonial->avatar);
            $avatarPath = null;
        }
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->imageService->replace($request->file('avatar'), $testimonial->avatar, 'testimonials/avatars');
        }

        $testimonial->update([
            'tour_id' => $validated['tour_id'] ?? null,
            'customer_name' => trim($validated['customer_name']),
            'customer_location' => isset($validated['customer_location']) ? trim($validated['customer_location']) : null,
            'rating' => (int) $validated['rating'],
            'review' => trim($validated['review']),
            'source' => $validated['source'] ?? 'Verified Traveler',
            'avatar' => $avatarPath,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', "Testimonial from '{$testimonial->customer_name}' updated successfully.");
    }

    public function toggleStatus(Testimonial $testimonial): RedirectResponse
    {
        $next = $testimonial->isPublished() ? 'draft' : 'published';
        $testimonial->update(['status' => $next]);

        return back()->with('success', "Testimonial status updated to " . ucfirst($next) . '.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $name = $testimonial->customer_name;
        $this->imageService->delete($testimonial->avatar);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', "Testimonial from '{$name}' deleted successfully.");
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_location' => ['nullable', 'string', 'max:140'],
            'tour_id' => ['nullable', 'integer', 'exists:tours,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:60'],
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(['published', 'draft'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }
}
