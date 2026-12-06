@php
    $isEdit = isset($post) && $post->exists;
@endphp

@push('styles')
<style>
    .wp-title-input {
        font-size: 1.35rem;
        font-weight: 700;
        padding: 12px 16px;
        border-radius: 10px;
    }
    .permalink-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.84rem;
    }
    .featured-preview-box {
        border: 2px dashed #d1d5db;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
        background: #f9fafb;
        transition: border-color 0.2s;
    }
    .featured-preview-box:hover {
        border-color: var(--primary);
    }
    .featured-preview-box img {
        max-height: 200px;
        width: 100%;
        object-fit: cover;
        border-radius: 8px;
    }
    .serp-preview {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px;
    }
    .serp-title {
        color: #1a0dab;
        font-size: 1.05rem;
        font-weight: 500;
        line-height: 1.3;
        margin-bottom: 2px;
    }
    .serp-url {
        color: #006621;
        font-size: 0.8rem;
        margin-bottom: 4px;
    }
    .serp-desc {
        color: #4d5156;
        font-size: 0.85rem;
        line-height: 1.45;
    }
    .tox-tinymce {
        border-radius: 10px !important;
        border-color: #d1d5db !important;
    }
</style>
@endpush

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <div class="fw-bold mb-1"><i class="fas fa-exclamation-circle me-1"></i> Please correct the following errors:</div>
        <ul class="mb-0 ps-3 fs-7">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Main Left Column: Title, Slug, Rich Text Editor, Excerpt, SEO -->
    <div class="col-lg-8">
        <!-- Title & Permalink -->
        <div class="card-box">
            <div class="card-body-box">
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold fs-7 text-uppercase text-muted">Post Title <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title"
                           value="{{ old('title', $isEdit ? $post->title : '') }}"
                           required
                           class="form-control wp-title-input @error('title') is-invalid @enderror"
                           placeholder="Enter an inspiring travel article title...">
                </div>

                <div class="permalink-box d-flex flex-wrap align-items-center gap-2">
                    <span class="text-muted fw-semibold"><i class="fas fa-link me-1"></i> Permalink:</span>
                    <span class="text-muted">{{ url('/blog') }}/</span>
                    <input type="text" id="slug" name="slug"
                           value="{{ old('slug', $isEdit ? $post->slug : '') }}"
                           class="form-control form-control-sm d-inline-block @error('slug') is-invalid @enderror"
                           style="max-width: 300px;"
                           placeholder="auto-generated-from-title">
                    <button type="button" id="btnRegenerateSlug" class="btn btn-sm btn-outline-secondary py-1">
                        <i class="fas fa-sync-alt me-1"></i> Generate
                    </button>
                    @if($isEdit && $post->isPubliclyVisible())
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="ms-auto btn btn-sm btn-link text-decoration-none">
                            View Live <i class="fas fa-external-link-alt ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Rich Text Content Editor -->
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Article Content <span class="text-danger">*</span></h5>
                    <small class="text-muted">Write and format your travel story with headings, lists, blockquotes, links, images, and tables</small>
                </div>
            </div>
            <div class="card-body-box">
                <textarea id="contentEditor" name="content" rows="18" class="form-control @error('content') is-invalid @enderror">{{ old('content', $isEdit ? $post->content : '') }}</textarea>
            </div>
        </div>

        <!-- Short Excerpt -->
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Short Excerpt <span class="text-danger">*</span></h5>
                    <small class="text-muted">Displayed on blog archive cards and social previews (recommended 120–220 characters)</small>
                </div>
            </div>
            <div class="card-body-box">
                <textarea id="excerpt" name="excerpt" rows="3" required maxlength="1000"
                          class="form-control @error('excerpt') is-invalid @enderror"
                          placeholder="Write a compelling summary that invites travelers to read more...">{{ old('excerpt', $isEdit ? $post->excerpt : '') }}</textarea>
            </div>
        </div>

        <!-- SEO Settings -->
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0"><i class="fas fa-magnifying-glass-chart text-success me-1"></i> Search Engine Optimization (SEO)</h5>
                    <small class="text-muted">Customize search engine metadata and social sharing tags</small>
                </div>
            </div>
            <div class="card-body-box">
                <div class="mb-3">
                    <label for="seo_title" class="form-label fw-semibold fs-7">SEO Title</label>
                    <input type="text" id="seo_title" name="seo_title"
                           value="{{ old('seo_title', $isEdit ? $post->seo_title : '') }}"
                           maxlength="255"
                           class="form-control"
                           placeholder="Defaults to Post Title | Senuka Tours">
                </div>

                <div class="mb-3">
                    <label for="meta_description" class="form-label fw-semibold fs-7">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" maxlength="500"
                              class="form-control"
                              placeholder="Defaults to article excerpt (ideal length: 140–160 characters)">{{ old('meta_description', $isEdit ? $post->meta_description : '') }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="meta_keywords" class="form-label fw-semibold fs-7">Meta Keywords / Tags <span class="text-muted fw-normal">(comma-separated)</span></label>
                        <input type="text" id="meta_keywords" name="meta_keywords"
                               value="{{ old('meta_keywords', $isEdit ? $post->meta_keywords : '') }}"
                               maxlength="255"
                               class="form-control"
                               placeholder="Sri Lanka, Ella, Hiking, Travel Guide">
                    </div>
                    <div class="col-md-6">
                        <label for="canonical_url" class="form-label fw-semibold fs-7">Canonical URL <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="url" id="canonical_url" name="canonical_url"
                               value="{{ old('canonical_url', $isEdit ? $post->canonical_url : '') }}"
                               maxlength="500"
                               class="form-control"
                               placeholder="{{ url('/blog/your-post-slug') }}">
                    </div>
                </div>

                <!-- Live Search Snippet Preview -->
                <div class="serp-preview">
                    <div class="text-uppercase text-muted fw-bold fs-8 mb-2">Search Engine Snippet Preview</div>
                    <div class="serp-title" id="serpTitle">{{ $isEdit ? $post->effective_seo_title : 'Article Title | Senuka Tours' }}</div>
                    <div class="serp-url" id="serpUrl">{{ $isEdit ? $post->effective_canonical_url : url('/blog/sample-post-slug') }}</div>
                    <div class="serp-desc" id="serpDesc">{{ $isEdit ? $post->effective_meta_description : 'Your meta description or article excerpt will appear here in search results.' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar Column: Publishing, Category, Featured Image, Options -->
    <div class="col-lg-4">
        <!-- Publishing Box -->
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-paper-plane text-success me-1"></i> Publish</h5>
                @if($isEdit)
                    <span class="badge bg-light text-dark border">{{ ucfirst($post->display_status) }}</span>
                @endif
            </div>
            <div class="card-body-box">
                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold fs-7">Status</label>
                    @php
                        $currentStatus = old('status', $isEdit ? $post->status : 'draft');
                    @endphp
                    <select id="status" name="status" class="form-select" onchange="toggleScheduleInput(this.value)">
                        <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft (Private)</option>
                        <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>Published (Public)</option>
                        <option value="scheduled" {{ $currentStatus === 'scheduled' ? 'selected' : '' }}>Scheduled for Later</option>
                    </select>
                </div>

                <div class="mb-3" id="publishDateGroup">
                    <label for="published_at" class="form-label fw-semibold fs-7">Publication Date & Time</label>
                    <input type="datetime-local" id="published_at" name="published_at"
                           value="{{ old('published_at', ($isEdit && $post->published_at) ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="form-control @error('published_at') is-invalid @enderror">
                    <small class="text-muted fs-8">Leave blank when publishing to publish immediately.</small>
                </div>

                <div class="d-grid gap-2 pt-2 border-top">
                    <button type="submit" name="submit_action" value="publish" class="btn-brand justify-content-center">
                        <i class="fas fa-check-circle"></i>
                        {{ $isEdit ? 'Update & Publish' : 'Publish Post' }}
                    </button>

                    <div class="d-flex gap-2">
                        <button type="submit" name="submit_action" value="draft" class="btn btn-outline-secondary w-50">
                            <i class="fas fa-save me-1"></i> Save Draft
                        </button>
                        <button type="button" id="btnPreviewPost" class="btn btn-outline-dark w-50">
                            <i class="fas fa-eye me-1"></i> Preview
                        </button>
                    </div>

                    @if($isEdit)
                        <a href="{{ route('admin.blog.preview', $post) }}" target="_blank" class="btn btn-sm btn-link text-muted text-decoration-none text-center">
                            Open Saved Preview URL <i class="fas fa-external-link-alt ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Category Selection -->
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-folder-open text-warning me-1"></i> Category <span class="text-danger">*</span></h5>
                <a href="{{ route('admin.blog.categories.create') }}" class="fs-8 text-decoration-none">+ Add New</a>
            </div>
            <div class="card-body-box">
                @php
                    $selectedCat = old('category_id', $isEdit ? $post->category_id : '');
                @endphp
                <select id="category_id" name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">Select a Category...</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $selectedCat === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} {{ $cat->status !== 'active' ? '(Inactive)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Tags Assignment -->
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-tags text-success me-1"></i> Tags</h5>
                <a href="{{ route('admin.blog.tags.index') }}" class="fs-8 text-decoration-none">Manage Tags</a>
            </div>
            <div class="card-body-box">
                @php
                    $selectedTagIds = old('tags', $isEdit ? $post->tags->pluck('id')->all() : []);
                @endphp
                @if(isset($tags) && $tags->isNotEmpty())
                    <div class="mb-3" style="max-height: 170px; overflow-y: auto; border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px; background: #f9fafb;">
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <label class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border bg-white fs-8" style="cursor: pointer;">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="form-check-input mt-0 tag-checkbox"
                                           {{ in_array($tag->id, $selectedTagIds) ? 'checked' : '' }}>
                                    <span>#{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <label for="new_tags" class="form-label fw-semibold fs-7 mb-1">Add New Tags <span class="text-muted fw-normal">(comma-separated)</span></label>
                <input type="text" id="new_tags" name="new_tags" value="{{ old('new_tags') }}" maxlength="500"
                       class="form-control form-control-sm"
                       placeholder="e.g. Ella, Tea Plantations, Solo Travel">
                <small class="text-muted fs-8">New tags are automatically created and attached when you save.</small>
            </div>
        </div>

        <!-- Featured Image Upload -->
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-image text-primary me-1"></i> Featured Image</h5>
            </div>
            <div class="card-body-box">
                <div class="featured-preview-box mb-3" id="featuredPreviewContainer">
                    @if($isEdit && $post->featured_image)
                        <img id="featuredPreviewImg" src="{{ $post->featured_image_url }}" alt="Featured image preview">
                        <div id="featuredPlaceholder" class="d-none py-3 text-muted">
                            <i class="fas fa-cloud-upload-alt fs-2 mb-2 d-block"></i>
                            <span class="fs-7">No featured image selected</span>
                        </div>
                    @else
                        <img id="featuredPreviewImg" src="" alt="Preview" class="d-none">
                        <div id="featuredPlaceholder" class="py-3 text-muted">
                            <i class="fas fa-cloud-upload-alt fs-2 mb-2 d-block"></i>
                            <span class="fs-7">Upload high-resolution cover photo</span>
                        </div>
                    @endif
                </div>

                <input type="file" id="featured_image" name="featured_image"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="form-control form-control-sm mb-2 @error('featured_image') is-invalid @enderror">
                <small class="text-muted fs-8 d-block mb-2">Formats: JPG, JPEG, PNG, WebP (Max 5 MB)</small>

                @if($isEdit && $post->featured_image)
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" value="1" id="remove_featured_image" name="remove_featured_image">
                        <label class="form-check-label fs-7 text-danger" for="remove_featured_image">
                            Remove current featured image
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <!-- Author & Additional Settings -->
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-sliders text-secondary me-1"></i> Post Settings</h5>
            </div>
            <div class="card-body-box">
                <div class="mb-3">
                    <label for="author_id" class="form-label fw-semibold fs-7">Author</label>
                    @php
                        $selectedAuthor = old('author_id', $isEdit ? $post->author_id : Auth::id());
                    @endphp
                    <select id="author_id" name="author_id" class="form-select">
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ (string) $selectedAuthor === (string) $author->id ? 'selected' : '' }}>
                                {{ $author->name }} ({{ $author->role === 'super_admin' ? 'Super Admin' : 'Admin' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_featured" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1"
                           {{ old('is_featured', $isEdit ? $post->is_featured : false) ? 'checked' : '' }}>
                    <label class="form-check-label fs-7 fw-semibold" for="is_featured">Featured Article</label>
                </div>

                <div class="form-check form-switch">
                    <input type="hidden" name="allow_comments" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="allow_comments" name="allow_comments" value="1"
                           {{ old('allow_comments', $isEdit ? $post->allow_comments : true) ? 'checked' : '' }}>
                    <label class="form-check-label fs-7 fw-semibold" for="allow_comments">Allow Comments Display</label>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Self-hostable MIT TinyMCE 6 Rich Text Editor -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.4/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    const isEditMode = {{ $isEdit ? 'true' : 'false' }};
    const currentPostId = {{ $isEdit ? $post->id : 'null' }};
    let slugManuallyEdited = isEditMode;

    // Initialize TinyMCE Rich Text Editor
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '#contentEditor',
            height: 520,
            menubar: 'file edit view insert format tools table',
            plugins: 'lists link image table code fullscreen wordcount autolink',
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist blockquote | link image table | removeformat code fullscreen',
            block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Blockquote=blockquote',
            branding: false,
            promotion: false,
            relative_urls: false,
            remove_script_host: false,
            content_style: "body { font-family: 'Plus Jakarta Sans', -apple-system, sans-serif; font-size: 16px; line-height: 1.75; color: #1f2937; padding: 12px; } img { max-width: 100%; height: auto; border-radius: 8px; } blockquote { border-left: 4px solid #144230; padding: 10px 18px; background: #f4f8f6; font-style: italic; } table { border-collapse: collapse; width: 100%; } td, th { border: 1px solid #d1d5db; padding: 8px 12px; }",
            images_upload_handler: (blobInfo) => new Promise((resolve, reject) => {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route('admin.blog.upload-image') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data && data.location) {
                        resolve(data.location);
                    } else {
                        reject('Image upload failed');
                    }
                })
                .catch(() => reject('Image upload error'));
            }),
            setup: function (editor) {
                editor.on('change input undo redo', function () {
                    editor.save();
                });
            }
        });
    }

    // Slug auto-generation
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const seoTitleInput = document.getElementById('seo_title');
    const metaDescInput = document.getElementById('meta_description');
    const excerptInput = document.getElementById('excerpt');

    slugInput?.addEventListener('input', () => {
        slugManuallyEdited = slugInput.value.trim() !== '';
        updateSerpPreview();
    });

    function fetchUniqueSlug(titleText) {
        if (!titleText.trim()) return;
        const params = new URLSearchParams({ title: titleText });
        if (currentPostId) params.append('ignore_id', currentPostId);

        fetch(`{{ route('admin.blog.slug') }}?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.slug) {
                slugInput.value = data.slug;
                updateSerpPreview();
            }
        })
        .catch(() => {});
    }

    let slugTimer = null;
    titleInput?.addEventListener('input', () => {
        updateSerpPreview();
        if (!slugManuallyEdited) {
            clearTimeout(slugTimer);
            slugTimer = setTimeout(() => fetchUniqueSlug(titleInput.value), 300);
        }
    });

    document.getElementById('btnRegenerateSlug')?.addEventListener('click', () => {
        slugManuallyEdited = false;
        fetchUniqueSlug(titleInput.value);
    });

    // Live SERP Preview
    function updateSerpPreview() {
        const titleVal = (seoTitleInput?.value.trim() || (titleInput?.value.trim() ? titleInput.value.trim() + ' | Senuka Tours' : 'Article Title | Senuka Tours'));
        const slugVal = slugInput?.value.trim() || 'sample-post-slug';
        const descVal = metaDescInput?.value.trim() || excerptInput?.value.trim() || 'Your meta description or article excerpt will appear here in search results.';

        document.getElementById('serpTitle').textContent = titleVal;
        document.getElementById('serpUrl').textContent = `{{ url('/blog') }}/${slugVal}`;
        document.getElementById('serpDesc').textContent = descVal.substring(0, 160);
    }

    seoTitleInput?.addEventListener('input', updateSerpPreview);
    metaDescInput?.addEventListener('input', updateSerpPreview);
    excerptInput?.addEventListener('input', updateSerpPreview);

    // Featured Image Live Client Preview
    document.getElementById('featured_image')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('featuredPreviewImg');
        const placeholder = document.getElementById('featuredPlaceholder');
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                img.src = ev.target.result;
                img.classList.remove('d-none');
                placeholder?.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        }
    });

    // Schedule input highlight
    function toggleScheduleInput(status) {
        const pubInput = document.getElementById('published_at');
        if (status === 'scheduled') {
            pubInput.setAttribute('required', 'required');
        } else {
            pubInput.removeAttribute('required');
        }
    }
    toggleScheduleInput(document.getElementById('status')?.value);

    // Unsaved Live Preview in New Tab
    document.getElementById('btnPreviewPost')?.addEventListener('click', function () {
        if (typeof tinymce !== 'undefined' && tinymce.get('contentEditor')) {
            tinymce.get('contentEditor').save();
        }

        const previewForm = document.createElement('form');
        previewForm.method = 'POST';
        previewForm.action = '{{ route('admin.blog.preview-unsaved') }}';
        previewForm.target = '_blank';

        const fields = {
            _token: '{{ csrf_token() }}',
            post_id: currentPostId || '',
            title: titleInput?.value || '',
            slug: slugInput?.value || '',
            excerpt: excerptInput?.value || '',
            content: document.getElementById('contentEditor')?.value || '',
            category_id: document.getElementById('category_id')?.value || '',
            author_id: document.getElementById('author_id')?.value || '',
            status: document.getElementById('status')?.value || 'draft',
            published_at: document.getElementById('published_at')?.value || '',
            seo_title: seoTitleInput?.value || '',
            meta_description: metaDescInput?.value || '',
            meta_keywords: document.getElementById('meta_keywords')?.value || '',
            canonical_url: document.getElementById('canonical_url')?.value || '',
            new_tags: document.getElementById('new_tags')?.value || ''
        };

        document.querySelectorAll('.tag-checkbox:checked').forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'tags[]';
            input.value = cb.value;
            previewForm.appendChild(input);
        });

        Object.entries(fields).forEach(([key, val]) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = val;
            previewForm.appendChild(input);
        });

        document.body.appendChild(previewForm);
        previewForm.submit();
        document.body.removeChild(previewForm);
    });
</script>
@endpush
