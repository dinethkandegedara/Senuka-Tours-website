@extends('admin.layouts.app', ['pageTitle' => 'Tour Inquiries', 'title' => 'Tour Inquiries'])

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md">
        <div class="card-box mb-0 p-3 text-center">
            <div class="text-muted small text-uppercase fw-semibold">Total</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-primary">
            <div class="text-primary small text-uppercase fw-semibold">New</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['new'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-warning">
            <div class="text-warning-emphasis small text-uppercase fw-semibold">Contacted</div>
            <div class="fs-3 fw-bold text-warning-emphasis">{{ $stats['contacted'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-success">
            <div class="text-success small text-uppercase fw-semibold">Converted</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['converted'] }}</div>
        </div>
    </div>
    <div class="col-12 col-md">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-secondary">
            <div class="text-secondary small text-uppercase fw-semibold">Closed</div>
            <div class="fs-3 fw-bold text-secondary">{{ $stats['closed'] }}</div>
        </div>
    </div>
</div>

<div class="card-box">
    <div class="card-header-box flex-wrap gap-3">
        <h5 class="mb-0"><i class="fas fa-envelope-open-text text-success me-2"></i>Customer Tour Inquiries</h5>
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="min-width: 210px;" placeholder="Search name, email, or phone...">
            <select name="tour_id" class="form-select form-select-sm" style="max-width: 220px;">
                <option value="">All Tours</option>
                @foreach($tours as $t)
                    <option value="{{ $t->id }}" {{ (string) request('tour_id') === (string) $t->id ? 'selected' : '' }}>{{ Str::limit($t->title, 36) }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="max-width: 150px;">
                <option value="">All Statuses</option>
                @foreach(\App\Models\TourInquiry::STATUSES as $k => $label)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-brand">Filter</button>
            @if(request()->hasAny(['search', 'tour_id', 'status']))
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Customer</th>
                    <th>Tour Package</th>
                    <th>Travel Info</th>
                    <th>Preferred Contact</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $statusClasses = [
                        'new' => 'bg-primary-subtle text-primary border-primary-subtle',
                        'contacted' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                        'converted' => 'bg-success-subtle text-success border-success-subtle',
                        'closed' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                    ];
                @endphp
                @forelse($inquiries as $inq)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">{{ $inq->name }}</div>
                            <div class="small text-muted">{{ $inq->email }}</div>
                            <div class="small text-muted"><i class="fas fa-phone-alt me-1"></i>{{ $inq->phone }}</div>
                        </td>
                        <td>
                            @if($inq->tour)
                                <div class="fw-semibold text-dark">{{ Str::limit($inq->tour->title, 42) }}</div>
                                <span class="small text-muted">{{ $inq->tour->duration_text }}</span>
                            @else
                                <span class="text-muted small">Tour #{{ $inq->tour_id }}</span>
                            @endif
                        </td>
                        <td class="small">
                            <div><i class="far fa-calendar me-1 text-muted"></i>{{ $inq->travel_date ? $inq->travel_date->format('M d, Y') : 'Flexible' }}</div>
                            <div><i class="fas fa-users me-1 text-muted"></i>{{ $inq->travellers ? $inq->travellers . ' ' . Str::plural('traveller', $inq->travellers) : 'Not set' }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $inq->contact_method_label }}</span></td>
                        <td>
                            <span class="badge border rounded-pill px-2 py-1 {{ $statusClasses[$inq->status] ?? 'bg-light text-dark' }}">
                                {{ $inq->status_label }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            {{ $inq->created_at->format('M d, Y') }}<br>
                            <span>{{ $inq->created_at->format('H:i') }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ $inq->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success" title="Chat on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                                <a href="mailto:{{ $inq->email }}" class="btn btn-sm btn-outline-secondary" title="Send Email"><i class="fas fa-envelope"></i></a>
                                <a href="{{ route('admin.inquiries.show', $inq) }}" class="btn btn-sm btn-brand">View</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fs-2 d-block mb-2 opacity-50"></i>
                            No tour inquiries found matching your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inquiries->hasPages())
        <div class="p-3 border-top">{{ $inquiries->links() }}</div>
    @endif
</div>
@endsection
