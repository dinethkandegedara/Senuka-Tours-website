<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Services\BlogImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct(
        private readonly BlogImageService $imageService
    ) {}

    /**
     * List all blog categories with post counts, search, and status filter.
     */
    public function index(Request $request): View
    {
        $query = BlogCategory::withCount([
            'posts',
            'posts as published_posts_count' => fn ($q) => $q->published(),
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
        $allCategories = BlogCategory::orderBy('name')->get(['id', 'name']);

        return view('admin.blog.categories.index', compact('categories', 'allCategories'));
    }

    /**
     * Show the create category form.
     */
    public function create(): View
    {
        return view('admin.blog.categories.create');
    }

    /**
     * Store a newly created blog category.
     */
    public function store(Request $request): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        if ($rawSlug !== '') {
            $request->merge(['slug' => Str::slug($rawSlug)]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:blog_categories,name'],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:blog_categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : BlogCategory::generateUniqueSlug($validated['name']);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->store($request->file('image'), 'blog/categories');
        }

        $category = BlogCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.blog.categories.index')
            ->with('success', "Category '{$category->name}' created successfully.");
    }

    /**
     * Show the edit category form.
     */
    public function edit(BlogCategory $category): View
    {
        $category->loadCount('posts');

        return view('admin.blog.categories.edit', compact('category'));
    }

    /**
     * Update an existing blog category.
     */
    public function update(Request $request, BlogCategory $category): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        if ($rawSlug !== '') {
            $request->merge(['slug' => Str::slug($rawSlug)]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('blog_categories', 'name')->ignore($category->id)],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blog_categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : BlogCategory::generateUniqueSlug($validated['name'], $category->id);

        $imagePath = $category->image;

        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->imageService->delete($category->image);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->replace($request->file('image'), $category->image, 'blog/categories');
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.blog.categories.index')
            ->with('success', "Category '{$category->name}' updated successfully.");
    }

    /**
     * Safely delete a blog category.
     * Prevents leaving posts orphaned unless a valid reassignment category is provided.
     */
    public function destroy(Request $request, BlogCategory $category): RedirectResponse
    {
        $postsCount = BlogPost::withTrashed()->where('category_id', $category->id)->count();

        if ($postsCount > 0) {
            if (!$request->filled('reassign_category_id')) {
                return back()->withErrors([
                    'error' => "Cannot delete category '{$category->name}' because {$postsCount} post(s) belong to it. Please select another category to reassign its posts first.",
                ]);
            }

            $validated = $request->validate([
                'reassign_category_id' => [
                    'required',
                    'integer',
                    Rule::exists('blog_categories', 'id'),
                    Rule::notIn([$category->id]),
                ],
            ]);

            $targetCategory = BlogCategory::findOrFail($validated['reassign_category_id']);

            DB::transaction(function () use ($category, $targetCategory) {
                BlogPost::withTrashed()
                    ->where('category_id', $category->id)
                    ->update(['category_id' => $targetCategory->id]);

                $this->imageService->delete($category->image);
                $category->delete();
            });

            return redirect()->route('admin.blog.categories.index')
                ->with('success', "Category '{$category->name}' deleted and {$postsCount} post(s) reassigned to '{$targetCategory->name}'.");
        }

        $name = $category->name;
        $this->imageService->delete($category->image);
        $category->delete();

        return redirect()->route('admin.blog.categories.index')
            ->with('success', "Category '{$name}' deleted successfully.");
    }
}
