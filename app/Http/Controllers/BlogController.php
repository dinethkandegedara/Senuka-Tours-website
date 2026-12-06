<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    private const PER_PAGE = 6;

    /**
     * Public Blog Archive (/blog) with dynamic search and pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $categories = BlogCategory::active()
            ->withCount(['posts as published_posts_count' => fn (Builder $q) => $q->published()])
            ->orderBy('id')
            ->get();

        $postsQuery = BlogPost::with(['category', 'author'])
            ->published()
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $posts = $postsQuery->paginate(self::PER_PAGE)->withQueryString();

        $seoTitle = $search !== ''
            ? "Search Results for \"{$search}\" | Travel Blog | Senuka Tours"
            : 'Travel Blog & Sri Lanka Destination Guides | Senuka Tours';

        $metaDescription = 'Explore expert Sri Lanka travel guides, cultural heritage stories, wildlife adventures, southern beach itineraries, authentic cuisine, and travel tips from Senuka Tours.';
        $canonicalUrl = route('blog.index');

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => null,
            'search' => $search,
            'seoTitle' => $seoTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    /**
     * Category-filtered Public Blog Archive (/blog/category/{slug}).
     */
    public function category(Request $request, string $slug): View
    {
        $activeCategory = BlogCategory::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $search = trim((string) $request->query('search', ''));

        $categories = BlogCategory::active()
            ->withCount(['posts as published_posts_count' => fn (Builder $q) => $q->published()])
            ->orderBy('id')
            ->get();

        $posts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('category_id', $activeCategory->id)
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $seoTitle = "{$activeCategory->name} – Travel Articles & Guides | Senuka Tours";
        $metaDescription = $activeCategory->description
            ?: "Read curated {$activeCategory->name} travel stories, itineraries, and insider tips across Sri Lanka by Senuka Tours.";
        $canonicalUrl = route('blog.category', $activeCategory->slug);

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'activeTag' => null,
            'search' => $search,
            'seoTitle' => $seoTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    /**
     * Tag-filtered Public Blog Archive (/blog/tag/{slug}).
     */
    public function tag(Request $request, string $slug): View
    {
        $activeTag = BlogTag::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $search = trim((string) $request->query('search', ''));

        $categories = BlogCategory::active()
            ->withCount(['posts as published_posts_count' => fn (Builder $q) => $q->published()])
            ->orderBy('id')
            ->get();

        $posts = BlogPost::with(['category', 'author', 'activeTags'])
            ->published()
            ->whereHas('tags', fn (Builder $q) => $q->where('blog_tags.id', $activeTag->id))
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $seoTitle = "#{$activeTag->name} – Travel Articles & Guides | Senuka Tours";
        $metaDescription = $activeTag->description
            ?: "Explore Sri Lanka travel articles tagged with {$activeTag->name} on Senuka Tours.";
        $canonicalUrl = route('blog.tag', $activeTag->slug);

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => null,
            'activeTag' => $activeTag,
            'search' => $search,
            'seoTitle' => $seoTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    /**
     * Public Single Blog Post Page (/blog/{slug}).
     */
    public function show(string $slug): View
    {
        $post = BlogPost::with(['category', 'author', 'activeTags'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $categories = BlogCategory::active()
            ->withCount(['posts as published_posts_count' => fn (Builder $q) => $q->published()])
            ->orderBy('id')
            ->get();

        $popularTags = BlogTag::active()
            ->withCount(['posts as published_posts_count' => fn (Builder $q) => $q->published()])
            ->orderByDesc('published_posts_count')
            ->orderBy('name')
            ->limit(15)
            ->get();

        // Recent published articles for sidebar (excluding current article)
        $recentPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        // Related posts from the same category (fallback to recent posts if < 3)
        $sameCategoryPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        if ($sameCategoryPosts->count() < 3) {
            $needed = 3 - $sameCategoryPosts->count();
            $excludeIds = array_merge([$post->id], $sameCategoryPosts->pluck('id')->all());

            $additionalPosts = BlogPost::with(['category', 'author'])
                ->published()
                ->whereNotIn('id', $excludeIds)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit($needed)
                ->get();

            $relatedPosts = $sameCategoryPosts->concat($additionalPosts);
        } else {
            $relatedPosts = $sameCategoryPosts;
        }

        // Previous & Next chronological published articles
        $refDate = $post->published_at ?? $post->created_at;

        $previousPost = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where(function (Builder $q) use ($refDate, $post) {
                $q->where('published_at', '<', $refDate)
                    ->orWhere(function (Builder $tie) use ($refDate, $post) {
                        $tie->where('published_at', '=', $refDate)
                            ->where('id', '<', $post->id);
                    });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        $nextPost = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where(function (Builder $q) use ($refDate, $post) {
                $q->where('published_at', '>', $refDate)
                    ->orWhere(function (Builder $tie) use ($refDate, $post) {
                        $tie->where('published_at', '=', $refDate)
                            ->where('id', '>', $post->id);
                    });
            })
            ->orderBy('published_at')
            ->orderBy('id')
            ->first();

        return view('blog.show', [
            'post' => $post,
            'categories' => $categories,
            'popularTags' => $popularTags,
            'recentPosts' => $recentPosts,
            'relatedPosts' => $relatedPosts,
            'previousPost' => $previousPost,
            'nextPost' => $nextPost,
            'isPreview' => false,
            'isUnsavedPreview' => false,
        ]);
    }
}
