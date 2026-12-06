@extends('admin.layouts.app', ['pageTitle' => 'Write New Blog Post', 'title' => 'Create Blog Post'])

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <a href="{{ route('admin.blog.index') }}" class="text-decoration-none text-muted fs-7">
            <i class="fas fa-arrow-left me-1"></i> Back to Blog Posts
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data" id="blogPostForm">
    @csrf
    @include('admin.blog.posts._form')
</form>
@endsection
