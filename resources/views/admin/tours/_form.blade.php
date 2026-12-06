@php
    $isEdit = isset($tour) && $tour->exists;
    $itineraryRows = old('itinerary', $isEdit ? $tour->itinerary->map(fn($d) => [
        'day_number' => $d->day_number,
        'title' => $d->title,
        'description' => $d->description,
        'existing_image' => $d->image,
        'existing_image_url' => $d->image_url,
    ])->all() : [['day_number' => 1, 'title' => '', 'description' => '', 'existing_image' => null, 'existing_image_url' => null]]);

    $inclusionRows = old('inclusions', $isEdit ? $tour->inclusions->pluck('title')->all() : ['']);
    $exclusionRows = old('exclusions', $isEdit ? $tour->exclusions->pluck('title')->all() : ['']);
    $highlightRows = old('highlights', $isEdit ? $tour->highlights->pluck('title')->all() : ['']);
    $faqRows = old('faqs', $isEdit ? $tour->faqs->map(fn($f) => ['question' => $f->question, 'answer' => $f->answer])->all() : []);

    $curStatus = old('status', $isEdit ? $tour->status : 'draft');
    $selCat = old('category_id', $isEdit ? $tour->category_id : '');
    $selDest = old('destination_id', $isEdit ? $tour->destination_id : '');
    $selDestIds = collect(old('destination_ids', $isEdit
        ? ($tour->destinations->isNotEmpty() ? $tour->destinations->pluck('id')->all() : ($tour->destination_id ? [$tour->destination_id] : []))
        : []
    ))->map(fn ($id) => (int) $id)->all();
    $selActIds = collect(old('activity_ids', $isEdit ? $tour->activities->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $curCurr = old('currency', $isEdit ? $tour->currency : 'LKR');
    $curPL = old('price_label', $isEdit ? $tour->price_label : 'per_person');
    $selDiff = old('difficulty', $isEdit ? $tour->difficulty : '');
    $selAuthor = old('author_id', $isEdit ? $tour->author_id : Auth::id());
@endphp

@push('styles')
<style>
    /* Sticky Workspace Header */
    .tour-editor-topbar {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px 22px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        position: sticky;
        top: 12px;
        z-index: 40;
    }

    /* Step / Tab Navigation Bar */
    .tour-tabs-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 10px;
        margin-bottom: 20px;
    }
    .tour-tab-btn {
        flex: 1 1 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid transparent;
        background: transparent;
        color: var(--text-muted);
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        white-space: nowrap;
    }
    .tour-tab-btn:hover {
        background: #f8fafc;
        color: var(--text-main);
    }
    .tour-tab-btn.active {
        background: var(--primary);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(20, 66, 48, 0.22);
    }
    .tour-tab-btn .tab-step {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        background: #eef2f6;
        color: var(--text-main);
    }
    .tour-tab-btn.active .tab-step {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .tour-tab-btn .tab-count {
        font-size: 0.72rem;
        padding: 2px 7px;
        border-radius: 20px;
        background: #f1f5f9;
        color: var(--text-muted);
    }
    .tour-tab-btn.active .tab-count {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }
    .tour-tab-btn .tab-err-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        position: absolute;
        top: 6px;
        right: 6px;
        display: none;
    }
    .tour-tab-btn.has-error .tab-err-dot { display: block; }

    /* Tab Panes */
    .tour-tab-pane { display: none; animation: fadeInPane 0.18s ease; }
    .tour-tab-pane.active { display: block; }
    @keyframes fadeInPane { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

    /* Section Card Styling */
    .builder-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
    }
    .builder-card-head {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #fcfdfd;
    }
    .builder-card-head h5 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: var(--text-main);
    }
    .builder-card-head p {
        margin: 2px 0 0;
        font-size: 0.82rem;
        color: var(--text-muted);
    }
    .builder-card-body { padding: 24px; }
    .builder-card-footer {
        padding: 16px 24px;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Clean Inputs */
    .field-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .field-hint {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 5px;
    }
    .tour-title-input {
        font-size: 1.2rem;
        font-weight: 700;
        padding: 12px 16px;
        border-radius: 10px;
    }
    .slug-preview-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 0.84rem;
    }
    .slug-preview-bar input {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.84rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        max-width: 280px;
        background: #ffffff;
    }

    /* Price Preview Box */
    .price-preview-card {
        background: linear-gradient(135deg, #0f3626 0%, #144230 100%);
        color: #ffffff;
        border-radius: 14px;
        padding: 20px 22px;
    }
    .price-preview-card .old-price {
        text-decoration: line-through;
        opacity: 0.65;
        font-size: 0.95rem;
    }
    .price-preview-card .main-price {
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .price-save-pill {
        background: var(--accent-gold);
        color: #ffffff;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
    }

    /* Timeline Itinerary Cards */
    .itinerary-card {
        position: relative;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-left: 4px solid var(--primary);
        border-radius: 12px;
        padding: 18px 20px;
        margin-bottom: 16px;
        transition: box-shadow 0.2s ease;
    }
    .itinerary-card:hover { box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05); }
    .day-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--primary-subtle);
        color: var(--primary);
        font-weight: 700;
        font-size: 0.82rem;
        padding: 4px 12px;
        border-radius: 20px;
    }

    /* List Cards (Highlights, Inclusions, Exclusions) */
    .list-section-box {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px;
        background: #fcfdfd;
        height: 100%;
    }
    .list-section-box.box-highlights { border-top: 3px solid var(--accent-gold); }
    .list-section-box.box-inclusions { border-top: 3px solid #16a34a; }
    .list-section-box.box-exclusions { border-top: 3px solid #dc2626; }

    /* Dropzone Upload */
    .upload-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 14px;
        padding: 24px 18px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }
    .upload-dropzone:hover, .upload-dropzone.dragover {
        border-color: var(--primary);
        background: var(--primary-subtle);
    }
    .upload-dropzone img.preview-cover {
        max-height: 220px;
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
    }
    .gallery-item-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        transition: opacity 0.2s ease;
    }
    .gallery-item-card.marked-remove { opacity: 0.45; border-color: #ef4444; }
    .gallery-item-card img { width: 100%; height: 130px; object-fit: cover; }

    /* SEO Google Snippet Preview */
    .google-preview-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px 18px;
        font-family: Arial, sans-serif;
    }
    .google-preview-url { font-size: 0.8rem; color: #202124; margin-bottom: 3px; }
    .google-preview-title { font-size: 1.12rem; color: #1a0dab; font-weight: 500; margin-bottom: 4px; line-height: 1.3; }
    .google-preview-desc { font-size: 0.85rem; color: #4d5156; line-height: 1.45; }

    /* Right Sticky Sidebar */
    .sidebar-sticky-wrap { position: sticky; top: 96px; }
    .live-tour-card {
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }
    .live-tour-card-img {
        height: 155px;
        background: #e9eef2;
        position: relative;
        overflow: hidden;
    }
    .live-tour-card-img img { width: 100%; height: 100%; object-fit: cover; }
    .live-tour-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(20, 66, 48, 0.92);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
    }
    .checklist-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.84rem;
        padding: 6px 0;
        color: var(--text-muted);
    }
    .checklist-item.done { color: var(--text-main); font-weight: 500; }
    .checklist-item i.fa-check-circle { color: #16a34a; }
    .checklist-item i.fa-circle { color: #cbd5e1; }
    .tox-tinymce { border-radius: 10px !important; border-color: #d1d5db !important; }
</style>
@endpush

{{-- Sticky Top Workspace Header --}}
<div class="tour-editor-topbar d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.tours.index') }}" class="btn btn-sm btn-light border rounded-pill px-3" title="Back to Tours">
            <i class="fas fa-arrow-left me-1"></i> Tours
        </a>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0 fw-bold" id="topbarTitle">
                    {{ $isEdit ? $tour->title : 'Create New Tour Package' }}
                </h5>
                @php
                    $statusColors = [
                        'published' => 'bg-success-subtle text-success border-success-subtle',
                        'scheduled' => 'bg-info-subtle text-info border-info-subtle',
                        'draft'     => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                    ];
                    $badgeClass = $statusColors[$curStatus] ?? $statusColors['draft'];
                @endphp
                <span class="badge border rounded-pill px-2 py-1 {{ $badgeClass }}" id="topbarStatusBadge">
                    {{ ucfirst($isEdit ? $tour->display_status : $curStatus) }}
                </span>
            </div>
            <small class="text-muted">Complete the sections below — required fields are marked with <span class="text-danger fw-bold">*</span></small>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        @if($isEdit)
            <a href="{{ route('admin.tours.preview', $tour) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                <i class="fas fa-eye me-1"></i> Preview
            </a>
        @endif
        <button type="submit" name="submit_action" value="draft" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-save me-1"></i> Save Draft
        </button>
        <button type="submit" name="submit_action" value="publish" class="btn-brand btn-sm rounded-pill px-4 py-2">
            <i class="fas fa-check-circle me-1"></i> {{ $isEdit ? 'Update & Publish' : 'Publish Tour' }}
        </button>
    </div>
</div>

{{-- Validation Summary Banner --}}
@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-start gap-3">
        <i class="fas fa-exclamation-triangle fs-5 mt-1"></i>
        <div>
            <div class="fw-bold mb-1">Please fix {{ $errors->count() }} {{ Str::plural('issue', $errors->count()) }} before saving:</div>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- Client-side validation notice --}}
<div id="clientValidationAlert" class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 d-none align-items-center gap-2">
    <i class="fas fa-circle-info"></i>
    <span id="clientValidationMsg"></span>
</div>

{{-- Step / Tab Navigation --}}
<div class="tour-tabs-nav" role="tablist">
    <button type="button" class="tour-tab-btn active" data-tab="basics">
        <span class="tab-step">1</span>
        <span>Basics &amp; Story</span>
        <span class="tab-err-dot"></span>
    </button>
    <button type="button" class="tour-tab-btn" data-tab="pricing">
        <span class="tab-step">2</span>
        <span>Pricing &amp; Duration</span>
        <span class="tab-err-dot"></span>
    </button>
    <button type="button" class="tour-tab-btn" data-tab="itinerary">
        <span class="tab-step">3</span>
        <span>Itinerary</span>
        <span class="tab-count" id="itineraryCountBadge">{{ count($itineraryRows) }}</span>
        <span class="tab-err-dot"></span>
    </button>
    <button type="button" class="tour-tab-btn" data-tab="lists">
        <span class="tab-step">4</span>
        <span>Highlights &amp; Inclusions</span>
        <span class="tab-err-dot"></span>
    </button>
    <button type="button" class="tour-tab-btn" data-tab="media">
        <span class="tab-step">5</span>
        <span>Photos &amp; Gallery</span>
        <span class="tab-count" id="galleryCountBadge">{{ $isEdit ? $tour->images->count() : 0 }}</span>
        <span class="tab-err-dot"></span>
    </button>
    <button type="button" class="tour-tab-btn" data-tab="details">
        <span class="tab-step">6</span>
        <span>Details, FAQs &amp; SEO</span>
        <span class="tab-err-dot"></span>
    </button>
</div>

<div class="row g-4">
    {{-- MAIN LEFT COLUMN --}}
    <div class="col-lg-8">

        {{-- ================= TAB 1: BASICS & STORY ================= --}}
        <div class="tour-tab-pane active" id="pane-basics">
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-compass text-success me-2"></i>Tour Basics &amp; Overview</h5>
                        <p>Start with the title, category, destination, and compelling tour story.</p>
                    </div>
                    <span class="badge bg-danger-subtle text-danger rounded-pill">Required Step</span>
                </div>
                <div class="builder-card-body">
                    {{-- Tour Title --}}
                    <div class="mb-4">
                        <label for="title" class="field-label">
                            <span>Tour Title <span class="text-danger">*</span></span>
                            <span class="text-muted fw-normal small" id="titleCharCount">0 / 255</span>
                        </label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $isEdit ? $tour->title : '') }}"
                               required maxlength="255"
                               class="form-control tour-title-input @error('title') is-invalid @enderror"
                               placeholder="e.g. 5-Day Sri Lanka Cultural Triangle & Kandy Tour">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Permalink / URL Slug --}}
                    <div class="mb-4">
                        <label for="slug" class="field-label">
                            <span>Tour Page URL (Slug)</span>
                            @if($isEdit && $tour->isPubliclyVisible())
                                <a href="{{ route('tours.show', $tour->slug) }}" target="_blank" class="small text-decoration-none">
                                    Open Live Page <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            @endif
                        </label>
                        <div class="slug-preview-bar">
                            <i class="fas fa-link text-muted"></i>
                            <span class="text-muted">{{ url('/tours') }}/</span>
                            <input type="text" id="slug" name="slug"
                                   value="{{ old('slug', $isEdit ? $tour->slug : '') }}"
                                   class="@error('slug') is-invalid @enderror"
                                   placeholder="auto-generated-from-title">
                            <button type="button" id="btnRegenerateSlug" class="btn btn-sm btn-outline-secondary rounded-pill px-3 ms-auto">
                                <i class="fas fa-magic me-1"></i> Auto-Generate
                            </button>
                        </div>
                        @error('slug')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="field-hint">Leave blank to auto-generate from the title. Changing a published tour's slug automatically creates a 301 redirect.</div>
                    </div>

                    {{-- Category & Destination side-by-side --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="category_id" class="field-label">
                                <span>Tour Category <span class="text-danger">*</span></span>
                                <a href="{{ route('admin.tour-categories.create') }}" target="_blank" class="small text-decoration-none">+ New Category</a>
                            </label>
                            <select id="category_id" name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Choose a category...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string) $selCat === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">
                                <span>Tour Destinations (Locations)</span>
                                <a href="{{ route('admin.tour-destinations.index') }}" target="_blank" class="small text-decoration-none">Manage Locations</a>
                            </label>
                            <div class="border rounded-3 p-2 bg-light" style="max-height: 155px; overflow-y: auto;">
                                <div class="d-flex flex-wrap gap-2" id="destinationsCheckboxGroup">
                                    @foreach($destinations as $dest)
                                        @php $checkedDest = in_array((int) $dest->id, $selDestIds, true); @endphp
                                        <label class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border bg-white small" style="cursor: pointer;">
                                            <input type="checkbox" name="destination_ids[]" value="{{ $dest->id }}"
                                                   data-dest-name="{{ $dest->name }}"
                                                   class="form-check-input mt-0 dest-checkbox"
                                                   {{ $checkedDest ? 'checked' : '' }}>
                                            <span>{{ $dest->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="field-hint">Select all Sri Lanka locations visited on this tour.</div>
                        </div>
                    </div>

                    {{-- Tour Activities (Multi-select) --}}
                    @if(isset($activities) && $activities->isNotEmpty())
                    <div class="mb-4">
                        <label class="field-label">
                            <span>Tour Activities &amp; Experiences</span>
                            <a href="{{ route('admin.tour-activities.index') }}" target="_blank" class="small text-decoration-none">Manage Activities</a>
                        </label>
                        <div class="border rounded-3 p-2 bg-light">
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($activities as $act)
                                    @php $checkedAct = in_array((int) $act->id, $selActIds, true); @endphp
                                    <label class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border bg-white small" style="cursor: pointer;">
                                        <input type="checkbox" name="activity_ids[]" value="{{ $act->id }}"
                                               class="form-check-input mt-0"
                                               {{ $checkedAct ? 'checked' : '' }}>
                                        <span>{{ $act->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="field-hint">Select all activities included in this tour (used for Activity page filtering).</div>
                    </div>
                    @endif

                    {{-- Short Excerpt --}}
                    <div class="mb-4">
                        <label for="excerpt" class="field-label">
                            <span>Short Summary (Excerpt) <span class="text-danger">*</span></span>
                            <span class="text-muted fw-normal small" id="excerptCharCount">0 / 1000</span>
                        </label>
                        <textarea id="excerpt" name="excerpt" rows="3" required maxlength="1000"
                                  class="form-control @error('excerpt') is-invalid @enderror"
                                  placeholder="Write 1–2 engaging sentences shown on tour catalogue cards and search results...">{{ old('excerpt', $isEdit ? $tour->excerpt : '') }}</textarea>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Full Rich Description --}}
                    <div>
                        <label for="descriptionEditor" class="field-label">
                            <span>Full Tour Description <span class="text-danger">*</span></span>
                            <span class="text-muted fw-normal small">Supports headings, lists &amp; images</span>
                        </label>
                        <textarea id="descriptionEditor" name="description" rows="13"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $isEdit ? $tour->description : '') }}</textarea>
                        @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="builder-card-footer">
                    <span class="text-muted small">Step 1 of 6</span>
                    <button type="button" class="btn btn-sm btn-brand rounded-pill px-4 btn-next-tab" data-next="pricing">
                        Next: Pricing &amp; Duration <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 2: PRICING & DURATION ================= --}}
        <div class="tour-tab-pane" id="pane-pricing">
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-tags text-success me-2"></i>Pricing &amp; Trip Duration</h5>
                        <p>Set how long the tour lasts and how much travelers pay.</p>
                    </div>
                    <span class="badge bg-danger-subtle text-danger rounded-pill">Required Step</span>
                </div>
                <div class="builder-card-body">
                    {{-- Live Price Preview Banner --}}
                    <div class="price-preview-card mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <div class="small text-uppercase opacity-75 fw-semibold mb-1">Customer Price Preview</div>
                            <div class="d-flex align-items-baseline gap-2 flex-wrap">
                                <span class="main-price" id="previewFinalPrice">LKR 0</span>
                                <span class="old-price d-none" id="previewOldPrice"></span>
                                <span class="price-save-pill d-none" id="previewSaveBadge">SAVE 0%</span>
                            </div>
                            <div class="small opacity-75 mt-1" id="previewPriceLabel">Per Person</div>
                        </div>
                        <div class="text-md-end">
                            <div class="small text-uppercase opacity-75 fw-semibold mb-1">Trip Duration</div>
                            <div class="fs-5 fw-bold" id="previewDurationLabel">1 Day</div>
                        </div>
                    </div>

                    {{-- Duration Section --}}
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-clock text-muted me-2"></i>Duration</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="duration_days" class="field-label">Days <span class="text-danger">*</span></label>
                            <input type="number" id="duration_days" min="1" max="365" name="duration_days"
                                   value="{{ old('duration_days', $isEdit ? $tour->duration_days : 1) }}"
                                   required class="form-control @error('duration_days') is-invalid @enderror">
                            @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label for="duration_nights" class="field-label">Nights</label>
                            <input type="number" id="duration_nights" min="0" max="365" name="duration_nights"
                                   value="{{ old('duration_nights', $isEdit ? $tour->duration_nights : 0) }}"
                                   class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="duration_label" class="field-label">Custom Label <span class="text-muted fw-normal small">Optional</span></label>
                            <input type="text" id="duration_label" name="duration_label"
                                   value="{{ old('duration_label', $isEdit ? $tour->duration_label : '') }}"
                                   class="form-control" placeholder="e.g. 5 Days / 4 Nights">
                            <div class="field-hint">Auto-formatted if left empty.</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Pricing Section --}}
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-money-bill-wave text-muted me-2"></i>Pricing</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="currency" class="field-label">Currency</label>
                            <select id="currency" name="currency" class="form-select">
                                @foreach(['LKR' => 'LKR (Sri Lankan Rupee)', 'USD' => 'USD (US Dollar)', 'EUR' => 'EUR (Euro)', 'GBP' => 'GBP (British Pound)'] as $code => $label)
                                    <option value="{{ $code }}" {{ $curCurr === $code ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="price_label" class="field-label">Pricing Basis <span class="text-danger">*</span></label>
                            <select id="price_label" name="price_label" required class="form-select">
                                @foreach(\App\Models\Tour::PRICE_LABELS as $k => $v)
                                    <option value="{{ $k }}" {{ $curPL === $k ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="regular_price" class="field-label">Regular Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold bg-light" id="currAddon1">{{ $curCurr }}</span>
                                <input type="number" id="regular_price" step="0.01" min="0" name="regular_price"
                                       value="{{ old('regular_price', $isEdit ? $tour->regular_price : '') }}"
                                       required class="form-control @error('regular_price') is-invalid @enderror" placeholder="e.g. 185000">
                                @error('regular_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="discounted_price" class="field-label">Sale / Discounted Price <span class="text-muted fw-normal small">Optional</span></label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold bg-light" id="currAddon2">{{ $curCurr }}</span>
                                <input type="number" id="discounted_price" step="0.01" min="0" name="discounted_price"
                                       value="{{ old('discounted_price', $isEdit ? $tour->discounted_price : '') }}"
                                       class="form-control @error('discounted_price') is-invalid @enderror" placeholder="Must be ≤ regular price">
                                @error('discounted_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="field-hint" id="discountHint">Leave empty if there is no active discount.</div>
                        </div>
                    </div>
                </div>
                <div class="builder-card-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-prev-tab" data-prev="basics">
                        <i class="fas fa-arrow-left me-1"></i> Back: Basics
                    </button>
                    <button type="button" class="btn btn-sm btn-brand rounded-pill px-4 btn-next-tab" data-next="itinerary">
                        Next: Day-by-Day Itinerary <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 3: DAY-BY-DAY ITINERARY ================= --}}
        <div class="tour-tab-pane" id="pane-itinerary">
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-route text-success me-2"></i>Day-by-Day Itinerary Builder</h5>
                        <p>Break down the trip day by day so travelers know exactly what to expect.</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-brand rounded-pill px-3" id="btnAddItinerary">
                        <i class="fas fa-plus me-1"></i> Add Day
                    </button>
                </div>
                <div class="builder-card-body">
                    <div id="itineraryContainer">
                        @foreach($itineraryRows as $idx => $day)
                            <div class="itinerary-card itinerary-row">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="day-pill">
                                            <i class="fas fa-calendar-day"></i>
                                            <span class="day-badge-label">Day {{ $day['day_number'] ?? ($idx + 1) }}</span>
                                        </span>
                                        <span class="fw-semibold text-muted small day-title-preview">{{ !empty($day['title']) ? '— ' . $day['title'] : '' }}</span>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary btn-move-up" title="Move Up"><i class="fas fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-outline-secondary btn-move-down" title="Move Down"><i class="fas fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-outline-danger btn-remove-row" title="Remove Day"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-2 col-4">
                                        <label class="field-label">Day #</label>
                                        <input type="number" min="1" name="itinerary[{{ $idx }}][day_number]"
                                               value="{{ $day['day_number'] ?? ($idx + 1) }}"
                                               class="form-control day-num-input">
                                    </div>
                                    <div class="col-md-10 col-8">
                                        <label class="field-label">Day Headline</label>
                                        <input type="text" name="itinerary[{{ $idx }}][title]"
                                               value="{{ $day['title'] ?? '' }}"
                                               class="form-control day-title-input"
                                               placeholder="e.g. Arrival in Colombo & Transfer to Sigiriya">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="field-label">Activities &amp; Details</label>
                                    <textarea name="itinerary[{{ $idx }}][description]" rows="3"
                                              class="form-control"
                                              placeholder="Describe the stops, experiences, meals, and overnight stay for this day...">{{ $day['description'] ?? '' }}</textarea>
                                </div>

                                <div class="row g-2 align-items-center bg-light rounded-3 p-2 border">
                                    <div class="col-md-7">
                                        <label class="small fw-semibold text-muted mb-1"><i class="fas fa-camera me-1"></i> Optional Day Photo</label>
                                        <input type="file" name="itinerary[{{ $idx }}][image]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                                        <input type="hidden" name="itinerary[{{ $idx }}][existing_image]" value="{{ $day['existing_image'] ?? '' }}">
                                    </div>
                                    @if(!empty($day['existing_image_url']))
                                        <div class="col-md-5 d-flex align-items-center justify-content-md-end gap-2">
                                            <img src="{{ $day['existing_image_url'] }}" alt="Day image" class="rounded border" style="width: 64px; height: 44px; object-fit: cover;">
                                            <div class="form-check mb-0">
                                                <input type="checkbox" class="form-check-input" name="itinerary[{{ $idx }}][remove_image]" value="1" id="rem_day_img_{{ $idx }}">
                                                <label class="form-check-label small text-danger" for="rem_day_img_{{ $idx }}">Remove</label>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="itineraryEmptyState" class="text-center py-4 border rounded-3 bg-light {{ count($itineraryRows) > 0 ? 'd-none' : '' }}">
                        <i class="fas fa-map-marked-alt fs-2 text-muted mb-2 d-block"></i>
                        <p class="text-muted mb-2">No itinerary days added yet.</p>
                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="document.getElementById('btnAddItinerary').click()">
                            <i class="fas fa-plus me-1"></i> Add Day 1
                        </button>
                    </div>
                </div>
                <div class="builder-card-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-prev-tab" data-prev="pricing">
                        <i class="fas fa-arrow-left me-1"></i> Back: Pricing
                    </button>
                    <button type="button" class="btn btn-sm btn-brand rounded-pill px-4 btn-next-tab" data-next="lists">
                        Next: Highlights &amp; Inclusions <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 4: HIGHLIGHTS, INCLUSIONS & EXCLUSIONS ================= --}}
        <div class="tour-tab-pane" id="pane-lists">
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-list-check text-success me-2"></i>Highlights, Inclusions &amp; Exclusions</h5>
                        <p>Clear bullet lists help customers compare packages and book with confidence.</p>
                    </div>
                </div>
                <div class="builder-card-body">
                    {{-- Tour Highlights --}}
                    <div class="list-section-box box-highlights mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-0" style="color: var(--accent-gold);"><i class="fas fa-star me-2"></i>Tour Highlights</h6>
                                <small class="text-muted">Top experiences &amp; selling points of this tour</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3"
                                    onclick="addSimpleRow('highlightsContainer', 'highlights', 'e.g. Sunrise climb at Sigiriya Lion Rock')">
                                <i class="fas fa-plus me-1"></i> Add Highlight
                            </button>
                        </div>
                        <div id="highlightsContainer">
                            @foreach($highlightRows as $val)
                                <div class="input-group mb-2 simple-list-row">
                                    <span class="input-group-text bg-white text-warning"><i class="fas fa-star"></i></span>
                                    <input type="text" name="highlights[]" value="{{ is_array($val) ? ($val['title'] ?? '') : $val }}" class="form-control" placeholder="e.g. Scenic Ella-to-Kandy hill-country train ride">
                                    <button type="button" class="btn btn-outline-secondary btn-move-up" title="Move Up"><i class="fas fa-arrow-up"></i></button>
                                    <button type="button" class="btn btn-outline-secondary btn-move-down" title="Move Down"><i class="fas fa-arrow-down"></i></button>
                                    <button type="button" class="btn btn-outline-danger btn-remove-row" title="Remove"><i class="fas fa-times"></i></button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="row g-4">
                        {{-- What's Included --}}
                        <div class="col-md-6">
                            <div class="list-section-box box-inclusions">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h6 class="fw-bold text-success mb-0"><i class="fas fa-check-circle me-1"></i> What's Included</h6>
                                        <small class="text-muted">Covered in the tour price</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2"
                                            onclick="addSimpleRow('inclusionsContainer', 'inclusions', 'e.g. Boutique Hotel Accommodation')">
                                        + Add
                                    </button>
                                </div>
                                <div id="inclusionsContainer">
                                    @foreach($inclusionRows as $val)
                                        <div class="input-group mb-2 simple-list-row">
                                            <input type="text" name="inclusions[]" value="{{ is_array($val) ? ($val['title'] ?? '') : $val }}" class="form-control" placeholder="e.g. Daily Breakfast & Private A/C Van">
                                            <button type="button" class="btn btn-outline-secondary btn-move-up"><i class="fas fa-arrow-up"></i></button>
                                            <button type="button" class="btn btn-outline-secondary btn-move-down"><i class="fas fa-arrow-down"></i></button>
                                            <button type="button" class="btn btn-outline-danger btn-remove-row"><i class="fas fa-times"></i></button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- What's Not Included --}}
                        <div class="col-md-6">
                            <div class="list-section-box box-exclusions">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h6 class="fw-bold text-danger mb-0"><i class="fas fa-times-circle me-1"></i> What's Not Included</h6>
                                        <small class="text-muted">Paid separately by traveler</small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2"
                                            onclick="addSimpleRow('exclusionsContainer', 'exclusions', 'e.g. International Airfare')">
                                        + Add
                                    </button>
                                </div>
                                <div id="exclusionsContainer">
                                    @foreach($exclusionRows as $val)
                                        <div class="input-group mb-2 simple-list-row">
                                            <input type="text" name="exclusions[]" value="{{ is_array($val) ? ($val['title'] ?? '') : $val }}" class="form-control" placeholder="e.g. Personal Expenses & Tips">
                                            <button type="button" class="btn btn-outline-secondary btn-move-up"><i class="fas fa-arrow-up"></i></button>
                                            <button type="button" class="btn btn-outline-secondary btn-move-down"><i class="fas fa-arrow-down"></i></button>
                                            <button type="button" class="btn btn-outline-danger btn-remove-row"><i class="fas fa-times"></i></button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="builder-card-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-prev-tab" data-prev="itinerary">
                        <i class="fas fa-arrow-left me-1"></i> Back: Itinerary
                    </button>
                    <button type="button" class="btn btn-sm btn-brand rounded-pill px-4 btn-next-tab" data-next="media">
                        Next: Photos &amp; Gallery <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 5: PHOTOS & GALLERY ================= --}}
        <div class="tour-tab-pane" id="pane-media">
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-images text-success me-2"></i>Featured Cover &amp; Photo Gallery</h5>
                        <p>Great photography sells tours. Upload a main cover photo plus gallery shots.</p>
                    </div>
                </div>
                <div class="builder-card-body">
                    {{-- Featured Cover Image --}}
                    <div class="mb-4">
                        <label class="field-label">
                            <span>Featured Cover Image</span>
                            <span class="text-muted fw-normal small">Recommended: 1200 × 800 px (JPG, PNG, WebP • Max 5 MB)</span>
                        </label>
                        <div class="upload-dropzone" id="featuredDropzone" onclick="document.getElementById('featured_image').click()">
                            @if($isEdit && $tour->featured_image)
                                <img id="featuredPreviewImg" src="{{ $tour->featured_image_url }}" alt="Featured image" class="preview-cover mb-2">
                                <div id="featuredPlaceholder" class="d-none py-3 text-muted">
                                    <i class="fas fa-cloud-upload-alt fs-1 text-success mb-2 d-block"></i>
                                    <div class="fw-semibold text-dark">Click to upload or drag &amp; drop cover image</div>
                                    <small class="text-muted">JPG, JPEG, PNG or WebP up to 5 MB</small>
                                </div>
                            @else
                                <img id="featuredPreviewImg" src="" alt="Preview" class="preview-cover mb-2 d-none">
                                <div id="featuredPlaceholder" class="py-3 text-muted">
                                    <i class="fas fa-cloud-upload-alt fs-1 text-success mb-2 d-block"></i>
                                    <div class="fw-semibold text-dark">Click to upload or drag &amp; drop cover image</div>
                                    <small class="text-muted">JPG, JPEG, PNG or WebP up to 5 MB</small>
                                </div>
                            @endif
                            <div class="small text-primary fw-semibold mt-1"><i class="fas fa-exchange-alt me-1"></i> Click anywhere here to choose a photo</div>
                        </div>
                        <input type="file" id="featured_image" name="featured_image" accept=".jpg,.jpeg,.png,.webp" class="d-none">

                        @if($isEdit && $tour->featured_image)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="remove_featured_image" name="remove_featured_image">
                                <label class="form-check-label small text-danger fw-semibold" for="remove_featured_image">Remove current cover image when saving</label>
                            </div>
                        @endif
                    </div>

                    <hr class="my-4">

                    {{-- Multi-Image Gallery --}}
                    <div>
                        <label class="field-label">
                            <span>Tour Photo Gallery</span>
                            <span class="text-muted fw-normal small">Select multiple photos at once</span>
                        </label>

                        @if($isEdit && $tour->images->isNotEmpty())
                            <div class="row g-3 mb-4">
                                @foreach($tour->images as $img)
                                    <div class="col-sm-6 col-md-4">
                                        <div class="gallery-item-card h-100" id="galCard_{{ $img->id }}">
                                            <img src="{{ $img->url }}" alt="{{ $img->alt_text }}">
                                            <div class="p-2">
                                                <input type="text" name="existing_gallery_alt[{{ $img->id }}]" value="{{ $img->alt_text }}" class="form-control form-control-sm mb-2" placeholder="Photo caption / alt text">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <span class="small text-muted">Order:</span>
                                                        <input type="number" name="existing_gallery_order[{{ $img->id }}]" value="{{ $img->sort_order }}" class="form-control form-control-sm" style="width: 58px;">
                                                    </div>
                                                    <div class="form-check mb-0">
                                                        <input type="checkbox" class="form-check-input gal-remove-toggle" data-card="galCard_{{ $img->id }}" name="remove_gallery_ids[]" value="{{ $img->id }}" id="rm_gal_{{ $img->id }}">
                                                        <label class="form-check-label small text-danger" for="rm_gal_{{ $img->id }}">Remove</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="upload-dropzone py-4" onclick="document.getElementById('gallery_images').click()">
                            <i class="fas fa-images fs-2 text-primary mb-2 d-block"></i>
                            <div class="fw-semibold text-dark">Click to add gallery photos</div>
                            <small class="text-muted">Hold Ctrl / Cmd to select multiple images (JPG, PNG, WebP • Max 5 MB each)</small>
                        </div>
                        <input type="file" id="gallery_images" name="gallery_images[]" multiple accept=".jpg,.jpeg,.png,.webp" class="d-none">
                        <div id="newGalleryPreview" class="row g-3 mt-2"></div>
                    </div>
                </div>
                <div class="builder-card-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-prev-tab" data-prev="lists">
                        <i class="fas fa-arrow-left me-1"></i> Back: Highlights
                    </button>
                    <button type="button" class="btn btn-sm btn-brand rounded-pill px-4 btn-next-tab" data-next="details">
                        Next: Details, FAQs &amp; SEO <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 6: DETAILS, FAQS & SEO ================= --}}
        <div class="tour-tab-pane" id="pane-details">
            {{-- Trip Logistics --}}
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-sliders text-success me-2"></i>Trip Logistics &amp; Policies</h5>
                        <p>Optional practical info shown on the tour details page.</p>
                    </div>
                </div>
                <div class="builder-card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="field-label">Difficulty Level</label>
                            <select name="difficulty" class="form-select">
                                <option value="">Not specified</option>
                                @foreach(\App\Models\Tour::DIFFICULTIES as $key => $label)
                                    <option value="{{ $key }}" {{ $selDiff === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="field-label">Min Group Size</label>
                            <input type="number" min="1" name="min_group_size" value="{{ old('min_group_size', $isEdit ? $tour->min_group_size : 1) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="field-label">Max Group Size</label>
                            <input type="number" min="1" name="max_group_size" value="{{ old('max_group_size', $isEdit ? $tour->max_group_size : 12) }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="field-label">Recommended Age</label>
                            <input type="text" name="recommended_age" value="{{ old('recommended_age', $isEdit ? $tour->recommended_age : '') }}" class="form-control" placeholder="e.g. 6+ Years">
                        </div>
                        <div class="col-md-4">
                            <label class="field-label">Tour Languages</label>
                            <input type="text" name="languages" value="{{ old('languages', $isEdit ? $tour->languages : 'English') }}" class="form-control" placeholder="e.g. English, German">
                        </div>
                        <div class="col-md-4">
                            <label class="field-label">Transportation</label>
                            <input type="text" name="transportation" value="{{ old('transportation', $isEdit ? $tour->transportation : '') }}" class="form-control" placeholder="e.g. Private A/C Vehicle">
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">Accommodation</label>
                            <input type="text" name="accommodation" value="{{ old('accommodation', $isEdit ? $tour->accommodation : '') }}" class="form-control" placeholder="e.g. 4-Star Boutique Hotels">
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">Meeting / Pickup Point</label>
                            <input type="text" name="meeting_point" value="{{ old('meeting_point', $isEdit ? $tour->meeting_point : '') }}" class="form-control" placeholder="e.g. Colombo Airport / Hotel Lobby">
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">Cancellation Policy</label>
                            <textarea name="cancellation_policy" rows="2" class="form-control" placeholder="e.g. Free cancellation up to 7 days before departure">{{ old('cancellation_policy', $isEdit ? $tour->cancellation_policy : '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">Important Notes</label>
                            <textarea name="important_notes" rows="2" class="form-control" placeholder="e.g. Modest attire required for temples">{{ old('important_notes', $isEdit ? $tour->important_notes : '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tour FAQs --}}
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-circle-question text-success me-2"></i>Frequently Asked Questions</h5>
                        <p>Answer common traveler questions right on the tour page.</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" id="btnAddFaq">
                        <i class="fas fa-plus me-1"></i> Add FAQ
                    </button>
                </div>
                <div class="builder-card-body">
                    <div id="faqsContainer">
                        @foreach($faqRows as $fIdx => $faq)
                            <div class="itinerary-card faq-row" style="border-left-color: var(--accent-gold);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-muted">FAQ Item</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-remove-row"><i class="fas fa-trash"></i></button>
                                </div>
                                <input type="text" name="faqs[{{ $fIdx }}][question]" value="{{ $faq['question'] ?? '' }}" class="form-control mb-2" placeholder="Question (e.g. Are park entrance tickets included?)">
                                <textarea name="faqs[{{ $fIdx }}][answer]" rows="2" class="form-control" placeholder="Clear, helpful answer...">{{ $faq['answer'] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    </div>
                    <div id="faqEmptyState" class="text-center py-3 text-muted small {{ count($faqRows) > 0 ? 'd-none' : '' }}">
                        No FAQs added yet. Click <strong>+ Add FAQ</strong> above to add one.
                    </div>
                </div>
            </div>

            {{-- SEO Settings + Live Google Preview --}}
            <div class="builder-card">
                <div class="builder-card-head">
                    <div>
                        <h5><i class="fas fa-magnifying-glass-chart text-success me-2"></i>Search Engine Optimization (SEO)</h5>
                        <p>Customize how this tour appears in Google search results (optional — smart defaults are applied automatically).</p>
                    </div>
                </div>
                <div class="builder-card-body">
                    {{-- Live Google Snippet Preview --}}
                    <div class="google-preview-box mb-4">
                        <div class="small text-muted fw-semibold mb-2"><i class="fab fa-google me-1"></i> Search Result Preview</div>
                        <div class="google-preview-url" id="seoPreviewUrl">{{ url('/tours') }}/{{ old('slug', $isEdit ? $tour->slug : 'your-tour-slug') }}</div>
                        <div class="google-preview-title" id="seoPreviewTitle">{{ old('seo_title', $isEdit ? $tour->effective_seo_title : 'Your Tour Title | Senuka Tours') }}</div>
                        <div class="google-preview-desc" id="seoPreviewDesc">{{ old('meta_description', $isEdit ? $tour->effective_meta_description : 'Your short tour summary will appear here in search engines.') }}</div>
                    </div>

                    <div class="mb-3">
                        <label for="seo_title" class="field-label">SEO Title <span class="text-muted fw-normal small">Optional</span></label>
                        <input type="text" id="seo_title" name="seo_title" value="{{ old('seo_title', $isEdit ? $tour->seo_title : '') }}" maxlength="255" class="form-control" placeholder="Defaults to Tour Title | Senuka Tours">
                    </div>
                    <div class="mb-3">
                        <label for="meta_description" class="field-label">Meta Description <span class="text-muted fw-normal small">Optional</span></label>
                        <textarea id="meta_description" name="meta_description" rows="2" maxlength="500" class="form-control" placeholder="Defaults to Short Summary">{{ old('meta_description', $isEdit ? $tour->meta_description : '') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="field-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $isEdit ? $tour->meta_keywords : '') }}" class="form-control" placeholder="Sri Lanka Tour, Cultural Heritage">
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">Canonical URL</label>
                            <input type="url" name="canonical_url" value="{{ old('canonical_url', $isEdit ? $tour->canonical_url : '') }}" class="form-control" placeholder="{{ url('/tours/your-tour-slug') }}">
                        </div>
                    </div>
                </div>
                <div class="builder-card-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-prev-tab" data-prev="media">
                        <i class="fas fa-arrow-left me-1"></i> Back: Photos
                    </button>
                    <button type="submit" name="submit_action" value="publish" class="btn btn-sm btn-brand rounded-pill px-4">
                        <i class="fas fa-check-circle me-1"></i> {{ $isEdit ? 'Save & Publish Tour' : 'Publish Tour' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= STICKY RIGHT SIDEBAR ================= --}}
    <div class="col-lg-4">
        <div class="sidebar-sticky-wrap">
            {{-- 1. Publishing Controls --}}
            <div class="builder-card">
                <div class="builder-card-head">
                    <h5><i class="fas fa-paper-plane text-success me-2"></i>Publish Settings</h5>
                </div>
                <div class="builder-card-body">
                    <div class="mb-3">
                        <label for="status" class="field-label">Visibility Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="draft" {{ $curStatus === 'draft' ? 'selected' : '' }}>Draft — Hidden from visitors</option>
                            <option value="published" {{ $curStatus === 'published' ? 'selected' : '' }}>Published — Live on website</option>
                            <option value="scheduled" {{ $curStatus === 'scheduled' ? 'selected' : '' }}>Scheduled — Publish on date</option>
                        </select>
                    </div>

                    <div class="mb-3" id="scheduleDateWrap">
                        <label for="published_at" class="field-label">Publish Date &amp; Time</label>
                        <input type="datetime-local" id="published_at" name="published_at"
                               value="{{ old('published_at', ($isEdit && $tour->published_at) ? $tour->published_at->format('Y-m-d\TH:i') : '') }}"
                               class="form-control">
                        <div class="field-hint">Required when status is Scheduled.</div>
                    </div>

                    <div class="mb-3">
                        <label for="author_id" class="field-label">Tour Manager / Author</label>
                        <select id="author_id" name="author_id" class="form-select">
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ (string) $selAuthor === (string) $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div class="fw-semibold small text-dark"><i class="fas fa-star text-warning me-1"></i> Featured Tour</div>
                            <div class="text-muted" style="font-size: 0.74rem;">Highlight at the top of the catalogue</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1"
                                   {{ old('is_featured', $isEdit ? $tour->is_featured : false) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="submit_action" value="publish" class="btn-brand justify-content-center py-2">
                            <i class="fas fa-check-circle"></i> {{ $isEdit ? 'Update & Publish' : 'Publish Tour' }}
                        </button>
                        <button type="submit" name="submit_action" value="draft" class="btn btn-outline-secondary btn-sm py-2">
                            <i class="fas fa-save me-1"></i> Save as Draft
                        </button>
                    </div>
                </div>
            </div>

            {{-- 2. Live Website Card Preview --}}
            <div class="builder-card">
                <div class="builder-card-head">
                    <h5><i class="fas fa-eye text-success me-2"></i>Live Card Preview</h5>
                </div>
                <div class="builder-card-body">
                    <div class="live-tour-card">
                        <div class="live-tour-card-img">
                            <img id="liveCardImg"
                                 src="{{ ($isEdit && $tour->featured_image) ? $tour->featured_image_url : asset('assets/img/tour/01.jpg') }}"
                                 alt="Tour preview">
                            <span class="live-tour-badge" id="liveCardCategory">
                                {{ $isEdit && $tour->category ? $tour->category->name : 'Category' }}
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="small text-muted mb-1">
                                <i class="fas fa-map-marker-alt text-success me-1"></i>
                                <span id="liveCardDest">{{ $isEdit && $tour->destination ? $tour->destination->name : 'Sri Lanka' }}</span>
                                <span class="mx-1">•</span>
                                <span id="liveCardDuration">{{ $isEdit ? $tour->formatted_duration : '1 Day' }}</span>
                            </div>
                            <div class="fw-bold text-dark mb-2" id="liveCardTitle" style="line-height: 1.35;">
                                {{ old('title', $isEdit ? $tour->title : 'Your Tour Title') }}
                            </div>
                            <div class="d-flex align-items-baseline justify-content-between pt-2 border-top">
                                <span class="small text-muted">From</span>
                                <span class="fw-bold text-success fs-6" id="liveCardPrice">
                                    {{ $isEdit ? $tour->formatted_price : 'LKR 0' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Ready-to-Publish Checklist --}}
            <div class="builder-card">
                <div class="builder-card-head">
                    <h5><i class="fas fa-clipboard-check text-success me-2"></i>Publish Checklist</h5>
                </div>
                <div class="builder-card-body py-3">
                    <div class="checklist-item" id="chk-title"><i class="far fa-circle"></i><span>Tour Title</span></div>
                    <div class="checklist-item" id="chk-category"><i class="far fa-circle"></i><span>Tour Category</span></div>
                    <div class="checklist-item" id="chk-excerpt"><i class="far fa-circle"></i><span>Short Summary</span></div>
                    <div class="checklist-item" id="chk-price"><i class="far fa-circle"></i><span>Regular Price</span></div>
                    <div class="checklist-item" id="chk-days"><i class="far fa-circle"></i><span>Duration (Days)</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.4/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    const isEditMode = {{ $isEdit ? 'true' : 'false' }};
    const currentTourId = {{ $isEdit ? $tour->id : 'null' }};
    let slugManuallyEdited = isEditMode;

    // 1. Tab Switching Logic
    function activateTab(tabKey) {
        document.querySelectorAll('.tour-tab-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.tab === tabKey);
        });
        document.querySelectorAll('.tour-tab-pane').forEach(pane => {
            pane.classList.toggle('active', pane.id === 'pane-' + tabKey);
        });
        window.scrollTo({ top: Math.max(0, document.querySelector('.tour-tabs-nav').offsetTop - 90), behavior: 'smooth' });
    }

    document.querySelectorAll('.tour-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.tab));
    });
    document.querySelectorAll('.btn-next-tab').forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.next));
    });
    document.querySelectorAll('.btn-prev-tab').forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.prev));
    });

    // Highlight tabs that have server-side validation errors & jump to first one
    (function highlightErrorTabs() {
        let firstErrTab = null;
        document.querySelectorAll('.tour-tab-pane').forEach(pane => {
            if (pane.querySelector('.is-invalid, .text-danger.small.mt-1')) {
                const tabKey = pane.id.replace('pane-', '');
                document.querySelector(`.tour-tab-btn[data-tab="${tabKey}"]`)?.classList.add('has-error');
                if (!firstErrTab) firstErrTab = tabKey;
            }
        });
        if (firstErrTab) activateTab(firstErrTab);
    })();

    // 2. TinyMCE Rich Editor
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '#descriptionEditor',
            height: 360,
            menubar: false,
            plugins: 'lists link image table code fullscreen wordcount autolink',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist blockquote | link image table | removeformat code fullscreen',
            branding: false,
            promotion: false,
            relative_urls: false,
            remove_script_host: false,
            images_upload_handler: (blobInfo) => new Promise((resolve, reject) => {
                const fd = new FormData();
                fd.append('file', blobInfo.blob(), blobInfo.filename());
                fd.append('_token', '{{ csrf_token() }}');
                fetch('{{ route('admin.tours.upload-image') }}', { method: 'POST', headers: { 'Accept': 'application/json' }, body: fd })
                    .then(r => r.json()).then(d => d.location ? resolve(d.location) : reject('Upload failed')).catch(() => reject('Upload error'));
            }),
            setup: ed => ed.on('change input undo redo', () => ed.save())
        });
    }

    // 3. Live Slug Generation
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    slugInput?.addEventListener('input', () => {
        slugManuallyEdited = slugInput.value.trim() !== '';
        updateLivePreviews();
    });
    function fetchTourSlug(t) {
        if (!t.trim()) return;
        const p = new URLSearchParams({ title: t });
        if (currentTourId) p.append('ignore_id', currentTourId);
        fetch(`{{ route('admin.tours.slug') }}?${p.toString()}`, { headers: { 'Accept': 'application/json' } })
            .then(r => r.json()).then(d => { if (d.slug) { slugInput.value = d.slug; updateLivePreviews(); } }).catch(() => {});
    }
    let slugTimer = null;
    titleInput?.addEventListener('input', () => {
        if (!slugManuallyEdited) {
            clearTimeout(slugTimer);
            slugTimer = setTimeout(() => fetchTourSlug(titleInput.value), 300);
        }
        updateLivePreviews();
    });
    document.getElementById('btnRegenerateSlug')?.addEventListener('click', () => {
        slugManuallyEdited = false;
        fetchTourSlug(titleInput.value);
    });

    // 4. Live Previews (Price, Duration, Card, SEO, Checklist)
    const priceLabelsMap = @json(\App\Models\Tour::PRICE_LABELS);
    function formatNum(n) {
        return Number(n || 0).toLocaleString('en-US', { maximumFractionDigits: 2 });
    }

    function setChecklist(id, done) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('done', done);
        const icon = el.querySelector('i');
        icon.className = done ? 'fas fa-check-circle' : 'far fa-circle';
    }

    function updateLivePreviews() {
        const title = titleInput?.value.trim() || '';
        const slug = slugInput?.value.trim() || 'your-tour-slug';
        const excerpt = document.getElementById('excerpt')?.value.trim() || '';
        const catSel = document.getElementById('category_id');
        const destSel = document.getElementById('destination_id');
        const days = parseInt(document.getElementById('duration_days')?.value || '0', 10);
        const nights = parseInt(document.getElementById('duration_nights')?.value || '0', 10);
        const customDur = document.getElementById('duration_label')?.value.trim() || '';
        const curr = document.getElementById('currency')?.value || 'LKR';
        const plKey = document.getElementById('price_label')?.value || 'per_person';
        const reg = parseFloat(document.getElementById('regular_price')?.value || '0');
        const discRaw = document.getElementById('discounted_price')?.value;
        const disc = discRaw !== '' && discRaw !== null ? parseFloat(discRaw) : null;

        // Character counters
        const tCount = document.getElementById('titleCharCount');
        if (tCount) tCount.textContent = `${title.length} / 255`;
        const eCount = document.getElementById('excerptCharCount');
        if (eCount) eCount.textContent = `${excerpt.length} / 1000`;

        // Topbar & Live Card Title
        document.getElementById('topbarTitle').textContent = title || (isEditMode ? 'Edit Tour' : 'Create New Tour Package');
        document.getElementById('liveCardTitle').textContent = title || 'Your Tour Title';

        // Category & Destination
        const catText = catSel && catSel.value ? catSel.options[catSel.selectedIndex].text : 'Category';
        const checkedDests = Array.from(document.querySelectorAll('.dest-checkbox:checked')).map(c => c.dataset.destName);
        const destText = checkedDests.length > 0
            ? (checkedDests.length > 2 ? `${checkedDests[0]}, ${checkedDests[1]} +${checkedDests.length - 2}` : checkedDests.join(', '))
            : 'Sri Lanka';
        document.getElementById('liveCardCategory').textContent = catText;
        document.getElementById('liveCardDest').textContent = destText;

        // Duration label
        let durText = customDur;
        if (!durText) {
            if (days > 0 && nights > 0) durText = `${days} ${days === 1 ? 'Day' : 'Days'} / ${nights} ${nights === 1 ? 'Night' : 'Nights'}`;
            else if (days > 0) durText = `${days} ${days === 1 ? 'Day' : 'Days'}`;
            else durText = '1 Day';
        }
        document.getElementById('previewDurationLabel').textContent = durText;
        document.getElementById('liveCardDuration').textContent = durText;

        // Currency addons & Pricing Preview
        document.getElementById('currAddon1').textContent = curr;
        document.getElementById('currAddon2').textContent = curr;
        document.getElementById('previewPriceLabel').textContent = priceLabelsMap[plKey] || 'Per Person';

        const finalEl = document.getElementById('previewFinalPrice');
        const oldEl = document.getElementById('previewOldPrice');
        const saveEl = document.getElementById('previewSaveBadge');
        const discHint = document.getElementById('discountHint');

        if (disc !== null && !isNaN(disc) && reg > 0 && disc < reg) {
            const pct = Math.round(((reg - disc) / reg) * 100);
            finalEl.textContent = `${curr} ${formatNum(disc)}`;
            oldEl.textContent = `${curr} ${formatNum(reg)}`;
            oldEl.classList.remove('d-none');
            saveEl.textContent = `SAVE ${pct}%`;
            saveEl.classList.remove('d-none');
            document.getElementById('liveCardPrice').textContent = `${curr} ${formatNum(disc)}`;
            discHint.innerHTML = `<span class="text-success fw-semibold">Travelers save ${curr} ${formatNum(reg - disc)} (${pct}% off).</span>`;
        } else if (disc !== null && !isNaN(disc) && reg > 0 && disc > reg) {
            finalEl.textContent = `${curr} ${formatNum(reg)}`;
            oldEl.classList.add('d-none');
            saveEl.classList.add('d-none');
            document.getElementById('liveCardPrice').textContent = `${curr} ${formatNum(reg)}`;
            discHint.innerHTML = `<span class="text-danger fw-semibold">Discounted price must be less than or equal to regular price.</span>`;
        } else {
            finalEl.textContent = `${curr} ${formatNum(reg)}`;
            oldEl.classList.add('d-none');
            saveEl.classList.add('d-none');
            document.getElementById('liveCardPrice').textContent = `${curr} ${formatNum(reg)}`;
            discHint.textContent = 'Leave empty if there is no active discount.';
        }

        // SEO Google Preview
        const seoT = document.getElementById('seo_title')?.value.trim();
        const seoD = document.getElementById('meta_description')?.value.trim();
        document.getElementById('seoPreviewUrl').textContent = `{{ url('/tours') }}/${slug}`;
        document.getElementById('seoPreviewTitle').textContent = seoT || (title ? `${title} | Senuka Tours` : 'Your Tour Title | Senuka Tours');
        document.getElementById('seoPreviewDesc').textContent = seoD || excerpt || 'Your short tour summary will appear here in search engines.';

        // Publish Checklist
        setChecklist('chk-title', title.length > 0);
        setChecklist('chk-category', Boolean(catSel && catSel.value));
        setChecklist('chk-excerpt', excerpt.length > 0);
        setChecklist('chk-price', reg > 0);
        setChecklist('chk-days', days >= 1);
    }

    ['excerpt', 'category_id', 'duration_days', 'duration_nights', 'duration_label', 'currency', 'price_label', 'regular_price', 'discounted_price', 'seo_title', 'meta_description'].forEach(id => {
        const el = document.getElementById(id);
        el?.addEventListener('input', updateLivePreviews);
        el?.addEventListener('change', updateLivePreviews);
    });
    document.querySelectorAll('.dest-checkbox').forEach(cb => cb.addEventListener('change', updateLivePreviews));

    // Status change highlight
    const statusSel = document.getElementById('status');
    const schedWrap = document.getElementById('scheduleDateWrap');
    function syncStatusUi() {
        const val = statusSel?.value || 'draft';
        if (schedWrap) schedWrap.style.display = (val === 'scheduled' || val === 'published') ? 'block' : 'none';
        const badge = document.getElementById('topbarStatusBadge');
        if (badge) badge.textContent = val.charAt(0).toUpperCase() + val.slice(1);
    }
    statusSel?.addEventListener('change', syncStatusUi);
    syncStatusUi();
    updateLivePreviews();

    // 5. Featured Image Preview (updates dropzone + live card)
    document.getElementById('featured_image')?.addEventListener('change', function (e) {
        const f = e.target.files[0];
        if (!f) return;
        const r = new FileReader();
        r.onload = ev => {
            const img = document.getElementById('featuredPreviewImg');
            img.src = ev.target.result;
            img.classList.remove('d-none');
            document.getElementById('featuredPlaceholder')?.classList.add('d-none');
            document.getElementById('liveCardImg').src = ev.target.result;
        };
        r.readAsDataURL(f);
    });

    // Gallery Remove visual state
    document.querySelectorAll('.gal-remove-toggle').forEach(chk => {
        chk.addEventListener('change', () => {
            document.getElementById(chk.dataset.card)?.classList.toggle('marked-remove', chk.checked);
        });
    });

    // Multi-gallery preview
    document.getElementById('gallery_images')?.addEventListener('change', function (e) {
        const box = document.getElementById('newGalleryPreview');
        box.innerHTML = '';
        Array.from(e.target.files).forEach(file => {
            const r = new FileReader();
            r.onload = ev => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-4';
                col.innerHTML = `<div class="gallery-item-card"><img src="${ev.target.result}" alt="New photo"><div class="p-2 small text-muted text-truncate">${file.name}</div></div>`;
                box.appendChild(col);
            };
            r.readAsDataURL(file);
        });
    });

    // 6. Repeatable Itinerary Builder
    let itineraryIdx = {{ count($itineraryRows) }};
    function refreshItineraryMeta() {
        const rows = document.querySelectorAll('#itineraryContainer .itinerary-row');
        document.getElementById('itineraryCountBadge').textContent = rows.length;
        document.getElementById('itineraryEmptyState')?.classList.toggle('d-none', rows.length > 0);
        rows.forEach((row, i) => {
            const numInput = row.querySelector('.day-num-input');
            const badge = row.querySelector('.day-badge-label');
            const titleIn = row.querySelector('.day-title-input');
            const preview = row.querySelector('.day-title-preview');
            if (badge && numInput) badge.textContent = `Day ${numInput.value || (i + 1)}`;
            if (preview && titleIn) preview.textContent = titleIn.value.trim() ? `— ${titleIn.value.trim()}` : '';
        });
    }

    document.getElementById('itineraryContainer')?.addEventListener('input', refreshItineraryMeta);

    document.getElementById('btnAddItinerary')?.addEventListener('click', () => {
        const container = document.getElementById('itineraryContainer');
        const nextDay = container.querySelectorAll('.itinerary-row').length + 1;
        const div = document.createElement('div');
        div.className = 'itinerary-card itinerary-row';
        div.innerHTML = `
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="day-pill"><i class="fas fa-calendar-day"></i> <span class="day-badge-label">Day ${nextDay}</span></span>
                    <span class="fw-semibold text-muted small day-title-preview"></span>
                </div>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-secondary btn-move-up" title="Move Up"><i class="fas fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-outline-secondary btn-move-down" title="Move Down"><i class="fas fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-outline-danger btn-remove-row" title="Remove Day"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-2 col-4">
                    <label class="field-label">Day #</label>
                    <input type="number" min="1" name="itinerary[${itineraryIdx}][day_number]" value="${nextDay}" class="form-control day-num-input">
                </div>
                <div class="col-md-10 col-8">
                    <label class="field-label">Day Headline</label>
                    <input type="text" name="itinerary[${itineraryIdx}][title]" class="form-control day-title-input" placeholder="e.g. Scenic Train to Ella & Nine Arch Bridge">
                </div>
            </div>
            <div class="mb-3">
                <label class="field-label">Activities &amp; Details</label>
                <textarea name="itinerary[${itineraryIdx}][description]" rows="3" class="form-control" placeholder="Describe the stops, experiences, and overnight stay..."></textarea>
            </div>
            <div class="bg-light rounded-3 p-2 border">
                <label class="small fw-semibold text-muted mb-1"><i class="fas fa-camera me-1"></i> Optional Day Photo</label>
                <input type="file" name="itinerary[${itineraryIdx}][image]" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
            </div>`;
        container.appendChild(div);
        itineraryIdx++;
        refreshItineraryMeta();
        div.querySelector('.day-title-input')?.focus();
    });

    // 7. Simple repeatable lists (highlights / inclusions / exclusions)
    function addSimpleRow(containerId, fieldName, placeholder) {
        const div = document.createElement('div');
        div.className = 'input-group mb-2 simple-list-row';
        const prefix = fieldName === 'highlights'
            ? '<span class="input-group-text bg-white text-warning"><i class="fas fa-star"></i></span>'
            : '';
        div.innerHTML = `
            ${prefix}
            <input type="text" name="${fieldName}[]" class="form-control" placeholder="${placeholder}">
            <button type="button" class="btn btn-outline-secondary btn-move-up"><i class="fas fa-arrow-up"></i></button>
            <button type="button" class="btn btn-outline-secondary btn-move-down"><i class="fas fa-arrow-down"></i></button>
            <button type="button" class="btn btn-outline-danger btn-remove-row"><i class="fas fa-times"></i></button>`;
        document.getElementById(containerId).appendChild(div);
        div.querySelector('input')?.focus();
    }

    // 8. Repeatable FAQs
    let faqIdx = {{ count($faqRows) }};
    function refreshFaqEmpty() {
        const count = document.querySelectorAll('#faqsContainer .faq-row').length;
        document.getElementById('faqEmptyState')?.classList.toggle('d-none', count > 0);
    }
    document.getElementById('btnAddFaq')?.addEventListener('click', () => {
        const div = document.createElement('div');
        div.className = 'itinerary-card faq-row';
        div.style.borderLeftColor = 'var(--accent-gold)';
        div.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold text-muted">FAQ Item</span>
                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-remove-row"><i class="fas fa-trash"></i></button>
            </div>
            <input type="text" name="faqs[${faqIdx}][question]" class="form-control mb-2" placeholder="Question">
            <textarea name="faqs[${faqIdx}][answer]" rows="2" class="form-control" placeholder="Clear, helpful answer..."></textarea>`;
        document.getElementById('faqsContainer').appendChild(div);
        faqIdx++;
        refreshFaqEmpty();
        div.querySelector('input')?.focus();
    });

    // 9. Delegated Move Up / Move Down / Remove handlers
    document.addEventListener('click', function (e) {
        const rm = e.target.closest('.btn-remove-row');
        if (rm) {
            const row = rm.closest('.itinerary-card, .simple-list-row');
            if (row) {
                row.remove();
                refreshItineraryMeta();
                refreshFaqEmpty();
            }
            return;
        }
        const up = e.target.closest('.btn-move-up');
        if (up) {
            const row = up.closest('.itinerary-card, .simple-list-row');
            if (row && row.previousElementSibling) {
                row.parentNode.insertBefore(row, row.previousElementSibling);
                refreshItineraryMeta();
            }
            return;
        }
        const down = e.target.closest('.btn-move-down');
        if (down) {
            const row = down.closest('.itinerary-card, .simple-list-row');
            if (row && row.nextElementSibling) {
                row.parentNode.insertBefore(row.nextElementSibling, row);
                refreshItineraryMeta();
            }
        }
    });

    // 10. Friendly Client-Side Validation Before Submit (jumps to tab with missing required field)
    document.getElementById('tourBuilderForm')?.addEventListener('submit', function (e) {
        if (typeof tinymce !== 'undefined') tinymce.triggerSave();

        const requiredChecks = [
            { id: 'title', tab: 'basics', label: 'Tour Title is required.' },
            { id: 'category_id', tab: 'basics', label: 'Please select a Tour Category.' },
            { id: 'excerpt', tab: 'basics', label: 'Short Summary (Excerpt) is required.' },
            { id: 'duration_days', tab: 'pricing', label: 'Duration (Days) must be at least 1.' },
            { id: 'regular_price', tab: 'pricing', label: 'Regular Price is required.' },
        ];

        for (const chk of requiredChecks) {
            const el = document.getElementById(chk.id);
            if (!el) continue;
            const val = (el.value || '').trim();
            if (val === '' || (chk.id === 'duration_days' && parseInt(val, 10) < 1)) {
                e.preventDefault();
                activateTab(chk.tab);
                el.classList.add('is-invalid');
                const alertBox = document.getElementById('clientValidationAlert');
                document.getElementById('clientValidationMsg').textContent = chk.label;
                alertBox.classList.remove('d-none');
                alertBox.classList.add('d-flex');
                setTimeout(() => el.focus(), 200);
                return false;
            } else {
                el.classList.remove('is-invalid');
            }
        }
    });
</script>
@endpush
