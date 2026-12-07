<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public const PER_PAGE = 12;

    public function index(Request $request): View
    {
        $categories = GalleryCategory::active()
            ->ordered()
            ->withCount(['images as published_images_count' => fn ($q) => $q->published()])
            ->get();

        $activeCategorySlug = trim((string) $request->query('category', ''));
        $paginator = $this->buildQuery($activeCategorySlug)->paginate(self::PER_PAGE);

        return view('gallery', [
            'categories' => $categories,
            'activeCategorySlug' => $activeCategorySlug,
            'images' => $paginator->items(),
            'hasMore' => $paginator->hasMorePages(),
            'nextPage' => $paginator->currentPage() + 1,
            'totalImages' => $paginator->total(),
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        $categorySlug = trim((string) $request->query('category', ''));
        $paginator = $this->buildQuery($categorySlug)->paginate(self::PER_PAGE);

        return response()->json([
            'images' => collect($paginator->items())->map(fn (GalleryImage $img) => $img->toPublicArray())->values(),
            'current_page' => $paginator->currentPage(),
            'has_more' => $paginator->hasMorePages(),
            'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            'total' => $paginator->total(),
        ]);
    }

    private function buildQuery(string $categorySlug)
    {
        $query = GalleryImage::with('category')
            ->published()
            ->ordered();

        if ($categorySlug !== '' && $categorySlug !== 'all') {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug)->where('is_active', true);
            });
        }

        return $query;
    }
}
