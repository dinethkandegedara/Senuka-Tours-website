<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use App\Services\BlogImageService;
use App\Services\HtmlSanitizer;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly BlogImageService $imageService
    ) {}

    /**
     * Blog Management Dashboard & Post Listing.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total_posts' => BlogPost::count(),
            'published_posts' => BlogPost::published()->count(),
            'draft_posts' => BlogPost::where('status', 'draft')->count(),
            'total_categories' => BlogCategory::count(),
        ];

        $query = BlogPost::with(['category', 'author', 'tags']);

        // Search by title
        if ($search = trim((string) $request->input('search'))) {
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter by category
        if ($categoryId = $request->input('category')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by tag
        if ($tagId = $request->input('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('blog_tags.id', $tagId));
        }

        // Filter by publishing status
        if ($status = $request->input('status')) {
            if ($status === 'published') {
                $query->published();
            } elseif ($status === 'draft') {
                $query->where('status', 'draft');
            } elseif ($status === 'scheduled') {
                $now = now();
                $query->where(function ($q) use ($now) {
                    $q->where(function ($s) use ($now) {
                        $s->where('status', 'scheduled')
                            ->whereNotNull('published_at')
                            ->where('published_at', '>', $now);
                    })->orWhere(function ($p) use ($now) {
                        $p->where('status', 'published')
                            ->whereNotNull('published_at')
                            ->where('published_at', '>', $now);
                    });
                });
            }
        }

        // Filter by author
        if ($authorId = $request->input('author')) {
            $query->where('author_id', $authorId);
        }

        // Sort order
        $sort = $request->input('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');
        }

        $posts = $query->paginate(10)->withQueryString();
        $categories = BlogCategory::orderBy('name')->get(['id', 'name']);
        $tags = BlogTag::orderBy('name')->get(['id', 'name']);
        $authors = User::orderBy('name')->get(['id', 'name']);

        return view('admin.blog.posts.index', compact('posts', 'categories', 'tags', 'authors', 'stats'));
    }

    /**
     * Show the WordPress-style blog post creation editor.
     */
    public function create(): View
    {
        $categories = BlogCategory::orderBy('name')->get();
        $tags = BlogTag::orderBy('name')->get();
        $authors = User::where('status', 'active')->orderBy('name')->get(['id', 'name', 'role']);

        return view('admin.blog.posts.create', compact('categories', 'tags', 'authors'));
    }

    /**
     * Store a newly created blog post.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->prepareSlugAndAction($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('blog_posts', 'slug'),
            ],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'scheduled'])],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:blog_tags,id'],
            'new_tags' => ['nullable', 'string', 'max:500'],
        ]);

        $sanitizedContent = $this->sanitizeAndValidateContent($validated['content']);

        if ($validated['status'] === 'scheduled' && empty($validated['published_at'])) {
            throw ValidationException::withMessages([
                'published_at' => 'Please choose a scheduled publication date and time.',
            ]);
        }

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : BlogPost::generateUniqueSlug($validated['title']);

        $publishedAt = $this->resolvePublishedAt($validated['status'], $validated['published_at'] ?? null);

        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $this->imageService->store($request->file('featured_image'), 'blog/posts');
        }

        $post = BlogPost::create([
            'category_id' => $validated['category_id'],
            'author_id' => $validated['author_id'] ?? Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'],
            'content' => $sanitizedContent,
            'featured_image' => $featuredImagePath,
            'seo_title' => $validated['seo_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'allow_comments' => $request->has('allow_comments') ? $request->boolean('allow_comments') : true,
            'published_at' => $publishedAt,
        ]);

        $this->syncPostTags($post, $validated['tags'] ?? [], $validated['new_tags'] ?? null);

        $message = match ($post->status) {
            'published' => "Blog post '{$post->title}' has been published!",
            'scheduled' => "Blog post '{$post->title}' has been scheduled for " . $post->published_at?->format('M d, Y H:i') . '.',
            default => "Draft '{$post->title}' saved successfully.",
        };

        return redirect()->route('admin.blog.edit', $post)
            ->with('success', $message);
    }

    /**
     * View post summary & details inside the admin panel.
     */
    public function show(BlogPost $post): View
    {
        $post->load(['category', 'author', 'tags']);

        return view('admin.blog.posts.show', compact('post'));
    }

    /**
     * Show the WordPress-style blog post edit form.
     */
    public function edit(BlogPost $post): View
    {
        $post->load('tags');
        $categories = BlogCategory::orderBy('name')->get();
        $tags = BlogTag::orderBy('name')->get();
        $authors = User::where('status', 'active')
            ->orWhere('id', $post->author_id)
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return view('admin.blog.posts.edit', compact('post', 'categories', 'tags', 'authors'));
    }

    /**
     * Update an existing blog post.
     */
    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $this->prepareSlugAndAction($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('blog_posts', 'slug')->ignore($post->id),
            ],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_featured_image' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'scheduled'])],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:blog_tags,id'],
            'new_tags' => ['nullable', 'string', 'max:500'],
        ]);

        $sanitizedContent = $this->sanitizeAndValidateContent($validated['content']);

        if ($validated['status'] === 'scheduled' && empty($validated['published_at'])) {
            throw ValidationException::withMessages([
                'published_at' => 'Please choose a scheduled publication date and time.',
            ]);
        }

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : BlogPost::generateUniqueSlug($validated['title'], $post->id);

        $publishedAt = $this->resolvePublishedAt($validated['status'], $validated['published_at'] ?? null, $post->published_at);

        $featuredImagePath = $post->featured_image;

        if ($request->boolean('remove_featured_image') && !$request->hasFile('featured_image')) {
            $this->imageService->delete($post->featured_image);
            $featuredImagePath = null;
        }

        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $this->imageService->replace(
                $request->file('featured_image'),
                $post->featured_image,
                'blog/posts'
            );
        }

        $post->update([
            'category_id' => $validated['category_id'],
            'author_id' => $validated['author_id'] ?? $post->author_id,
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'],
            'content' => $sanitizedContent,
            'featured_image' => $featuredImagePath,
            'seo_title' => $validated['seo_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'status' => $validated['status'],
            'is_featured' => $request->boolean('is_featured'),
            'allow_comments' => $request->boolean('allow_comments'),
            'published_at' => $publishedAt,
        ]);

        $this->syncPostTags($post, $validated['tags'] ?? [], $validated['new_tags'] ?? null);

        return redirect()->route('admin.blog.edit', $post)
            ->with('success', "Blog post '{$post->title}' updated successfully.");
    }

    /**
     * Delete a blog post and safely clean up its uploaded featured image.
     */
    public function destroy(BlogPost $post): RedirectResponse
    {
        $title = $post->title;
        $this->imageService->delete($post->featured_image);
        $post->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', "Blog post '{$title}' was deleted.");
    }

    /**
     * Preview a saved post (including drafts & scheduled posts) using the public single-blog layout
     * without publishing or exposing it publicly.
     */
    public function preview(BlogPost $post): View
    {
        $post->load(['category', 'author', 'activeTags']);

        $categories = BlogCategory::active()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $popularTags = BlogTag::active()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->orderByDesc('published_posts_count')
            ->orderBy('name')
            ->limit(15)
            ->get();

        $recentPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $relatedPosts = $this->loadRelatedPosts($post->category_id, $post->id);

        return view('blog.show', [
            'post' => $post,
            'categories' => $categories,
            'popularTags' => $popularTags,
            'recentPosts' => $recentPosts,
            'relatedPosts' => $relatedPosts,
            'previousPost' => null,
            'nextPost' => null,
            'isPreview' => true,
            'isUnsavedPreview' => false,
        ]);
    }

    /**
     * Preview unsaved editor changes on the public single-blog layout without saving or publishing.
     */
    public function previewUnsaved(Request $request): View
    {
        $existingPost = $request->filled('post_id')
            ? BlogPost::find($request->integer('post_id'))
            : null;

        $category = $request->filled('category_id')
            ? BlogCategory::find($request->integer('category_id'))
            : null;

        if (!$category) {
            $category = BlogCategory::first() ?? new BlogCategory([
                'name' => 'Uncategorized',
                'slug' => 'uncategorized',
                'status' => 'active',
            ]);
        }

        $author = $request->filled('author_id')
            ? User::find($request->integer('author_id'))
            : Auth::user();

        $sanitizedContent = $this->sanitizer->sanitize((string) $request->input('content', '<p>Start writing your article content...</p>'));

        $previewPost = new BlogPost([
            'title' => $request->input('title') ?: 'Untitled Draft Preview',
            'slug' => Str::slug((string) $request->input('slug', $request->input('title', 'preview'))) ?: 'preview',
            'excerpt' => $request->input('excerpt') ?: '',
            'content' => $sanitizedContent,
            'featured_image' => $existingPost?->featured_image,
            'seo_title' => $request->input('seo_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'canonical_url' => $request->input('canonical_url'),
            'status' => $request->input('status', 'draft'),
            'published_at' => $request->filled('published_at') ? Carbon::parse($request->input('published_at')) : now(),
        ]);

        $previewPost->setRelation('category', $category);
        $previewPost->setRelation('author', $author);

        $previewTags = collect();
        if (is_array($request->input('tags'))) {
            $previewTags = BlogTag::whereIn('id', $request->input('tags'))->get();
        }
        foreach (array_filter(array_map('trim', explode(',', (string) $request->input('new_tags', '')))) as $tagName) {
            if (!$previewTags->contains(fn ($t) => strcasecmp($t->name, $tagName) === 0)) {
                $previewTags->push(new BlogTag([
                    'name' => $tagName,
                    'slug' => Str::slug($tagName) ?: 'tag',
                    'status' => 'active',
                ]));
            }
        }
        $previewPost->setRelation('activeTags', $previewTags);

        $categories = BlogCategory::active()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        $popularTags = BlogTag::active()
            ->withCount(['posts as published_posts_count' => fn ($q) => $q->published()])
            ->orderByDesc('published_posts_count')
            ->orderBy('name')
            ->limit(15)
            ->get();

        $recentPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->when($existingPost, fn ($q) => $q->where('id', '!=', $existingPost->id))
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $relatedPosts = $this->loadRelatedPosts($category->id ?? null, $existingPost?->id);

        return view('blog.show', [
            'post' => $previewPost,
            'categories' => $categories,
            'popularTags' => $popularTags,
            'recentPosts' => $recentPosts,
            'relatedPosts' => $relatedPosts,
            'previousPost' => null,
            'nextPost' => null,
            'isPreview' => true,
            'isUnsavedPreview' => true,
        ]);
    }

    /**
     * Handle inline image uploads from the TinyMCE rich text editor.
     */
    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $this->imageService->store($request->file('file'), 'blog/inline');

        return response()->json([
            'location' => route('media.public', ['path' => $path]),
        ]);
    }

    /**
     * AJAX helper to generate a unique slug from a post title.
     */
    public function generateSlug(Request $request): JsonResponse
    {
        $title = (string) $request->query('title', '');
        $ignoreId = $request->filled('ignore_id') ? $request->integer('ignore_id') : null;

        return response()->json([
            'slug' => BlogPost::generateUniqueSlug($title, $ignoreId),
        ]);
    }

    /**
     * Sync existing tag IDs plus any newly entered comma-separated tag names onto the post.
     *
     * @param array<int|string> $selectedTagIds
     */
    private function syncPostTags(BlogPost $post, array $selectedTagIds, ?string $newTagsInput): void
    {
        $tagIds = array_map('intval', $selectedTagIds);

        if (!empty($newTagsInput)) {
            $rawNames = array_filter(array_map('trim', explode(',', $newTagsInput)));

            foreach ($rawNames as $name) {
                $cleanName = Str::limit($name, 80, '');
                $slug = Str::slug($cleanName);

                if ($cleanName === '' || $slug === '') {
                    continue;
                }

                $existing = BlogTag::where('slug', $slug)
                    ->orWhereRaw('LOWER(name) = ?', [Str::lower($cleanName)])
                    ->first();

                if ($existing) {
                    $tagIds[] = $existing->id;
                } else {
                    $created = BlogTag::create([
                        'name' => $cleanName,
                        'slug' => BlogTag::generateUniqueSlug($cleanName),
                        'status' => 'active',
                    ]);
                    $tagIds[] = $created->id;
                }
            }
        }

        $post->tags()->sync(array_values(array_unique($tagIds)));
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

        // Allow quick submit buttons ("Save as Draft" / "Publish") to set status seamlessly
        if ($action = $request->input('submit_action')) {
            if ($action === 'draft') {
                $request->merge(['status' => 'draft']);
            } elseif ($action === 'publish') {
                if ($request->input('status') !== 'scheduled') {
                    $request->merge(['status' => 'published']);
                }
            }
        }
    }

    private function sanitizeAndValidateContent(string $rawContent): string
    {
        $clean = $this->sanitizer->sanitize($rawContent);
        $plainText = trim(html_entity_decode(strip_tags($clean), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($plainText === '' && !str_contains($clean, '<img')) {
            throw ValidationException::withMessages([
                'content' => 'The blog article content cannot be empty.',
            ]);
        }

        return $clean;
    }

    private function resolvePublishedAt(string $status, ?string $inputDate, ?Carbon $existingDate = null): ?Carbon
    {
        if (!empty($inputDate)) {
            return Carbon::parse($inputDate);
        }

        if ($status === 'published') {
            return $existingDate ?? now();
        }

        return $existingDate;
    }

    private function loadRelatedPosts(?int $categoryId, ?int $excludePostId)
    {
        $sameCategory = collect();

        if ($categoryId) {
            $sameCategory = BlogPost::with(['category', 'author'])
                ->published()
                ->where('category_id', $categoryId)
                ->when($excludePostId, fn ($q) => $q->where('id', '!=', $excludePostId))
                ->orderByDesc('published_at')
                ->limit(3)
                ->get();
        }

        if ($sameCategory->count() >= 3) {
            return $sameCategory;
        }

        $needed = 3 - $sameCategory->count();
        $excludeIds = $sameCategory->pluck('id')->all();
        if ($excludePostId) {
            $excludeIds[] = $excludePostId;
        }

        $fallback = BlogPost::with(['category', 'author'])
            ->published()
            ->when(!empty($excludeIds), fn ($q) => $q->whereNotIn('id', $excludeIds))
            ->orderByDesc('published_at')
            ->limit($needed)
            ->get();

        return $sameCategory->concat($fallback);
    }
}
