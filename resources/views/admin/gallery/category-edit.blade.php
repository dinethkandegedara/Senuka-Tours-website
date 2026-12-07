@extends('admin.layouts.app', ['pageTitle' => 'Edit Gallery Category', 'title' => 'Edit Gallery Category'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.gallery.categories.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Categories
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0">Edit Category: {{ $category->name }}</h5>
            </div>
            <div class="card-body-box">
                <form method="POST" action="{{ route('admin.gallery.categories.update', $category) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="120" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold small">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="140" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold small">Description</label>
                        <textarea id="description" name="description" rows="3" maxlength="500" class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="display_order" class="form-label fw-semibold small">Display Order</label>
                        <input type="number" id="display_order" name="display_order" min="0" value="{{ old('display_order', $category->display_order) }}" class="form-control">
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="is_active">Active on public gallery</label>
                    </div>

                    <button type="submit" class="btn-brand">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-box border-danger">
            <div class="card-header-box">
                <h5 class="mb-0 text-danger"><i class="fas fa-trash-alt me-2"></i>Safe Category Deletion</h5>
            </div>
            <div class="card-body-box">
                <p class="small text-muted mb-3">
                    Deleting this category will <strong>never delete any photos</strong>. Choose whether to reassign its photos to another category or leave them uncategorized.
                </p>
                <form method="POST" action="{{ route('admin.gallery.categories.destroy', $category) }}" onsubmit="return confirm('Delete category {{ $category->name }}? Photos will be preserved.');">
                    @csrf
                    @method('DELETE')
                    <div class="mb-3">
                        <label for="reassign_category_id" class="form-label fw-semibold small">Reassign Photos To</label>
                        <select id="reassign_category_id" name="reassign_category_id" class="form-select form-select-sm">
                            <option value="">Leave Uncategorized</option>
                            @foreach($otherCategories as $other)
                                <option value="{{ $other->id }}">{{ $other->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="fas fa-trash me-1"></i> Delete Category Safely
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
