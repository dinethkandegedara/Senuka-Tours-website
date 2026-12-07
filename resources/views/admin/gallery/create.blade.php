@extends('admin.layouts.app', ['pageTitle' => 'Upload Gallery Photos', 'title' => 'Upload Gallery Photos'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Gallery
    </a>
</div>

<div class="card-box">
    <div class="card-header-box">
        <h5 class="mb-0"><i class="fas fa-cloud-upload-alt text-success me-2"></i>Upload Single or Multiple Photos</h5>
        <span class="small text-muted">JPG, JPEG, PNG, WebP · Max 8 MB each · Up to 20 files</span>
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

        <div id="uploadErrorAlert" class="alert alert-danger small d-none"></div>

        <form id="galleryUploadForm" method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="default_category_id" class="form-label fw-semibold small">Default Category (applied to all selected photos)</label>
                    <select id="default_category_id" name="default_category_id" class="form-select">
                        <option value="">Uncategorized</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="default_status" class="form-label fw-semibold small">Publication Status</label>
                    <select id="default_status" name="default_status" class="form-select">
                        <option value="published" selected>Published (visible on public Gallery)</option>
                        <option value="draft">Draft (hidden until published)</option>
                    </select>
                </div>
            </div>

            <!-- Drag & Drop Zone -->
            <div id="dropZone" class="border border-2 border-dashed rounded-4 p-5 text-center mb-4" style="background: #f8fbf9; border-color: #94a3b8 !important; cursor: pointer;">
                <i class="fas fa-images fs-1 text-success mb-3 d-block"></i>
                <h6 class="fw-bold mb-1">Drag &amp; drop Sri Lanka travel photos here</h6>
                <p class="small text-muted mb-3">or click to browse multiple JPG, PNG, or WebP images from your computer</p>
                <input type="file" id="galleryFileInput" name="images[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple class="d-none">
                <button type="button" class="btn btn-sm btn-outline-success" id="browseFilesBtn">
                    <i class="fas fa-folder-open me-1"></i> Select Photos
                </button>
            </div>

            <!-- Selected Previews & Per-Image Metadata -->
            <div id="previewList" class="row g-3 mb-4"></div>

            <!-- Upload Progress Bar -->
            <div id="uploadProgressWrap" class="mb-4 d-none">
                <div class="d-flex justify-content-between small fw-semibold mb-1">
                    <span>Uploading &amp; optimizing thumbnails...</span>
                    <span id="uploadProgressPct">0%</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div id="uploadProgressBar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width: 0%;"></div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" id="uploadSubmitBtn" class="btn-brand" disabled>
                    <i class="fas fa-cloud-upload-alt"></i> Upload Selected Photos
                </button>
                <span id="selectedCountBadge" class="small text-muted">No photos selected yet</span>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var categories = @json($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values());
    var dropZone = document.getElementById('dropZone');
    var fileInput = document.getElementById('galleryFileInput');
    var browseBtn = document.getElementById('browseFilesBtn');
    var previewList = document.getElementById('previewList');
    var submitBtn = document.getElementById('uploadSubmitBtn');
    var countBadge = document.getElementById('selectedCountBadge');
    var form = document.getElementById('galleryUploadForm');
    var progressWrap = document.getElementById('uploadProgressWrap');
    var progressBar = document.getElementById('uploadProgressBar');
    var progressPct = document.getElementById('uploadProgressPct');
    var errorAlert = document.getElementById('uploadErrorAlert');

    var selectedFiles = [];

    function renderPreviews() {
        previewList.innerHTML = '';
        submitBtn.disabled = selectedFiles.length === 0;
        countBadge.textContent = selectedFiles.length === 0
            ? 'No photos selected yet'
            : (selectedFiles.length + ' photo(s) ready to upload');

        selectedFiles.forEach(function (entry, idx) {
            var col = document.createElement('div');
            col.className = 'col-md-6';

            var catOptions = '<option value="">Use default category</option>';
            categories.forEach(function (c) {
                catOptions += '<option value="' + c.id + '">' + c.name.replace(/</g, '&lt;') + '</option>';
            });

            col.innerHTML =
                '<div class="p-3 rounded-3 border bg-white h-100">' +
                    '<div class="d-flex gap-3 mb-3">' +
                        '<img src="' + entry.previewUrl + '" alt="Preview" class="rounded-3 border object-fit-cover flex-shrink-0" style="width:92px;height:72px;">' +
                        '<div class="flex-grow-1 min-w-0">' +
                            '<div class="fw-semibold small text-truncate">' + entry.file.name.replace(/</g, '&lt;') + '</div>' +
                            '<div class="small text-muted">' + Math.round(entry.file.size / 1024) + ' KB</div>' +
                            '<button type="button" class="btn btn-link btn-sm text-danger p-0 mt-1 remove-file-btn" data-idx="' + idx + '"><i class="fas fa-times me-1"></i>Remove</button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="row g-2">' +
                        '<div class="col-sm-6"><input type="text" name="meta[' + idx + '][title]" class="form-control form-control-sm" placeholder="Title (optional)"></div>' +
                        '<div class="col-sm-6"><select name="meta[' + idx + '][category_id]" class="form-select form-select-sm">' + catOptions + '</select></div>' +
                        '<div class="col-12"><input type="text" name="meta[' + idx + '][alt_text]" class="form-control form-control-sm" placeholder="Alt text for accessibility & SEO"></div>' +
                        '<div class="col-12"><input type="text" name="meta[' + idx + '][caption]" class="form-control form-control-sm" placeholder="Short hover caption (optional)"></div>' +
                        '<div class="col-6"><input type="number" name="meta[' + idx + '][display_order]" min="0" value="0" class="form-control form-control-sm" placeholder="Order"></div>' +
                        '<div class="col-6 d-flex align-items-center"><div class="form-check"><input type="checkbox" class="form-check-input" id="feat_' + idx + '" name="meta[' + idx + '][is_featured]" value="1"><label class="form-check-label small" for="feat_' + idx + '">Featured</label></div></div>' +
                    '</div>' +
                '</div>';

            previewList.appendChild(col);
        });
    }

    function addFiles(files) {
        Array.from(files).forEach(function (file) {
            if (selectedFiles.length >= 20) return;
            selectedFiles.push({ file: file, previewUrl: URL.createObjectURL(file) });
        });
        renderPreviews();
    }

    browseBtn.addEventListener('click', function (e) { e.stopPropagation(); fileInput.click(); });
    dropZone.addEventListener('click', function () { fileInput.click(); });
    fileInput.addEventListener('change', function () { addFiles(this.files); this.value = ''; });

    dropZone.addEventListener('dragover', function (e) { e.preventDefault(); dropZone.style.background = '#ebf5ef'; });
    dropZone.addEventListener('dragleave', function () { dropZone.style.background = '#f8fbf9'; });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        dropZone.style.background = '#f8fbf9';
        addFiles(e.dataTransfer.files);
    });

    previewList.addEventListener('click', function (e) {
        var btn = e.target.closest('.remove-file-btn');
        if (!btn) return;
        var idx = parseInt(btn.getAttribute('data-idx'), 10);
        URL.revokeObjectURL(selectedFiles[idx].previewUrl);
        selectedFiles.splice(idx, 1);
        renderPreviews();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (selectedFiles.length === 0) return;

        errorAlert.classList.add('d-none');
        submitBtn.disabled = true;
        progressWrap.classList.remove('d-none');

        var fd = new FormData(form);
        fd.delete('images[]');
        selectedFiles.forEach(function (entry) {
            fd.append('images[]', entry.file);
        });

        var xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.upload.addEventListener('progress', function (ev) {
            if (ev.lengthComputable) {
                var pct = Math.round((ev.loaded / ev.total) * 100);
                progressBar.style.width = pct + '%';
                progressPct.textContent = pct + '%';
            }
        });

        xhr.onload = function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                var data = JSON.parse(xhr.responseText);
                window.location.href = data.redirect || @json(route('admin.gallery.index'));
            } else {
                submitBtn.disabled = false;
                progressWrap.classList.add('d-none');
                var msg = 'Upload failed. Please check file formats (JPG, PNG, WebP) and sizes (max 8 MB, min 200x200px).';
                try {
                    var err = JSON.parse(xhr.responseText);
                    if (err.errors) {
                        msg = Object.values(err.errors).flat().join('<br>');
                    } else if (err.message) {
                        msg = err.message;
                    }
                } catch (_) {}
                errorAlert.innerHTML = msg;
                errorAlert.classList.remove('d-none');
            }
        };

        xhr.send(fd);
    });
})();
</script>
@endpush
