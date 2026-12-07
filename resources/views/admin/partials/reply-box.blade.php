{{-- Direct Email Reply Composer & Reply History --}}
<div class="card-box">
    <div class="card-header-box">
        <h5 class="mb-0"><i class="fas fa-reply text-success me-2"></i>Reply to Customer via Email</h5>
        <span class="small text-muted">To: <strong>{{ $recipientEmail }}</strong></span>
    </div>
    <div class="card-body-box">
        @if($errors->has('subject') || $errors->has('body'))
            <div class="alert alert-danger small py-2 mb-3">
                @foreach(['subject', 'body'] as $field)
                    @error($field)
                        <div><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                    @enderror
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $replyRoute }}">
            @csrf
            <div class="mb-3">
                <label for="reply_subject" class="form-label fw-semibold small">Email Subject <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="reply_subject"
                    name="subject"
                    value="{{ old('subject', $defaultSubject) }}"
                    maxlength="200"
                    required
                    class="form-control @error('subject') is-invalid @enderror">
            </div>
            <div class="mb-3">
                <label for="reply_body" class="form-label fw-semibold small">Reply Message <span class="text-danger">*</span></label>
                <textarea
                    id="reply_body"
                    name="body"
                    rows="5"
                    required
                    maxlength="5000"
                    class="form-control @error('body') is-invalid @enderror"
                    placeholder="Write your personalized reply to {{ $customerName }}...">{{ old('body') }}</textarea>
                <div class="form-text small">
                    Sent directly from Senuka Tours via SMTP. Automatically marks <strong>New</strong> enquiries as <strong>Contacted</strong>.
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <button type="submit" class="btn-brand">
                    <i class="fas fa-paper-plane"></i> Send Email Reply
                </button>
                @if(!empty($whatsappUrl))
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
                        <i class="fab fa-whatsapp me-1"></i> Or Reply on WhatsApp
                    </a>
                @endif
            </div>
        </form>

        <hr class="my-4">

        <h6 class="fw-bold small text-uppercase text-muted mb-3">
            <i class="fas fa-history me-1"></i> Sent Replies History ({{ $replies->count() }})
        </h6>

        @forelse($replies as $reply)
            <div class="p-3 rounded-3 border mb-3" style="background: #f8fbf9;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="fw-semibold text-dark small">{{ $reply->subject }}</div>
                    <div class="d-flex align-items-center gap-2">
                        @if($reply->delivery_status === 'sent')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Sent</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="{{ $reply->delivery_error }}">Delivery Failed</span>
                        @endif
                        <span class="small text-muted">{{ ($reply->sent_at ?? $reply->created_at)->format('M d, Y H:i') }}</span>
                    </div>
                </div>
                <div class="small text-dark mb-2" style="white-space: pre-line; line-height: 1.65;">{{ $reply->body }}</div>
                <div class="small text-muted">
                    Sent by <strong>{{ $reply->admin?->name ?? 'Admin' }}</strong> to <code>{{ $reply->recipient_email }}</code>
                </div>
            </div>
        @empty
            <p class="small text-muted fst-italic mb-0">No replies have been sent from the Admin Panel yet.</p>
        @endforelse
    </div>
</div>
