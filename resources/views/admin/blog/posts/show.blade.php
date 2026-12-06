@extends('admin.layouts.app', ['pageTitle' => 'View Blog Post', 'title' => 'View Blog Post'])

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.blog.index') }}" class="text-decoration-none text-muted fs-7">
        <i class="fas fa-arrow-left me-1"></i> Back to All Posts
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.blog.preview', $post) }}" target="_blank" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-eye me-1"></i> Preview on Public Layout
        </a>
        @if($post->isPubliclyVisible())
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-outline-success btn-sm">
                <i class="fas fa-globe me-1"></i> View Public URL
            </a>
        @endif
        <a href="{{ route('admin.blog.edit', $post) }}" class="btn-brand btn-sm">
            <i class="fas fa-pencil"></i> Edit Post
        </a>
        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="d-inline"
              onsubmit="return confirm('Delete blog post \'{{ addslashes($post->title) }}\'?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-body-box">
                <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
                    <span class="perm-pill fw-semibold">{{ $post->category?->name }}</span>
                    <span class="status-badge {{ $post->display_status === 'published' ? 'status-active' : 'status-inactive' }}">
                        {{ ucfirst($post->display_status) }}
                    </span>
                    @if($post->is_featured)
                        <span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i> Featured</span>
                    @endif
                </div>

                <h2 class="fw-bold mb-3">{{ $post->title }}</h2>

                @if($post->featured_image)
                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-100 rounded-3 mb-4" style="max-height: 400px; object-fit: cover;">
                @endif

                <div class="p-3 bg-light rounded-3 mb-4 border-start border-4" style="border-color: var(--primary) !important;">
                    <div class="text-uppercase fs-8 fw-bold text-muted mb-1">Excerpt</div>
                    <p class="mb-0 text-dark">{{ $post->excerpt }}</p>
                </div>

                <div class="article-body lh-lg">
                    {!! $post->content !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0">Publication Metadata</h5>
            </div>
            <div class="card-body-box fs-7">
                <div class="mb-2"><strong>Slug:</strong> <code>/blog/{{ $post->slug }}</code></div>
                <div class="mb-2"><strong>Tags:</strong>
                    @forelse($post->tags as $t)
                        <span class="perm-pill">#{{ $t->name }}</span>
                    @empty
                        <span class="text-muted">None</span>
                    @endforelse
                </div>
                <div class="mb-2"><strong>Author:</strong> {{ $post->author?->name ?? 'Unknown' }}</div>
                <div class="mb-2"><strong>Reading Time:</strong> {{ $post->reading_time }}</div>
                <div class="mb-2"><strong>Published At:</strong> {{ $post->published_at ? $post->published_at->format('M d, Y H:i') : 'Not published' }}</div>
                <div class="mb-2"><strong>Created At:</strong> {{ $post->created_at->format('M d, Y H:i') }}</div>
                <div class="mb-0"><strong>Last Updated:</strong> {{ $post->updated_at->format('M d, Y H:i') }}</div>
            </div>
        </div>

        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0">SEO Metadata</h5>
            </div>
            <div class="card-body-box fs-7">
                <div class="mb-2"><strong>SEO Title:</strong><br>{{ $post->effective_seo_title }}</div>
                <div class="mb-2"><strong>Meta Description:</strong><br>{{ $post->effective_meta_description }}</div>
                <div class="mb-2"><strong>Keywords:</strong><br>{{ $post->meta_keywords ?: '—' }}</div>
                <div class="mb-0"><strong>Canonical URL:</strong><br><span class="text-break">{{ $post->effective_canonical_url }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
