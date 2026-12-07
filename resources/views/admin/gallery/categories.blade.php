@extends('admin.layouts.app', ['pageTitle' => 'Gallery Categories', 'title' => 'Gallery Categories'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Gallery Photos
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-plus-circle text-success me-2"></i>Add Category</h5>
            </div>
            <div class="card-body-box">
                <form method="POST" action="{{ route('admin.gallery.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="120" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold small">Description</label>
                        <textarea id="description" name="description" rows="2" maxlength="500" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="display_order" class="form-label fw-semibold small">Display Order</label>
                        <input type="number" id="display_order" name="display_order" min="0" value="{{ old('display_order', 0) }}" class="form-control">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label small fw-semibold" for="is_active">Active on public gallery</label>
                    </div>
                    <button type="submit" class="btn-brand w-100 justify-content-center">
                        <i class="fas fa-save"></i> Create Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-folder-tree text-success me-2"></i>Existing Categories</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Category</th>
                            <th>Photos</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $cat->name }}</div>
                                    <div class="small text-muted"><code>{{ $cat->slug }}</code></div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $cat->images_count }}</span></td>
                                <td class="small">{{ $cat->display_order }}</td>
                                <td>
                                    <span class="status-badge {{ $cat->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $cat->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.gallery.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
