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
                        @if($tour->category)
                            <div class="d-flex flex-wrap gap-2 mb-15">
                                <a href="{{ route('tours.category', $tour->category->slug) }}" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: #ebf5f0; color: #144230; font-weight: 600;">
                                    {{ $tour->category->name }}
                                </a>
                            </div>
                        @endif

                        <h1 class="tp-tour-details-title fw-600 mb-25">{{ $tour->title }}</h1>

                        <!-- Duration Badge -->
                        <div class="tp-tour-details-destination d-flex align-items-center flex-wrap gap-3 tp-tour-details-border pb-25 mb-35">
                            <span class="tp-tour-details-destination-badge">{{ $tour->short_duration_badge }}</span>
                            <span class="text-muted fw-500">{{ $tour->duration_text }}</span>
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
                                @php
                                    $showDestinations = $tour->relationLoaded('destinations') && $tour->destinations->isNotEmpty()
                                        ? $tour->destinations
                                        : ($tour->destination ? collect([$tour->destination]) : collect());
                                @endphp
                                @if($showDestinations->isNotEmpty())
                                    <li class="mb-2 pb-2 border-bottom">
                                        <span class="d-block mb-1">Destinations:</span>
                                        <div class="text-dark fw-semibold" style="line-height: 1.65;">
                                            @foreach($showDestinations as $d)
                                                <a href="{{ route('tours.destination', $d->slug) }}" class="text-decoration-none" style="color: #144230;">{{ $d->name }}</a>@if(!$loop->last)<span class="text-muted mx-1">&middot;</span>@endif
                                            @endforeach
                                        </div>
                                    </li>
                                @endif
                                @if($tour->relationLoaded('activities') && $tour->activities->isNotEmpty())
                                    <li class="mb-2 pb-2 border-bottom">
                                        <span class="d-block mb-1">Activities:</span>
                                        <div class="text-dark fw-semibold" style="line-height: 1.65;">
                                            @foreach($tour->activities as $act)
                                                <a href="{{ route('tours.activity', $act->slug) }}" class="text-decoration-none" style="color: #144230;">{{ $act->name }}</a>@if(!$loop->last)<span class="text-muted mx-1">&middot;</span>@endif
                                            @endforeach
                                        </div>
                                    </li>
                                @endif
                                @if($tour->category)
                                    <li class="mb-2 d-flex justify-content-between"><span>Tour Category:</span><strong class="text-dark">{{ $tour->category->name }}</strong></li>
                                @endif
                                @if($tour->difficulty)
                                    <li class="mb-2 d-flex justify-content-between"><span>Difficulty:</span><strong class="text-dark">{{ ucfirst($tour->difficulty) }}</strong></li>
                                @endif
                            </ul>

                            <!-- Tour Inquiry Form -->
                            <div id="tourInquirySection" class="pt-3 border-top">
                                <div class="mb-3">
                                    <h4 class="fw-600 mb-1" style="font-size: 20px; color: #144230;">Inquire About This Tour</h4>
                                    <p class="small text-muted mb-2">
                                        Inquiring for: <strong class="text-dark">{{ $tour->title }}</strong>
                                    </p>
                                </div>

                                @if(session('inquiry_success'))
                                    <div class="alert alert-success small rounded-3 mb-3">{{ session('inquiry_success') }}</div>
                                @endif

                                <div id="inquiryAlertBox" class="alert d-none small rounded-3 mb-3" role="alert"></div>

                                @if(!($isPreview ?? false))
                                <form id="tourInquiryForm" method="POST" action="{{ route('tours.inquire', $tour->slug) }}" novalidate>
                                    @csrf
                                    {{-- Honeypot field for spam protection --}}
                                    <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                                        <label for="website_url">Website</label>
                                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                                    </div>

                                    <div class="mb-3">
                                        <label for="inq_name" class="form-label small fw-semibold mb-1">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" id="inq_name" name="name" value="{{ old('name') }}" required maxlength="160"
                                               class="form-control @error('name') is-invalid @enderror" placeholder="Your full name">
                                        <div class="invalid-feedback" data-error="name">@error('name'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-sm-6">
                                            <label for="inq_email" class="form-label small fw-semibold mb-1">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" id="inq_email" name="email" value="{{ old('email') }}" required maxlength="180"
                                                   class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com">
                                            <div class="invalid-feedback" data-error="email">@error('email'){{ $message }}@enderror</div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="inq_phone" class="form-label small fw-semibold mb-1">Phone / WhatsApp <span class="text-danger">*</span></label>
                                            <input type="text" id="inq_phone" name="phone" value="{{ old('phone') }}" required maxlength="50"
                                                   class="form-control @error('phone') is-invalid @enderror" placeholder="+94 77 123 4567">
                                            <div class="invalid-feedback" data-error="phone">@error('phone'){{ $message }}@enderror</div>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-sm-6">
                                            <label for="inq_travel_date" class="form-label small fw-semibold mb-1">Preferred Travel Date</label>
                                            <input type="date" id="inq_travel_date" name="travel_date" value="{{ old('travel_date') }}" min="{{ now()->format('Y-m-d') }}"
                                                   class="form-control @error('travel_date') is-invalid @enderror">
                                            <div class="invalid-feedback" data-error="travel_date">@error('travel_date'){{ $message }}@enderror</div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="inq_travellers" class="form-label small fw-semibold mb-1">No. of Travellers</label>
                                            <input type="number" id="inq_travellers" name="travellers" value="{{ old('travellers') }}" min="1" max="100"
                                                   class="form-control @error('travellers') is-invalid @enderror" placeholder="e.g. 2">
                                            <div class="invalid-feedback" data-error="travellers">@error('travellers'){{ $message }}@enderror</div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="inq_contact_method" class="form-label small fw-semibold mb-1">Preferred Contact Method <span class="text-danger">*</span></label>
                                        <select id="inq_contact_method" name="contact_method" required class="form-select @error('contact_method') is-invalid @enderror">
                                            @foreach(\App\Models\TourInquiry::CONTACT_METHODS as $key => $label)
                                                <option value="{{ $key }}" {{ old('contact_method', 'whatsapp') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback" data-error="contact_method">@error('contact_method'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="inq_message" class="form-label small fw-semibold mb-1">Additional Message</label>
                                        <textarea id="inq_message" name="message" rows="3" maxlength="2000"
                                                  class="form-control @error('message') is-invalid @enderror"
                                                  placeholder="Tell us about hotel preferences, airport pickup, children, or custom stops...">{{ old('message') }}</textarea>
                                        <div class="invalid-feedback" data-error="message">@error('message'){{ $message }}@enderror</div>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input type="checkbox" id="inq_consent" name="consent" value="1" required
                                               class="form-check-input @error('consent') is-invalid @enderror" {{ old('consent') ? 'checked' : '' }}>
                                        <label for="inq_consent" class="form-check-label small text-muted">
                                            I agree to be contacted by Senuka Tours regarding this tour inquiry. <span class="text-danger">*</span>
                                        </label>
                                        <div class="invalid-feedback" data-error="consent">@error('consent'){{ $message }}@enderror</div>
                                    </div>

                                    @include('partials.recaptcha-v2')

                                    <button type="submit" id="btnSubmitInquiry" class="senuka-view-tour-btn w-100 py-3" style="font-size: 15px;">
                                        <span id="inquiryBtnText">Send Tour Inquiry</span>
                                        <span id="inquiryBtnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    </button>
                                    <p class="text-center text-muted mt-2 mb-0" style="font-size: 12px;">
                                        No payment required — submitting an inquiry is not a confirmed booking.
                                    </p>
                                </form>
                                @else
                                    <div class="alert alert-info small mb-0">Inquiry submission is disabled while viewing in Admin Preview Mode.</div>
                                @endif
                            </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('tourInquiryForm');
    if (!form) return;

    const btn = document.getElementById('btnSubmitInquiry');
    const btnText = document.getElementById('inquiryBtnText');
    const spinner = document.getElementById('inquiryBtnSpinner');
    const alertBox = document.getElementById('inquiryAlertBox');
    let submitting = false;

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error]').forEach(el => el.textContent = '');
        alertBox.className = 'alert d-none small rounded-3 mb-3';
        alertBox.textContent = '';
    }

    function showAlert(type, message) {
        alertBox.className = `alert alert-${type} small rounded-3 mb-3`;
        alertBox.textContent = message;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (submitting) return;

        clearErrors();
        submitting = true;
        btn.disabled = true;
        btnText.textContent = 'Sending Inquiry...';
        spinner.classList.remove('d-none');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (response.ok && data.success) {
                showAlert('success', data.message || 'Thank you! Your inquiry has been received.');
                form.reset();
            } else if (response.status === 422 && data.errors) {
                Object.entries(data.errors).forEach(([field, messages]) => {
                    const input = form.querySelector(`[name="${field}"]`);
                    const errEl = form.querySelector(`[data-error="${field}"]`);
                    if (input) input.classList.add('is-invalid');
                    if (errEl) errEl.textContent = messages[0] || '';
                });
                showAlert('danger', 'Please review the highlighted fields and try again.');
            } else if (response.status === 429) {
                showAlert('warning', 'Too many inquiry attempts. Please wait a minute before trying again.');
            } else {
                showAlert('danger', data.message || 'Unable to submit your inquiry right now. Please try again.');
            }
        } catch (err) {
            showAlert('danger', 'Network error while sending your inquiry. Please check your connection and try again.');
        } finally {
            submitting = false;
            btn.disabled = false;
            btnText.textContent = 'Send Tour Inquiry';
            spinner.classList.add('d-none');
        }
    });
});
</script>
@endpush
