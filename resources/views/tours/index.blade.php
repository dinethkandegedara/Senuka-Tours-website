@extends('tours.layouts.public', [
    'seoTitle' => $seoTitle,
    'metaDescription' => $metaDescription,
    'canonicalUrl' => $canonicalUrl,
    'activeNav' => !empty($activeActivity) ? 'activities' : ($activeDestination ? 'destinations' : 'tours'),
])

@section('before_header')
<!-- Mobile Filter Offcanvas -->
<div class="tp-filter-offcanvas-area">
    <div class="tp-filter-offcanvas-wrapper">
        <div class="tp-filter-offcanvas-close">
            <button type="button" class="tp-filter-offcanvas-close-btn filter-close-btn">
                <i class="fa-solid fa-xmark"></i> Close
            </button>
        </div>
        @include('tours.partials.sidebar-filters', ['idPrefix' => 'mob'])
    </div>
</div>
@endsection

@section('content')
<!-- breadcrumb-area-start -->
<div class="tp-breadcrumb-area tp-breadcrumb-ptb tp-breadcrumb-overly bg-position" data-background="{{ asset('assets/img/breadcrumb/bg-2.jpg') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-8">
                <div class="tp-breadcrumb-wrap text-center">
                    <h1 class="tp-breadcrumb-title text-center mb-25">
                        @if($activeCategory)
                            {{ $activeCategory->name }}
                        @elseif($activeDestination)
                            {{ $activeDestination->name }} Tours
                        @elseif(!empty($activeActivity))
                            {{ $activeActivity->name }}
                        @else
                            Travellers' picks
                        @endif
                    </h1>
                    <div class="tp-booking-form d-inline-block text-start">
                        <form action="{{ route('tours.index') }}" method="GET">
                            <div class="tp-booking-wrap p-relative d-flex flex-wrap align-items-center gap-2 p-2">
                                <div class="flex-grow-1">
                                    <input class="tp-input border-0 px-3" type="text" name="search" value="{{ $search }}" placeholder="Search Sri Lanka tours, cities, or experiences...">
                                </div>
                                <div>
                                    <button type="submit" class="tp-btn">Search Tours</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area-end -->

<!-- tp-tour-area-start -->
<div class="tp-tour-area tp-tour-ptb tp-tour-red pt-140 pb-140">
    <div class="container">
        <div class="row">
            <!-- Desktop Sidebar Filters -->
            <div class="col-xxl-3 col-xl-4 col-lg-4 d-none d-xl-block">
                @include('tours.partials.sidebar-filters', ['idPrefix' => 'desk'])
            </div>

            <!-- Tour Catalogue Grid -->
            <div class="col-xxl-9 col-xl-8 col-lg-12">
                @if($featuredBannerTour)
                <div class="tp-tour-dis-banner p-relative mb-40 overflow-hidden" style="border-radius: 16px; padding: 28px 32px; box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);">
                    <img src="{{ $featuredBannerTour->featured_image_url }}" alt="{{ $featuredBannerTour->title }}"
                         style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; z-index: 0;">
                    <div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(0, 0, 0, 0.84) 0%, rgba(0, 0, 0, 0.56) 60%, rgba(0, 0, 0, 0.30) 100%); z-index: 1;"></div>
                    <div class="tp-tour-dis-wrap p-relative d-flex flex-wrap gap-3 justify-content-between align-items-center" style="z-index: 2;">
                        <div class="tp-tour-dis-content">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge rounded-pill px-3 py-1" style="background: #D2912A; color: #ffffff; font-size: 11.5px; font-weight: 700;">
                                    <i class="fas fa-star me-1"></i> Featured Tour
                                </span>
                                @if($featuredBannerTour->has_discount)
                                    <span class="badge rounded-pill px-3 py-1" style="background: #144230; color: #ffffff; font-size: 11.5px; font-weight: 700;">
                                        Save {{ $featuredBannerTour->discount_percentage }}% Off
                                    </span>
                                @endif
                            </div>
                            <h3 class="tp-tour-dis-title tp-ff-inter fw-600 text-white mb-1" style="font-size: 22px;">
                                {{ $featuredBannerTour->title }}
                            </h3>
                            <div class="small text-white" style="opacity: 0.88;">
                                {{ $featuredBannerTour->duration_text }} &middot; From <strong style="color: #f6c976;">{{ $featuredBannerTour->formatted_price }}</strong>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('tours.show', $featuredBannerTour->slug) }}" class="senuka-view-tour-btn px-4 py-2" style="background: linear-gradient(135deg, #D2912A 0%, #B65920 100%); font-size: 14px;">
                                <span>Explore Tour</span>
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <div class="tp-tour-filter-wrap mb-20">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="tp-tour-filter mb-20">
                                <button type="button" class="tp-tour-filter-btn d-inline-block d-xl-none filter-open-btn tp-ff-inter mr-10">
                                    Filter
                                </button>
                                <span class="tp-tour-filter-result fw-500">
                                    @if($tours->total() > 0)
                                        Showing {{ $tours->firstItem() }}–{{ $tours->lastItem() }} of {{ $tours->total() }} tours
                                    @else
                                        Showing 0 tours
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tp-tour-sort mb-20 d-flex justify-content-md-end">
                                <form method="GET" action="{{ url()->current() }}" id="tourSortForm">
                                    @foreach(request()->except(['sort', 'page']) as $k => $v)
                                        @if(is_array($v))
                                            @foreach($v as $item)
                                                <input type="hidden" name="{{ $k }}[]" value="{{ $item }}">
                                            @endforeach
                                        @else
                                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                        @endif
                                    @endforeach
                                    <select name="sort" class="form-select form-select-sm" style="min-width: 190px;" onchange="document.getElementById('tourSortForm').submit()">
                                        <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Sort: Newest</option>
                                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                        <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Title: A to Z</option>
                                        <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Title: Z to A</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @forelse($tours as $tour)
                        <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
                            @include('tours.partials.tour-card', ['tour' => $tour])
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <h3 class="fw-600 mb-15">No Matching Tours Found</h3>
                            <p class="text-muted mb-25">Try clearing or adjusting your sidebar filters to discover more Sri Lanka tour packages.</p>
                            <a href="{{ route('tours.index') }}" class="tp-btn">View All Tours</a>
                        </div>
                    @endforelse

                    @if($tours->hasPages())
                        <div class="col-lg-12">
                            {{ $tours->links('blog.partials.pagination') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- tp-tour-area-end -->
@endsection
