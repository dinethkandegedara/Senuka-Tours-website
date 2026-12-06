@extends('admin.layouts.app', ['pageTitle' => 'Blog Tags', 'title' => 'Blog Tags'])

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.blog.index') }}" class="text-decoration-none text-muted fs-7">
        <i class="fas fa-arrow-left me-1"></i> Back to Blog Posts
    </a>
</div>

<div class="row g-4">
    <!-- WordPress-Style Quick Add Tag Column -->
    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-tag text-success me-1"></i> Add New Tag</h5>
            </div>
            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3">
                        <ul class="mb-0 ps-3 fs-7">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.blog.tags.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold fs-7">Tag Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="80"
                               class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Hill Country">
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold fs-7">URL Slug <span class="text-muted fw-normal">(auto-generated)</span></label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" maxlength="100"
                               class="form-control @error('slug') is-invalid @enderror" placeholder="e.g. hill-country">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold fs-7">Description <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea id="description" name="description" rows="2" maxlength="500"
                                  class="form-control" placeholder="Short description for the tag archive...">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold fs-7">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Public)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-brand w-100 justify-content-center">
                        <i class="fas fa-plus-circle"></i> Add Tag
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tag Listing Column -->
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">All Blog Tags</h5>
                    <small class="text-muted">Manage topic tags assigned across travel articles</small>
                </div>
                <a href="{{ route('admin.blog.tags.create') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-plus me-1"></i> Full Create Page
                </a>
            </div>

            <!-- Search & Status Filter -->
            <div class="p-3 border-bottom bg-light bg-opacity-50">
                <form method="GET" action="{{ route('admin.blog.tags.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search tags by name or slug...">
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
                            <a href="{{ route('admin.blog.tags.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-undo"></i></a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light fs-8 text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Tag</th>
                            <th>Slug</th>
                            <th>Posts</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tags as $tag)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">#{{ $tag->name }}</div>
                                    @if($tag->description)
                                        <small class="text-muted fs-8">{{ Str::limit($tag->description, 55) }}</small>
                                    @endif
                                </td>
                                <td><code>/blog/tag/{{ $tag->slug }}</code></td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        {{ $tag->posts_count }} total ({{ $tag->published_posts_count }} live)
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $tag->isActive() ? 'status-active' : 'status-inactive' }}">
                                        <i class="fas fa-circle" style="font-size: 0.45rem;"></i> {{ ucfirst($tag->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        @if($tag->isActive())
                                            <a href="{{ route('blog.tag', $tag->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Public Tag Archive">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.blog.tags.edit', $tag) }}" class="btn btn-sm btn-outline-primary" title="Edit Tag">
                                            <i class="fas fa-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.blog.tags.destroy', $tag) }}" class="d-inline"
                                              onsubmit="return confirm('Delete tag \'#{{ addslashes($tag->name) }}\'? Posts will remain intact with this tag detached.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Tag">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No tags found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tags->hasPages())
                <div class="p-3 border-top">
                    {{ $tags->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const tagName = document.getElementById('name');
    const tagSlug = document.getElementById('slug');
    let manualTagSlug = false;
    tagSlug?.addEventListener('input', () => { manualTagSlug = tagSlug.value.trim() !== ''; });
    tagName?.addEventListener('input', () => {
        if (!manualTagSlug) {
            tagSlug.value = tagName.value.toLowerCase()
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });
</script>
@endpush
