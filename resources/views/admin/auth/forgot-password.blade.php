<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot Password - Senuka Tours Control Center</title>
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
        <h2 class="h4 fw-bold mb-1">Reset Admin Password</h2>
        <p class="small text-muted mb-0">Step 1 of 2: Enter your administrator email to receive a 6-digit verification code.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2 small mb-3"><i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.password.forgot.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Administrator Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" placeholder="admin@senukatours.lk">
        </div>

        @include('partials.recaptcha-v2')

        <button type="submit" class="btn-submit mb-3">
            Send 6-Digit Reset Code <i class="fas fa-paper-plane ms-1"></i>
        </button>
    </form>

    <div class="text-center pt-2 border-top small">
        <a href="{{ route('admin.login') }}" class="text-decoration-none fw-semibold" style="color: #144230;">
            <i class="fas fa-arrow-left me-1"></i> Back to Control Center Login
        </a>
    </div>
</div>
</body>
</html>
