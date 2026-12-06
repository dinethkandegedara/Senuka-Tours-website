@extends('admin.layouts.app', ['pageTitle' => 'Tour Destinations', 'title' => 'Destinations'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.tours.index') }}" class="text-decoration-none text-muted fs-7">
        <i class="fas fa-arrow-left me-1"></i> Back to All Tours
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box"><h5 class="mb-0"><i class="fas fa-location-dot text-success me-1"></i> Add Destination</h5></div>
            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3"><ul class="mb-0 ps-3 fs-7">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form method="POST" action="{{ route('admin.tour-destinations.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Destination Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="e.g. Kandy">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">URL Slug <span class="text-muted fw-normal">(auto-generated)</span></label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="form-control" placeholder="e.g. kandy">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Description</label>
                        <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Image (optional)</label>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-brand w-100 justify-content-center"><i class="fas fa-plus-circle"></i> Add Destination</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box"><h5 class="mb-0">Available Destinations</h5></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light fs-8 text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Destination</th>
                            <th>Slug</th>
                            <th>Tours</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($destinations as $dest)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $dest->image_url ?: asset('assets/img/tour/01.jpg') }}" alt="{{ $dest->name }}" class="rounded-3 border object-fit-cover" style="width: 54px; height: 40px;">
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $dest->name }}</div>
                                            @if($dest->description)
                                                <div class="text-muted fs-8 text-truncate" style="max-width: 220px;">{{ $dest->description }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><code>/tours/destination/{{ $dest->slug }}</code></td>
                                <td><span class="badge bg-light text-dark border">{{ $dest->tours_count }} ({{ $dest->published_tours_count }} live)</span></td>
                                <td><span class="status-badge {{ $dest->isActive() ? 'status-active' : 'status-inactive' }}">{{ ucfirst($dest->status) }}</span></td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        @if($dest->isActive())
                                            <a href="{{ route('tours.destination', $dest->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View filtered tours"><i class="fas fa-external-link-alt"></i></a>
                                        @endif
                                        <a href="{{ route('admin.tour-destinations.edit', $dest) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.tour-destinations.destroy', $dest) }}" class="d-inline" onsubmit="return confirm('Delete destination \'{{ addslashes($dest->name) }}\'?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No destinations added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($destinations->hasPages())<div class="p-3 border-top">{{ $destinations->links() }}</div>@endif
        </div>
    </div>
</div>
@endsection
