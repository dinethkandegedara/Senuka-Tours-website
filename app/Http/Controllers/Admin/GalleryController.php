<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Services\GalleryImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(private GalleryImageService $imageService)
    {
    }

    public function index(Request $request): View
    {
        $stats = [
            'total' => GalleryImage::count(),
            'published' => GalleryImage::where('status', 'published')->count(),
            'draft' => GalleryImage::where('status', 'draft')->count(),
            'featured' => GalleryImage::where('is_featured', true)->count(),
        ];

        $query = GalleryImage::with(['category', 'uploader'])->ordered();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('caption', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            if ($categoryId === 'uncategorized') {
                $query->whereNull('gallery_category_id');
            } else {
                $query->where('gallery_category_id', (int) $categoryId);
            }
        }

        if ($status = $request->input('status')) {
            if (array_key_exists($status, GalleryImage::STATUSES)) {
                $query->where('status', $status);
            }
        }

        $images = $query->paginate(20)->withQueryString();
        $categories = GalleryCategory::ordered()->get();

        return view('admin.gallery.index', compact('images', 'stats', 'categories'));
    }

    public function create(): View
    {
        $categories = GalleryCategory::ordered()->get();

        return view('admin.gallery.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=200,min_height=200'],
            'default_category_id' => ['nullable', 'integer', 'exists:gallery_categories,id'],
            'default_status' => ['required', 'string', Rule::in(array_keys(GalleryImage::STATUSES))],
            'meta' => ['nullable', 'array'],
            'meta.*.title' => ['nullable', 'string', 'max:160'],
            'meta.*.caption' => ['nullable', 'string', 'max:500'],
            'meta.*.alt_text' => ['nullable', 'string', 'max:255'],
            'meta.*.category_id' => ['nullable', 'integer', 'exists:gallery_categories,id'],
            'meta.*.display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta.*.is_featured' => ['nullable', 'boolean'],
        ], [
            'images.required' => 'Please select at least one image to upload.',
            'images.*.image' => 'Each uploaded file must be a valid image.',
            'images.*.mimes' => 'Supported formats are JPG, JPEG, PNG, and WebP.',
            'images.*.max' => 'Each image must be 8 MB or smaller.',
            'images.*.dimensions' => 'Each image must be at least 200x200 pixels.',
        ]);

        $files = $request->file('images', []);
        $metaList = $request->input('meta', []);
        $defaultCategoryId = $validated['default_category_id'] ?? null;
        $defaultStatus = $validated['default_status'];

        $createdCount = 0;

        foreach ($files as $index => $file) {
            $stored = $this->imageService->store($file);
            $itemMeta = is_array($metaList[$index] ?? null) ? $metaList[$index] : [];

            $title = trim((string) ($itemMeta['title'] ?? ''));
            $caption = trim((string) ($itemMeta['caption'] ?? ''));
            $altText = trim((string) ($itemMeta['alt_text'] ?? ''));

            if ($altText === '') {
                $altText = $title !== '' ? $title : 'Sri Lanka travel photograph — Senuka Tours';
            }

            $categoryId = isset($itemMeta['category_id']) && $itemMeta['category_id'] !== ''
                ? (int) $itemMeta['category_id']
                : ($defaultCategoryId ? (int) $defaultCategoryId : null);

            GalleryImage::create([
                'gallery_category_id' => $categoryId,
                'title' => $title !== '' ? $title : null,
                'caption' => $caption !== '' ? $caption : null,
                'alt_text' => $altText,
                'image_path' => $stored['image_path'],
                'thumbnail_path' => $stored['thumbnail_path'],
                'width' => $stored['width'],
                'height' => $stored['height'],
                'is_featured' => !empty($itemMeta['is_featured']),
                'status' => $defaultStatus,
                'display_order' => isset($itemMeta['display_order']) && $itemMeta['display_order'] !== '' ? (int) $itemMeta['display_order'] : 0,
                'uploaded_by' => Auth::id(),
            ]);

            $createdCount++;
        }

        $message = $createdCount === 1
            ? '1 gallery photo uploaded successfully.'
            : "{$createdCount} gallery photos uploaded successfully.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('admin.gallery.index'),
            ], 201);
        }

        return redirect()->route('admin.gallery.index')->with('success', $message);
    }

    public function edit(GalleryImage $galleryImage): View
    {
        $categories = GalleryCategory::ordered()->get();

        return view('admin.gallery.edit', [
            'image' => $galleryImage,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, GalleryImage $galleryImage): RedirectResponse
    {
        $validated = $request->validate([
            'gallery_category_id' => ['nullable', 'integer', 'exists:gallery_categories,id'],
            'title' => ['nullable', 'string', 'max:160'],
            'caption' => ['nullable', 'string', 'max:500'],
            'alt_text' => ['required', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', 'string', Rule::in(array_keys(GalleryImage::STATUSES))],
            'is_featured' => ['nullable', 'boolean'],
            'replacement_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=200,min_height=200'],
        ]);

        $updateData = [
            'gallery_category_id' => $validated['gallery_category_id'] ?? null,
            'title' => filled($validated['title'] ?? null) ? trim($validated['title']) : null,
            'caption' => filled($validated['caption'] ?? null) ? trim($validated['caption']) : null,
            'alt_text' => trim($validated['alt_text']),
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('replacement_image')) {
            $oldImage = $galleryImage->image_path;
            $oldThumb = $galleryImage->thumbnail_path;

            $stored = $this->imageService->store($request->file('replacement_image'));
            $updateData['image_path'] = $stored['image_path'];
            $updateData['thumbnail_path'] = $stored['thumbnail_path'];
            $updateData['width'] = $stored['width'];
            $updateData['height'] = $stored['height'];

            $this->imageService->deleteFiles($oldImage, $oldThumb);
        }

        $galleryImage->update($updateData);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery image updated successfully.');
    }

    public function togglePublish(GalleryImage $galleryImage): RedirectResponse
    {
        $nextStatus = $galleryImage->status === 'published' ? 'draft' : 'published';
        $galleryImage->update(['status' => $nextStatus]);

        return back()->with('success', "Image status updated to {$nextStatus}.");
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in(['publish', 'unpublish', 'delete'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:gallery_images,id'],
        ]);

        $images = GalleryImage::whereIn('id', $validated['ids'])->get();
        $count = $images->count();

        if ($validated['action'] === 'publish') {
            GalleryImage::whereIn('id', $validated['ids'])->update(['status' => 'published']);
            return back()->with('success', "{$count} gallery " . ($count === 1 ? 'photo' : 'photos') . ' published.');
        }

        if ($validated['action'] === 'unpublish') {
            GalleryImage::whereIn('id', $validated['ids'])->update(['status' => 'draft']);
            return back()->with('success', "{$count} gallery " . ($count === 1 ? 'photo' : 'photos') . ' unpublished.');
        }

        foreach ($images as $img) {
            $this->imageService->deleteFiles($img->image_path, $img->thumbnail_path);
            $img->forceDelete();
        }

        return back()->with('success', "{$count} gallery " . ($count === 1 ? 'photo' : 'photos') . ' permanently deleted.');
    }

    public function destroy(GalleryImage $galleryImage): RedirectResponse
    {
        $this->imageService->deleteFiles($galleryImage->image_path, $galleryImage->thumbnail_path);
        $galleryImage->forceDelete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery image deleted and stored files cleaned up.');
    }
}
