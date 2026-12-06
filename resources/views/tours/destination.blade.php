@extends('tours.layouts.public', [
    'seoTitle' => $seoTitle,
    'metaDescription' => $metaDescription,
    'canonicalUrl' => $canonicalUrl,
    'activeNav' => 'destinations',
])

@section('content')
<!-- Destination Hero Banner -->
<div class="tp-breadcrumb-area tp-breadcrumb-ptb tp-breadcrumb-overly bg-position" data-background="{{ $destination->image_url ?? asset('assets/img/breadcrumb/bg-2.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tp-breadcrumb-wrap text-center">
                    <h1 class="tp-breadcrumb-title text-center mb-15">{{ $destination->name }}</h1>
                    @if($destination->description)
                        <p class="text-white mx-auto" style="max-width: 680px; font-size: 17px;">{{ $destination->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Destination Switcher & Associated Published Tours -->
<div class="tp-tour-area tp-tour-ptb tp-tour-red pt-100 pb-120">
    <div class="container">
        @if($allDestinations->count() > 1)
            <div class="tp-tour-tab text-center mb-50">
                <ul>
                    @foreach($allDestinations as $destItem)
                        <li class="nav-tab-item">
                            <a href="{{ route('destinations.show', $destItem->slug) }}" class="{{ $destItem->id === $destination->id ? 'active' : '' }}">
                                {{ $destItem->name }} ({{ $destItem->published_tours_count }})
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mb-30 align-items-center">
            <div class="col-md-8">
                <h2 class="tp-section-title fs-32 fw-600 mb-0">Tours in {{ $destination->name }}</h2>
            </div>
            <div class="col-md-4 text-md-end mt-2 mt-md-0">
                <a href="{{ route('tours.destination', $destination->slug) }}" class="text-decoration-underline fw-600" style="color: #144230;">
                    Filter in Full Tour Catalogue →
                </a>
            </div>
        </div>

        <div class="row">
            @forelse($tours as $tour)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    @include('tours.partials.tour-card', ['tour' => $tour])
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="fw-600 mb-15">No Published Tours in {{ $destination->name }} Yet</h4>
                    <a href="{{ route('tours.index') }}" class="tp-btn">Browse All Sri Lanka Tours</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
