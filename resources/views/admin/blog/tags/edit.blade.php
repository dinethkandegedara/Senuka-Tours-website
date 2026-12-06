@extends('admin.layouts.app', ['pageTitle' => 'Edit Blog Tag', 'title' => 'Edit Tag'])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Edit Tag: #{{ $tag->name }}</h5>
                    <small class="text-muted">Assigned to {{ $tag->posts_count }} article(s)</small>
                </div>
                <a href="{{ route('admin.blog.tags.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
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

                <form method="POST" action="{{ route('admin.blog.tags.update', $tag) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold fs-7">Tag Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $tag->name) }}" required maxlength="80" class="form-control @error('name') is-invalid @enderror">
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold fs-7">URL Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $tag->slug) }}" maxlength="100" class="form-control @error('slug') is-invalid @enderror">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold fs-7">Description <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea id="description" name="description" rows="3" maxlength="500" class="form-control">{{ old('description', $tag->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold fs-7">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="active" {{ old('status', $tag->status) === 'active' ? 'selected' : '' }}>Active (Visible on site)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.blog.tags.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Update Tag</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
