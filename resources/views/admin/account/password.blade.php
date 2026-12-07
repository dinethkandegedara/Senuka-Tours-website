@extends('admin.layouts.app', ['pageTitle' => 'Change Password (2-Step)', 'title' => 'Change Password'])

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-envelope-open-text text-success me-2"></i>Step 1: Send Verification Code</h5>
            </div>
            <div class="card-body-box">
                <p class="small text-muted mb-3">
                    For your security, changing your password requires verifying a 6-digit code sent to your administrator email: <strong>{{ $user->email }}</strong>.
                </p>

                <form method="POST" action="{{ route('admin.account.password.send-code') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="step1_current_password" class="form-label fw-semibold small">Current Password <span class="text-danger">*</span></label>
                        <input type="password" id="step1_current_password" name="current_password" required class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn-brand">
                        <i class="fas fa-paper-plane"></i> Send 6-Digit Code to My Email
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-key text-success me-2"></i>Step 2: Verify Code &amp; Update Password</h5>
            </div>
            <div class="card-body-box">
                @if($errors->has('code') || $errors->has('password'))
                    <div class="alert alert-danger small py-2 mb-3">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.account.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="step2_current_password" class="form-label fw-semibold small">Current Password <span class="text-danger">*</span></label>
                        <input type="password" id="step2_current_password" name="current_password" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="otp_code" class="form-label fw-semibold small">6-Digit Email Verification Code <span class="text-danger">*</span></label>
                        <input type="text" id="otp_code" name="code" inputmode="numeric" maxlength="6" required class="form-control fw-bold" style="letter-spacing: 6px;" placeholder="000000">
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-semibold small">New Password <span class="text-danger">*</span></label>
                        <input type="password" id="new_password" name="password" required autocomplete="new-password" class="form-control" placeholder="Min 8 characters with letters & numbers">
                    </div>

                    <div class="mb-4">
                        <label for="new_password_confirmation" class="form-label fw-semibold small">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" id="new_password_confirmation" name="password_confirmation" required autocomplete="new-password" class="form-control">
                    </div>

                    <button type="submit" class="btn-brand w-100 justify-content-center">
                        <i class="fas fa-shield-check"></i> Confirm Code &amp; Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
