<!doctype html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Page Not Found (404) | Senuka Tours</title>
   <meta name="robots" content="noindex, follow">
   <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
   <style>
      body {
         background: #f4f8f5;
         color: #0f1f18;
         min-height: 100vh;
         display: flex;
         align-items: center;
         justify-content: center;
         font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
         padding: 24px;
      }
      .st-404-card {
         max-width: 580px;
         width: 100%;
         background: #ffffff;
         border: 1px solid #d5e0d9;
         border-radius: 22px;
         padding: 48px 36px;
         text-align: center;
         box-shadow: 0 18px 44px rgba(12, 43, 31, 0.08);
      }
      .st-404-code {
         font-size: 76px;
         font-weight: 800;
         line-height: 1;
         color: #144230;
         letter-spacing: -0.04em;
         margin-bottom: 12px;
      }
      .st-btn {
         display: inline-flex;
         align-items: center;
         gap: 8px;
         padding: 12px 24px;
         border-radius: 999px;
         font-weight: 600;
         font-size: 14.5px;
         text-decoration: none;
         transition: all 0.2s ease;
      }
      .st-btn-primary {
         background: #144230;
         color: #ffffff;
      }
      .st-btn-primary:hover {
         background: #D2912A;
         color: #ffffff;
      }
      .st-btn-outline {
         background: #ffffff;
         color: #144230;
         border: 1.5px solid #144230;
      }
      .st-btn-outline:hover {
         background: #144230;
         color: #ffffff;
      }
   </style>
</head>
<body>
   <main class="st-404-card">
      <a href="{{ route('home') }}" class="d-inline-block mb-4">
         <img src="{{ asset('assets/img/logo/logo.png') }}?v=3" alt="Senuka Tours" width="180">
      </a>
      <div class="st-404-code">404</div>
      <h1 class="h3 fw-bold mb-3">We Couldn't Find That Page</h1>
      <p class="text-muted mb-4" style="line-height: 1.7;">
         The page you are looking for may have been moved or no longer exists. Explore our Sri Lanka tours or contact us directly and we will help you find what you need.
      </p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
         <a href="{{ route('home') }}" class="st-btn st-btn-primary">
            <i class="fas fa-home"></i> Back to Home
         </a>
         <a href="{{ route('tours.index') }}" class="st-btn st-btn-outline">
            Explore Tours
         </a>
         <a href="{{ route('contact.index') }}" class="st-btn st-btn-outline">
            Contact Us
         </a>
      </div>
   </main>
</body>
</html>
