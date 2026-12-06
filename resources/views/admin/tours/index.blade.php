@extends('admin.layouts.app', ['pageTitle' => 'Tour Management', 'title' => 'Tour Management'])

@section('content')
<!-- Real-Time Tour Statistics -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-box p-3 mb-0 h-100">
            <div class="text-muted fs-8 fw-bold text-uppercase">Total Tours</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total_tours'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-box p-3 mb-0 h-100">
            <div class="text-muted fs-8 fw-bold text-uppercase">Published</div>
            <div class="fs-3 fw-bold text-success mt-1">{{ $stats['published_tours'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-box p-3 mb-0 h-100">
            <div class="text-muted fs-8 fw-bold text-uppercase">Drafts</div>
            <div class="fs-3 fw-bold text-secondary mt-1">{{ $stats['draft_tours'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-box p-3 mb-0 h-100">
            <div class="text-muted fs-8 fw-bold text-uppercase">Featured</div>
            <div class="fs-3 fw-bold mt-1" style="color: var(--accent-gold);">{{ $stats['featured_tours'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-box p-3 mb-0 h-100">
            <div class="text-muted fs-8 fw-bold text-uppercase">Categories</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total_categories'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card-box p-3 mb-0 h-100">
            <div class="text-muted fs-8 fw-bold text-uppercase">Destinations</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total_destinations'] }}</div>
        </div>
    </div>
</div>

<!-- Tour Listing Card -->
<div class="card-box">
    <div class="card-header-box flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Tour Packages</h5>
            <small class="text-muted">Manage itineraries, pricing, galleries, categories, and publishing status</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.tour-categories.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="fas fa-folder-tree"></i> Categories
            </a>
            <a href="{{ route('admin.tour-destinations.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="fas fa-location-dot"></i> Destinations
            </a>
            <a href="{{ route('tours.index') }}" target="_blank" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="fas fa-external-link"></i> Public Catalogue
            </a>
            <a href="{{ route('admin.tours.create') }}" class="btn-brand">
                <i class="fas fa-plus-circle"></i> Add New Tour
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-3 border-bottom bg-light bg-opacity-50">
        <form method="GET" action="{{ route('admin.tours.index') }}" class="row g-2 align-items-center">
            <div class="col-lg-3 col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search tour title...">
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-4">
                <select name="destination" class="form-select form-select-sm">
                    <option value="">All Destinations</option>
                    @foreach($destinations as $dest)
                        <option value="{{ $dest->id }}" {{ (string) request('destination') === (string) $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-1 col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                </select>
            </div>
            <div class="col-lg-1 col-md-4">
                <select name="featured" class="form-select form-select-sm">
                    <option value="">Featured</option>
                    <option value="1" {{ request('featured') === '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ request('featured') === '0' ? 'selected' : '' }}>No</option>
                </select>
            </div>
            <div class="col-lg-1 col-md-6">
                <select name="sort" class="form-select form-select-sm">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price ↑</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price ↓</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm w-100"><i class="fas fa-filter me-1"></i> Apply</button>
                @if(request()->hasAny(['search', 'category', 'destination', 'status', 'featured', 'sort']))
                    <a href="{{ route('admin.tours.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="fas fa-undo"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light fs-8 text-uppercase text-muted">
                <tr>
                    <th class="ps-4" style="width: 76px;">Image</th>
                    <th>Tour Title</th>
                    <th>Category</th>
                    <th>Destination</th>
                    <th>Duration</th>
                    <th>Starting Price</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Created</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours as $tour)
                    @php $ds = $tour->display_status; @endphp
                    <tr>
                        <td class="ps-4">
                            <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" class="rounded-2 border object-fit-cover" style="width: 60px; height: 42px;">
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="text-decoration-none text-dark">{{ Str::limit($tour->title, 44) }}</a>
                            </div>
                            <small class="text-muted fs-8">/tours/{{ $tour->slug }}</small>
                        </td>
                        <td><span class="perm-pill fw-semibold">{{ $tour->category?->name ?? '—' }}</span></td>
                        <td class="fs-7 text-muted">{{ $tour->destination?->name ?? '—' }}</td>
                        <td class="fs-7">{{ $tour->duration_text }}</td>
                        <td class="fs-7">
                            <div class="fw-bold text-dark">{{ $tour->formatted_price }}</div>
                            @if($tour->has_discount)
                                <small class="text-muted text-decoration-line-through">{{ $tour->formatted_regular_price }}</small>
                            @endif
                        </td>
                        <td>
                            @if($ds === 'published')
                                <span class="status-badge status-active"><i class="fas fa-circle" style="font-size: 0.45rem;"></i> Published</span>
                            @elseif($ds === 'scheduled')
                                <span class="status-badge" style="background: #eff6ff; color: #1d4ed8;"><i class="fas fa-clock" style="font-size: 0.6rem;"></i> Scheduled</span>
                            @else
                                <span class="status-badge" style="background: #f3f4f6; color: #4b5563;"><i class="fas fa-pen" style="font-size: 0.6rem;"></i> Draft</span>
                            @endif
                        </td>
                        <td>
                            @if($tour->is_featured)
                                <span class="badge bg-warning text-dark"><i class="fas fa-star"></i> Featured</span>
                            @else
                                <span class="text-muted fs-8">—</span>
                            @endif
                        </td>
                        <td class="fs-7 text-muted">{{ $tour->created_at->format('M d, Y') }}</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.tours.show', $tour) }}" class="btn btn-sm btn-outline-secondary" title="View Tour"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="btn btn-sm btn-outline-primary" title="Edit Tour"><i class="fas fa-pencil"></i></a>
                                <a href="{{ route('admin.tours.preview', $tour) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Preview on Site"><i class="fas fa-external-link-alt"></i></a>
                                <form method="POST" action="{{ route('admin.tours.toggle-publish', $tour) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-{{ $tour->status === 'published' ? 'warning' : 'success' }}" title="{{ $tour->status === 'published' ? 'Unpublish' : 'Publish' }}">
                                        <i class="fas {{ $tour->status === 'published' ? 'fa-eye-slash' : 'fa-check' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" class="d-inline"
                                      onsubmit="return confirm('Delete tour \'{{ addslashes($tour->title) }}\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Tour"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="fas fa-map-marked-alt fs-2 d-block mb-2 opacity-50"></i>
                            <div class="fw-semibold">No tours found</div>
                            <small>Adjust your filters or add a new tour package.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tours->hasPages())
        <div class="p-3 border-top">
            {{ $tours->links() }}
        </div>
    @endif
</div>
@endsection
