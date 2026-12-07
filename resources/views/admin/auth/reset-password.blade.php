<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Set New Password - Senuka Tours Control Center</title>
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
            max-width: 450px;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            padding: 40px 36px;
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
        <h2 class="h4 fw-bold mb-1">Verify Code &amp; Set Password</h2>
        <p class="small text-muted mb-0">Step 2 of 2: Enter the 6-digit code sent to your email and choose a new password.</p>
    </div>

    @if(session('info'))
        <div class="alert alert-info py-2 small mb-3"><i class="fas fa-envelope me-1"></i> {{ session('info') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger py-2 small mb-3"><i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.reset.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Administrator Email</label>
            <input type="email" id="email" name="email" value="{{ $email }}" required class="form-control">
        </div>
        <div class="mb-3">
            <label for="code" class="form-label small fw-semibold">6-Digit Email Verification Code</label>
            <input type="text" id="code" name="code" inputmode="numeric" maxlength="6" required autofocus class="form-control text-center fw-bold fs-5" style="letter-spacing: 6px;" placeholder="000000">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">New Password</label>
            <input type="password" id="password" name="password" required autocomplete="new-password" class="form-control" placeholder="Min 8 characters with letters & numbers">
        </div>
        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" class="form-control">
        </div>

        <button type="submit" class="btn-submit mb-3">
            <i class="fas fa-key me-1"></i> Reset Password
        </button>
    </form>

    <div class="d-flex justify-content-between pt-2 border-top small">
        <a href="{{ route('admin.password.forgot') }}" class="text-decoration-none fw-semibold" style="color: #144230;">Request New Code</a>
        <a href="{{ route('admin.login') }}" class="text-muted text-decoration-none">Back to Login</a>
    </div>
</div>
</body>
</html>
