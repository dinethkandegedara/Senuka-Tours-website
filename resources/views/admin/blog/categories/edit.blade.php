@extends('admin.layouts.app', ['pageTitle' => 'Edit Blog Category', 'title' => 'Edit Category'])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Edit Category: {{ $category->name }}</h5>
                    <small class="text-muted">{{ $category->posts_count }} article(s) currently assigned</small>
                </div>
                <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-outline-secondary btn-sm">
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

                <form method="POST" action="{{ route('admin.blog.categories.update', $category) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold fs-7">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="120"
                               class="form-control @error('name') is-invalid @enderror">
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold fs-7">URL Slug <span class="text-danger">*</span></label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="140"
                               class="form-control @error('slug') is-invalid @enderror">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold fs-7">Description <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea id="description" name="description" rows="3" maxlength="1000"
                                  class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-semibold fs-7">Category Image</label>
                            @if($category->image_url)
                                <div class="mb-2 d-flex align-items-center gap-3">
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded-2 border object-fit-cover" style="width: 64px; height: 48px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                        <label class="form-check-label fs-8 text-danger" for="remove_image">Remove image</label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold fs-7">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select">
                                <option value="active" {{ old('status', $category->status) === 'active' ? 'selected' : '' }}>Active (Visible on site)</option>
                                <option value="inactive" {{ old('status', $category->status) === 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
