@php
    $isEdit = isset($testimonial) && $testimonial->exists;
@endphp

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <div class="fw-bold mb-1">Please fix the following issues:</div>
        <ul class="mb-0 ps-3 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-quote-left text-success me-2"></i>Testimonial Details</h5>
            </div>
            <div class="card-body-box">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Traveler Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', $isEdit ? $testimonial->customer_name : '') }}" required maxlength="120" class="form-control" placeholder="e.g. Sarah & Oliver Mitchell">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Location / Role</label>
                        <input type="text" name="customer_location" value="{{ old('customer_location', $isEdit ? $testimonial->customer_location : '') }}" maxlength="140" class="form-control" placeholder="e.g. London, United Kingdom">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Review Quote <span class="text-danger">*</span></label>
                    <textarea name="review" rows="5" required maxlength="2000" class="form-control" placeholder="Write the verified customer testimonial...">{{ old('review', $isEdit ? $testimonial->review : '') }}</textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tour Package (Optional)</label>
                        @php $selTour = old('tour_id', $isEdit ? $testimonial->tour_id : ''); @endphp
                        <select name="tour_id" class="form-select">
                            <option value="">General / Not specific to one tour</option>
                            @foreach($tours as $t)
                                <option value="{{ $t->id }}" {{ (string) $selTour === (string) $t->id ? 'selected' : '' }}>{{ $t->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Review Source</label>
                        @php $selSource = old('source', $isEdit ? $testimonial->source : 'Google Reviews'); @endphp
                        <select name="source" class="form-select">
                            @foreach(\App\Models\Testimonial::SOURCES as $k => $label)
                                <option value="{{ $k }}" {{ $selSource === $k ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-sliders text-success me-2"></i>Display Settings</h5>
            </div>
            <div class="card-body-box">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Star Rating <span class="text-danger">*</span></label>
                    @php $selRating = (int) old('rating', $isEdit ? $testimonial->rating : 5); @endphp
                    <select name="rating" class="form-select">
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ $selRating === $r ? 'selected' : '' }}>{{ $r }} {{ Str::plural('Star', $r) }}</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Status</label>
                    @php $selStatus = old('status', $isEdit ? $testimonial->status : 'published'); @endphp
                    <select name="status" class="form-select">
                        <option value="published" {{ $selStatus === 'published' ? 'selected' : '' }}>Published (Visible on Site)</option>
                        <option value="draft" {{ $selStatus === 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $isEdit ? $testimonial->sort_order : 0) }}" class="form-control">
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_featured" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1"
                           {{ old('is_featured', $isEdit ? $testimonial->is_featured : false) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="is_featured">Featured Testimonial</label>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Traveler Photo (Optional)</label>
                    @if($isEdit && $testimonial->avatar_url)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="{{ $testimonial->avatar_url }}" alt="Avatar" class="rounded-circle border object-fit-cover" style="width: 48px; height: 48px;">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="rm_avatar">
                                <label class="form-check-label small text-danger" for="rm_avatar">Remove photo</label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                    <div class="form-text small">Leave empty to show stylish initials avatar.</div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn-brand justify-content-center">
                        <i class="fas fa-save"></i> {{ $isEdit ? 'Update Testimonial' : 'Save Testimonial' }}
                    </button>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
