<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>About Us | Senuka Tours — Personalized Sri Lanka Travel</title>
   <meta name="description" content="Senuka Tours offers personalized Sri Lanka tours, comfortable private transportation, airport transfers, and tailored island-wide travel experiences.">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="canonical" href="{{ route('about') }}">

   <!-- Open Graph -->
   <meta property="og:site_name" content="Senuka Tours">
   <meta property="og:type" content="website">
   <meta property="og:title" content="About Us | Senuka Tours — Discover Sri Lanka. Experience It Your Way.">
   <meta property="og:description" content="Travel with comfort and explore Sri Lanka with confidence through personalized journeys, private transportation, and friendly service.">
   <meta property="og:url" content="{{ route('about') }}">
   <meta property="og:image" content="{{ asset('assets/img/about/hero-sri-lanka.jpg') }}">

   <!-- Favicons -->
   <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
   <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
   <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
   <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
   <link rel="manifest" href="{{ asset('site.webmanifest') }}">

   <!-- CSS here -->
   <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v=6">

   <style>
      :root {
         --st-forest: #144230;
         --st-forest-dark: #0c2b1f;
         --st-forest-light: #1c5c43;
         --st-gold: #D2912A;
         --st-sage: #f4f8f5;
         --st-ink: #0f1f18;
         --st-muted: #55655e;
         --st-border: #dce5df;
      }

      /* Shared Section Typography */
      .st-eyebrow {
         display: inline-flex;
         align-items: center;
         gap: 8px;
         font-size: 13px;
         font-weight: 700;
         letter-spacing: 0.12em;
         text-transform: uppercase;
         color: var(--st-gold);
         margin-bottom: 14px;
      }
      .st-eyebrow::before {
         content: '';
         width: 24px;
         height: 2px;
         background: var(--st-gold);
         border-radius: 2px;
      }
      .st-heading {
         font-size: clamp(30px, 3.6vw, 44px);
         font-weight: 700;
         line-height: 1.18;
         letter-spacing: -0.02em;
         color: var(--st-ink);
         margin-bottom: 18px;
      }
      .st-lead {
         font-size: 17px;
         line-height: 1.78;
         color: var(--st-muted);
      }

      /* Buttons */
      .st-btn-primary {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 14px 30px;
         border-radius: 999px;
         background: var(--st-forest);
         color: #ffffff !important;
         font-size: 15px;
         font-weight: 600;
         text-decoration: none !important;
         border: 2px solid var(--st-forest);
         transition: all 0.25s ease;
      }
      .st-btn-primary:hover {
         background: var(--st-forest-light);
         border-color: var(--st-forest-light);
         transform: translateY(-2px);
         box-shadow: 0 12px 26px rgba(20, 66, 48, 0.28);
      }
      .st-btn-outline-light {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 14px 30px;
         border-radius: 999px;
         background: rgba(255, 255, 255, 0.1);
         backdrop-filter: blur(8px);
         color: #ffffff !important;
         font-size: 15px;
         font-weight: 600;
         text-decoration: none !important;
         border: 1.5px solid rgba(255, 255, 255, 0.6);
         transition: all 0.25s ease;
      }
      .st-btn-outline-light:hover {
         background: #ffffff;
         color: var(--st-forest-dark) !important;
         border-color: #ffffff;
         transform: translateY(-2px);
      }
      .st-btn-gold {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 14px 30px;
         border-radius: 999px;
         background: var(--st-gold);
         color: #ffffff !important;
         font-size: 15px;
         font-weight: 600;
         text-decoration: none !important;
         border: 2px solid var(--st-gold);
         transition: all 0.25s ease;
      }
      .st-btn-gold:hover {
         background: #be7f1f;
         border-color: #be7f1f;
         transform: translateY(-2px);
         box-shadow: 0 12px 26px rgba(210, 145, 42, 0.35);
      }
      .st-btn-whatsapp {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 14px 30px;
         border-radius: 999px;
         background: #25D366;
         color: #ffffff !important;
         font-size: 15px;
         font-weight: 600;
         text-decoration: none !important;
         border: 2px solid #25D366;
         transition: all 0.25s ease;
      }
      .st-btn-whatsapp:hover {
         background: #1ebe5d;
         border-color: #1ebe5d;
         transform: translateY(-2px);
         box-shadow: 0 12px 26px rgba(37, 211, 102, 0.36);
      }

      /* Section 1: Hero */
      .st-about-hero {
         position: relative;
         min-height: 640px;
         display: flex;
         align-items: center;
         padding: 130px 0 110px;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-about-hero::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(
            100deg,
            rgba(7, 16, 12, 0.78) 0%,
            rgba(7, 16, 12, 0.50) 52%,
            rgba(7, 16, 12, 0.18) 100%
         );
         z-index: 1;
      }
      .st-about-hero .container {
         position: relative;
         z-index: 2;
      }
      .st-hero-tagline {
         display: inline-flex;
         align-items: center;
         gap: 10px;
         padding: 8px 18px;
         border-radius: 999px;
         background: rgba(255, 255, 255, 0.12);
         border: 1px solid rgba(255, 255, 255, 0.26);
         backdrop-filter: blur(8px);
         color: #f6e7c6;
         font-size: 13.5px;
         font-weight: 600;
         letter-spacing: 0.04em;
         margin-bottom: 24px;
      }
      .st-hero-title {
         font-size: clamp(38px, 5.2vw, 64px);
         font-weight: 700;
         line-height: 1.09;
         letter-spacing: -0.025em;
         color: #ffffff;
         margin-bottom: 22px;
         max-width: 780px;
      }
      .st-hero-desc {
         font-size: 18px;
         line-height: 1.75;
         color: rgba(255, 255, 255, 0.9);
         max-width: 620px;
         margin-bottom: 34px;
      }
      .st-hero-meta {
         margin-top: 44px;
         padding-top: 26px;
         border-top: 1px solid rgba(255, 255, 255, 0.18);
         display: flex;
         flex-wrap: wrap;
         gap: 28px;
         color: rgba(255, 255, 255, 0.85);
         font-size: 14px;
      }
      .st-hero-meta span {
         display: inline-flex;
         align-items: center;
         gap: 9px;
      }
      .st-hero-meta i {
         color: var(--st-gold);
      }

      /* Section 2: Our Story */
      .st-section-pad {
         padding: 105px 0;
      }
      .st-story-media {
         position: relative;
         padding-bottom: 36px;
      }
      .st-story-main-img {
         width: 100%;
         height: 500px;
         object-fit: cover;
         border-radius: 20px;
         box-shadow: 0 22px 48px rgba(12, 43, 31, 0.14);
      }
      .st-story-inset {
         position: absolute;
         right: -18px;
         bottom: 0;
         width: 230px;
         background: #ffffff;
         padding: 10px;
         border-radius: 16px;
         box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
      }
      .st-story-inset img {
         width: 100%;
         height: 145px;
         object-fit: cover;
         border-radius: 10px;
         display: block;
      }
      .st-story-badge {
         display: inline-flex;
         align-items: center;
         gap: 12px;
         padding: 14px 20px;
         background: var(--st-sage);
         border: 1px solid var(--st-border);
         border-radius: 14px;
         margin-top: 26px;
      }
      .st-story-badge-icon {
         width: 44px;
         height: 44px;
         border-radius: 12px;
         background: var(--st-forest);
         color: #ffffff;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 18px;
         flex-shrink: 0;
      }

      /* Section 3: Our Approach */
      .st-approach-section {
         background: var(--st-sage);
      }
      .st-approach-img-wrap {
         position: relative;
         border-radius: 22px;
         overflow: hidden;
         box-shadow: 0 22px 48px rgba(12, 43, 31, 0.12);
      }
      .st-approach-img-wrap img {
         width: 100%;
         height: 460px;
         object-fit: cover;
         display: block;
      }
      .st-pillar-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 16px;
         padding: 22px 24px;
         display: flex;
         align-items: flex-start;
         gap: 16px;
         transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      }
      .st-pillar-card:hover {
         transform: translateY(-3px);
         border-color: #b7c9be;
         box-shadow: 0 12px 28px rgba(20, 66, 48, 0.08);
      }
      .st-pillar-icon {
         width: 46px;
         height: 46px;
         border-radius: 12px;
         background: #ebf5ef;
         color: var(--st-forest);
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 18px;
         flex-shrink: 0;
      }

      /* Section 4: Our Services */
      .st-service-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 18px;
         overflow: hidden;
         height: 100%;
         display: flex;
         flex-direction: column;
         box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
         transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
      }
      .st-service-card:hover {
         transform: translateY(-6px);
         border-color: #aec4b6;
         box-shadow: 0 20px 42px rgba(20, 66, 48, 0.13);
      }
      .st-service-thumb {
         position: relative;
         height: 215px;
         overflow: visible;
      }
      .st-service-thumb-clip {
         width: 100%;
         height: 100%;
         overflow: hidden;
      }
      .st-service-thumb-clip img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         display: block;
         transition: transform 0.5s ease;
      }
      .st-service-card:hover .st-service-thumb-clip img {
         transform: scale(1.06);
      }
      .st-service-icon-badge {
         position: absolute;
         left: 22px;
         bottom: -26px;
         z-index: 3;
         width: 54px;
         height: 54px;
         border-radius: 14px;
         background: var(--st-forest);
         color: #ffffff;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 20px;
         box-shadow: 0 10px 22px rgba(20, 66, 48, 0.28);
         border: 3px solid #ffffff;
      }
      .st-service-body {
         padding: 40px 24px 26px;
         flex: 1;
         display: flex;
         flex-direction: column;
      }
      .st-service-title {
         font-size: 20px;
         font-weight: 700;
         color: var(--st-ink);
         margin-bottom: 10px;
      }
      .st-service-desc {
         font-size: 15px;
         line-height: 1.68;
         color: var(--st-muted);
         margin-bottom: 0;
      }

      /* Section 5: Why Choose Senuka Tours */
      .st-why-section {
         background: var(--st-forest-dark);
         color: #ffffff;
         position: relative;
         overflow: hidden;
      }
      .st-why-banner {
         width: 100%;
         height: 360px;
         object-fit: cover;
         border-radius: 20px;
         border: 1px solid rgba(255, 255, 255, 0.12);
      }
      .st-why-card {
         background: rgba(255, 255, 255, 0.06);
         border: 1px solid rgba(255, 255, 255, 0.12);
         border-radius: 16px;
         padding: 26px 24px;
         height: 100%;
         transition: background 0.25s ease, transform 0.25s ease, border-color 0.25s ease;
      }
      .st-why-card:hover {
         background: rgba(255, 255, 255, 0.1);
         border-color: rgba(210, 145, 42, 0.55);
         transform: translateY(-4px);
      }
      .st-why-icon {
         width: 48px;
         height: 48px;
         border-radius: 12px;
         background: rgba(210, 145, 42, 0.16);
         color: #f3c46b;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 19px;
         margin-bottom: 18px;
      }
      .st-why-card h3 {
         font-size: 18px;
         font-weight: 600;
         color: #ffffff;
         margin-bottom: 8px;
      }
      .st-why-card p {
         font-size: 14.5px;
         line-height: 1.65;
         color: rgba(255, 255, 255, 0.78);
         margin-bottom: 0;
      }

      /* Section 6: Explore Sri Lanka Destinations */
      .st-dest-card {
         position: relative;
         border-radius: 20px;
         overflow: hidden;
         height: 420px;
         display: flex;
         align-items: flex-end;
         box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12);
      }
      .st-dest-card img {
         position: absolute;
         inset: 0;
         width: 100%;
         height: 100%;
         object-fit: cover;
         transition: transform 0.6s ease;
      }
      .st-dest-card:hover img {
         transform: scale(1.07);
      }
      .st-dest-card::after {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(180deg, rgba(10, 20, 16, 0.08) 25%, rgba(10, 20, 16, 0.86) 100%);
      }
      .st-dest-content {
         position: relative;
         z-index: 2;
         padding: 28px;
         width: 100%;
         color: #ffffff;
      }
      .st-dest-content h3 {
         font-size: 24px;
         font-weight: 700;
         color: #ffffff;
         margin-bottom: 8px;
      }
      .st-dest-content p {
         font-size: 14.5px;
         line-height: 1.6;
         color: rgba(255, 255, 255, 0.86);
         margin-bottom: 16px;
      }
      .st-dest-link {
         display: inline-flex;
         align-items: center;
         gap: 8px;
         font-size: 13.5px;
         font-weight: 600;
         color: #f6d591 !important;
         text-decoration: none !important;
         transition: gap 0.2s ease, color 0.2s ease;
      }
      .st-dest-link:hover {
         gap: 12px;
         color: #ffffff !important;
      }

      /* Section 7: Our Commitment */
      .st-commitment-section {
         background: var(--st-sage);
      }
      .st-commitment-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 24px;
         overflow: hidden;
         box-shadow: 0 20px 50px rgba(12, 43, 31, 0.08);
      }
      .st-commitment-photo {
         width: 100%;
         height: 100%;
         min-height: 440px;
         object-fit: cover;
         display: block;
      }
      .st-commitment-body {
         padding: 56px 52px;
      }
      .st-commitment-facts {
         margin-top: 28px;
         padding-top: 24px;
         border-top: 1px solid var(--st-border);
         display: grid;
         grid-template-columns: repeat(2, minmax(0, 1fr));
         gap: 16px;
      }
      .st-commitment-fact {
         display: flex;
         align-items: center;
         gap: 10px;
         font-size: 14.5px;
         font-weight: 600;
         color: var(--st-ink);
      }
      .st-commitment-fact i {
         color: var(--st-forest);
      }

      /* Section 8: Final CTA */
      .st-final-cta {
         position: relative;
         padding: 115px 0;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-final-cta::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(180deg, rgba(9, 20, 16, 0.72) 0%, rgba(9, 20, 16, 0.82) 100%);
      }
      .st-final-cta .container {
         position: relative;
         z-index: 2;
      }
      .st-final-cta h2 {
         font-size: clamp(32px, 4.2vw, 52px);
         font-weight: 700;
         color: #ffffff;
         margin-bottom: 18px;
         letter-spacing: -0.02em;
      }
      .st-final-cta p {
         font-size: 18px;
         line-height: 1.72;
         color: rgba(255, 255, 255, 0.88);
         max-width: 660px;
         margin: 0 auto 36px;
      }

      /* Responsive refinements */
      @media (max-width: 991.98px) {
         .st-about-hero {
            min-height: 540px;
            padding: 96px 0 84px;
         }
         .st-section-pad {
            padding: 76px 0;
         }
         .st-story-main-img {
            height: 380px;
         }
         .st-story-inset {
            right: 12px;
            width: 190px;
         }
         .st-approach-img-wrap img {
            height: 340px;
         }
         .st-commitment-body {
            padding: 36px 28px;
         }
         .st-commitment-photo {
            min-height: 300px;
         }
      }
      @media (max-width: 575.98px) {
         .st-story-media {
            padding-bottom: 0;
         }
         .st-story-inset {
            display: none;
         }
         .st-commitment-facts {
            grid-template-columns: 1fr;
         }
         .st-dest-card {
            height: 360px;
         }
         .st-final-cta {
            padding: 84px 0;
         }
      }
   </style>
</head>

<body>
   @php
      $destUrl = function (string $slug) use ($destinationSlugs) {
         return in_array($slug, $destinationSlugs ?? [], true)
            ? route('destinations.show', $slug)
            : route('destinations.index');
      };
   @endphp

   <!-- preloader-here start -->
   <div id="loading">
      <div class="loader">
         <div class="plane">
            <img src="{{ asset('assets/img/preloader/fly.png') }}" class="plane-img" alt="">
         </div>
         <div class="earth-wrapper">
            <div class="earth"></div>
         </div>
      </div>
   </div>
   <!-- preloader-here end -->

   <!-- back to top start -->
   <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn" aria-label="Back to top">
         <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
         </svg>
      </button>
   </div>
   <!-- back to top end -->

   <!-- tp-offcanvas start -->
   <div class="tp-offcanvas">
      <div class="tp-offcanvas-header mb-30">
         <div class="tp-offcanvas-logo">
            <a href="{{ route('home') }}"><img data-width="175" src="{{ asset('assets/img/logo/logo.png') }}?v=3" alt="Senuka Tours"></a>
         </div>
         <div class="tp-offcanvas-close">
            <button class="tp-offcanvas-close-button" aria-label="Close menu"><i class="fal fa-times"></i></button>
         </div>
      </div>
      <div class="tp-header-search p-relative mb-30">
         <form action="{{ route('tours.index') }}" method="GET">
            <input class="tp-input" type="text" name="search" placeholder="Search Sri Lanka tours...">
            <button class="tp-header-search-btn" type="submit" aria-label="Search tours">
               <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M5.64267 10.7857C8.48288 10.7857 10.7853 8.48318 10.7853 5.64286C10.7853 2.80254 8.48288 0.5 5.64267 0.5C2.80245 0.5 0.5 2.80254 0.5 5.64286C0.5 8.48318 2.80245 10.7857 5.64267 10.7857Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.5 12.5L9.92871 9.92857" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
               </svg>
            </button>
         </form>
      </div>
      <div class="tp-offcanvas-menu mb-40">
         <nav>
            <ul>
               <li><a href="{{ route('home') }}">Home</a></li>
               <li><a href="{{ route('tours.index') }}">Tours</a></li>
               <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
               <li><a href="{{ route('activities.index') }}">Activities</a></li>
               <li class="active"><a href="{{ route('about') }}">About Us</a></li>
               <li><a href="{{ route('blog.index') }}">Blog</a></li>
               <li><a href="{{ url('contact.html') }}">Contact</a></li>
            </ul>
         </nav>
      </div>
      <div class="tp-offcanvas-info mb-40">
         <h3 class="tp-offcanvas-title">Contact Senuka Tours</h3>
         <span><a href="tel:+94718075933">071 807 5933</a></span>
         <span><a href="mailto:info@senukatours.lk">info@senukatours.lk</a></span>
         <span><a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer">WhatsApp: 071 807 5933</a></span>
         <span>Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522</span>
      </div>
      <div class="tp-offcanvas-social">
         <h3 class="tp-offcanvas-title">Follow Us</h3>
         <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on Facebook">
            <i class="fab fa-facebook-f"></i>
         </a>
         <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on Instagram">
            <i class="fab fa-instagram"></i>
         </a>
         <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on TikTok">
            <i class="fab fa-tiktok"></i>
         </a>
      </div>
   </div>
   <div class="tp-offcanvas-overlay"></div>
   <!-- tp-offcanvas end -->

   <header class="tp-header-height">
      <!-- header-area-start -->
      <div id="header-sticky" class="tp-header-blur tp-header-area tp-header-lg-ptb">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-xl-7 col-6">
                  <div class="tp-header-left d-flex align-items-center">
                     <div class="tp-header-logo mr-60">
                        <a href="{{ route('home') }}">
                           <img width="190" src="{{ asset('assets/img/logo/logo.png') }}?v=3" alt="Senuka Tours">
                        </a>
                     </div>
                     <div class="tp-main-menu tp-menu-dropdown d-none d-xl-block">
                        <nav class="tp-mobile-menu-active">
                           <ul>
                              <li><a href="{{ route('home') }}">Home</a></li>
                              <li><a href="{{ route('tours.index') }}">Tours</a></li>
                              <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                              <li><a href="{{ route('activities.index') }}">Activities</a></li>
                              <li class="active"><a href="{{ route('about') }}">About Us</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ url('contact.html') }}">Contact</a></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
               <div class="col-xl-5 col-6">
                  <div class="tp-header-option d-flex align-items-center justify-content-end">
                     <div class="tp-header-search p-relative d-none d-xl-block">
                        <form action="{{ route('tours.index') }}" method="GET">
                           <div class="tp-header-typing-wrap">
                              <span class="typed-text"></span>
                              <div class="typed-strings d-none">
                                 <span>Ella</span>
                                 <span>Yala Safari</span>
                                 <span>Kandy</span>
                                 <span>Mirissa</span>
                                 <span>Nuwara Eliya</span>
                                 <span>Sigiriya</span>
                              </div>
                           </div>
                           <input class="tp-input" type="text" name="search" placeholder="Search for">
                           <button class="tp-header-search-btn" type="submit" aria-label="Search tours">
                              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M5.64267 10.7857C8.48288 10.7857 10.7853 8.48318 10.7853 5.64286C10.7853 2.80254 8.48288 0.5 5.64267 0.5C2.80245 0.5 0.5 2.80254 0.5 5.64286C0.5 8.48318 2.80245 10.7857 5.64267 10.7857Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M12.5 12.5L9.92871 9.92857" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </form>
                     </div>
                     <div class="tp-header-contact ml-10 d-none d-sm-block">
                        <a href="{{ route('contact.index') }}" class="st-header-cta">
                           <span>Plan a Trip</span>
                           <i class="fas fa-arrow-right"></i>
                        </a>
                     </div>
                     <div class="tp-header-toogle-wrapper d-xl-none ml-10">
                        <button class="tp-header-toogle" aria-label="Open menu">
                           <span></span>
                           <span></span>
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- header-area-end -->
   </header>

   <main>
      <!-- SECTION 1: HERO -->
      <section class="st-about-hero" style="background-image: url('{{ asset('assets/img/about/hero-sri-lanka.jpg') }}');">
         <div class="container">
            <div class="row">
               <div class="col-xl-9 col-lg-10">
                  <span class="st-hero-tagline wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".1s">
                     <i class="fas fa-compass"></i>
                     Travel with Comfort, Explore with Confidence.
                  </span>
                  <h1 class="st-hero-title wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".2s">
                     Discover Sri Lanka. Experience It Your Way.
                  </h1>
                  <p class="st-hero-desc wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".3s">
                     Explore the beauty of Sri Lanka through personalized journeys, comfortable private transportation and friendly service. From airport transfers to unforgettable island-wide adventures, we help make every journey special.
                  </p>
                  <div class="d-flex flex-wrap gap-3 wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".4s">
                     <a href="{{ route('tours.index') }}" class="st-btn-gold">
                        Explore Our Tours
                        <i class="fas fa-arrow-right"></i>
                     </a>
                     <a href="{{ url('contact.html') }}" class="st-btn-outline-light">
                        Contact Us
                     </a>
                  </div>
                  <div class="st-hero-meta wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".5s">
                     <span><i class="fas fa-shield-check"></i> Registered Company in Sri Lanka</span>
                     <span><i class="fas fa-map-marker-alt"></i> Based in Gokarella, Sri Lanka</span>
                     <span><i class="fas fa-route"></i> Personalized Island-Wide Journeys</span>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 2: COMPANY INTRODUCTION / OUR STORY -->
      <section class="st-section-pad bg-white">
         <div class="container">
            <div class="row align-items-center g-5">
               <div class="col-lg-6 wow fadeInLeft" data-wow-duration=".85s" data-wow-delay=".15s">
                  <div class="st-story-media">
                     <img
                        src="{{ asset('assets/img/breadcrumb/bg-9.jpg') }}"
                        alt="Scenic mountain landscapes and lush greenery across Sri Lanka"
                        class="st-story-main-img"
                        loading="lazy">
                     <div class="st-story-inset">
                        <img
                           src="{{ asset('assets/img/tour/07.jpg') }}"
                           alt="Ancient rock fortress and cultural landscape in Sri Lanka"
                           loading="lazy">
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 wow fadeInRight" data-wow-duration=".85s" data-wow-delay=".2s">
                  <span class="st-eyebrow">Our Story</span>
                  <h2 class="st-heading">A Journey Inspired by the Beauty of Sri Lanka</h2>
                  <p class="st-lead mb-3">
                     Senuka Tours was created from a passion for travel and a desire to share the beauty of Sri Lanka with visitors from around the world.
                  </p>
                  <p class="st-lead mb-3">
                     We believe every journey should be more than simply travelling from one destination to another. It should be comfortable, flexible and filled with memorable experiences.
                  </p>
                  <p class="st-lead mb-0">
                     From convenient airport transfers to personalized island-wide tours, we focus on making travel easier, more enjoyable and tailored to each traveller's interests.
                  </p>

                  <div class="st-story-badge">
                     <span class="st-story-badge-icon">
                        <i class="fas fa-landmark"></i>
                     </span>
                     <div>
                        <div class="fw-bold" style="color: var(--st-ink); font-size: 15px;">Senuka Tours — Registered in Sri Lanka</div>
                        <div class="small" style="color: var(--st-muted);">Gokarella, Sri Lanka · Dedicated English-speaking travel support</div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 3: OUR APPROACH -->
      <section class="st-section-pad st-approach-section">
         <div class="container">
            <div class="row align-items-center g-5">
               <div class="col-lg-6 order-2 order-lg-1 wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".15s">
                  <span class="st-eyebrow">Our Approach</span>
                  <h2 class="st-heading">Travel Designed Around You</h2>
                  <p class="st-lead mb-3">
                     Every traveller has different interests, expectations and ideas of the perfect holiday. That's why we believe travel should never feel like a one-size-fits-all experience.
                  </p>
                  <p class="st-lead mb-4">
                     At Senuka Tours, we focus on personalized travel arrangements, flexible itineraries and friendly assistance to help visitors discover Sri Lanka at their own pace.
                  </p>

                  <div class="d-flex flex-column gap-3">
                     <div class="st-pillar-card">
                        <span class="st-pillar-icon"><i class="fas fa-sliders-h"></i></span>
                        <div>
                           <h3 class="h6 fw-bold mb-1" style="color: var(--st-ink);">Tailored to Your Pace</h3>
                           <p class="mb-0 small" style="color: var(--st-muted); line-height: 1.65;">
                              Whether you prefer unhurried scenic stops or an active island itinerary, your schedule adapts to what matters most to you.
                           </p>
                        </div>
                     </div>
                     <div class="st-pillar-card">
                        <span class="st-pillar-icon"><i class="fas fa-hands-helping"></i></span>
                        <div>
                           <h3 class="h6 fw-bold mb-1" style="color: var(--st-ink);">Friendly, Personal Assistance</h3>
                           <p class="mb-0 small" style="color: var(--st-muted); line-height: 1.65;">
                              Clear communication in English and attentive local support from your first inquiry through the end of your Sri Lanka journey.
                           </p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 order-1 order-lg-2 wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".25s">
                  <div class="st-approach-img-wrap">
                     <img
                        src="{{ asset('assets/img/blog/three/thumb-3.jpg') }}"
                        alt="Travellers admiring panoramic mountain scenery in Sri Lanka's hill country"
                        loading="lazy">
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 4: OUR SERVICES -->
      <section class="st-section-pad bg-white">
         <div class="container">
            <div class="row justify-content-center text-center mb-5">
               <div class="col-lg-7">
                  <span class="st-eyebrow">Our Services</span>
                  <h2 class="st-heading">Making Every Journey Easier</h2>
                  <p class="st-lead mb-0">
                     Thoughtfully arranged private transportation and tailored travel experiences designed to help you explore Sri Lanka smoothly and comfortably.
                  </p>
               </div>
            </div>

            <div class="row g-4 justify-content-center">
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".1s">
                  <div class="st-service-card">
                     <div class="st-service-thumb">
                        <div class="st-service-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/private-transportation.jpg') }}" alt="Comfortable private touring minivan driving through scenic Sri Lankan tea hills" loading="lazy">
                        </div>
                        <span class="st-service-icon-badge"><i class="fas fa-car-side"></i></span>
                     </div>
                     <div class="st-service-body">
                        <h3 class="st-service-title">Private Tourist Transportation</h3>
                        <p class="st-service-desc">
                           Travel comfortably across Sri Lanka with private transportation arranged around your journey.
                        </p>
                     </div>
                  </div>
               </div>

               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".15s">
                  <div class="st-service-card">
                     <div class="st-service-thumb">
                        <div class="st-service-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/airport-transfers.jpg') }}" alt="Private airport transfer vehicle welcoming travellers at a Sri Lankan airport" loading="lazy">
                        </div>
                        <span class="st-service-icon-badge"><i class="fas fa-plane-arrival"></i></span>
                     </div>
                     <div class="st-service-body">
                        <h3 class="st-service-title">Airport Transfers</h3>
                        <p class="st-service-desc">
                           Enjoy convenient transportation between the airport and your chosen destination.
                        </p>
                     </div>
                  </div>
               </div>

               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="st-service-card">
                     <div class="st-service-thumb">
                        <div class="st-service-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/customized-tours.jpg') }}" alt="Travellers enjoying a customized Sri Lanka scenic hill-country tour" loading="lazy">
                        </div>
                        <span class="st-service-icon-badge"><i class="fas fa-suitcase-rolling"></i></span>
                     </div>
                     <div class="st-service-body">
                        <h3 class="st-service-title">Customized Tour Packages</h3>
                        <p class="st-service-desc">
                           Explore Sri Lanka with travel experiences arranged around your interests and preferences.
                        </p>
                     </div>
                  </div>
               </div>

               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".25s">
                  <div class="st-service-card">
                     <div class="st-service-thumb">
                        <div class="st-service-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/itinerary-planning.jpg') }}" alt="Personalized Sri Lanka itinerary planning with map, notebook, and Ceylon tea" loading="lazy">
                        </div>
                        <span class="st-service-icon-badge"><i class="fas fa-route"></i></span>
                     </div>
                     <div class="st-service-body">
                        <h3 class="st-service-title">Personalized Itinerary Planning</h3>
                        <p class="st-service-desc">
                           Plan your journey with flexible itineraries designed around the destinations you want to explore.
                        </p>
                     </div>
                  </div>
               </div>

               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".3s">
                  <div class="st-service-card">
                     <div class="st-service-thumb">
                        <div class="st-service-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/multi-day-tours.jpg') }}" alt="Scenic coastal road in Sri Lanka for multi-day island-wide tours" loading="lazy">
                        </div>
                        <span class="st-service-icon-badge"><i class="fas fa-map-marked-alt"></i></span>
                     </div>
                     <div class="st-service-body">
                        <h3 class="st-service-title">Multi-Day Tours</h3>
                        <p class="st-service-desc">
                           Discover more of Sri Lanka through thoughtfully arranged journeys across multiple destinations.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 5: WHY CHOOSE SENUKA TOURS? -->
      <section class="st-section-pad st-why-section">
         <div class="container">
            <div class="row align-items-end g-4 mb-5">
               <div class="col-lg-7">
                  <span class="st-eyebrow">Why Choose Senuka Tours</span>
                  <h2 class="st-heading text-white mb-3">The Difference Is in the Journey</h2>
               </div>
               <div class="col-lg-5">
                  <p class="mb-0" style="color: rgba(255,255,255,0.8); font-size: 16px; line-height: 1.7;">
                     We focus on the practical details that make travelling across Sri Lanka relaxed, seamless, and genuinely enjoyable.
                  </p>
               </div>
            </div>

            <div class="row g-4 mb-5">
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".1s">
                  <div class="st-why-card">
                     <span class="st-why-icon"><i class="fas fa-heart"></i></span>
                     <h3>Personalized Travel Experiences</h3>
                     <p>Every trip is shaped around your travel style, interests, and the places you are most excited to experience.</p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".15s">
                  <div class="st-why-card">
                     <span class="st-why-icon"><i class="fas fa-calendar-alt"></i></span>
                     <h3>Flexible Travel Itineraries</h3>
                     <p>Enjoy routes and daily pacing that adjust naturally to your preferences without feeling rushed.</p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="st-why-card">
                     <span class="st-why-icon"><i class="fas fa-car"></i></span>
                     <h3>Comfortable Private Transportation</h3>
                     <p>Relax in private transport dedicated to your group as you travel from highlands to coastal towns.</p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".25s">
                  <div class="st-why-card">
                     <span class="st-why-icon"><i class="fas fa-globe-asia"></i></span>
                     <h3>Island-Wide Travel Arrangements</h3>
                     <p>Seamless coordination across Sri Lanka's cultural sites, misty mountains, wildlife parks, and beaches.</p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".3s">
                  <div class="st-why-card">
                     <span class="st-why-icon"><i class="fas fa-smile"></i></span>
                     <h3>Friendly and Helpful Service</h3>
                     <p>Warm Sri Lankan hospitality with clear communication and responsive assistance whenever you need it.</p>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".35s">
                  <div class="st-why-card">
                     <span class="st-why-icon"><i class="fas fa-plane-departure"></i></span>
                     <h3>Convenient Airport Transfers</h3>
                     <p>Smooth, reliable pickup and drop-off between the airport and your hotel or next destination.</p>
                  </div>
               </div>
            </div>

            <div class="wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".2s">
               <img
                  src="{{ asset('assets/img/breadcrumb/bg-3.jpg') }}"
                  alt="Scenic Sri Lankan travel route surrounded by tropical nature"
                  class="st-why-banner"
                  loading="lazy">
            </div>
         </div>
      </section>

      <!-- SECTION 6: EXPLORE THE BEAUTY OF SRI LANKA -->
      <section class="st-section-pad bg-white">
         <div class="container">
            <div class="row align-items-end justify-content-between g-4 mb-5">
               <div class="col-lg-7">
                  <span class="st-eyebrow">Explore the Beauty of Sri Lanka</span>
                  <h2 class="st-heading">From the Mountains to the Coast</h2>
                  <p class="st-lead mb-0">
                     Discover the incredible diversity of Sri Lanka, from misty mountain landscapes and ancient cultural landmarks to golden beaches and unforgettable wildlife experiences.
                  </p>
               </div>
               <div class="col-lg-auto">
                  <a href="{{ route('destinations.index') }}" class="st-btn-primary">
                     View All Destinations
                     <i class="fas fa-arrow-right"></i>
                  </a>
               </div>
            </div>

            <div class="row g-4">
               <div class="col-lg-6 wow fadeInUp" data-wow-duration=".75s" data-wow-delay=".1s">
                  <div class="st-dest-card">
                     <img src="{{ asset('assets/img/tour/02.jpg') }}" alt="Nine Arch Bridge and green hills in Ella, Sri Lanka" loading="lazy">
                     <div class="st-dest-content">
                        <h3>Ella</h3>
                        <p>Nine Arch Bridge, Little Adam's Peak and Ravana Falls.</p>
                        <a href="{{ $destUrl('ella') }}" class="st-dest-link">
                           Explore Ella <i class="fas fa-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>

               <div class="col-lg-6 wow fadeInUp" data-wow-duration=".75s" data-wow-delay=".18s">
                  <div class="st-dest-card">
                     <img src="{{ asset('assets/img/tour/03.jpg') }}" alt="Wildlife and natural scenery in Yala National Park, Sri Lanka" loading="lazy">
                     <div class="st-dest-content">
                        <h3>Yala</h3>
                        <p>Wildlife and natural landscapes of Yala National Park.</p>
                        <a href="{{ $destUrl('yala') }}" class="st-dest-link">
                           Explore Yala <i class="fas fa-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>

               <div class="col-lg-6 wow fadeInUp" data-wow-duration=".75s" data-wow-delay=".24s">
                  <div class="st-dest-card">
                     <img src="{{ asset('assets/img/tour/04.jpg') }}" alt="Southern Coast beaches of Mirissa, Galle Fort, and Bentota in Sri Lanka" loading="lazy">
                     <div class="st-dest-content">
                        <h3>Southern Coast</h3>
                        <p>Mirissa, Galle Fort, Bentota and beautiful beaches.</p>
                        <a href="{{ $destUrl('mirissa-galle') }}" class="st-dest-link">
                           Explore Southern Coast <i class="fas fa-arrow-right"></i>
                        </a>
                     </div>
                  </div>
               </div>

               <div class="col-lg-6 wow fadeInUp" data-wow-duration=".75s" data-wow-delay=".3s">
                  <div class="st-dest-card">
                     <img src="{{ asset('assets/img/tour/05.jpg') }}" alt="Tea plantations and misty highlands of Kandy and Nuwara Eliya, Sri Lanka" loading="lazy">
                     <div class="st-dest-content">
                        <h3>Kandy and Nuwara Eliya</h3>
                        <p>The Temple of the Tooth, tea plantations and mountain scenery.</p>
                        <div class="d-flex flex-wrap gap-4">
                           <a href="{{ $destUrl('kandy') }}" class="st-dest-link">
                              Explore Kandy <i class="fas fa-arrow-right"></i>
                           </a>
                           <a href="{{ $destUrl('nuwara-eliya') }}" class="st-dest-link">
                              Explore Nuwara Eliya <i class="fas fa-arrow-right"></i>
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 7: OUR COMMITMENT -->
      <section class="st-section-pad st-commitment-section">
         <div class="container">
            <div class="st-commitment-card wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".15s">
               <div class="row g-0 align-items-stretch">
                  <div class="col-lg-5">
                     <img
                        src="{{ asset('assets/img/breadcrumb/bg-4.jpg') }}"
                        alt="Golden coastal horizon and serene Sri Lankan scenery"
                        class="st-commitment-photo"
                        loading="lazy">
                  </div>
                  <div class="col-lg-7 d-flex align-items-center">
                     <div class="st-commitment-body">
                        <span class="st-eyebrow">Our Commitment</span>
                        <h2 class="st-heading">Your Journey Matters to Us</h2>
                        <p class="st-lead mb-3">
                           Our goal is to provide comfortable, reliable and personalized travel experiences while sharing the natural beauty, culture and hospitality of Sri Lanka.
                        </p>
                        <p class="st-lead mb-0">
                           We are working towards becoming a trusted travel partner for visitors from around the world, with a focus on friendly service, flexible travel arrangements and memorable journeys.
                        </p>

                        <div class="st-commitment-facts">
                           <div class="st-commitment-fact">
                              <i class="fas fa-check-circle"></i>
                              <span>Registered Company in Sri Lanka</span>
                           </div>
                           <div class="st-commitment-fact">
                              <i class="fas fa-check-circle"></i>
                              <span>Flexible, Personal Arrangements</span>
                           </div>
                           <div class="st-commitment-fact">
                              <i class="fas fa-check-circle"></i>
                              <span>Private Island-Wide Transport</span>
                           </div>
                           <div class="st-commitment-fact">
                              <i class="fas fa-check-circle"></i>
                              <span>Direct WhatsApp &amp; Phone Support</span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 8: FINAL CALL TO ACTION -->
      <section class="st-final-cta text-center" style="background-image: url('{{ asset('assets/img/breadcrumb/bg-15.jpg') }}');">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-9 col-lg-10 wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".15s">
                  <span class="st-eyebrow justify-content-center" style="color: #f6d591;">Start Planning Today</span>
                  <h2>Ready to Discover Sri Lanka?</h2>
                  <p>
                     Whether you're planning a relaxing coastal escape, a scenic mountain adventure or a journey across the island, let us help you plan your next experience.
                  </p>
                  <div class="d-flex flex-wrap justify-content-center gap-3">
                     <a href="{{ route('tours.index') }}" class="st-btn-gold">
                        Explore Our Tours
                        <i class="fas fa-arrow-right"></i>
                     </a>
                     <a href="{{ url('contact.html') }}" class="st-btn-outline-light">
                        Contact Us
                     </a>
                     <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" class="st-btn-whatsapp">
                        <i class="fab fa-whatsapp"></i>
                        Chat on WhatsApp
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </main>

   <footer>
      <div class="tp-footer-area tp-footer-two z-index-2">
         <div class="container">
            <div class="tp-footer-widget-wrap pt-95 pb-70">
               <div class="row">
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-12">
                     <div class="tp-footer-widget tp-footer-col-1 mb-30">
                        <div class="tp-footer-logo mb-20">
                           <a href="{{ route('home') }}">
                              <img width="195" src="{{ asset('assets/img/logo/logo.png') }}?v=3" alt="Senuka Tours">
                           </a>
                        </div>
                        <p class="tp-footer-dec mb-25">
                           Senuka Tours arranges personalized Sri Lanka journeys, private tourist transportation, and convenient airport transfers across the island.
                        </p>
                        <div class="tp-footer-social">
                           <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                              <i class="fab fa-facebook-f"></i>
                           </a>
                           <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                              <i class="fab fa-instagram"></i>
                           </a>
                           <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                              <i class="fab fa-tiktok"></i>
                           </a>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-2 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Company</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="{{ route('about') }}">About Us</a></li>
                              <li><a href="{{ route('tours.index') }}">Tours</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ url('contact.html') }}">Contact</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-3 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Explore</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                              <li><a href="{{ route('activities.index') }}">Activities</a></li>
                              <li><a href="{{ url('faq.html') }}">FAQ</a></li>
                              <li><a href="{{ url('privacy-policy.html') }}">Privacy Policy</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-12">
                     <div class="tp-footer-widget tp-footer-col-5 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Contact</h3>
                        <div class="tp-footer-contact">
                           <p class="location mb-15" style="line-height: 1.6;">
                              Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522
                           </p>
                           <span class="support d-block mb-5">Phone &amp; WhatsApp :</span>
                           <a href="tel:+94718075933" class="phone d-block mb-10">071 807 5933</a>
                           <a href="mailto:info@senukatours.lk" class="d-block mb-10 small fw-semibold" style="color: #144230; text-decoration: none;">
                              <i class="fas fa-envelope me-1"></i> info@senukatours.lk
                           </a>
                           <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" class="small fw-semibold" style="color: #144230; text-decoration: none;">
                              <i class="fab fa-whatsapp me-1" style="color: #25D366;"></i> Message on WhatsApp
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tp-copyright-wrap pt-25 pb-20">
               <div class="row align-items-center">
                  <div class="col-md-6">
                     <div class="tp-copyright-text">
                        <p class="tp-ff-inter mb-5">&copy; {{ date('Y') }} <a href="{{ route('home') }}">Senuka Tours</a>. All rights reserved.</p>
                     </div>
                  </div>
                  <div class="col-md-6 text-md-end">
                     <p class="tp-ff-inter mb-5 small" style="color: #55655e;">Registered Company in Sri Lanka</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </footer>

   <!-- JS here -->
   <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
   <script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
   <script src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
   <script src="{{ asset('assets/js/magnific-popup.js') }}"></script>
   <script src="{{ asset('assets/js/typed.js') }}"></script>
   <script src="{{ asset('assets/js/wow.min.js') }}"></script>
   <script src="{{ asset('assets/js/main.js') }}"></script>
   @include('partials.whatsapp-float')
</body>

</html>
