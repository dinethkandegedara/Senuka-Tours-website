<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourImage;
use App\Models\TourSlugRedirect;
use App\Models\User;
use App\Services\HtmlSanitizer;
use App\Services\TourImageService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TourController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly TourImageService $imageService
    ) {}

    /**
     * Tour Management Dashboard & Listing.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total_tours' => Tour::count(),
            'published_tours' => Tour::published()->count(),
            'draft_tours' => Tour::where('status', 'draft')->count(),
            'featured_tours' => Tour::where('is_featured', true)->count(),
            'total_categories' => TourCategory::count(),
            'total_destinations' => Destination::count(),
        ];

        $query = Tour::with(['category', 'destination', 'author']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        if ($destinationId = $request->input('destination')) {
            $query->where('destination_id', $destinationId);
        }

        if ($status = $request->input('status')) {
            if ($status === 'published') {
                $query->published();
            } elseif ($status === 'draft') {
                $query->where('status', 'draft');
            } elseif ($status === 'scheduled') {
                $now = now();
                $query->where(function ($q) use ($now) {
                    $q->where(fn ($s) => $s->where('status', 'scheduled')->whereNotNull('published_at')->where('published_at', '>', $now))
                        ->orWhere(fn ($p) => $p->where('status', 'published')->whereNotNull('published_at')->where('published_at', '>', $now));
                });
            }
        }

        if ($request->filled('featured') && in_array($request->input('featured'), ['0', '1'], true)) {
            $query->where('is_featured', $request->input('featured') === '1');
        }

        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'price_asc' => $query->orderByRaw('COALESCE(discounted_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discounted_price, regular_price) DESC'),
            default => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };

        $tours = $query->paginate(10)->withQueryString();
        $categories = TourCategory::orderBy('name')->get(['id', 'name']);
        $destinations = Destination::orderBy('name')->get(['id', 'name']);

        return view('admin.tours.index', compact('tours', 'categories', 'destinations', 'stats'));
    }

    /**
     * Show Create Tour CMS Editor.
     */
    public function create(): View
    {
        $categories = TourCategory::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();
        $activities = Activity::orderBy('name')->get();
        $authors = User::where('status', 'active')->orderBy('name')->get(['id', 'name', 'role']);

        return view('admin.tours.create', compact('categories', 'destinations', 'activities', 'authors'));
    }

    /**
     * Store a newly created tour with itinerary, gallery, inclusions, exclusions, highlights, and FAQs.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->prepareSlugAndAction($request);
        $validated = $this->validateTourRequest($request);
        $sanitizedDescription = $this->sanitizeAndValidateDescription($validated['description']);

        if ($validated['status'] === 'scheduled' && empty($validated['published_at'])) {
            throw ValidationException::withMessages([
                'published_at' => 'Please select a scheduled publication date and time.',
            ]);
        }

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : Tour::generateUniqueSlug($validated['title']);

        $publishedAt = $this->resolvePublishedAt($validated['status'], $validated['published_at'] ?? null);

        $tour = DB::transaction(function () use ($request, $validated, $sanitizedDescription, $slug, $publishedAt) {
            $featuredPath = $request->hasFile('featured_image')
                ? $this->imageService->store($request->file('featured_image'), 'tours/featured')
                : null;

            $destinationIds = collect($validated['destination_ids'] ?? [])
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            if (empty($destinationIds) && !empty($validated['destination_id'])) {
                $destinationIds = [(int) $validated['destination_id']];
            }

            $primaryDestinationId = $destinationIds[0] ?? ($validated['destination_id'] ?? null);

            $tour = Tour::create([
                'category_id' => $validated['category_id'],
                'destination_id' => $primaryDestinationId,
                'author_id' => $validated['author_id'] ?? Auth::id(),
                'title' => $validated['title'],
                'slug' => $slug,
                'excerpt' => $validated['excerpt'],
                'description' => $sanitizedDescription,
                'featured_image' => $featuredPath,
                'duration_days' => (int) $validated['duration_days'],
                'duration_nights' => (int) ($validated['duration_nights'] ?? 0),
                'duration_label' => $validated['duration_label'] ?? null,
                'regular_price' => $validated['regular_price'],
                'discounted_price' => $validated['discounted_price'] ?? null,
                'currency' => strtoupper($validated['currency'] ?? 'LKR'),
                'price_label' => $validated['price_label'],
                'difficulty' => $validated['difficulty'] ?? null,
                'min_group_size' => $validated['min_group_size'] ?? null,
                'max_group_size' => $validated['max_group_size'] ?? null,
                'recommended_age' => $validated['recommended_age'] ?? null,
                'languages' => $validated['languages'] ?? null,
                'transportation' => $validated['transportation'] ?? null,
                'accommodation' => $validated['accommodation'] ?? null,
                'meeting_point' => $validated['meeting_point'] ?? null,
                'cancellation_policy' => $validated['cancellation_policy'] ?? null,
                'important_notes' => $validated['important_notes'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'seo_title' => $validated['seo_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords' => $validated['meta_keywords'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'published_at' => $publishedAt,
            ]);

            $activityIds = collect($validated['activity_ids'] ?? [])
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $tour->destinations()->sync($destinationIds);
            $tour->activities()->sync($activityIds);
            $this->syncGalleryImages($request, $tour);
            $this->syncItinerary($request, $tour);
            $this->syncSimpleList($tour, 'inclusions', $request->input('inclusions', []));
            $this->syncSimpleList($tour, 'exclusions', $request->input('exclusions', []));
            $this->syncSimpleList($tour, 'highlights', $request->input('highlights', []));
            $this->syncFaqs($tour, $request->input('faqs', []));

            return $tour;
        });

        $message = match ($tour->status) {
            'published' => "Tour '{$tour->title}' published successfully!",
            'scheduled' => "Tour '{$tour->title}' scheduled for " . $tour->published_at?->format('M d, Y H:i') . '.',
            default => "Tour draft '{$tour->title}' saved successfully.",
        };

        return redirect()->route('admin.tours.edit', $tour)
            ->with('success', $message);
    }

    /**
     * Admin Tour Details overview.
     */
    public function show(Tour $tour): View
    {
        $tour->load(['category', 'destination', 'destinations', 'activities', 'author', 'itinerary', 'images', 'inclusions', 'exclusions', 'highlights', 'faqs']);

        return view('admin.tours.show', compact('tour'));
    }

    /**
     * Show Edit Tour CMS Editor.
     */
    public function edit(Tour $tour): View
    {
        $tour->load(['destinations', 'activities', 'itinerary', 'images', 'inclusions', 'exclusions', 'highlights', 'faqs']);
        $categories = TourCategory::orderBy('name')->get();
        $destinations = Destination::orderBy('name')->get();
        $activities = Activity::orderBy('name')->get();
        $authors = User::where('status', 'active')
            ->orWhere('id', $tour->author_id)
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return view('admin.tours.edit', compact('tour', 'categories', 'destinations', 'activities', 'authors'));
    }

    /**
     * Update an existing tour, preserving old-slug redirect if a published tour's slug changes.
     */
    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $this->prepareSlugAndAction($request);
        $validated = $this->validateTourRequest($request, $tour->id);
        $sanitizedDescription = $this->sanitizeAndValidateDescription($validated['description']);

        if ($validated['status'] === 'scheduled' && empty($validated['published_at'])) {
            throw ValidationException::withMessages([
                'published_at' => 'Please select a scheduled publication date and time.',
            ]);
        }

        $oldSlug = $tour->slug;
        $wasPublished = $tour->isPubliclyVisible();

        $newSlug = !empty($validated['slug'])
            ? $validated['slug']
            : Tour::generateUniqueSlug($validated['title'], $tour->id);

        $publishedAt = $this->resolvePublishedAt($validated['status'], $validated['published_at'] ?? null, $tour->published_at);

        DB::transaction(function () use ($request, $tour, $validated, $sanitizedDescription, $oldSlug, $wasPublished, $newSlug, $publishedAt) {
            $featuredPath = $tour->featured_image;

            if ($request->boolean('remove_featured_image') && !$request->hasFile('featured_image')) {
                $this->imageService->delete($tour->featured_image);
                $featuredPath = null;
            }

            if ($request->hasFile('featured_image')) {
                $featuredPath = $this->imageService->replace(
                    $request->file('featured_image'),
                    $tour->featured_image,
                    'tours/featured'
                );
            }

            $destinationIds = collect($validated['destination_ids'] ?? [])
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            if (empty($destinationIds) && !empty($validated['destination_id'])) {
                $destinationIds = [(int) $validated['destination_id']];
            }

            $primaryDestinationId = $destinationIds[0] ?? ($validated['destination_id'] ?? null);

            $tour->update([
                'category_id' => $validated['category_id'],
                'destination_id' => $primaryDestinationId,
                'author_id' => $validated['author_id'] ?? $tour->author_id,
                'title' => $validated['title'],
                'slug' => $newSlug,
                'excerpt' => $validated['excerpt'],
                'description' => $sanitizedDescription,
                'featured_image' => $featuredPath,
                'duration_days' => (int) $validated['duration_days'],
                'duration_nights' => (int) ($validated['duration_nights'] ?? 0),
                'duration_label' => $validated['duration_label'] ?? null,
                'regular_price' => $validated['regular_price'],
                'discounted_price' => $validated['discounted_price'] ?? null,
                'currency' => strtoupper($validated['currency'] ?? 'LKR'),
                'price_label' => $validated['price_label'],
                'difficulty' => $validated['difficulty'] ?? null,
                'min_group_size' => $validated['min_group_size'] ?? null,
                'max_group_size' => $validated['max_group_size'] ?? null,
                'recommended_age' => $validated['recommended_age'] ?? null,
                'languages' => $validated['languages'] ?? null,
                'transportation' => $validated['transportation'] ?? null,
                'accommodation' => $validated['accommodation'] ?? null,
                'meeting_point' => $validated['meeting_point'] ?? null,
                'cancellation_policy' => $validated['cancellation_policy'] ?? null,
                'important_notes' => $validated['important_notes'] ?? null,
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'seo_title' => $validated['seo_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords' => $validated['meta_keywords'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'published_at' => $publishedAt,
            ]);

            // Maintain old-slug redirect for published tours whose slug changed
            if ($wasPublished && $oldSlug !== $newSlug) {
                TourSlugRedirect::where('old_slug', $newSlug)->delete();
                TourSlugRedirect::updateOrCreate(
                    ['old_slug' => $oldSlug],
                    ['tour_id' => $tour->id]
                );
            }

            $activityIds = collect($validated['activity_ids'] ?? [])
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $tour->destinations()->sync($destinationIds);
            $tour->activities()->sync($activityIds);
            $this->syncGalleryImages($request, $tour);
            $this->syncItinerary($request, $tour);
            $this->syncSimpleList($tour, 'inclusions', $request->input('inclusions', []));
            $this->syncSimpleList($tour, 'exclusions', $request->input('exclusions', []));
            $this->syncSimpleList($tour, 'highlights', $request->input('highlights', []));
            $this->syncFaqs($tour, $request->input('faqs', []));
        });

        return redirect()->route('admin.tours.edit', $tour)
            ->with('success', "Tour '{$tour->title}' updated successfully.");
    }

    /**
     * Quick Publish / Unpublish toggle from the listing table.
     */
    public function togglePublish(Tour $tour): RedirectResponse
    {
        if ($tour->status === 'published') {
            $tour->update(['status' => 'draft']);
            $msg = "Tour '{$tour->title}' has been unpublished (moved to Draft).";
        } else {
            $tour->update([
                'status' => 'published',
                'published_at' => $tour->published_at && $tour->published_at->lte(now()) ? $tour->published_at : now(),
            ]);
            $msg = "Tour '{$tour->title}' has been published!";
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete tour and safely clean up uploaded images.
     */
    public function destroy(Tour $tour): RedirectResponse
    {
        $title = $tour->title;
        $tour->load(['images', 'itinerary']);

        $this->imageService->delete($tour->featured_image);
        foreach ($tour->images as $img) {
            $this->imageService->delete($img->image_path);
        }
        foreach ($tour->itinerary as $day) {
            $this->imageService->delete($day->image);
        }

        $tour->delete();

        return redirect()->route('admin.tours.index')
            ->with('success', "Tour '{$title}' was deleted.");
    }

    /**
     * Authenticated preview of saved tour (including draft/scheduled) on the public single tour layout.
     */
    public function preview(Tour $tour): View
    {
        $tour->load(['category', 'destination', 'author', 'itinerary', 'images', 'inclusions', 'exclusions', 'highlights', 'faqs']);
        $relatedTours = $this->loadRelatedTours($tour);

        return view('tours.show', [
            'tour' => $tour,
            'relatedTours' => $relatedTours,
            'isPreview' => true,
        ]);
    }

    /**
     * Inline TinyMCE image upload handler.
     */
    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $this->imageService->store($request->file('file'), 'tours/inline');

        return response()->json([
            'location' => route('media.public', ['path' => $path]),
        ]);
    }

    /**
     * AJAX unique slug generator.
     */
    public function generateSlug(Request $request): JsonResponse
    {
        $title = (string) $request->query('title', '');
        $ignoreId = $request->filled('ignore_id') ? $request->integer('ignore_id') : null;

        return response()->json([
            'slug' => Tour::generateUniqueSlug($title, $ignoreId),
        ]);
    }

    private function prepareSlugAndAction(Request $request): void
    {
        $rawSlug = trim((string) $request->input('slug'));
        if ($rawSlug !== '') {
            $normalized = Str::slug($rawSlug);
            $request->merge(['slug' => $normalized !== '' ? $normalized : $rawSlug]);
        } else {
            $request->merge(['slug' => null]);
        }

        if ($request->input('discounted_price') === '') {
            $request->merge(['discounted_price' => null]);
        }

        if ($action = $request->input('submit_action')) {
            if ($action === 'draft') {
                $request->merge(['status' => 'draft']);
            } elseif ($action === 'publish' && $request->input('status') !== 'scheduled') {
                $request->merge(['status' => 'published']);
            }
        }
    }

    private function validateTourRequest(Request $request, ?int $ignoreId = null): array
    {
        $slugRule = Rule::unique('tours', 'slug');
        if ($ignoreId) {
            $slugRule->ignore($ignoreId);
        }

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slugRule],
            'excerpt' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:tour_categories,id'],
            'destination_id' => ['nullable', 'integer', 'exists:destinations,id'],
            'destination_ids' => ['nullable', 'array'],
            'destination_ids.*' => ['integer', 'exists:destinations,id'],
            'activity_ids' => ['nullable', 'array'],
            'activity_ids.*' => ['integer', 'exists:activities,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_featured_image' => ['nullable', 'boolean'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'duration_nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'duration_label' => ['nullable', 'string', 'max:80'],
            'regular_price' => ['required', 'numeric', 'min:0'],
            'discounted_price' => ['nullable', 'numeric', 'min:0', 'lte:regular_price'],
            'currency' => ['nullable', 'string', 'max:8'],
            'price_label' => ['required', 'string', Rule::in(array_keys(Tour::PRICE_LABELS))],
            'difficulty' => ['nullable', 'string', Rule::in(array_keys(Tour::DIFFICULTIES))],
            'min_group_size' => ['nullable', 'integer', 'min:1', 'max:500'],
            'max_group_size' => ['nullable', 'integer', 'min:1', 'max:500', 'gte:min_group_size'],
            'recommended_age' => ['nullable', 'string', 'max:80'],
            'languages' => ['nullable', 'string', 'max:160'],
            'transportation' => ['nullable', 'string', 'max:160'],
            'accommodation' => ['nullable', 'string', 'max:160'],
            'meeting_point' => ['nullable', 'string', 'max:255'],
            'cancellation_policy' => ['nullable', 'string', 'max:2000'],
            'important_notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'scheduled'])],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'itinerary' => ['nullable', 'array'],
            'itinerary.*.day_number' => ['nullable', 'integer', 'min:1', 'max:365'],
            'itinerary.*.title' => ['nullable', 'string', 'max:255'],
            'itinerary.*.description' => ['nullable', 'string', 'max:5000'],
            'itinerary.*.image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'inclusions' => ['nullable', 'array'],
            'exclusions' => ['nullable', 'array'],
            'highlights' => ['nullable', 'array'],
            'faqs' => ['nullable', 'array'],
        ]);
    }

    private function sanitizeAndValidateDescription(string $raw): string
    {
        $clean = $this->sanitizer->sanitize($raw);
        $plain = trim(html_entity_decode(strip_tags($clean), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($plain === '' && !str_contains($clean, '<img')) {
            throw ValidationException::withMessages([
                'description' => 'The full tour description cannot be empty.',
            ]);
        }

        return $clean;
    }

    private function resolvePublishedAt(string $status, ?string $inputDate, ?Carbon $existing = null): ?Carbon
    {
        if (!empty($inputDate)) {
            return Carbon::parse($inputDate);
        }

        if ($status === 'published') {
            return $existing ?? now();
        }

        return $existing;
    }

    private function syncGalleryImages(Request $request, Tour $tour): void
    {
        // 1. Delete removed gallery images
        $removeIds = array_map('intval', (array) $request->input('remove_gallery_ids', []));
        if (!empty($removeIds)) {
            $toRemove = TourImage::where('tour_id', $tour->id)->whereIn('id', $removeIds)->get();
            foreach ($toRemove as $img) {
                $this->imageService->delete($img->image_path);
                $img->delete();
            }
        }

        // 2. Update sort order & alt text for remaining existing gallery images
        $existingOrder = (array) $request->input('existing_gallery_order', []);
        $existingAlts = (array) $request->input('existing_gallery_alt', []);
        $maxOrder = 0;

        foreach ($existingOrder as $imageId => $order) {
            if (in_array((int) $imageId, $removeIds, true)) {
                continue;
            }
            $ord = (int) $order;
            $maxOrder = max($maxOrder, $ord);
            TourImage::where('tour_id', $tour->id)
                ->where('id', (int) $imageId)
                ->update([
                    'sort_order' => $ord,
                    'alt_text' => isset($existingAlts[$imageId]) ? Str::limit(trim((string) $existingAlts[$imageId]), 255, '') : null,
                ]);
        }

        // 3. Store newly uploaded gallery images
        if ($request->hasFile('gallery_images')) {
            $newAlts = (array) $request->input('gallery_alt', []);
            foreach ($request->file('gallery_images') as $idx => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $maxOrder++;
                $path = $this->imageService->store($file, 'tours/gallery');
                $tour->images()->create([
                    'image_path' => $path,
                    'alt_text' => isset($newAlts[$idx]) ? Str::limit(trim((string) $newAlts[$idx]), 255, '') : $tour->title,
                    'sort_order' => $maxOrder,
                ]);
            }
        }
    }

    private function syncItinerary(Request $request, Tour $tour): void
    {
        $rows = (array) $request->input('itinerary', []);
        $existingImages = $tour->itinerary()->pluck('image')->filter()->all();
        $retainedImages = [];

        $tour->itinerary()->delete();

        $position = 0;
        foreach ($rows as $idx => $row) {
            $title = trim((string) ($row['title'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));

            if ($title === '' && $description === '') {
                continue;
            }

            $position++;
            $imagePath = trim((string) ($row['existing_image'] ?? '')) ?: null;

            if (!empty($row['remove_image'])) {
                $imagePath = null;
            }

            if ($request->hasFile("itinerary.{$idx}.image")) {
                $imagePath = $this->imageService->store($request->file("itinerary.{$idx}.image"), 'tours/itinerary');
            }

            if ($imagePath) {
                $retainedImages[] = $imagePath;
            }

            $tour->itinerary()->create([
                'day_number' => max(1, (int) ($row['day_number'] ?? $position)),
                'title' => $title ?: "Day {$position}",
                'description' => $description !== '' ? $description : null,
                'image' => $imagePath,
                'sort_order' => (int) ($row['sort_order'] ?? $position),
            ]);
        }

        // Safely clean up orphaned uploaded itinerary images
        foreach ($existingImages as $oldImg) {
            if (!in_array($oldImg, $retainedImages, true)) {
                $this->imageService->delete($oldImg);
            }
        }
    }

    private function syncSimpleList(Tour $tour, string $relation, array $items): void
    {
        $tour->{$relation}()->delete();

        $order = 0;
        foreach ($items as $item) {
            $title = is_array($item) ? trim((string) ($item['title'] ?? '')) : trim((string) $item);
            if ($title === '') {
                continue;
            }
            $order++;
            $tour->{$relation}()->create([
                'title' => Str::limit($title, 255, ''),
                'sort_order' => is_array($item) && isset($item['sort_order']) ? (int) $item['sort_order'] : $order,
            ]);
        }
    }

    private function syncFaqs(Tour $tour, array $faqs): void
    {
        $tour->faqs()->delete();

        $order = 0;
        foreach ($faqs as $faq) {
            $q = trim((string) ($faq['question'] ?? ''));
            $a = trim((string) ($faq['answer'] ?? ''));
            if ($q === '' || $a === '') {
                continue;
            }
            $order++;
            $tour->faqs()->create([
                'question' => Str::limit($q, 255, ''),
                'answer' => $a,
                'sort_order' => isset($faq['sort_order']) ? (int) $faq['sort_order'] : $order,
            ]);
        }
    }

    private function loadRelatedTours(Tour $tour)
    {
        $selected = Tour::with(['category', 'destination'])
            ->published()
            ->where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($selected->count() < 3 && $tour->destination_id) {
            $excludeIds = array_merge([$tour->id], $selected->pluck('id')->all());
            $sameDest = Tour::with(['category', 'destination'])
                ->published()
                ->where('destination_id', $tour->destination_id)
                ->whereNotIn('id', $excludeIds)
                ->orderByDesc('published_at')
                ->limit(3 - $selected->count())
                ->get();
            $selected = $selected->concat($sameDest);
        }

        if ($selected->count() < 3) {
            $excludeIds = array_merge([$tour->id], $selected->pluck('id')->all());
            $recent = Tour::with(['category', 'destination'])
                ->published()
                ->whereNotIn('id', $excludeIds)
                ->orderByDesc('published_at')
                ->limit(3 - $selected->count())
                ->get();
            $selected = $selected->concat($recent);
        }

        return $selected;
    }
}
