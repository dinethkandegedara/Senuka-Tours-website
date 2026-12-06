@extends('admin.layouts.app', ['pageTitle' => 'Testimonials', 'title' => 'Testimonials'])

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-box mb-0 p-3 text-center">
            <div class="text-muted small text-uppercase fw-semibold">Total Reviews</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-success">
            <div class="text-success small text-uppercase fw-semibold">Published</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['published'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-warning">
            <div class="text-warning-emphasis small text-uppercase fw-semibold">Drafts</div>
            <div class="fs-3 fw-bold text-warning-emphasis">{{ $stats['draft'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-primary">
            <div class="text-primary small text-uppercase fw-semibold">Featured</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['featured'] }}</div>
        </div>
    </div>
</div>

<div class="card-box">
    <div class="card-header-box flex-wrap gap-3">
        <h5 class="mb-0"><i class="fas fa-comment-dots text-success me-2"></i>Client Testimonials</h5>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('admin.testimonials.index') }}" class="d-flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="min-width: 190px;" placeholder="Search traveler or review...">
                <select name="status" class="form-select form-select-sm" style="max-width: 135px;">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <select name="rating" class="form-select form-select-sm" style="max-width: 120px;">
                    <option value="">All Ratings</option>
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ (string) request('rating') === (string) $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-sm btn-outline-dark">Filter</button>
                @if(request()->hasAny(['search', 'status', 'rating']))
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
            <a href="{{ route('admin.testimonials.create') }}" class="btn-brand btn-sm">
                <i class="fas fa-plus"></i> Add Testimonial
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Traveler</th>
                    <th>Review</th>
                    <th>Rating</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($item->avatar_url)
                                    <img src="{{ $item->avatar_url }}" alt="{{ $item->customer_name }}" class="rounded-circle border object-fit-cover" style="width: 44px; height: 44px;">
                                @else
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 44px; height: 44px; background: var(--primary); font-size: 0.85rem;">
                                        {{ $item->initials }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold text-dark">
                                        {{ $item->customer_name }}
                                        @if($item->is_featured)
                                            <span class="badge bg-warning text-dark ms-1" style="font-size: 0.68rem;">Featured</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted">{{ $item->customer_location ?: 'Sri Lanka Traveler' }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="max-width: 340px;">
                            <div class="small text-dark">{{ Str::limit($item->review, 110) }}</div>
                            @if($item->tour)
                                <div class="text-muted" style="font-size: 0.75rem;"><i class="fas fa-map-marked-alt me-1"></i>{{ Str::limit($item->tour->title, 40) }}</div>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fas fa-star {{ $s <= $item->rating ? 'text-warning' : 'text-muted opacity-25' }} small"></i>
                            @endfor
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $item->source ?: 'Verified Traveler' }}</span></td>
                        <td>
                            <span class="status-badge {{ $item->isPublished() ? 'status-active' : 'status-inactive' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <form method="POST" action="{{ route('admin.testimonials.toggle-status', $item) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ $item->isPublished() ? 'Move to Draft' : 'Publish' }}">
                                        <i class="fas {{ $item->isPublished() ? 'fa-eye-slash' : 'fa-check' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.testimonials.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete testimonial from {{ addslashes($item->customer_name) }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-comment-dots fs-2 d-block mb-2 opacity-50"></i>
                            No testimonials found. Click <strong>Add Testimonial</strong> to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($testimonials->hasPages())
        <div class="p-3 border-top">{{ $testimonials->links() }}</div>
    @endif
</div>
@endsection
