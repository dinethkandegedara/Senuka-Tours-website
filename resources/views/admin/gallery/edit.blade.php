@extends('admin.layouts.app', ['pageTitle' => 'Edit Gallery Photo', 'title' => 'Edit Gallery Photo'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Gallery
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-eye text-success me-2"></i>Photo Preview</h5>
                @if($image->width && $image->height)
                    <span class="small text-muted">{{ $image->width }}×{{ $image->height }}px</span>
                @endif
            </div>
            <div class="card-body-box">
                <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" class="w-100 rounded-3 border" style="max-height: 420px; object-fit: cover;">
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-edit text-success me-2"></i>Photo Details</h5>
            </div>
            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.gallery.update', $image) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-semibold small">Image Title</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $image->title) }}" maxlength="160" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="gallery_category_id" class="form-label fw-semibold small">Category</label>
                            <select id="gallery_category_id" name="gallery_category_id" class="form-select">
                                <option value="">Uncategorized</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string) old('gallery_category_id', $image->gallery_category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="alt_text" class="form-label fw-semibold small">Alt Text (SEO &amp; Accessibility) <span class="text-danger">*</span></label>
                            <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text', $image->alt_text) }}" maxlength="255" required class="form-control">
                        </div>
                        <div class="col-12">
                            <label for="caption" class="form-label fw-semibold small">Caption (shown on hover &amp; lightbox)</label>
                            <textarea id="caption" name="caption" rows="3" maxlength="500" class="form-control">{{ old('caption', $image->caption) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold small">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="published" {{ old('status', $image->status) === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ old('status', $image->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="display_order" class="form-label fw-semibold small">Display Order</label>
                            <input type="number" id="display_order" name="display_order" min="0" value="{{ old('display_order', $image->display_order) }}" class="form-control">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $image->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold small" for="is_featured">Featured Photo</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="replacement_image" class="form-label fw-semibold small">Replace Image File (optional)</label>
                            <input type="file" id="replacement_image" name="replacement_image" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                            <div class="form-text small">Uploading a new file replaces the current photo and automatically cleans up the old file.</div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn-brand">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
