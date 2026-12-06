<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourSlugRedirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    private const PER_PAGE = 6;

    /**
     * Public Tour Catalogue (/tours) with server-side filters, search, sorting, and pagination.
     */
    public function index(Request $request): View
    {
        return $this->renderCatalogue($request);
    }

    /**
     * Category-filtered Tour Catalogue (/tours/category/{slug}).
     */
    public function category(Request $request, string $slug): View
    {
        $activeCategory = TourCategory::active()->where('slug', $slug)->firstOrFail();

        return $this->renderCatalogue($request, $activeCategory, null);
    }

    /**
     * Destination-filtered Tour Catalogue (/tours/destination/{slug}).
     */
    public function destination(Request $request, string $slug): View
    {
        $activeDestination = Destination::active()->where('slug', $slug)->firstOrFail();

        return $this->renderCatalogue($request, null, $activeDestination);
    }

    /**
     * Activity-filtered Tour Catalogue (/tours/activity/{slug}).
     */
    public function activity(Request $request, string $slug): View
    {
        $activeActivity = Activity::active()->where('slug', $slug)->firstOrFail();

        return $this->renderCatalogue($request, null, null, $activeActivity);
    }

    /**
     * Public Activities Grid Page (/activities & /activities.html).
     */
    public function activitiesIndex(): View
    {
        $activities = Activity::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('tours.activities', [
            'activities' => $activities,
            'seoTitle' => 'Sri Lanka Tour Activities & Experiences | Senuka Tours',
            'metaDescription' => 'Browse Sri Lanka wildlife safaris, scenic train rides, mountain treks, cultural heritage visits, beach snorkeling, tea tours, and culinary experiences.',
            'canonicalUrl' => route('activities.index'),
        ]);
    }

    /**
     * Public Destinations Grid Page (/destinations) — clicking any location filters tours for that location.
     */
    public function destinationsIndex(): View
    {
        $destinations = Destination::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('tours.destinations', [
            'destinations' => $destinations,
            'seoTitle' => 'Sri Lanka Destinations | Explore Tour Locations | Senuka Tours',
            'metaDescription' => 'Browse iconic Sri Lanka travel destinations—Kandy, Sigiriya, Ella, Yala, Mirissa, Trincomalee, Nuwara Eliya, and more—and filter tours by location.',
            'canonicalUrl' => route('destinations.index'),
        ]);
    }

    /**
     * Dynamic Destination Details Page (/destinations/{slug}) displaying destination info & published tours.
     */
    public function destinationDetails(string $slug): View
    {
        $destination = Destination::active()->where('slug', $slug)->firstOrFail();

        $tours = Tour::with(['category', 'destination', 'destinations'])
            ->published()
            ->where(function (Builder $q) use ($destination) {
                $q->where('destination_id', $destination->id)
                    ->orWhereHas('destinations', fn (Builder $dq) => $dq->where('destinations.id', $destination->id));
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->get();

        $allDestinations = Destination::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        $categories = TourCategory::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('tours.destination', [
            'destination' => $destination,
            'tours' => $tours,
            'allDestinations' => $allDestinations,
            'categories' => $categories,
            'seoTitle' => "{$destination->name} Tours & Travel Packages | Senuka Tours",
            'metaDescription' => $destination->description
                ?: "Explore curated Sri Lanka tour packages and itineraries in {$destination->name} with Senuka Tours.",
            'canonicalUrl' => route('destinations.show', $destination->slug),
        ]);
    }

    /**
     * Dynamic Single Tour Details Page (/tours/{slug}) with old-slug 301 redirect support.
     */
    public function show(string $slug): View|RedirectResponse
    {
        $tour = Tour::with(['category', 'destination', 'destinations', 'activities', 'author', 'itinerary', 'images', 'inclusions', 'exclusions', 'highlights', 'faqs'])
            ->published()
            ->where('slug', $slug)
            ->first();

        if (!$tour) {
            $redirect = TourSlugRedirect::where('old_slug', $slug)->first();
            if ($redirect) {
                $targetTour = Tour::published()->find($redirect->tour_id);
                if ($targetTour) {
                    return redirect()->route('tours.show', $targetTour->slug, 301);
                }
            }
            abort(404);
        }

        $relatedTours = $this->loadRelatedTours($tour);

        return view('tours.show', [
            'tour' => $tour,
            'relatedTours' => $relatedTours,
            'isPreview' => false,
        ]);
    }

    private function renderCatalogue(
        Request $request,
        ?TourCategory $activeCategory = null,
        ?Destination $activeDestination = null,
        ?Activity $activeActivity = null
    ): View {
        $search = trim((string) $request->query('search', ''));
        $selectedCategories = array_filter((array) $request->query('categories', []));
        $selectedDestinations = array_filter((array) $request->query('destinations', []));
        $selectedActivities = array_filter((array) $request->query('activities', []));
        $selectedDurations = array_filter((array) $request->query('durations', []));
        $selectedDifficulties = array_filter((array) $request->query('difficulty', []));
        $featuredOnly = $request->boolean('featured');
        $minPrice = $request->filled('min_price') ? (float) $request->query('min_price') : null;
        $maxPrice = $request->filled('max_price') ? (float) $request->query('max_price') : null;
        $sort = (string) $request->query('sort', 'newest');

        $categories = TourCategory::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        $destinations = Destination::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderBy('name')
            ->get();

        // Compute dynamic global price bounds from published tours
        $priceBounds = Tour::published()
            ->selectRaw('MIN(COALESCE(discounted_price, regular_price)) as min_p, MAX(COALESCE(discounted_price, regular_price)) as max_p')
            ->first();
        $globalMinPrice = (int) floor((float) ($priceBounds->min_p ?? 0));
        $globalMaxPrice = (int) ceil((float) ($priceBounds->max_p ?? 500000));
        if ($globalMaxPrice <= $globalMinPrice) {
            $globalMaxPrice = $globalMinPrice + 100000;
        }

        $query = Tour::with(['category', 'destination', 'destinations', 'images'])
            ->published();

        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        } elseif (!empty($selectedCategories)) {
            $query->whereHas('category', fn (Builder $q) => $q->whereIn('slug', $selectedCategories));
        }

        if ($activeDestination) {
            $query->where(function (Builder $q) use ($activeDestination) {
                $q->where('destination_id', $activeDestination->id)
                    ->orWhereHas('destinations', fn (Builder $dq) => $dq->where('destinations.id', $activeDestination->id));
            });
        } elseif (!empty($selectedDestinations)) {
            $query->where(function (Builder $q) use ($selectedDestinations) {
                $q->whereHas('destination', fn (Builder $dq) => $dq->whereIn('slug', $selectedDestinations))
                    ->orWhereHas('destinations', fn (Builder $dq) => $dq->whereIn('slug', $selectedDestinations));
            });
        }

        if ($activeActivity) {
            $query->whereHas('activities', fn (Builder $aq) => $aq->where('activities.id', $activeActivity->id));
        } elseif (!empty($selectedActivities)) {
            $query->whereHas('activities', fn (Builder $aq) => $aq->whereIn('slug', $selectedActivities));
        }

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('destination', fn (Builder $dq) => $dq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('destinations', fn (Builder $dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        if (!empty($selectedDurations)) {
            $query->where(function (Builder $q) use ($selectedDurations) {
                foreach ($selectedDurations as $bucket) {
                    if ($bucket === 'day_trip') {
                        $q->orWhere('duration_days', '<=', 1);
                    } elseif ($bucket === 'short') {
                        $q->orWhereBetween('duration_days', [2, 3]);
                    } elseif ($bucket === 'medium') {
                        $q->orWhereBetween('duration_days', [4, 6]);
                    } elseif ($bucket === 'long') {
                        $q->orWhere('duration_days', '>=', 7);
                    }
                }
            });
        }

        if (!empty($selectedDifficulties)) {
            $query->whereIn('difficulty', $selectedDifficulties);
        }

        if ($featuredOnly) {
            $query->where('is_featured', true);
        }

        if ($minPrice !== null) {
            $query->whereRaw('COALESCE(discounted_price, regular_price) >= (? + 0)', [$minPrice]);
        }

        if ($maxPrice !== null) {
            $query->whereRaw('COALESCE(discounted_price, regular_price) <= (? + 0)', [$maxPrice]);
        }

        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(discounted_price, regular_price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discounted_price, regular_price) DESC'),
            'title_asc' => $query->orderBy('title', 'asc'),
            'title_desc' => $query->orderBy('title', 'desc'),
            default => $query->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id'),
        };

        $tours = $query->paginate(self::PER_PAGE)->withQueryString();

        $featuredBannerTour = Tour::published()->featured()->orderByDesc('published_at')->first();

        if ($activeCategory) {
            $seoTitle = "{$activeCategory->name} | Sri Lanka Tour Packages | Senuka Tours";
            $metaDescription = $activeCategory->description ?: "Explore {$activeCategory->name} across Sri Lanka curated by Senuka Tours.";
            $canonicalUrl = route('tours.category', $activeCategory->slug);
        } elseif ($activeDestination) {
            $seoTitle = "{$activeDestination->name} Tours | Sri Lanka Packages | Senuka Tours";
            $metaDescription = $activeDestination->description ?: "Discover top tours and itineraries in {$activeDestination->name} with Senuka Tours.";
            $canonicalUrl = route('tours.destination', $activeDestination->slug);
        } elseif ($activeActivity) {
            $seoTitle = "{$activeActivity->name} Tours | Sri Lanka Experiences | Senuka Tours";
            $metaDescription = $activeActivity->description ?: "Explore Sri Lanka tour packages featuring {$activeActivity->name} with Senuka Tours.";
            $canonicalUrl = route('tours.activity', $activeActivity->slug);
        } else {
            $seoTitle = $search !== ''
                ? "Tour Search: \"{$search}\" | Senuka Tours"
                : 'Sri Lanka Tour Packages & Curated Itineraries | Senuka Tours';
            $metaDescription = 'Browse curated Sri Lanka cultural tours, wildlife safaris, hill-country treks, beach holidays, and multi-day itineraries by Senuka Tours.';
            $canonicalUrl = route('tours.index');
        }

        return view('tours.index', [
            'tours' => $tours,
            'categories' => $categories,
            'destinations' => $destinations,
            'activeCategory' => $activeCategory,
            'activeDestination' => $activeDestination,
            'activeActivity' => $activeActivity,
            'search' => $search,
            'selectedCategories' => $selectedCategories,
            'selectedDestinations' => $selectedDestinations,
            'selectedDurations' => $selectedDurations,
            'selectedDifficulties' => $selectedDifficulties,
            'featuredOnly' => $featuredOnly,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'globalMinPrice' => $globalMinPrice,
            'globalMaxPrice' => $globalMaxPrice,
            'sort' => $sort,
            'featuredBannerTour' => $featuredBannerTour,
            'seoTitle' => $seoTitle,
            'metaDescription' => $metaDescription,
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    private function loadRelatedTours(Tour $tour)
    {
        // Priority 1: Same category
        $selected = Tour::with(['category', 'destination'])
            ->published()
            ->where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        // Priority 2: Same destination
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

        // Priority 3: Recently published tours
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
