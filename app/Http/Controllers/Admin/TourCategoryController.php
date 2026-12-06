<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Services\TourImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TourCategoryController extends Controller
{
    public function __construct(
        private readonly TourImageService $imageService
    ) {}

    public function index(Request $request): View
    {
        $query = TourCategory::withCount([
            'tours',
            'tours as published_tours_count' => fn ($q) => $q->published(),
        ]);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'inactive'], true)) {
                $query->where('status', $status);
            }
        }

        $categories = $query->orderBy('name')->paginate(12)->withQueryString();
        $allCategories = TourCategory::orderBy('name')->get(['id', 'name']);

        return view('admin.tours.categories.index', compact('categories', 'allCategories'));
    }

    public function create(): View
    {
        return view('admin.tours.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:tour_categories,name'],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:tour_categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : TourCategory::generateUniqueSlug($validated['name']);

        $imagePath = $request->hasFile('image')
            ? $this->imageService->store($request->file('image'), 'tours/categories')
            : null;

        $category = TourCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tour-categories.index')
            ->with('success', "Tour category '{$category->name}' created successfully.");
    }

    public function edit(TourCategory $category): View
    {
        $category->loadCount('tours');

        return view('admin.tours.categories.edit', compact('category'));
    }

    public function update(Request $request, TourCategory $category): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('tour_categories', 'name')->ignore($category->id)],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('tour_categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : TourCategory::generateUniqueSlug($validated['name'], $category->id);

        $imagePath = $category->image;

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->imageService->delete($category->image);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->replace($request->file('image'), $category->image, 'tours/categories');
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tour-categories.index')
            ->with('success', "Tour category '{$category->name}' updated successfully.");
    }

    public function destroy(Request $request, TourCategory $category): RedirectResponse
    {
        $toursCount = Tour::withTrashed()->where('category_id', $category->id)->count();

        if ($toursCount > 0) {
            if (!$request->filled('reassign_category_id')) {
                return back()->withErrors([
                    'error' => "Cannot delete category '{$category->name}' because {$toursCount} tour(s) belong to it. Please reassign them to another category first.",
                ]);
            }

            $validated = $request->validate([
                'reassign_category_id' => [
                    'required',
                    'integer',
                    Rule::exists('tour_categories', 'id'),
                    Rule::notIn([$category->id]),
                ],
            ]);

            $target = TourCategory::findOrFail($validated['reassign_category_id']);

            DB::transaction(function () use ($category, $target) {
                Tour::withTrashed()
                    ->where('category_id', $category->id)
                    ->update(['category_id' => $target->id]);

                $this->imageService->delete($category->image);
                $category->delete();
            });

            return redirect()->route('admin.tour-categories.index')
                ->with('success', "Category '{$category->name}' deleted and {$toursCount} tour(s) reassigned to '{$target->name}'.");
        }

        $name = $category->name;
        $this->imageService->delete($category->image);
        $category->delete();

        return redirect()->route('admin.tour-categories.index')
            ->with('success', "Tour category '{$name}' deleted successfully.");
    }
}
