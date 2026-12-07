@extends('admin.layouts.app', ['pageTitle' => 'Gallery Management', 'title' => 'Gallery Management'])

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-box mb-0 p-3 text-center">
            <div class="text-muted small text-uppercase fw-semibold">Total Photos</div>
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
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-secondary">
            <div class="text-secondary small text-uppercase fw-semibold">Drafts</div>
            <div class="fs-3 fw-bold text-secondary">{{ $stats['draft'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-box mb-0 p-3 text-center border-start border-4 border-warning">
            <div class="text-warning-emphasis small text-uppercase fw-semibold">Featured</div>
            <div class="fs-3 fw-bold text-warning-emphasis">{{ $stats['featured'] }}</div>
        </div>
    </div>
</div>

<div class="card-box">
    <div class="card-header-box flex-wrap gap-3">
        <div class="d-flex align-items-center gap-2">
            <h5 class="mb-0"><i class="fas fa-images text-success me-2"></i>Gallery Photos</h5>
            <a href="{{ route('gallery.index') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-external-link-alt me-1"></i> Public Gallery
            </a>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.gallery.categories.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-folder-tree me-1"></i> Manage Categories
            </a>
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-sm btn-brand">
                <i class="fas fa-cloud-upload-alt"></i> Upload Photos
            </a>
        </div>
    </div>

    <div class="p-3 border-bottom bg-light">
        <form method="GET" action="{{ route('admin.gallery.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Search title, caption, alt...">
            <select name="category_id" class="form-select form-select-sm" style="max-width: 210px;">
                <option value="">All Categories</option>
                <option value="uncategorized" {{ request('category_id') === 'uncategorized' ? 'selected' : '' }}>Uncategorized</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="max-width: 150px;">
                <option value="">All Statuses</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="btn btn-sm btn-brand">Filter</button>
            @if(request()->hasAny(['search', 'category_id', 'status']))
                <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <form method="POST" action="{{ route('admin.gallery.bulk') }}" id="galleryBulkForm">
        @csrf
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center gap-2">
            <select name="action" id="bulkActionSelect" class="form-select form-select-sm" style="max-width: 190px;" required>
                <option value="">Bulk Actions...</option>
                <option value="publish">Publish Selected</option>
                <option value="unpublish">Unpublish Selected</option>
                <option value="delete">Delete Selected</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-dark" onclick="return confirmBulkGalleryAction();">Apply</button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-4" style="width: 36px;"><input type="checkbox" class="form-check-input" id="selectAllGallery"></th>
                        <th style="width: 96px;">Photo</th>
                        <th>Title &amp; Alt Text</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Order</th>
                        <th>Uploaded</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($images as $img)
                        <tr>
                            <td class="ps-4">
                                <input type="checkbox" class="form-check-input gallery-row-check" name="ids[]" value="{{ $img->id }}">
                            </td>
                            <td>
                                <img src="{{ $img->thumbnail_url }}" alt="{{ $img->alt_text }}" class="rounded-3 border object-fit-cover" style="width: 76px; height: 56px;">
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $img->title ?: 'Untitled Photo' }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 260px;">{{ $img->alt_text }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $img->category?->name ?? 'Uncategorized' }}</span>
                            </td>
                            <td>
                                <span class="status-badge {{ $img->status === 'published' ? 'status-active' : 'status-inactive' }}">
                                    {{ ucfirst($img->status) }}
                                </span>
                            </td>
                            <td>
                                @if($img->is_featured)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="fas fa-star me-1"></i>Featured</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="small fw-semibold">{{ $img->display_order }}</td>
                            <td class="small text-muted">{{ $img->created_at->format('M d, Y') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" title="Toggle Publish"
                                        onclick="document.getElementById('toggle-form-{{ $img->id }}').submit();">
                                        <i class="fas {{ $img->status === 'published' ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    </button>
                                    <a href="{{ route('admin.gallery.edit', $img) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                        onclick="if(confirm('Delete this gallery photo permanently?')) document.getElementById('delete-form-{{ $img->id }}').submit();">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-images fs-2 d-block mb-2 opacity-50"></i>
                                No gallery photos uploaded yet. <a href="{{ route('admin.gallery.create') }}">Upload your first photos</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>

    @foreach($images as $img)
        <form id="toggle-form-{{ $img->id }}" method="POST" action="{{ route('admin.gallery.toggle-publish', $img) }}" class="d-none">
            @csrf
            @method('PATCH')
        </form>
        <form id="delete-form-{{ $img->id }}" method="POST" action="{{ route('admin.gallery.destroy', $img) }}" class="d-none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    @if($images->hasPages())
        <div class="p-3 border-top">{{ $images->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('selectAllGallery')?.addEventListener('change', function () {
        document.querySelectorAll('.gallery-row-check').forEach(cb => cb.checked = this.checked);
    });
    function confirmBulkGalleryAction() {
        var action = document.getElementById('bulkActionSelect')?.value;
        var checked = document.querySelectorAll('.gallery-row-check:checked').length;
        if (!action || checked === 0) {
            alert('Please select at least one photo and a bulk action.');
            return false;
        }
        if (action === 'delete') {
            return confirm('Permanently delete ' + checked + ' selected photo(s) and their stored files?');
        }
        return true;
    }
</script>
@endpush
