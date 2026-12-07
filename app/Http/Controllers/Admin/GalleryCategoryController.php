<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryCategoryController extends Controller
{
    public function index(): View
    {
        $categories = GalleryCategory::ordered()
            ->withCount('images')
            ->get();

        return view('admin.gallery.categories', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        GalleryCategory::create([
            'name' => trim($validated['name']),
            'slug' => GalleryCategory::generateUniqueSlug($validated['name']),
            'description' => filled($validated['description'] ?? null) ? trim($validated['description']) : null,
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.gallery.categories.index')
            ->with('success', 'Gallery category created successfully.');
    }

    public function edit(GalleryCategory $category): View
    {
        $otherCategories = GalleryCategory::where('id', '!=', $category->id)->ordered()->get();

        return view('admin.gallery.category-edit', compact('category', 'otherCategories'));
    }

    public function update(Request $request, GalleryCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:gallery_categories,slug,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = filled($validated['slug'] ?? null)
            ? \Illuminate\Support\Str::slug($validated['slug'])
            : GalleryCategory::generateUniqueSlug($validated['name'], $category->id);

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $slug ?: $category->slug,
            'description' => filled($validated['description'] ?? null) ? trim($validated['description']) : null,
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.gallery.categories.index')
            ->with('success', 'Gallery category updated successfully.');
    }

    public function destroy(Request $request, GalleryCategory $category): RedirectResponse
    {
        $reassignId = $request->input('reassign_category_id');

        if ($reassignId && (int) $reassignId !== $category->id && GalleryCategory::where('id', (int) $reassignId)->exists()) {
            GalleryImage::where('gallery_category_id', $category->id)
                ->update(['gallery_category_id' => (int) $reassignId]);
        } else {
            // Safe uncategorized fallback — never deletes images
            GalleryImage::where('gallery_category_id', $category->id)
                ->update(['gallery_category_id' => null]);
        }

        $category->delete();

        return redirect()->route('admin.gallery.categories.index')
            ->with('success', 'Gallery category deleted safely without deleting any photos.');
    }
}
