@extends('admin.layouts.app', ['pageTitle' => 'Edit Blog Post', 'title' => 'Edit Blog Post'])

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.blog.index') }}" class="text-decoration-none text-muted fs-7">
            <i class="fas fa-arrow-left me-1"></i> Back to Blog Posts
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.blog.show', $post) }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-circle-info me-1"></i> Post Overview
        </a>
        <a href="{{ route('admin.blog.preview', $post) }}" target="_blank" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-external-link-alt me-1"></i> Preview Saved Post
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.blog.update', $post) }}" enctype="multipart/form-data" id="blogPostForm">
    @csrf
    @method('PUT')
    @include('admin.blog.posts._form', ['post' => $post])
</form>
@endsection
