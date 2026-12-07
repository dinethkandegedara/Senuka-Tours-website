@extends('admin.layouts.app', ['pageTitle' => "Inquiry #{$inquiry->id}", 'title' => "Inquiry #{$inquiry->id}"])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.inquiries.index') }}" class="text-decoration-none text-muted small">
        <i class="fas fa-arrow-left me-1"></i> Back to All Inquiries
    </a>
    <div class="d-flex gap-2">
        <a href="{{ $inquiry->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-success">
            <i class="fab fa-whatsapp me-1"></i> WhatsApp Customer
        </a>
        <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: Your Tour Inquiry — ' . ($inquiry->tour?->title ?? 'Senuka Tours')) }}" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-envelope me-1"></i> Email Customer
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Customer Details --}}
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-user text-success me-2"></i>Customer Information</h5>
                <span class="small text-muted">Received {{ $inquiry->created_at->format('M d, Y \a\t H:i') }}</span>
            </div>
            <div class="card-body-box">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="small text-muted">Full Name</div>
                        <div class="fw-bold fs-6 text-dark">{{ $inquiry->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Preferred Contact Method</div>
                        <div><span class="badge bg-success-subtle text-success border border-success-subtle">{{ $inquiry->contact_method_label }}</span></div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Email Address</div>
                        <div><a href="mailto:{{ $inquiry->email }}" class="fw-semibold text-decoration-none">{{ $inquiry->email }}</a></div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Phone / WhatsApp Number</div>
                        <div class="fw-semibold text-dark">{{ $inquiry->phone }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Preferred Travel Date</div>
                        <div class="fw-semibold text-dark">{{ $inquiry->travel_date ? $inquiry->travel_date->format('F j, Y') : 'Not specified' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Number of Travellers</div>
                        <div class="fw-semibold text-dark">{{ $inquiry->travellers ?? 'Not specified' }}</div>
                    </div>
                </div>

                <hr class="my-4">

                <div>
                    <div class="small text-muted fw-semibold text-uppercase mb-2">Customer Message</div>
                    @if($inquiry->message)
                        <div class="p-3 bg-light border rounded-3" style="white-space: pre-line;">{{ $inquiry->message }}</div>
                    @else
                        <div class="text-muted fst-italic small">No additional message provided.</div>
                    @endif
                </div>

                <div class="mt-3 small text-muted">
                    <i class="fas fa-check-circle text-success me-1"></i>
                    Contact consent granted ({{ $inquiry->consent ? 'Yes' : 'No' }})
                    @if($inquiry->ip_address)
                        • Submitted from IP <code>{{ $inquiry->ip_address }}</code>
                    @endif
                </div>
            </div>
        </div>

        {{-- Associated Tour Card --}}
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-map-marked-alt text-success me-2"></i>Associated Tour Package</h5>
                @if($inquiry->tour && !$inquiry->tour->trashed())
                    <a href="{{ route('tours.show', $inquiry->tour->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        View Public Tour <i class="fas fa-external-link-alt ms-1"></i>
                    </a>
                @endif
            </div>
            <div class="card-body-box">
                @if($inquiry->tour)
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <img src="{{ $inquiry->tour->featured_image_url }}" alt="{{ $inquiry->tour->title }}" class="rounded-3 border object-fit-cover" style="width: 110px; height: 80px;">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $inquiry->tour->title }}</h6>
                            <div class="small text-muted mb-1">
                                {{ $inquiry->tour->duration_text }} • <strong>{{ $inquiry->tour->formatted_price }}</strong> ({{ $inquiry->tour->price_label_text }})
                            </div>
                            @if($inquiry->tour->category)
                                <span class="badge bg-light text-dark border">{{ $inquiry->tour->category->name }}</span>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">Associated tour (ID #{{ $inquiry->tour_id }}) is no longer available.</p>
                @endif
            </div>
        </div>

        @include('admin.partials.reply-box', [
            'replyRoute' => route('admin.inquiries.reply', $inquiry),
            'recipientEmail' => $inquiry->email,
            'customerName' => $inquiry->name,
            'defaultSubject' => 'Re: Your Tour Inquiry — ' . ($inquiry->tour?->title ?? 'Senuka Tours'),
            'whatsappUrl' => $inquiry->whatsapp_url,
            'replies' => $inquiry->replies,
        ])
    </div>

    {{-- Right Column: Status & Internal Notes --}}
    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-tasks text-success me-2"></i>Status &amp; Internal Notes</h5>
            </div>
            <div class="card-body-box">
                <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold small">Inquiry Status</label>
                        <select id="status" name="status" class="form-select">
                            @foreach(\App\Models\TourInquiry::STATUSES as $k => $label)
                                <option value="{{ $k }}" {{ old('status', $inquiry->status) === $k ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_notes" class="form-label fw-semibold small">Internal Admin Notes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="6" class="form-control"
                                  placeholder="Record follow-up calls, WhatsApp quotes sent, custom itinerary requests...">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                        <div class="form-text small">Visible only to authorized administrators.</div>
                    </div>

                    <button type="submit" class="btn-brand w-100 justify-content-center mb-3">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>

                <hr>

                <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Permanently delete Inquiry #{{ $inquiry->id }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                        <i class="fas fa-trash me-1"></i> Delete Inquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
