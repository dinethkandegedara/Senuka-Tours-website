@extends('tours.layouts.public', [
    'seoTitle' => $tour->effective_seo_title,
    'metaDescription' => $tour->effective_meta_description,
    'metaKeywords' => $tour->meta_keywords,
    'canonicalUrl' => $tour->effective_canonical_url,
    'ogTitle' => $tour->effective_seo_title,
    'ogDescription' => $tour->effective_meta_description,
    'ogImage' => $tour->featured_image_url,
    'headerExtraClass' => 'tp-header-border',
    'activeNav' => 'tours',
    'isPreview' => $isPreview ?? false,
])

@push('styles')
<style>
   .tour-rich-content h2, .tour-rich-content h3 { font-size: 24px; font-weight: 600; color: #071516; margin: 24px 0 12px; }
   .tour-rich-content p { line-height: 1.8; color: #5f556a; margin-bottom: 18px; }
   .tour-rich-content ul, .tour-rich-content ol { padding-left: 22px; margin-bottom: 20px; color: #5f556a; }
   .tour-rich-content blockquote { border-left: 4px solid #144230; background: #f4f8f6; padding: 18px 22px; border-radius: 0 10px 10px 0; font-style: italic; margin: 22px 0; }
   .tour-rich-content img { max-width: 100%; border-radius: 10px; margin: 16px 0; }
   .tp-instagram-thumb img { height: 340px; object-fit: cover; }
</style>
@endpush

@section('content')
@php
    $galleryUrls = collect([$tour->featured_image_url]);
    foreach ($tour->images as $img) {
        $galleryUrls->push($img->url);
    }
    $galleryUrls = $galleryUrls->unique()->values();
@endphp

<!-- tp-tour-details-area-start -->
<div class="tp-tour-details-2-area tp-tour-details-2-spacing pt-80">
    <!-- Dynamic Top Gallery Slider -->
    <div class="tp-tour-details-2-gallery">
        <div class="swiper tp-instagram-slide">
            <div class="swiper-wrapper slide-transtion">
                @foreach($galleryUrls as $imgUrl)
                    <div class="swiper-slide">
                        <div class="tp-instagram-thumb p-relative">
                            <a class="popup-image" href="{{ $imgUrl }}">
                                <img class="w-100" src="{{ $imgUrl }}" alt="{{ $tour->title }}">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="tp-tour-details-2-content pt-60">
        <div class="container container-1350">
            <div class="row">
                <!-- LEFT CONTENT COLUMN -->
                <div class="col-lg-7">
                    <div class="tp-tour-details-content">
                        <div class="d-flex flex-wrap gap-2 mb-15">
                            @if($tour->category)
                                <a href="{{ route('tours.category', $tour->category->slug) }}" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: #ebf5f0; color: #144230; font-weight: 600;">
                                    {{ $tour->category->name }}
                                </a>
                            @endif
                            @if($tour->destination)
                                <a href="{{ route('destinations.show', $tour->destination->slug) }}" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: #fef3c7; color: #92400e; font-weight: 600;">
                                    {{ $tour->destination->name }}
                                </a>
                            @endif
                        </div>

                        <h1 class="tp-tour-details-title fw-600 mb-30">{{ $tour->title }}</h1>

                        <!-- Duration & Destination Strip -->
                        <div class="tp-tour-details-destination d-flex align-items-center flex-wrap gap-3 tp-tour-details-border pb-30 mb-35">
                            <span class="tp-tour-details-destination-badge mr-15">{{ $tour->short_duration_badge }}</span>
                            <div class="tp-tour-details-destination-list">
                                <ul>
                                    <li>
                                        <span class="tp-tour-details-destination-count fw-600 lh-1 mr-10">{{ $tour->duration_days }}</span>
                                        <div class="lh-1">
                                            <span class="tp-tour-details-destination-route fw-400 lh-1 d-inline-block">Days in</span>
                                            <h3 class="tp-tour-details-destination-city fw-500 lh-1 mb-0">{{ $tour->destination?->name ?? 'Sri Lanka' }}</h3>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Key Info Specs -->
                        <div class="tp-tour-details-info tp-tour-details-border pb-35 mb-45">
                            <ul>
                                @if($tour->accommodation)
                                <li>
                                    <div class="tp-tour-details-info-content">
                                        <span>Accommodation</span>
                                        <h3 class="fw-600 tp-ff-inter mb-0">{{ $tour->accommodation }}</h3>
                                    </div>
                                </li>
                                @endif
                                @if($tour->transportation)
                                <li>
                                    <div class="tp-tour-details-info-content">
                                        <span>Transportation</span>
                                        <h3 class="fw-600 tp-ff-inter mb-0">{{ $tour->transportation }}</h3>
                                    </div>
                                </li>
                                @endif
                                @if($tour->difficulty)
                                <li>
                                    <div class="tp-tour-details-info-content">
                                        <span>Difficulty</span>
                                        <h3 class="fw-600 tp-ff-inter mb-0">{{ ucfirst($tour->difficulty) }}</h3>
                                    </div>
                                </li>
                                @endif
                                @if($tour->max_group_size)
                                <li>
                                    <div class="tp-tour-details-info-content">
                                        <span>Group Size</span>
                                        <h3 class="fw-600 tp-ff-inter mb-0">{{ $tour->min_group_size ?? 1 }} – {{ $tour->max_group_size }} Guests</h3>
                                    </div>
                                </li>
                                @endif
                                @if($tour->languages)
                                <li>
                                    <div class="tp-tour-details-info-content">
                                        <span>Languages</span>
                                        <h3 class="fw-600 tp-ff-inter mb-0">{{ $tour->languages }}</h3>
                                    </div>
                                </li>
                                @endif
                            </ul>
                        </div>

                        <!-- Overview & Description -->
                        <div class="tp-tour-details-border pb-35 mb-40">
                            <h3 class="tp-tour-details-title fw-600 mb-20">Tour Overview</h3>
                            <p class="fw-500 mb-20" style="color: #144230; font-size: 17px; line-height: 1.7;">{{ $tour->excerpt }}</p>
                            <div class="tour-rich-content">
                                {!! $tour->description !!}
                            </div>
                        </div>

                        <!-- Tour Highlights -->
                        @if($tour->highlights->isNotEmpty())
                        <div class="tp-tour-details-highlight tp-tour-details-border pb-35 mb-40">
                            <h3 class="tp-tour-details-title fw-600 mb-20">Tour Highlights</h3>
                            <ul class="list-unstyled mb-0">
                                @foreach($tour->highlights as $hl)
                                    <li class="mb-2 d-flex align-items-start gap-2">
                                        <i class="fas fa-star mt-1" style="color: #D2912A;"></i>
                                        <span>{{ $hl->title }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- What's Included & Excluded -->
                        @if($tour->inclusions->isNotEmpty() || $tour->exclusions->isNotEmpty())
                        <div class="tp-tour-details-highlight tp-tour-details-included tp-tour-details-border pb-40 mb-40">
                            <h3 class="tp-tour-details-title fw-600 mb-20">What's Included & Excluded</h3>
                            <div class="tp-tour-details-included-list">
                                @if($tour->inclusions->isNotEmpty())
                                <div>
                                    <ul>
                                        @foreach($tour->inclusions as $inc)
                                            <li>
                                                <svg width="11" height="8" viewBox="0 0 11 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10.7643 0.235294C10.45 -0.0784314 9.97857 -0.0784314 9.66428 0.235294L3.77143 6.11765L1.33571 3.68627C1.02143 3.37255 0.55 3.37255 0.235714 3.68627C-0.0785714 4 -0.0785714 4.47059 0.235714 4.78431L3.22143 7.76471C3.37857 7.92157 3.53571 8 3.77143 8C4.00714 8 4.16429 7.92157 4.32143 7.76471L10.7643 1.33333C11.0786 1.01961 11.0786 0.54902 10.7643 0.235294Z" fill="#00B67A" />
                                                </svg>
                                                {{ $inc->title }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                @if($tour->exclusions->isNotEmpty())
                                <div>
                                    <ul>
                                        @foreach($tour->exclusions as $exc)
                                            <li>
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M4.71314 3.99386L7.85964 0.847356C7.95072 0.753055 8.00112 0.626754 7.99998 0.495655C7.99884 0.364557 7.94626 0.239151 7.85355 0.146447C7.76085 0.0537428 7.63544 0.00115743 7.50434 1.85593e-05C7.37325 -0.00112031 7.24694 0.0492784 7.15264 0.140356L4.00614 3.28686L0.859644 0.140356C0.765342 0.0492784 0.639042 -0.00112031 0.507943 1.85593e-05C0.376845 0.00115743 0.251439 0.0537428 0.158735 0.146447C0.0660303 0.239151 0.0134449 0.364557 0.0123061 0.495655C0.0111672 0.626754 0.0615659 0.753055 0.152644 0.847356L3.29914 3.99386L0.152644 7.14036C0.0589082 7.23412 0.00625 7.36127 0.00625 7.49386C0.00625 7.62644 0.0589082 7.75359 0.152644 7.84736C0.246407 7.94109 0.373561 7.99375 0.506144 7.99375C0.638727 7.99375 0.76588 7.94109 0.859644 7.84736L4.00614 4.70086L7.15264 7.84736C7.24641 7.94109 7.37356 7.99375 7.50614 7.99375C7.63873 7.99375 7.76588 7.94109 7.85964 7.84736C7.95338 7.75359 8.00604 7.62644 8.00604 7.49386C8.00604 7.36127 7.95338 7.23412 7.85964 7.14036L4.71314 3.99386Z" fill="#B65920" />
                                                </svg>
                                                {{ $exc->title }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Dynamic Day-by-Day Tour Plan / Itinerary -->
                        @if($tour->itinerary->isNotEmpty())
                        <div class="tp-tour-itinerary-wrap mb-60">
                            <h3 class="tp-tour-details-title fw-600 mb-25">Tour Plan & Itinerary</h3>
                            <div class="tp-tour-details-plan-list">
                                <ul>
                                    @foreach($tour->itinerary as $day)
                                        <li>
                                            <span class="tp-tour-details-plan-icon">
                                                <svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M13.252 9.74951C13.252 11.6825 11.685 13.2495 9.75195 13.2495C7.81895 13.2495 6.25195 11.6825 6.25195 9.74951C6.25195 7.81651 7.81895 6.24951 9.75195 6.24951C11.685 6.24951 13.252 7.81651 13.252 9.74951Z" stroke="currentColor" stroke-width="1.5" />
                                                    <path d="M9.75 0.75C14.6206 0.75 18.75 4.78298 18.75 9.6758C18.75 14.6465 14.5533 18.1347 10.677 20.5067C10.3945 20.667 10.075 20.7513 9.75 20.7513C9.42498 20.7513 9.10551 20.667 8.82304 20.5067C4.94673 18.1347 0.75 14.6465 0.75 9.6758C0.75 4.78298 4.87941 0.75 9.75 0.75Z" stroke="currentColor" stroke-width="1.5" />
                                                </svg>
                                            </span>
                                            <h4>Day {{ str_pad((string) $day->day_number, 2, '0', STR_PAD_LEFT) }}: {{ $day->title }}</h4>
                                            @if($day->description)
                                                <p>{{ $day->description }}</p>
                                            @endif
                                            @if($day->image_url)
                                                <img src="{{ $day->image_url }}" alt="{{ $day->title }}" class="rounded-3 mt-2 mb-3" style="max-height: 220px; width: 100%; object-fit: cover;">
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @endif

                        <!-- Additional Notes / Meeting Point / Cancellation -->
                        @if($tour->meeting_point || $tour->recommended_age || $tour->cancellation_policy || $tour->important_notes)
                        <div class="tp-tour-details-border pb-35 mb-45">
                            <h3 class="tp-tour-details-title fw-600 mb-20">Essential Tour Details</h3>
                            @if($tour->meeting_point)<p class="mb-10"><strong>Meeting Point:</strong> {{ $tour->meeting_point }}</p>@endif
                            @if($tour->recommended_age)<p class="mb-10"><strong>Recommended Age:</strong> {{ $tour->recommended_age }}</p>@endif
                            @if($tour->cancellation_policy)<p class="mb-10"><strong>Cancellation Policy:</strong> {{ $tour->cancellation_policy }}</p>@endif
                            @if($tour->important_notes)<p class="mb-0"><strong>Important Notes:</strong> {{ $tour->important_notes }}</p>@endif
                        </div>
                        @endif

                        <!-- Dynamic Tour FAQs -->
                        @if($tour->faqs->isNotEmpty())
                        <div class="tp-faq-wrap mb-80">
                            <h3 class="tp-tour-details-title fw-600 mb-25">Frequently Asked Questions</h3>
                            <div class="accordion" id="tourFaqAccordion">
                                @foreach($tour->faqs as $fIdx => $faq)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="tour_faq_h_{{ $fIdx }}">
                                            <button class="accordion-button {{ $fIdx > 0 ? 'collapsed' : '' }} tp-faq-btn" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#tour_faq_c_{{ $fIdx }}"
                                                    aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}">
                                                {{ $faq->question }}
                                                <span class="accordion-btn"></span>
                                            </button>
                                        </h2>
                                        <div id="tour_faq_c_{{ $fIdx }}" class="accordion-collapse collapse {{ $fIdx === 0 ? 'show' : '' }}"
                                             data-bs-parent="#tourFaqAccordion">
                                            <div class="accordion-body tp-faq-details-para">
                                                <p>{{ $faq->answer }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- RIGHT SIDEBAR PRICE & SUMMARY CARD -->
                <div class="col-lg-5">
                    <div class="tp-booking-sidebar-wrap ml-30 mb-40">
                        <div class="tp-booking-sidebar-item mb-30 tp-republic-day-sale p-relative">
                            @if($tour->has_discount)
                                <div class="mb-15">
                                    <span class="badge bg-warning text-dark fw-bold px-3 py-2">Save {{ $tour->discount_percentage }}% Off</span>
                                </div>
                            @endif
                            <div class="tp-republic-day-price-wrap tp-tour-details-border mb-25 pb-20">
                                <div class="tp-republic-day-price-top mb-10">
                                    <span class="tp-republic-day-price new-price">{{ $tour->formatted_price }}</span>
                                    <span class="tp-republic-day-per">{{ $tour->price_label_text }}</span>
                                </div>
                                @if($tour->has_discount)
                                    <span class="tp-republic-day-price old-price">{{ $tour->formatted_regular_price }}</span>
                                @endif
                            </div>

                            <ul class="list-unstyled mb-25 small text-muted">
                                <li class="mb-2 d-flex justify-content-between"><span>Duration:</span><strong class="text-dark">{{ $tour->duration_text }}</strong></li>
                                @if($tour->destination)
                                    <li class="mb-2 d-flex justify-content-between"><span>Destination:</span><strong class="text-dark">{{ $tour->destination->name }}</strong></li>
                                @endif
                                @if($tour->category)
                                    <li class="mb-2 d-flex justify-content-between"><span>Tour Category:</span><strong class="text-dark">{{ $tour->category->name }}</strong></li>
                                @endif
                                @if($tour->difficulty)
                                    <li class="mb-2 d-flex justify-content-between"><span>Difficulty:</span><strong class="text-dark">{{ ucfirst($tour->difficulty) }}</strong></li>
                                @endif
                            </ul>

                            <a href="{{ url('contact.html') }}" class="tp-btn tp-btn-xl w-100 text-center d-block">Inquire About This Tour</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- tp-tour-details-area-end -->

<!-- Related Tours -->
@if($relatedTours->isNotEmpty())
<div class="tp-tour-area tp-tour-ptb tp-tour-red pt-80 pb-100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="tp-tour-details-title fw-600 mb-30">Related Travel Packages</h3>
            </div>
            @foreach($relatedTours as $relTour)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    @include('tours.partials.tour-card', ['tour' => $relTour])
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
