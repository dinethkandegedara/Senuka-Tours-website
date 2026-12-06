<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogTagController extends Controller
{
    /**
     * List all blog tags with post counts, search, and status filter.
     */
    public function index(Request $request): View
    {
        $query = BlogTag::withCount([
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

        $tags = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.blog.tags.index', compact('tags'));
    }

    /**
     * Show the create tag form.
     */
    public function create(): View
    {
        return view('admin.blog.tags.create');
    }

    /**
     * Store a newly created blog tag.
     */
    public function store(Request $request): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        if ($rawSlug !== '') {
            $request->merge(['slug' => Str::slug($rawSlug)]);
        } else {
            $request->merge(['slug' => null]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:blog_tags,name'],
            'slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:blog_tags,slug'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : BlogTag::generateUniqueSlug($validated['name']);

        $tag = BlogTag::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.blog.tags.index')
            ->with('success', "Tag '#{$tag->name}' created successfully.");
    }

    /**
     * Show the edit tag form.
     */
    public function edit(BlogTag $tag): View
    {
        $tag->loadCount('posts');

        return view('admin.blog.tags.edit', compact('tag'));
    }

    /**
     * Update an existing blog tag.
     */
    public function update(Request $request, BlogTag $tag): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        if ($rawSlug !== '') {
            $request->merge(['slug' => Str::slug($rawSlug)]);
        } else {
            $request->merge(['slug' => null]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('blog_tags', 'name')->ignore($tag->id)],
            'slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blog_tags', 'slug')->ignore($tag->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : BlogTag::generateUniqueSlug($validated['name'], $tag->id);

        $tag->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.blog.tags.index')
            ->with('success', "Tag '#{$tag->name}' updated successfully.");
    }

    /**
     * Delete a blog tag (detaches from posts safely without deleting posts).
     */
    public function destroy(BlogTag $tag): RedirectResponse
    {
        $name = $tag->name;
        $tag->posts()->detach();
        $tag->delete();

        return redirect()->route('admin.blog.tags.index')
            ->with('success', "Tag '#{$name}' deleted successfully.");
    }
}
