<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // 1. Top 8 active destinations sorted by most published tours first (home section only)
        $topDestinations = Destination::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderByDesc('published_tours_count')
            ->orderBy('name')
            ->limit(8)
            ->get();

        // 1b. Top 8 active activities sorted by most published tours first (home section)
        $topActivities = Activity::active()
            ->withCount(['tours as published_tours_count' => fn (Builder $q) => $q->published()])
            ->orderByDesc('published_tours_count')
            ->orderBy('name')
            ->limit(8)
            ->get();

        // Active destinations & categories for the Hero Search bar
        $heroDestinations = Destination::active()->orderBy('name')->get(['id', 'name', 'slug']);
        $heroCategories = TourCategory::active()->orderBy('name')->get(['id', 'name', 'slug']);

        // 2. Up to 8 published tours with active offers, highest offer % first
        $offerTours = Tour::with(['category', 'destination', 'destinations'])
            ->published()
            ->whereNotNull('discounted_price')
            ->whereColumn('discounted_price', '<', 'regular_price')
            ->where('regular_price', '>', 0)
            ->orderByRaw('((regular_price - discounted_price) * 1.0 / regular_price) DESC')
            ->orderByRaw('(regular_price - discounted_price) DESC')
            ->orderByDesc('published_at')
            ->limit(8)
            ->get();

        // 3. 4 shortest published tours (Day Tours & Short Escapes), shortest duration first
        $shortTours = Tour::with(['category', 'destination', 'destinations'])
            ->published()
            ->orderBy('duration_days', 'asc')
            ->orderBy('duration_nights', 'asc')
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        // 3b. 2 Featured published tours for the dual promo boxes
        $featuredBannerTours = Tour::with(['category', 'destination', 'destinations'])
            ->published()
            ->featured()
            ->orderByDesc('published_at')
            ->limit(2)
            ->get();

        // 4. Latest 4 published blog posts for the home page blog section
        $latestPosts = BlogPost::with(['author', 'category'])
            ->published()
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        // 5. Published Testimonials for the Home Page slider
        $testimonials = Testimonial::with('tour')
            ->published()
            ->ordered()
            ->get();

        return view('home', compact(
            'topDestinations',
            'topActivities',
            'heroDestinations',
            'heroCategories',
            'offerTours',
            'shortTours',
            'featuredBannerTours',
            'latestPosts',
            'testimonials'
        ));
    }

    public function about(): View
    {
        $destinationSlugs = Destination::active()
            ->whereIn('slug', ['ella', 'yala', 'mirissa-galle', 'kandy', 'nuwara-eliya'])
            ->pluck('slug')
            ->all();

        return view('about', compact('destinationSlugs'));
    }

    public function faq(): View
    {
        return view('faq');
    }

    public function privacyPolicy(): View
    {
        return view('privacy-policy');
    }
}
