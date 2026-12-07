<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>2-Step Verification - Senuka Tours Control Center</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0b241a 0%, #144230 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            padding: 40px 36px;
        }
        .otp-input {
            width: 100%;
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: 10px;
            padding: 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            background: #f8faf9;
            color: #144230;
        }
        .otp-input:focus {
            outline: none;
            border-color: #144230;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(20, 66, 48, 0.14);
        }
        .btn-submit {
            background: #144230;
            color: #ffffff;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
        }
        .btn-submit:hover { background: #1c5c43; color: #ffffff; }
    </style>
</head>
<body>
<div class="auth-card">
    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Senuka Tours" style="max-height: 44px; margin-bottom: 14px;">
        <h2 class="h4 fw-bold mb-1" style="color: #111827;">2-Step Email Verification</h2>
        <p class="small text-muted mb-0">
            Enter the 6-digit security code sent to <strong>{{ $maskedEmail }}</strong>
        </p>
    </div>

    @if(session('info'))
        <div class="alert alert-info py-2 small mb-3"><i class="fas fa-envelope me-1"></i> {{ session('info') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning py-2 small mb-3"><i class="fas fa-exclamation-triangle me-1"></i> {{ session('warning') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small mb-3"><i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.verify.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="code" class="form-label small fw-semibold">6-Digit Verification Code</label>
            <input type="text" id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required autofocus class="otp-input" placeholder="••••••">
        </div>
        <button type="submit" class="btn-submit mb-3">
            <i class="fas fa-shield-check me-1"></i> Verify &amp; Sign In
        </button>
    </form>

    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
        <form method="POST" action="{{ route('admin.login.verify.resend') }}">
            @csrf
            <button type="submit" class="btn btn-link p-0 small fw-semibold text-decoration-none" style="color: #144230;">
                <i class="fas fa-redo me-1"></i> Resend Code
            </button>
        </form>
        <a href="{{ route('admin.login') }}" class="text-muted text-decoration-none">Back to Login</a>
    </div>
</div>
</body>
</html>
