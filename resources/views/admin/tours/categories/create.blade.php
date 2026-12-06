@extends('admin.layouts.app', ['pageTitle' => 'Create Tour Category', 'title' => 'Create Tour Category'])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0">Add Tour Category</h5>
                <a href="{{ route('admin.tour-categories.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
            </div>
            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3"><ul class="mb-0 ps-3 fs-7">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form method="POST" action="{{ route('admin.tour-categories.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="e.g. Cultural Tours">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">URL Slug <span class="text-muted fw-normal">(auto-generated if blank)</span></label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="form-control" placeholder="e.g. cultural-tours">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">Category Image</label>
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tour-categories.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Create Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
