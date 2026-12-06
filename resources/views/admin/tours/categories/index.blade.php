@extends('admin.layouts.app', ['pageTitle' => 'Tour Categories', 'title' => 'Tour Categories'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.tours.index') }}" class="text-decoration-none text-muted fs-7">
        <i class="fas fa-arrow-left me-1"></i> Back to All Tours
    </a>
</div>

<div class="card-box">
    <div class="card-header-box flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Tour Types & Categories</h5>
            <small class="text-muted">Manage database-driven tour types shown in the public catalogue sidebar</small>
        </div>
        <a href="{{ route('admin.tour-categories.create') }}" class="btn-brand">
            <i class="fas fa-plus-circle"></i> New Category
        </a>
    </div>

    <div class="p-3 border-bottom bg-light bg-opacity-50">
        <form method="GET" action="{{ route('admin.tour-categories.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search tour categories...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm w-100">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.tour-categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-undo"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light fs-8 text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Category</th>
                    <th>Slug</th>
                    <th>Tours</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($category->image_url)
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded border object-fit-cover" style="width: 44px; height: 44px;">
                                @else
                                    <div class="rounded d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--primary-subtle); color: var(--primary);">
                                        <i class="fas fa-compass"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold text-dark">{{ $category->name }}</div>
                                    @if($category->description)<small class="text-muted fs-8">{{ Str::limit($category->description, 60) }}</small>@endif
                                </div>
                            </div>
                        </td>
                        <td><code>/tours/category/{{ $category->slug }}</code></td>
                        <td><span class="badge bg-light text-dark border">{{ $category->tours_count }} total ({{ $category->published_tours_count }} live)</span></td>
                        <td>
                            <span class="status-badge {{ $category->isActive() ? 'status-active' : 'status-inactive' }}">{{ ucfirst($category->status) }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                @if($category->isActive())
                                    <a href="{{ route('tours.category', $category->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Public"><i class="fas fa-external-link-alt"></i></a>
                                @endif
                                <a href="{{ route('admin.tour-categories.edit', $category) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pencil"></i></a>
                                @if($category->tours_count > 0)
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#delTourCat_{{ $category->id }}"><i class="fas fa-trash"></i></button>
                                @else
                                    <form method="POST" action="{{ route('admin.tour-categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>

                            @if($category->tours_count > 0)
                                <div class="modal fade text-start" id="delTourCat_{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="{{ route('admin.tour-categories.destroy', $category) }}">
                                                @csrf @method('DELETE')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Delete '{{ $category->name }}'</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="fs-7">This category has <strong>{{ $category->tours_count }}</strong> tour(s). Choose a replacement category to reassign them before deletion:</p>
                                                    <select name="reassign_category_id" class="form-select" required>
                                                        <option value="">Select target category...</option>
                                                        @foreach($allCategories as $target)
                                                            @if($target->id !== $category->id)
                                                                <option value="{{ $target->id }}">{{ $target->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger btn-sm">Reassign & Delete</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No tour categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())<div class="p-3 border-top">{{ $categories->links() }}</div>@endif
</div>
@endsection
