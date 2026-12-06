@extends('admin.layouts.app', ['pageTitle' => 'WhatsApp Button Settings', 'title' => 'WhatsApp Settings'])

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fab fa-whatsapp text-success me-2"></i>Floating WhatsApp Chat Button</h5>
                <span class="badge {{ $config['enabled'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }}">
                    {{ $config['enabled'] ? 'Active on Website' : 'Disabled' }}
                </span>
            </div>
            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0 ps-3 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.settings.whatsapp.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <div class="fw-semibold text-dark">Show Floating WhatsApp Button</div>
                            <div class="small text-muted">Display a quick-chat WhatsApp button in the bottom-right corner on all public pages.</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="whatsapp_enabled" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="whatsapp_enabled" name="whatsapp_enabled" value="1"
                                   {{ old('whatsapp_enabled', $config['raw_enabled'] ?? false) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="whatsapp_phone" class="form-label fw-semibold small">WhatsApp Phone Number (with Country Code) <span class="text-danger">*</span></label>
                        <input type="text" id="whatsapp_phone" name="whatsapp_phone"
                               value="{{ old('whatsapp_phone', $config['phone']) }}"
                               class="form-control @error('whatsapp_phone') is-invalid @enderror"
                               placeholder="+94 77 123 4567">
                        <div class="form-text small">Include country code (e.g. <code>+94 77 123 4567</code>). Spaces and symbols are automatically formatted for WhatsApp.</div>
                    </div>

                    <div class="mb-3">
                        <label for="whatsapp_label" class="form-label fw-semibold small">Button Hover Label / Tooltip</label>
                        <input type="text" id="whatsapp_label" name="whatsapp_label" maxlength="60"
                               value="{{ old('whatsapp_label', $config['label']) }}"
                               class="form-control" placeholder="Chat on WhatsApp">
                    </div>

                    <div class="mb-4">
                        <label for="whatsapp_message" class="form-label fw-semibold small">Default Pre-Filled Message</label>
                        <textarea id="whatsapp_message" name="whatsapp_message" rows="3" maxlength="500"
                                  class="form-control" placeholder="Hello Senuka Tours! I would like to inquire about a Sri Lanka tour package.">{{ old('whatsapp_message', $config['message']) }}</textarea>
                        <div class="form-text small">Pre-filled in the visitor's WhatsApp chat box when they click the floating button.</div>
                    </div>

                    <button type="submit" class="btn-brand">
                        <i class="fas fa-save"></i> Save WhatsApp Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-eye text-success me-2"></i>Live Corner Preview</h5>
            </div>
            <div class="card-body-box">
                <p class="small text-muted mb-3">Preview of how the floating WhatsApp button appears at the bottom-right corner of the public website:</p>
                <div class="rounded-4 border position-relative d-flex align-items-end justify-content-end p-4" style="height: 200px; background: linear-gradient(135deg, #f4f8f6 0%, #e6efe9 100%);">
                    <div class="d-inline-flex align-items-center gap-2">
                        <span id="previewWaLabel" class="px-3 py-2 rounded-pill bg-white border shadow-sm small fw-semibold text-dark">
                            {{ old('whatsapp_label', $config['label']) }}
                        </span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white shadow" style="width: 56px; height: 56px; background: #25D366; font-size: 28px;">
                            <i class="fab fa-whatsapp"></i>
                        </span>
                    </div>
                </div>
                @if($config['url'])
                    <div class="mt-3">
                        <a href="{{ $config['url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success w-100">
                            <i class="fab fa-whatsapp me-1"></i> Test WhatsApp Link
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('whatsapp_label')?.addEventListener('input', function () {
        document.getElementById('previewWaLabel').textContent = this.value.trim() || 'Chat on WhatsApp';
    });
</script>
@endpush
@endsection
