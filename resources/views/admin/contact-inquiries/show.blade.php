@extends('admin.layouts.app', ['pageTitle' => 'Enquiry ' . $inquiry->reference_number, 'title' => 'Contact Enquiry Details'])

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="{{ route('admin.contact-inquiries.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Contact Enquiries
    </a>
    <div class="d-flex gap-2">
        <a href="{{ $inquiry->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-success">
            <i class="fab fa-whatsapp me-1"></i> Reply via WhatsApp
        </a>
        <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: ' . $inquiry->subject . ' (' . $inquiry->reference_number . ') - Senuka Tours') }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-envelope me-1"></i> Reply via Email
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Enquiry {{ $inquiry->reference_number }}</h5>
                    <small class="text-muted">Submitted {{ $inquiry->created_at->format('F j, Y \a\t H:i') }}</small>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2">{{ $inquiry->subject }}</span>
            </div>
            <div class="card-body-box">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="small text-muted text-uppercase fw-semibold">Full Name</div>
                        <div class="fw-semibold text-dark">{{ $inquiry->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted text-uppercase fw-semibold">Email Address</div>
                        <div><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted text-uppercase fw-semibold">Phone / WhatsApp</div>
                        <div><a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted text-uppercase fw-semibold">Privacy Consent</div>
                        <div><span class="badge bg-success-subtle text-success border border-success-subtle">Confirmed</span></div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted text-uppercase fw-semibold">Preferred Travel Date</div>
                        <div>{{ $inquiry->travel_date ? $inquiry->travel_date->format('F j, Y') : 'Not specified' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted text-uppercase fw-semibold">Number of Travellers</div>
                        <div>{{ $inquiry->travellers ? $inquiry->travellers . ' ' . Str::plural('traveller', $inquiry->travellers) : 'Not specified' }}</div>
                    </div>
                </div>

                <div class="p-3 rounded-3 border" style="background: #f8faf9;">
                    <div class="small text-muted text-uppercase fw-semibold mb-2">Customer Message</div>
                    <div style="white-space: pre-line; line-height: 1.7;">{{ $inquiry->message }}</div>
                </div>
            </div>
        </div>

        @include('admin.partials.reply-box', [
            'replyRoute' => route('admin.contact-inquiries.reply', $inquiry),
            'recipientEmail' => $inquiry->email,
            'customerName' => $inquiry->name,
            'defaultSubject' => "Re: {$inquiry->subject} ({$inquiry->reference_number}) — Senuka Tours",
            'whatsappUrl' => $inquiry->whatsapp_url,
            'replies' => $inquiry->replies,
        ])
    </div>

    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-tasks text-success me-2"></i>Manage Enquiry</h5>
            </div>
            <div class="card-body-box">
                <form action="{{ route('admin.contact-inquiries.update', $inquiry) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold small">Enquiry Status</label>
                        <select id="status" name="status" class="form-select">
                            @foreach(\App\Models\ContactInquiry::STATUSES as $k => $label)
                                <option value="{{ $k }}" {{ old('status', $inquiry->status) === $k ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_notes" class="form-label fw-semibold small">Internal Admin Notes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="5" class="form-control" placeholder="Add internal follow-up notes...">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn-brand w-100 justify-content-center">
                        <i class="fas fa-save"></i> Save Updates
                    </button>
                </form>

                <hr class="my-4">

                <form action="{{ route('admin.contact-inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete contact enquiry {{ $inquiry->reference_number }} permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="fas fa-trash me-1"></i> Delete Enquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
