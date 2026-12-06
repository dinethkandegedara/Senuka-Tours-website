@php
    $filterAction = isset($activeCategory) && $activeCategory
        ? route('tours.category', $activeCategory->slug)
        : (isset($activeDestination) && $activeDestination ? route('tours.destination', $activeDestination->slug) : route('tours.index'));
    $prefix = $idPrefix ?? 'desk';
@endphp

<form method="GET" action="{{ $filterAction }}" class="tp-filter-sidebar">
    @if(!empty($sort) && $sort !== 'newest')
        <input type="hidden" name="sort" value="{{ $sort }}">
    @endif

    <!-- Search -->
    <div class="tp-filter-item">
        <div class="tp-filter-top tp-filter-collapse mb-20">
            <h2 class="tp-filter-title">Search Tours</h2>
            <span class="tp-filter-icon">
                <svg width="13" height="7" viewBox="0 0 13 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 5.67157L5.08579 1.08578C5.86683 0.304736 7.13316 0.304735 7.91421 1.08578L12.5 5.67157" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </span>
        </div>
        <div class="tp-filter-checkbox box-collapse">
            <div class="tp-header-search p-relative tp-filter-search mb-10">
                <input class="tp-input" type="text" name="search" value="{{ $search }}" placeholder="Search your tours...">
                <button class="tp-header-search-btn" type="submit" aria-label="Search">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.64267 10.7857C8.48288 10.7857 10.7853 8.48318 10.7853 5.64286C10.7853 2.80254 8.48288 0.5 5.64267 0.5C2.80245 0.5 0.5 2.80254 0.5 5.64286C0.5 8.48318 2.80245 10.7857 5.64267 10.7857Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.5 12.5L9.92871 9.92857" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Price Range -->
    <div class="tp-filter-item">
        <div class="tp-filter-top tp-filter-collapse mb-20">
            <h2 class="tp-filter-title">Filter by price (LKR)</h2>
            <span class="tp-filter-icon">
                <svg width="13" height="7" viewBox="0 0 13 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 5.67157L5.08579 1.08578C5.86683 0.304736 7.13316 0.304735 7.91421 1.08578L12.5 5.67157" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </span>
        </div>
        <div class="tp-filter-item-content box-collapse">
            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label small text-muted mb-1">Min</label>
                    <input type="number" min="0" step="1000" name="min_price" value="{{ $minPrice }}" class="form-control form-control-sm" placeholder="{{ number_format($globalMinPrice, 0, '', '') }}">
                </div>
                <div class="col-6">
                    <label class="form-label small text-muted mb-1">Max</label>
                    <input type="number" min="0" step="1000" name="max_price" value="{{ $maxPrice }}" class="form-control form-control-sm" placeholder="{{ number_format($globalMaxPrice, 0, '', '') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Tour Type / Categories -->
    @if(empty($activeCategory) && $categories->isNotEmpty())
    <div class="tp-filter-item">
        <div class="tp-filter-top tp-filter-collapse mb-20">
            <h2 class="tp-filter-title">Tour Type</h2>
            <span class="tp-filter-icon">
                <svg width="13" height="7" viewBox="0 0 13 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 5.67157L5.08579 1.08578C5.86683 0.304736 7.13316 0.304735 7.91421 1.08578L12.5 5.67157" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </span>
        </div>
        <div class="tp-filter-checkbox box-collapse">
            <ul>
                @foreach($categories as $cat)
                    <li class="checkbox-item">
                        <input id="{{ $prefix }}_cat_{{ $cat->id }}" type="checkbox" name="categories[]" value="{{ $cat->slug }}"
                               {{ in_array($cat->slug, $selectedCategories, true) ? 'checked' : '' }}>
                        <label for="{{ $prefix }}_cat_{{ $cat->id }}">
                            {{ $cat->name }} <span class="text-muted">({{ $cat->published_tours_count }})</span>
                        </label>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Destinations -->
    @if(empty($activeDestination) && $destinations->isNotEmpty())
    <div class="tp-filter-item">
        <div class="tp-filter-top tp-filter-collapse mb-20">
            <h2 class="tp-filter-title">Destinations</h2>
            <span class="tp-filter-icon">
                <svg width="13" height="7" viewBox="0 0 13 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 5.67157L5.08579 1.08578C5.86683 0.304736 7.13316 0.304735 7.91421 1.08578L12.5 5.67157" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </span>
        </div>
        <div class="tp-filter-checkbox box-collapse">
            <ul>
                @foreach($destinations as $dest)
                    <li class="checkbox-item">
                        <input id="{{ $prefix }}_dest_{{ $dest->id }}" type="checkbox" name="destinations[]" value="{{ $dest->slug }}"
                               {{ in_array($dest->slug, $selectedDestinations, true) ? 'checked' : '' }}>
                        <label for="{{ $prefix }}_dest_{{ $dest->id }}">
                            {{ $dest->name }} <span class="text-muted">({{ $dest->published_tours_count }})</span>
                        </label>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <!-- Durations -->
    <div class="tp-filter-item">
        <div class="tp-filter-top tp-filter-collapse mb-20">
            <h2 class="tp-filter-title">Durations</h2>
            <span class="tp-filter-icon">
                <svg width="13" height="7" viewBox="0 0 13 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 5.67157L5.08579 1.08578C5.86683 0.304736 7.13316 0.304735 7.91421 1.08578L12.5 5.67157" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </span>
        </div>
        <div class="tp-filter-checkbox box-collapse">
            <ul>
                @foreach(['day_trip' => 'Day Trip (1 Day)', 'short' => '2 to 3 Days', 'medium' => '4 to 6 Days', 'long' => '7+ Days'] as $key => $label)
                    <li class="checkbox-item">
                        <input id="{{ $prefix }}_dur_{{ $key }}" type="checkbox" name="durations[]" value="{{ $key }}"
                               {{ in_array($key, $selectedDurations, true) ? 'checked' : '' }}>
                        <label for="{{ $prefix }}_dur_{{ $key }}">{{ $label }}</label>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Difficulty & Featured -->
    <div class="tp-filter-item">
        <div class="tp-filter-top tp-filter-collapse mb-20">
            <h2 class="tp-filter-title">Difficulty & Highlights</h2>
            <span class="tp-filter-icon">
                <svg width="13" height="7" viewBox="0 0 13 7" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 5.67157L5.08579 1.08578C5.86683 0.304736 7.13316 0.304735 7.91421 1.08578L12.5 5.67157" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </span>
        </div>
        <div class="tp-filter-checkbox box-collapse">
            <ul>
                @foreach(\App\Models\Tour::DIFFICULTIES as $key => $label)
                    <li class="checkbox-item">
                        <input id="{{ $prefix }}_diff_{{ $key }}" type="checkbox" name="difficulty[]" value="{{ $key }}"
                               {{ in_array($key, $selectedDifficulties, true) ? 'checked' : '' }}>
                        <label for="{{ $prefix }}_diff_{{ $key }}">{{ $label }}</label>
                    </li>
                @endforeach
                <li class="checkbox-item mt-2 pt-2 border-top">
                    <input id="{{ $prefix }}_featured" type="checkbox" name="featured" value="1" {{ $featuredOnly ? 'checked' : '' }}>
                    <label for="{{ $prefix }}_featured"><strong>Featured Tours Only</strong></label>
                </li>
            </ul>
        </div>
    </div>

    <!-- Filter Action Buttons -->
    <div class="d-grid gap-2 mt-20">
        <button type="submit" class="tp-btn w-100 text-center">Apply Filters</button>
        <a href="{{ route('tours.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset All Filters</a>
    </div>
</form>
