@extends('admin.layouts.app', ['pageTitle' => 'Edit Activity', 'title' => 'Edit Activity'])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0">Edit Activity: {{ $activity->name }}</h5>
                <a href="{{ route('admin.tour-activities.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back</a>
            </div>
            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3"><ul class="mb-0 ps-3 fs-7">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                <form method="POST" action="{{ route('admin.tour-activities.update', $activity) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Activity Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $activity->name) }}" required class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">URL Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $activity->slug) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold fs-7">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $activity->description) }}</textarea>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">Cover Image</label>
                            @if($activity->image_url)
                                <div class="mb-2 d-flex align-items-center gap-2">
                                    <img src="{{ $activity->image_url }}" class="rounded border object-fit-cover" style="width: 64px; height: 46px;">
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_image" value="1" id="rm_aimg"><label class="form-check-label fs-8 text-danger" for="rm_aimg">Remove</label></div>
                                </div>
                            @endif
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold fs-7">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $activity->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $activity->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tour-activities.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn-brand"><i class="fas fa-save"></i> Update Activity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
