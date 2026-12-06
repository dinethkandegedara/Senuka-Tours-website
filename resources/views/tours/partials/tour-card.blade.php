<div class="tp-tour-item senuka-tour-card">
    <div class="tp-tour-thumb p-relative fix">
        <a href="{{ route('tours.show', $tour->slug) }}" class="image">
            <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" style="height: 240px; width: 100%; object-fit: cover;">
        </a>
        @if($tour->has_discount || $tour->is_featured)
            <div class="tp-tour-badge d-flex gap-1 flex-wrap">
                @if($tour->has_discount)
                    <span class="discount tp-ff-inter fw-700">- {{ $tour->discount_percentage }}% Off</span>
                @endif
                @if($tour->is_featured)
                    <span class="discount tp-ff-inter fw-700" style="background-color: #D2912A;">Featured</span>
                @endif
            </div>
        @endif
        <div class="tp-tour-media-meta">
            <a class="popup-image" href="{{ $tour->featured_image_url }}" aria-label="Zoom image">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M13.5556 1H2.44444C1.6467 1 1 1.6467 1 2.44444V13.5556C1 14.3533 1.6467 15 2.44444 15H13.5556C14.3533 15 15 14.3533 15 13.5556V2.44444C15 1.6467 14.3533 1 13.5556 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M5.5 7C6.32843 7 7 6.32843 7 5.5C7 4.67157 6.32843 4 5.5 4C4.67157 4 4 4.67157 4 5.5C4 6.32843 4.67157 7 5.5 7Z" stroke="currentColor" stroke-width="1.5" />
                    <path d="M15 10.5L11.5 7L3 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </div>
    <div class="tp-tour-content">
        <div class="tp-tour-meta d-flex align-items-center justify-content-between mb-10">
            @if($tour->category)
                <a href="{{ route('tours.category', $tour->category->slug) }}" class="badge rounded-pill text-decoration-none" style="background: #ebf5f0; color: #144230; font-weight: 600;">
                    {{ $tour->category->name }}
                </a>
            @endif
            @if($tour->difficulty)
                <span class="small text-muted">{{ ucfirst($tour->difficulty) }}</span>
            @endif
        </div>
        <h3 class="tp-tour-title fw-500 mb-10">
            <a href="{{ route('tours.show', $tour->slug) }}">{{ $tour->title }}</a>
        </h3>
        <div class="tp-tour-info">
            @php
                $cardDestinations = $tour->relationLoaded('destinations') && $tour->destinations->isNotEmpty()
                    ? $tour->destinations
                    : ($tour->destination ? collect([$tour->destination]) : collect());
            @endphp
            @if($cardDestinations->isNotEmpty())
                <span>
                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.49961 7.04985C9.49961 8.40295 8.40271 9.49985 7.04961 9.49985C5.69651 9.49985 4.59961 8.40295 4.59961 7.04985C4.59961 5.69675 5.69651 4.59985 7.04961 4.59985C8.40271 4.59985 9.49961 5.69675 9.49961 7.04985Z" stroke="currentColor" stroke-width="1.5" />
                        <path d="M7.04951 0.75C10.4587 0.75 13.349 3.57287 13.349 6.99757C13.349 10.4768 10.4116 12.9183 7.69836 14.5786C7.50063 14.6908 7.27702 14.7498 7.04951 14.7498C6.822 14.7498 6.59839 14.6908 6.40066 14.5786C3.68746 12.9183 0.75 10.4768 0.75 6.99757C0.75 3.57287 3.64036 0.75 7.04951 0.75Z" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <a href="{{ route('tours.destination', $cardDestinations->first()->slug) }}" class="text-reset">{{ $cardDestinations->first()->name }}</a>
                    @if($cardDestinations->count() > 1)
                        <span class="text-muted small">+{{ $cardDestinations->count() - 1 }}</span>
                    @endif
                </span>
            @endif
            <span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.74946 14.7489C11.6151 14.7489 14.7489 11.6151 14.7489 7.74946C14.7489 3.88376 11.6151 0.75 7.74946 0.75C3.88376 0.75 0.75 3.88376 0.75 7.74946C0.75 11.6151 3.88376 14.7489 7.74946 14.7489Z" stroke="currentColor" stroke-width="1.5" />
                    <path d="M5.99951 5.99971L8.44944 8.44943M10.5495 4.94971L7.04951 8.44971" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                {{ $tour->duration_text }}
            </span>
            @if($tour->max_group_size)
                <span>
                    <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.63454 3.86111C9.63454 5.57933 8.18801 6.97223 6.40369 6.97223C4.61935 6.97223 3.17285 5.57933 3.17285 3.86111C3.17285 2.14289 4.61935 0.75 6.40369 0.75C8.18801 0.75 9.63454 2.14289 9.63454 3.86111Z" stroke="currentColor" stroke-width="1.5" />
                        <path d="M8.01873 9.30505H4.78819C2.55796 9.30505 0.75 11.0461 0.75 13.1937C0.75 14.0528 1.47318 14.7492 2.36527 14.7492H10.4416C11.3337 14.7492 12.0569 14.0528 12.0569 13.1937C12.0569 11.0461 10.2489 9.30505 8.01873 9.30505Z" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <span>{{ $tour->min_group_size ?? 1 }}</span>-<span>{{ $tour->max_group_size }}</span> guests
                </span>
            @endif
        </div>
        <div class="tp-tour-footer d-flex justify-content-between gap-2 align-items-center">
            <div class="tp-tour-price">
                <div class="tp-tour-top-price">
                    <span class="tp-tour-prefix">From:</span>
                    @if($tour->has_discount)
                        <span class="tp-tour-old-price">{{ $tour->formatted_regular_price }}</span>
                    @endif
                </div>
                <div class="tp-tour-bottom-price">
                    <span class="tp-tour-new-price fw-700">{{ $tour->formatted_price }}</span>
                    <span class="tp-tour-suffix">/{{ strtolower($tour->price_label_text) }}</span>
                </div>
            </div>
            <div class="tp-tour-btn">
                <a href="{{ route('tours.show', $tour->slug) }}" class="senuka-view-tour-btn">
                    <span>View Tour</span>
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
