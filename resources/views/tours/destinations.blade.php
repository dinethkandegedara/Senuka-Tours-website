@extends('tours.layouts.public', [
    'seoTitle' => $seoTitle,
    'metaDescription' => $metaDescription,
    'canonicalUrl' => $canonicalUrl,
    'activeNav' => 'destinations',
])

@push('styles')
<style>
    .dest-grid-card {
        position: relative;
        display: block;
        border-radius: 18px;
        overflow: hidden;
        height: 330px;
        background: #0c2b1f;
        box-shadow: 0 10px 28px rgba(12, 43, 31, 0.10);
        text-decoration: none !important;
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }
    .dest-grid-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 38px rgba(12, 43, 31, 0.18);
    }
    .dest-grid-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.55s ease;
    }
    .dest-grid-card:hover img {
        transform: scale(1.07);
    }
    .dest-grid-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(10, 30, 22, 0.08) 25%, rgba(10, 30, 22, 0.86) 100%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px 22px 22px;
    }
    .dest-count-pill {
        align-self: flex-end;
        background: rgba(255, 255, 255, 0.94);
        color: #144230;
        font-size: 12.5px;
        font-weight: 700;
        padding: 5px 13px;
        border-radius: 999px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
    }
    .dest-card-title {
        color: #ffffff;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 6px;
        line-height: 1.25;
    }
    .dest-card-desc {
        color: rgba(255, 255, 255, 0.86);
        font-size: 13.5px;
        line-height: 1.5;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .dest-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #f6c976;
        font-size: 13px;
        font-weight: 600;
    }
    .dest-grid-card:hover .dest-card-cta svg {
        transform: translateX(4px);
    }
    .dest-card-cta svg {
        transition: transform 0.22s ease;
    }
</style>
@endpush

@section('content')
<!-- breadcrumb-area-start -->
<div class="tp-breadcrumb-area tp-breadcrumb-ptb tp-breadcrumb-overly bg-position" data-background="{{ asset('assets/img/breadcrumb/bg-3.jpg') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 text-center">
                <span class="badge rounded-pill px-3 py-2 mb-15" style="background: rgba(210, 145, 42, 0.92); color: #fff; font-size: 13px;">
                    Explore Sri Lanka by Location
                </span>
                <h1 class="tp-breadcrumb-title mb-15">Our Tour Destinations</h1>
                <p class="text-white opacity-90 mb-0">
                    Click any destination below to browse curated Sri Lanka tour packages visiting that location.
                </p>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area-end -->

<!-- destinations-grid-area-start -->
<div class="pt-100 pb-110" style="background: #f9fbfa;">
    <div class="container">
        @if($destinations->isNotEmpty())
            <div class="row g-4">
                @foreach($destinations as $destination)
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <a href="{{ route('tours.destination', $destination->slug) }}" class="dest-grid-card">
                            <img src="{{ $destination->image_url ?: asset('assets/img/tour/01.jpg') }}" alt="{{ $destination->name }}">
                            <div class="dest-grid-overlay">
                                <span class="dest-count-pill">
                                    {{ $destination->published_tours_count }} {{ \Illuminate\Support\Str::plural('Tour', $destination->published_tours_count) }}
                                </span>
                                <div>
                                    <h3 class="dest-card-title">{{ $destination->name }}</h3>
                                    @if($destination->description)
                                        <p class="dest-card-desc">{{ $destination->description }}</p>
                                    @endif
                                    <span class="dest-card-cta">
                                        <span>Explore {{ $destination->name }} Tours</span>
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <h4 class="fw-600 mb-2">No destinations available yet</h4>
                <p class="text-muted mb-3">Browse all available Sri Lanka tour packages instead.</p>
                <a href="{{ route('tours.index') }}" class="senuka-view-tour-btn">View All Tours</a>
            </div>
        @endif
    </div>
</div>
<!-- destinations-grid-area-end -->
@endsection
