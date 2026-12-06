@extends('admin.layouts.app', ['pageTitle' => 'Create Blog Category', 'title' => 'Create Category'])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Add Blog Category</h5>
                    <small class="text-muted">Create a new travel topic category for the blog archive</small>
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

                <form method="POST" action="{{ route('admin.blog.categories.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold fs-7">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="120"
                               class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Wildlife Safaris">
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label fw-semibold fs-7">URL Slug <span class="text-muted fw-normal">(auto-generated if left blank)</span></label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" maxlength="140"
                               class="form-control @error('slug') is-invalid @enderror" placeholder="e.g. wildlife-safaris">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold fs-7">Description <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea id="description" name="description" rows="3" maxlength="1000"
                                  class="form-control" placeholder="Short summary shown on the category archive header...">{{ old('description') }}</textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="image" class="form-label fw-semibold fs-7">Category Image <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                            <small class="text-muted fs-8">JPG, PNG, WebP (Max 4 MB)</small>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold fs-7">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Visible on site)</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Create Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const catName = document.getElementById('name');
    const catSlug = document.getElementById('slug');
    let manualCatSlug = false;

    catSlug?.addEventListener('input', () => { manualCatSlug = catSlug.value.trim() !== ''; });
    catName?.addEventListener('input', () => {
        if (!manualCatSlug) {
            catSlug.value = catName.value.toLowerCase()
                .replace(/&/g, 'and')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });
</script>
@endpush
