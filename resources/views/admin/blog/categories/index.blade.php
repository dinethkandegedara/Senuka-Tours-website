@extends('admin.layouts.app', ['pageTitle' => 'Blog Categories', 'title' => 'Blog Categories'])

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.blog.index') }}" class="text-decoration-none text-muted fs-7">
        <i class="fas fa-arrow-left me-1"></i> Back to Blog Posts
    </a>
</div>

<div class="card-box">
    <div class="card-header-box flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Blog Categories</h5>
            <small class="text-muted">Organize travel articles into dynamic topic categories</small>
        </div>
        <a href="{{ route('admin.blog.categories.create') }}" class="btn-brand">
            <i class="fas fa-plus-circle"></i> New Category
        </a>
    </div>

    <!-- Search & Status Filter -->
    <div class="p-3 border-bottom bg-light bg-opacity-50">
        <form method="GET" action="{{ route('admin.blog.categories.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search categories by name or slug...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-undo"></i></a>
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
                    <th>Description</th>
                    <th>Posts</th>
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
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded-2 border object-fit-cover" style="width: 44px; height: 44px;">
                                @else
                                    <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: var(--primary-subtle); color: var(--primary);">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold text-dark">{{ $category->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <code>/blog/category/{{ $category->slug }}</code>
                        </td>
                        <td class="fs-7 text-muted">
                            {{ $category->description ? Str::limit($category->description, 60) : '—' }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border fw-semibold">
                                {{ $category->posts_count }} total ({{ $category->published_posts_count }} live)
                            </span>
                        </td>
                        <td>
                            <span class="status-badge {{ $category->isActive() ? 'status-active' : 'status-inactive' }}">
                                <i class="fas fa-circle" style="font-size: 0.45rem;"></i> {{ ucfirst($category->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex align-items-center gap-1">
                                @if($category->isActive())
                                    <a href="{{ route('blog.category', $category->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Public Category Archive">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.blog.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Edit Category">
                                    <i class="fas fa-pencil"></i>
                                </a>

                                @if($category->posts_count > 0)
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteCatModal_{{ $category->id }}"
                                            title="Reassign Posts & Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('admin.blog.categories.destroy', $category) }}" class="d-inline"
                                          onsubmit="return confirm('Delete category \'{{ addslashes($category->name) }}\'?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Category">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if($category->posts_count > 0)
                                <!-- Safe Reassignment Modal -->
                                <div class="modal fade text-start" id="deleteCatModal_{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="{{ route('admin.blog.categories.destroy', $category) }}">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Delete '{{ $category->name }}'</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="alert alert-warning fs-7">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        This category currently contains <strong>{{ $category->posts_count }}</strong> post(s). To prevent orphaned articles, please select another category to reassign them to before deletion.
                                                    </div>
                                                    <label class="form-label fw-semibold fs-7">Reassign posts to:</label>
                                                    <select name="reassign_category_id" class="form-select" required>
                                                        <option value="">Choose target category...</option>
                                                        @foreach($allCategories as $target)
                                                            @if($target->id !== $category->id)
                                                                <option value="{{ $target->id }}">{{ $target->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger btn-sm">Reassign & Delete Category</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="p-3 border-top">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
