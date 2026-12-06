@extends('admin.layouts.app', ['pageTitle' => 'Tour Details', 'title' => $tour->title])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.tours.index') }}" class="text-decoration-none text-muted fs-7">
        <i class="fas fa-arrow-left me-1"></i> Back to All Tours
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.tours.preview', $tour) }}" target="_blank" class="btn btn-outline-dark btn-sm"><i class="fas fa-eye me-1"></i> Preview on Public Layout</a>
        @if($tour->isPubliclyVisible())
            <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" class="btn btn-outline-success btn-sm"><i class="fas fa-globe me-1"></i> Live URL</a>
        @endif
        <a href="{{ route('admin.tours.edit', $tour) }}" class="btn-brand btn-sm"><i class="fas fa-pencil"></i> Edit Tour</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-body-box">
                <div class="d-flex gap-2 flex-wrap mb-2">
                    <span class="perm-pill fw-semibold">{{ $tour->category?->name }}</span>
                    @if($tour->destination)<span class="perm-pill">{{ $tour->destination->name }}</span>@endif
                    <span class="status-badge {{ $tour->display_status === 'published' ? 'status-active' : 'status-inactive' }}">{{ ucfirst($tour->display_status) }}</span>
                </div>
                <h2 class="fw-bold mb-3">{{ $tour->title }}</h2>
                <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" class="w-100 rounded-3 mb-4" style="max-height: 360px; object-fit: cover;">
                <p class="lead fs-6 text-muted mb-4">{{ $tour->excerpt }}</p>
                <div class="mb-4">{!! $tour->description !!}</div>

                @if($tour->itinerary->isNotEmpty())
                    <h5 class="fw-bold border-top pt-3 mb-3">Itinerary ({{ $tour->itinerary->count() }} Days)</h5>
                    @foreach($tour->itinerary as $day)
                        <div class="p-3 border rounded-3 mb-2 bg-light">
                            <strong>Day {{ str_pad((string)$day->day_number, 2, '0', STR_PAD_LEFT) }}: {{ $day->title }}</strong>
                            @if($day->description)<p class="mb-0 mt-1 fs-7 text-muted">{{ $day->description }}</p>@endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box"><h5 class="mb-0">Pricing & Specs</h5></div>
            <div class="card-body-box fs-7">
                <div class="mb-2"><strong>Price:</strong> {{ $tour->formatted_price }} ({{ $tour->price_label_text }})</div>
                @if($tour->has_discount)<div class="mb-2"><strong>Regular Price:</strong> <span class="text-decoration-line-through">{{ $tour->formatted_regular_price }}</span> (-{{ $tour->discount_percentage }}%)</div>@endif
                <div class="mb-2"><strong>Duration:</strong> {{ $tour->duration_text }}</div>
                <div class="mb-2"><strong>Difficulty:</strong> {{ $tour->difficulty ? ucfirst($tour->difficulty) : '—' }}</div>
                <div class="mb-2"><strong>Group Size:</strong> {{ $tour->min_group_size ?? 1 }} – {{ $tour->max_group_size ?? 'Flexible' }}</div>
                <div class="mb-2"><strong>Gallery Photos:</strong> {{ $tour->images->count() }}</div>
                <div class="mb-2"><strong>Inclusions / Exclusions:</strong> {{ $tour->inclusions->count() }} / {{ $tour->exclusions->count() }}</div>
                <div><strong>Slug:</strong> <code>/tours/{{ $tour->slug }}</code></div>
            </div>
        </div>
    </div>
</div>
@endsection
