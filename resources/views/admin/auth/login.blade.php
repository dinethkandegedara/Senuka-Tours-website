<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Administration Login - Senuka Tours Control Center</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">

    <style>
        :root {
            --primary: #144230;
            --primary-light: #1c5c43;
            --accent-gold: #D2912A;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0c2b1f 0%, #144230 50%, #081e15 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }

        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 440px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--accent-gold), var(--primary));
        }

        .login-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-brand img {
            max-height: 64px;
            margin-bottom: 14px;
        }

        .login-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border: 1px solid #d1d5db !important;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-check-input {
            border: 1px solid #cbd5e1 !important;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(20, 66, 48, 0.10) !important;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 0.95rem;
            z-index: 5;
        }

        .form-control-custom {
            padding: 11px 14px 11px 40px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.92rem;
            width: 100%;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(20, 66, 48, 0.15);
            outline: none;
        }

        .btn-submit {
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            transition: background 0.2s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: var(--primary-light);
            color: #ffffff;
        }

        .security-badge {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.75rem;
            color: #9ca3af;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-brand">
        <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Senuka Tours">
        <h2 class="login-title">Control Center</h2>
        <p class="login-subtitle">Private Administrator Authentication</p>
    </div>

    @if(session('info'))
        <div class="alert alert-info py-2 fs-7 mb-3">
            <i class="fas fa-info-circle me-1"></i> {{ session('info') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning py-2 fs-7 mb-3">
            <i class="fas fa-exclamation-triangle me-1"></i> {{ session('warning') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2 fs-7 mb-3">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Administrator Email</label>
            <div class="input-group-custom">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-control-custom" placeholder="admin@senukatours.com">
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" required autocomplete="current-password" class="form-control-custom" placeholder="••••••••">
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label fs-7" for="remember" style="color: #4b5563;">
                    Keep me signed in
                </label>
            </div>
            <a href="{{ route('admin.password.forgot') }}" class="fs-7 fw-semibold text-decoration-none" style="color: #144230;">
                Forgot password?
            </a>
        </div>

        @include('partials.recaptcha-v2')

        <button type="submit" class="btn-submit">
            Continue to 2-Step Verification <i class="fas fa-arrow-right ms-1"></i>
        </button>
    </form>

    <div class="security-badge">
        <i class="fas fa-shield-check text-success"></i>
        <span>Encrypted Session • Rate-Limited Authentication</span>
    </div>
</div>

</body>
</html>
