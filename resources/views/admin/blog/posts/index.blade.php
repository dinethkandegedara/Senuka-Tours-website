@extends('admin.layouts.app', ['pageTitle' => 'Blog Management', 'title' => 'Blog Management'])

@section('content')
<!-- Real-Time Blog Statistics -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 mb-0 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="background-color: var(--primary); width: 50px; height: 50px;">
                <i class="fas fa-newspaper fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-8 fw-bold text-uppercase">Total Posts</div>
                <div class="fs-3 fw-bold text-dark lh-1 mt-1">{{ $stats['total_posts'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 mb-0 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-success" style="width: 50px; height: 50px;">
                <i class="fas fa-globe fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-8 fw-bold text-uppercase">Published Posts</div>
                <div class="fs-3 fw-bold text-dark lh-1 mt-1">{{ $stats['published_posts'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 mb-0 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="background-color: var(--accent-terra); width: 50px; height: 50px;">
                <i class="fas fa-file-pen fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-8 fw-bold text-uppercase">Draft Posts</div>
                <div class="fs-3 fw-bold text-dark lh-1 mt-1">{{ $stats['draft_posts'] }}</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 mb-0 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="background-color: var(--accent-gold); width: 50px; height: 50px;">
                <i class="fas fa-folder-open fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-8 fw-bold text-uppercase">Total Categories</div>
                <div class="fs-3 fw-bold text-dark lh-1 mt-1">{{ $stats['total_categories'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Post Listing Card -->
<div class="card-box">
    <div class="card-header-box flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Blog Articles</h5>
            <small class="text-muted">Create, manage, preview, and publish travel stories</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                <i class="fas fa-folder-tree"></i> Categories
            </a>
            <a href="{{ route('admin.blog.tags.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                <i class="fas fa-tags"></i> Tags
            </a>
            <a href="{{ route('blog.index') }}" target="_blank" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                <i class="fas fa-external-link"></i> Public Blog
            </a>
            <a href="{{ route('admin.blog.create') }}" class="btn-brand">
                <i class="fas fa-plus-circle"></i> Add New Post
            </a>
        </div>
    </div>

    <!-- Search, Filter & Sort Controls -->
    <div class="p-3 border-bottom bg-light bg-opacity-50">
        <form method="GET" action="{{ route('admin.blog.index') }}" class="row g-2 align-items-center">
            <div class="col-lg-3 col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search by post title...">
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <select name="author" class="form-select form-select-sm">
                    <option value="">All Authors</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ (string) request('author') === (string) $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-1 col-md-4">
                <select name="sort" class="form-select form-select-sm">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                </select>
            </div>

            <div class="col-lg-2 col-md-12 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm w-100">
                    <i class="fas fa-filter me-1"></i> Apply
                </button>
                @if(request()->hasAny(['search', 'category', 'status', 'author', 'sort']))
                    <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filters">
                        <i class="fas fa-undo"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Posts Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light fs-8 text-uppercase text-muted">
                <tr>
                    <th class="ps-4" style="width: 80px;">Image</th>
                    <th>Post Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Published Date</th>
                    <th>Created Date</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    @php
                        $displayStatus = $post->display_status;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                                 class="rounded-2 border object-fit-cover" style="width: 60px; height: 42px;">
                        </td>
                        <td>
                            <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                <a href="{{ route('admin.blog.edit', $post) }}" class="text-decoration-none text-dark">
                                    {{ Str::limit($post->title, 55) }}
                                </a>
                                @if($post->is_featured)
                                    <span class="badge bg-warning text-dark" title="Featured Article"><i class="fas fa-star"></i></span>
                                @endif
                            </div>
                            <small class="text-muted fs-8">/blog/{{ $post->slug }}</small>
                            @if($post->tags->isNotEmpty())
                                <div class="mt-1">
                                    @foreach($post->tags->take(3) as $t)
                                        <span class="badge bg-light text-muted border fw-normal" style="font-size: 0.68rem;">#{{ $t->name }}</span>
                                    @endforeach
                                    @if($post->tags->count() > 3)
                                        <span class="text-muted" style="font-size: 0.68rem;">+{{ $post->tags->count() - 3 }}</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="perm-pill fw-semibold">{{ $post->category?->name ?? 'Uncategorized' }}</span>
                        </td>
                        <td class="fs-7 text-muted">
                            {{ $post->author?->name ?? 'Unknown' }}
                        </td>
                        <td>
                            @if($displayStatus === 'published')
                                <span class="status-badge status-active">
                                    <i class="fas fa-circle" style="font-size: 0.45rem;"></i> Published
                                </span>
                            @elseif($displayStatus === 'scheduled')
                                <span class="status-badge" style="background-color: #eff6ff; color: #1d4ed8;">
                                    <i class="fas fa-clock" style="font-size: 0.65rem;"></i> Scheduled
                                </span>
                            @else
                                <span class="status-badge" style="background-color: #f3f4f6; color: #4b5563;">
                                    <i class="fas fa-pen" style="font-size: 0.6rem;"></i> Draft
                                </span>
                            @endif
                        </td>
                        <td class="fs-7 text-muted">
                            {{ $post->published_at ? $post->published_at->format('M d, Y H:i') : '—' }}
                        </td>
                        <td class="fs-7 text-muted">
                            {{ $post->created_at->format('M d, Y') }}
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.blog.show', $post) }}" class="btn btn-sm btn-outline-secondary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-sm btn-outline-primary" title="Edit Post">
                                    <i class="fas fa-pencil"></i>
                                </a>
                                <a href="{{ route('admin.blog.preview', $post) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Preview on Site Layout">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="d-inline"
                                      onsubmit="return confirm('Delete blog post \'{{ addslashes($post->title) }}\'? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Post">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-newspaper fs-2 d-block mb-2 opacity-50"></i>
                            <div class="fw-semibold">No blog posts found</div>
                            <small>Try adjusting your search filters or create a new travel article.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($posts->hasPages())
        <div class="p-3 border-top">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
