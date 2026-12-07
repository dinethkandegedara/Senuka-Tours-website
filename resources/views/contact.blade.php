<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Contact Us | Senuka Tours — Plan Your Sri Lankan Journey</title>
   <meta name="description" content="Get in touch with Senuka Tours in Gokarella, Sri Lanka for personalized tours, private tourist transportation, airport transfers, and tailored itineraries.">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="canonical" href="{{ route('contact.index') }}">

   <!-- Open Graph -->
   <meta property="og:site_name" content="Senuka Tours">
   <meta property="og:type" content="website">
   <meta property="og:title" content="Contact Us | Senuka Tours — Let's Plan Your Sri Lankan Journey">
   <meta property="og:description" content="Have a question, planning a trip or looking for comfortable transportation across Sri Lanka? Contact Senuka Tours today.">
   <meta property="og:url" content="{{ route('contact.index') }}">
   <meta property="og:image" content="{{ asset('assets/img/contact/hero-contact.jpg') }}">

   <!-- Favicons -->
   <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
   <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
   <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
   <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
   <link rel="manifest" href="{{ asset('site.webmanifest') }}">

   <!-- CSS here -->
   <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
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
         --st-border: #d5e0d9;
      }

      .st-eyebrow {
         display: inline-flex;
         align-items: center;
         gap: 8px;
         font-size: 13px;
         font-weight: 700;
         letter-spacing: 0.12em;
         text-transform: uppercase;
         color: var(--st-gold);
         margin-bottom: 12px;
      }
      .st-eyebrow::before {
         content: '';
         width: 24px;
         height: 2px;
         background: var(--st-gold);
         border-radius: 2px;
      }
      .st-heading {
         font-size: clamp(28px, 3.4vw, 42px);
         font-weight: 700;
         line-height: 1.18;
         letter-spacing: -0.02em;
         color: var(--st-ink);
         margin-bottom: 16px;
      }
      .st-lead {
         font-size: 16.5px;
         line-height: 1.75;
         color: var(--st-muted);
      }
      .st-section-pad {
         padding: 96px 0;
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
         cursor: pointer;
      }
      .st-btn-primary:hover:not(:disabled) {
         background: var(--st-forest-light);
         border-color: var(--st-forest-light);
         transform: translateY(-2px);
         box-shadow: 0 12px 24px rgba(20, 66, 48, 0.26);
      }
      .st-btn-primary:disabled {
         opacity: 0.75;
         cursor: not-allowed;
      }
      .st-btn-whatsapp {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 9px;
         padding: 12px 22px;
         border-radius: 999px;
         background: #25D366;
         color: #ffffff !important;
         font-size: 14px;
         font-weight: 600;
         text-decoration: none !important;
         border: 2px solid #25D366;
         transition: all 0.25s ease;
      }
      .st-btn-whatsapp:hover {
         background: #1ebe5d;
         border-color: #1ebe5d;
         transform: translateY(-2px);
         box-shadow: 0 10px 22px rgba(37, 211, 102, 0.34);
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
      }

      /* Section 1: Hero */
      .st-contact-hero {
         position: relative;
         min-height: 460px;
         display: flex;
         align-items: center;
         padding: 110px 0 96px;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-contact-hero::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(
            105deg,
            rgba(0, 0, 0, 0.76) 0%,
            rgba(0, 0, 0, 0.48) 56%,
            rgba(0, 0, 0, 0.22) 100%
         );
         z-index: 1;
      }
      .st-contact-hero .container {
         position: relative;
         z-index: 2;
      }
      .st-breadcrumb-nav {
         display: inline-flex;
         align-items: center;
         gap: 10px;
         padding: 7px 16px;
         border-radius: 999px;
         background: rgba(255, 255, 255, 0.12);
         border: 1px solid rgba(255, 255, 255, 0.24);
         backdrop-filter: blur(8px);
         font-size: 13.5px;
         color: rgba(255, 255, 255, 0.88);
         margin-bottom: 22px;
      }
      .st-breadcrumb-nav a {
         color: #f6d591;
         text-decoration: none;
         font-weight: 600;
      }
      .st-breadcrumb-nav a:hover {
         color: #ffffff;
      }
      .st-contact-hero h1 {
         font-size: clamp(34px, 4.6vw, 56px);
         font-weight: 700;
         line-height: 1.12;
         letter-spacing: -0.025em;
         color: #ffffff;
         margin-bottom: 18px;
         max-width: 720px;
      }
      .st-contact-hero p {
         font-size: 17.5px;
         line-height: 1.75;
         color: rgba(255, 255, 255, 0.9);
         max-width: 640px;
         margin-bottom: 0;
      }

      /* Section 2: Contact Info Cards */
      .st-info-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 18px;
         padding: 30px 24px;
         height: 100%;
         display: flex;
         flex-direction: column;
         box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
         transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      }
      .st-info-card:hover {
         transform: translateY(-5px);
         border-color: #a8c0b1;
         box-shadow: 0 18px 36px rgba(20, 66, 48, 0.11);
      }
      .st-info-icon {
         width: 54px;
         height: 54px;
         border-radius: 14px;
         background: #ebf5ef;
         color: var(--st-forest);
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 21px;
         margin-bottom: 20px;
      }
      .st-info-icon.wa {
         background: #e8faef;
         color: #16a34a;
      }
      .st-info-card h3 {
         font-size: 19px;
         font-weight: 700;
         color: var(--st-ink);
         margin-bottom: 8px;
      }
      .st-info-value {
         font-size: 15.5px;
         line-height: 1.6;
         color: var(--st-muted);
         margin-bottom: 18px;
      }
      .st-info-action {
         margin-top: auto;
      }
      .st-info-link {
         display: inline-flex;
         align-items: center;
         gap: 7px;
         font-size: 14.5px;
         font-weight: 600;
         color: var(--st-forest) !important;
         text-decoration: none !important;
      }
      .st-info-link:hover {
         color: var(--st-gold) !important;
      }
      .st-social-pills {
         display: flex;
         flex-wrap: wrap;
         gap: 10px;
      }
      .st-social-pill {
         display: inline-flex;
         align-items: center;
         gap: 7px;
         padding: 8px 14px;
         border-radius: 999px;
         background: var(--st-sage);
         border: 1px solid var(--st-border);
         color: var(--st-ink) !important;
         font-size: 13.5px;
         font-weight: 600;
         text-decoration: none !important;
         transition: all 0.2s ease;
      }
      .st-social-pill:hover {
         background: var(--st-forest);
         border-color: var(--st-forest);
         color: #ffffff !important;
      }

      /* Section 3: Main Contact Form */
      .st-form-section {
         background: var(--st-sage);
      }
      .st-form-intro-card {
         background: var(--st-forest-dark);
         color: #ffffff;
         border-radius: 22px;
         overflow: hidden;
         height: 100%;
         display: flex;
         flex-direction: column;
         box-shadow: 0 20px 44px rgba(12, 43, 31, 0.14);
      }
      .st-form-intro-photo {
         width: 100%;
         height: 270px;
         object-fit: cover;
         display: block;
      }
      .st-form-intro-body {
         padding: 34px 30px;
         flex: 1;
         display: flex;
         flex-direction: column;
      }
      .st-form-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 22px;
         padding: 40px 38px;
         box-shadow: 0 18px 44px rgba(15, 23, 42, 0.07);
      }
      .st-form-label {
         display: block;
         font-size: 14px;
         font-weight: 600;
         color: var(--st-ink);
         margin-bottom: 7px;
      }
      .st-form-control,
      .st-form-select {
         width: 100%;
         padding: 12px 15px;
         border: 1.5px solid #cbd5e1 !important;
         border-radius: 10px;
         font-size: 15px;
         color: var(--st-ink);
         background-color: #ffffff;
         transition: border-color 0.2s ease, box-shadow 0.2s ease;
      }
      .st-form-control:focus,
      .st-form-select:focus {
         outline: none;
         border-color: var(--st-forest) !important;
         box-shadow: 0 0 0 3px rgba(20, 66, 48, 0.14);
      }
      .st-form-control.is-invalid,
      .st-form-select.is-invalid {
         border-color: #dc2626 !important;
      }
      .st-honeypot {
         position: absolute;
         left: -9999px;
         width: 1px;
         height: 1px;
         overflow: hidden;
      }

      /* Map Section */
      .st-map-card {
         border-radius: 22px;
         overflow: hidden;
         border: 1px solid var(--st-border);
         box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
      }
      .st-map-frame {
         width: 100%;
         height: 410px;
         border: 0;
         display: block;
      }

      /* Highlights Cards (with non-clipped overlapping icons) */
      .st-highlight-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 18px;
         overflow: hidden;
         height: 100%;
         display: flex;
         flex-direction: column;
         box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
         transition: transform 0.25s ease, box-shadow 0.25s ease;
      }
      .st-highlight-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 18px 36px rgba(20, 66, 48, 0.12);
      }
      .st-highlight-thumb {
         position: relative;
         height: 205px;
         overflow: visible;
      }
      .st-highlight-thumb-clip {
         width: 100%;
         height: 100%;
         overflow: hidden;
      }
      .st-highlight-thumb-clip img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         display: block;
         transition: transform 0.45s ease;
      }
      .st-highlight-card:hover .st-highlight-thumb-clip img {
         transform: scale(1.05);
      }
      .st-highlight-badge {
         position: absolute;
         left: 22px;
         bottom: -24px;
         z-index: 3;
         width: 50px;
         height: 50px;
         border-radius: 13px;
         background: var(--st-forest);
         color: #ffffff;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 19px;
         border: 3px solid #ffffff;
         box-shadow: 0 10px 20px rgba(20, 66, 48, 0.25);
      }
      .st-highlight-body {
         padding: 38px 24px 26px;
         flex: 1;
      }

      /* FAQ Accordion */
      .st-faq-accordion .accordion-item {
         border: 1px solid var(--st-border);
         border-radius: 14px !important;
         overflow: hidden;
         margin-bottom: 14px;
         background: #ffffff;
      }
      .st-faq-accordion .accordion-button {
         font-size: 16.5px;
         font-weight: 600;
         color: var(--st-ink);
         background: #ffffff;
         padding: 20px 24px;
         box-shadow: none !important;
      }
      .st-faq-accordion .accordion-button:not(.collapsed) {
         color: var(--st-forest);
         background: #f8fbf9;
      }
      .st-faq-accordion .accordion-body {
         padding: 0 24px 22px;
         font-size: 15.5px;
         line-height: 1.72;
         color: var(--st-muted);
      }

      /* Final CTA */
      .st-final-cta {
         position: relative;
         padding: 104px 0;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-final-cta::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(180deg, rgba(0, 0, 0, 0.64) 0%, rgba(0, 0, 0, 0.78) 100%);
      }
      .st-final-cta .container {
         position: relative;
         z-index: 2;
      }

      @media (max-width: 991.98px) {
         .st-section-pad {
            padding: 72px 0;
         }
         .st-form-card {
            padding: 28px 22px;
         }
      }
      @media (max-width: 575.98px) {
         .st-contact-hero {
            min-height: 380px;
            padding: 84px 0 70px;
         }
         .st-map-frame {
            height: 320px;
         }
      }
   </style>
</head>

<body>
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
               <li><a href="{{ route('about') }}">About Us</a></li>
               <li><a href="{{ route('blog.index') }}">Blog</a></li>
               <li class="active"><a href="{{ route('contact.index') }}">Contact</a></li>
            </ul>
         </nav>
      </div>
      <div class="tp-offcanvas-info mb-40">
         <h3 class="tp-offcanvas-title">Contact Senuka Tours</h3>
         <span><a href="tel:+94718075933">0718075933</a></span>
         <span><a href="mailto:info@senukatours.lk">info@senukatours.lk</a></span>
         <span><a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer">WhatsApp: +94 71 807 5933</a></span>
         <span>Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522</span>
      </div>
      <div class="tp-offcanvas-social">
         <h3 class="tp-offcanvas-title">Follow Us</h3>
         <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on Facebook"><i class="fab fa-facebook-f"></i></a>
         <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on Instagram"><i class="fab fa-instagram"></i></a>
         <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on TikTok"><i class="fab fa-tiktok"></i></a>
      </div>
   </div>
   <div class="tp-offcanvas-overlay"></div>
   <!-- tp-offcanvas end -->

   <header class="tp-header-height">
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
                              <li><a href="{{ route('about') }}">About Us</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li class="active"><a href="{{ route('contact.index') }}">Contact</a></li>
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
   </header>

   <main>
      <!-- SECTION 1: HERO -->
      <section class="st-contact-hero" style="background-image: url('{{ asset('assets/img/contact/hero-contact.jpg') }}');">
         <div class="container">
            <div class="row">
               <div class="col-xl-9 col-lg-10">
                  <nav aria-label="Breadcrumb" class="st-breadcrumb-nav wow fadeInUp" data-wow-duration=".6s" data-wow-delay=".05s">
                     <a href="{{ route('home') }}">Home</a>
                     <i class="fas fa-chevron-right" style="font-size: 10px; opacity: 0.7;"></i>
                     <span>Contact Us</span>
                  </nav>
                  <h1 class="wow fadeInUp" data-wow-duration=".75s" data-wow-delay=".15s">
                     Let's Plan Your Sri Lankan Journey
                  </h1>
                  <p class="wow fadeInUp" data-wow-duration=".75s" data-wow-delay=".25s">
                     Have a question, planning a trip or looking for comfortable transportation across Sri Lanka? We'd love to hear from you. Get in touch with Senuka Tours and let us help you plan your journey.
                  </p>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 2: CONTACT INFORMATION -->
      <section class="st-section-pad bg-white">
         <div class="container">
            <div class="row justify-content-center text-center mb-5">
               <div class="col-lg-7">
                  <span class="st-eyebrow">Direct Contact</span>
                  <h2 class="st-heading">Get in Touch with Senuka Tours</h2>
                  <p class="st-lead mb-0">
                     Reach us directly by phone, WhatsApp, or social media — we are always happy to answer your travel questions in English.
                  </p>
               </div>
            </div>

            <div class="row g-4 justify-content-center">
               <!-- Card 1: Call Us -->
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".1s">
                  <div class="st-info-card">
                     <span class="st-info-icon"><i class="fas fa-phone-alt"></i></span>
                     <h3>Call Us</h3>
                     <p class="st-info-value">
                        Speak directly with Senuka Tours for trip enquiries, airport pickups, or private transport arrangements.
                     </p>
                     <div class="st-info-action">
                        <a href="tel:+94718075933" class="st-info-link fs-5">
                           0718075933 <i class="fas fa-arrow-right fs-6"></i>
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Card 2: WhatsApp -->
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".15s">
                  <div class="st-info-card">
                     <span class="st-info-icon wa"><i class="fab fa-whatsapp"></i></span>
                     <h3>WhatsApp</h3>
                     <p class="st-info-value">
                        <strong>+94 71 807 5933</strong><br>
                        Message us anytime for quick replies and flexible trip planning.
                     </p>
                     <div class="st-info-action">
                        <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" class="st-btn-whatsapp w-100">
                           <i class="fab fa-whatsapp"></i>
                           Start a WhatsApp Conversation
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Card 3: Email Us -->
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".2s">
                  <div class="st-info-card">
                     <span class="st-info-icon"><i class="fas fa-envelope"></i></span>
                     <h3>Email Us</h3>
                     <p class="st-info-value">
                        Send us your itinerary ideas, flight details, or travel questions directly by email.
                     </p>
                     <div class="st-info-action">
                        <a href="mailto:info@senukatours.lk" class="st-info-link fs-6">
                           info@senukatours.lk <i class="fas fa-arrow-right fs-6"></i>
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Card 4: Visit Us -->
               <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".25s">
                  <div class="st-info-card">
                     <span class="st-info-icon"><i class="fas fa-map-marker-alt"></i></span>
                     <h3>Visit Us</h3>
                     <p class="st-info-value">
                        Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522
                     </p>
                     <div class="st-info-action">
                        <a href="https://www.google.com/maps/dir/?api=1&destination=Siwmadura+Pahala+Gokarella,+Gokarella,+Sri+Lanka+60522"
                           target="_blank" rel="noopener noreferrer" class="st-info-link">
                           Get Google Maps Directions <i class="fas fa-external-link-alt fs-6"></i>
                        </a>
                     </div>
                  </div>
               </div>

               <!-- Card 5: Social Media -->
               <div class="col-lg-5 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".3s">
                  <div class="st-info-card">
                     <span class="st-info-icon"><i class="fas fa-share-alt"></i></span>
                     <h3>Social Media</h3>
                     <p class="st-info-value">
                        Follow Senuka Tours for Sri Lanka travel inspiration and scenic moments across the island.
                     </p>
                     <div class="st-info-action">
                        <div class="st-social-pills">
                           <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" class="st-social-pill">
                              <i class="fab fa-facebook-f"></i> Facebook
                           </a>
                           <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" class="st-social-pill">
                              <i class="fab fa-instagram"></i> Instagram
                           </a>
                           <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" class="st-social-pill">
                              <i class="fab fa-tiktok"></i> TikTok
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- SECTION 3: MAIN CONTACT FORM -->
      <section id="contact-form-section" class="st-section-pad st-form-section">
         <div class="container">
            <div class="row g-4 align-items-stretch">
               <!-- Left Column: Visual Intro & Quick Reassurance -->
               <div class="col-lg-5 wow fadeInLeft" data-wow-duration=".8s" data-wow-delay=".1s">
                  <div class="st-form-intro-card">
                     <img
                        src="{{ asset('assets/img/tour/08.jpg') }}"
                        alt="Scenic Sri Lankan coastline and turquoise bay"
                        class="st-form-intro-photo"
                        loading="lazy">
                     <div class="st-form-intro-body">
                        <span class="st-eyebrow" style="color: #f3c46b;">Send an Enquiry</span>
                        <h2 class="h3 fw-bold text-white mb-3">Tell Us About Your Travel Plans</h2>
                        <p class="mb-4" style="color: rgba(255,255,255,0.84); font-size: 15.5px; line-height: 1.72;">
                           Whether you have questions about our tours, need airport transportation or want to plan a personalized Sri Lankan journey, send us a message and our team will be happy to assist.
                        </p>

                        <div class="mt-auto pt-3 border-top" style="border-color: rgba(255,255,255,0.16) !important;">
                           <div class="d-flex align-items-center gap-3 mb-3">
                              <i class="fas fa-check-circle" style="color: #f3c46b;"></i>
                              <span class="small" style="color: rgba(255,255,255,0.88);">Personalized itineraries tailored to your pace</span>
                           </div>
                           <div class="d-flex align-items-center gap-3 mb-3">
                              <i class="fas fa-check-circle" style="color: #f3c46b;"></i>
                              <span class="small" style="color: rgba(255,255,255,0.88);">Private tourist transport &amp; airport transfers</span>
                           </div>
                           <div class="d-flex align-items-center gap-3">
                              <i class="fas fa-check-circle" style="color: #f3c46b;"></i>
                              <span class="small" style="color: rgba(255,255,255,0.88);">Friendly English-speaking assistance</span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- Right Column: Working Laravel Form -->
               <div class="col-lg-7 wow fadeInRight" data-wow-duration=".8s" data-wow-delay=".15s">
                  <div class="st-form-card">
                     @if(session('contact_success'))
                        <div class="alert alert-success border-0 rounded-4 p-4 mb-4" role="alert" style="background: #ecfdf5; color: #065f46;">
                           <div class="d-flex align-items-start gap-3">
                              <i class="fas fa-check-circle fs-4 mt-1 text-success"></i>
                              <div>
                                 <div class="fw-bold mb-1">Enquiry Sent Successfully</div>
                                 <div class="small">{{ session('contact_success') }}</div>
                              </div>
                           </div>
                        </div>
                     @endif

                     @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-4 p-3 mb-4" role="alert">
                           <div class="fw-semibold small mb-1"><i class="fas fa-exclamation-circle me-1"></i>Please check the highlighted fields below:</div>
                           <ul class="mb-0 small ps-3">
                              @foreach($errors->all() as $error)
                                 <li>{{ $error }}</li>
                              @endforeach
                           </ul>
                        </div>
                     @endif

                     <form id="senukaContactForm" action="{{ route('contact.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Honeypot spam trap -->
                        <div class="st-honeypot" aria-hidden="true">
                           <label for="website_url">Website</label>
                           <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                           <div class="col-md-6">
                              <label for="contact_name" class="st-form-label">Full Name <span class="text-danger">*</span></label>
                              <input
                                 type="text"
                                 id="contact_name"
                                 name="name"
                                 value="{{ old('name') }}"
                                 required
                                 maxlength="160"
                                 placeholder="Your full name"
                                 class="st-form-control @error('name') is-invalid @enderror">
                              @error('name')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6">
                              <label for="contact_email" class="st-form-label">Email Address <span class="text-danger">*</span></label>
                              <input
                                 type="email"
                                 id="contact_email"
                                 name="email"
                                 value="{{ old('email') }}"
                                 required
                                 maxlength="180"
                                 placeholder="you@example.com"
                                 class="st-form-control @error('email') is-invalid @enderror">
                              @error('email')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6">
                              <label for="contact_phone" class="st-form-label">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                              <input
                                 type="tel"
                                 id="contact_phone"
                                 name="phone"
                                 value="{{ old('phone') }}"
                                 required
                                 maxlength="50"
                                 placeholder="e.g. +44 7700 900077 or 071 807 5933"
                                 class="st-form-control @error('phone') is-invalid @enderror">
                              @error('phone')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6">
                              <label for="contact_subject" class="st-form-label">Subject / Type of Enquiry <span class="text-danger">*</span></label>
                              <select
                                 id="contact_subject"
                                 name="subject"
                                 required
                                 class="st-form-select @error('subject') is-invalid @enderror">
                                 <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select an enquiry type...</option>
                                 @foreach($subjects as $subjectOption)
                                    <option value="{{ $subjectOption }}" {{ old('subject') === $subjectOption ? 'selected' : '' }}>
                                       {{ $subjectOption }}
                                    </option>
                                 @endforeach
                              </select>
                              @error('subject')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6">
                              <label for="contact_travel_date" class="st-form-label">Preferred Travel Date <span class="text-muted fw-normal">(Optional)</span></label>
                              <input
                                 type="date"
                                 id="contact_travel_date"
                                 name="travel_date"
                                 value="{{ old('travel_date') }}"
                                 min="{{ date('Y-m-d') }}"
                                 class="st-form-control @error('travel_date') is-invalid @enderror">
                              @error('travel_date')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6">
                              <label for="contact_travellers" class="st-form-label">Number of Travellers <span class="text-muted fw-normal">(Optional)</span></label>
                              <input
                                 type="number"
                                 id="contact_travellers"
                                 name="travellers"
                                 value="{{ old('travellers') }}"
                                 min="1"
                                 max="100"
                                 placeholder="e.g. 2"
                                 class="st-form-control @error('travellers') is-invalid @enderror">
                              @error('travellers')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12">
                              <label for="contact_message" class="st-form-label">Message <span class="text-danger">*</span></label>
                              <textarea
                                 id="contact_message"
                                 name="message"
                                 rows="5"
                                 required
                                 maxlength="3000"
                                 placeholder="Share your destinations of interest, pickup details, duration, or any questions you have..."
                                 class="st-form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                              @error('message')
                                 <div class="invalid-feedback d-block small">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12">
                              <div class="form-check mt-1">
                                 <input
                                    class="form-check-input @error('consent') is-invalid @enderror"
                                    type="checkbox"
                                    value="1"
                                    id="contact_consent"
                                    name="consent"
                                    {{ old('consent') ? 'checked' : '' }}
                                    required>
                                 <label class="form-check-label small" for="contact_consent" style="color: var(--st-muted); line-height: 1.6;">
                                    I agree that Senuka Tours may use my information to respond to this enquiry. Please see our
                                    <a href="{{ url('privacy-policy.html') }}" style="color: var(--st-forest); font-weight: 600; text-decoration: underline;">Privacy Policy</a>.
                                 </label>
                                 @error('consent')
                                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                                 @enderror
                              </div>
                           </div>

                           <div class="col-12 pt-2">
                              <button type="submit" id="contactSubmitBtn" class="st-btn-primary w-100 w-sm-auto">
                                 <span class="btn-label">Send My Enquiry</span>
                                 <i class="fas fa-paper-plane btn-icon"></i>
                              </button>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- LOCATION & GOOGLE MAP -->
      <section class="st-section-pad bg-white">
         <div class="container">
            <div class="row align-items-end justify-content-between g-4 mb-4">
               <div class="col-lg-7">
                  <span class="st-eyebrow">Our Location</span>
                  <h2 class="st-heading mb-2">Find Us in Gokarella, Sri Lanka</h2>
                  <p class="st-lead mb-0">
                     Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522
                  </p>
               </div>
               <div class="col-lg-auto">
                  <a href="https://www.google.com/maps/dir/?api=1&destination=Siwmadura+Pahala+Gokarella,+Gokarella,+Sri+Lanka+60522"
                     target="_blank" rel="noopener noreferrer" class="st-btn-primary">
                     <i class="fas fa-directions"></i>
                     Open in Google Maps
                  </a>
               </div>
            </div>

            <div class="st-map-card wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".15s">
               <iframe
                  title="Senuka Tours Location — Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522"
                  class="st-map-frame"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                  src="https://maps.google.com/maps?q=Siwmadura+Pahala+Gokarella,+Gokarella,+Sri+Lanka+60522&t=&z=14&ie=UTF8&iwloc=&output=embed">
               </iframe>
            </div>
         </div>
      </section>

      <!-- ADDITIONAL SECTION: HERE TO MAKE YOUR JOURNEY EASIER -->
      <section class="st-section-pad" style="background: var(--st-sage);">
         <div class="container">
            <div class="row justify-content-center text-center mb-5">
               <div class="col-lg-7">
                  <span class="st-eyebrow">How We Help</span>
                  <h2 class="st-heading">Here to Make Your Journey Easier</h2>
                  <p class="st-lead mb-0">
                     From your first message to your airport drop-off, we focus on comfort, flexibility, and genuine Sri Lankan hospitality.
                  </p>
               </div>
            </div>

            <div class="row g-4">
               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".1s">
                  <div class="st-highlight-card">
                     <div class="st-highlight-thumb">
                        <div class="st-highlight-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/itinerary-planning.jpg') }}" alt="Personalized Sri Lanka travel planning" loading="lazy">
                        </div>
                        <span class="st-highlight-badge"><i class="fas fa-route"></i></span>
                     </div>
                     <div class="st-highlight-body">
                        <h3 class="h5 fw-bold mb-2" style="color: var(--st-ink);">Personalized Travel Planning</h3>
                        <p class="mb-0" style="color: var(--st-muted); font-size: 15px; line-height: 1.68;">
                           Tell us the places you wish to see and we will help shape a flexible Sri Lanka itinerary around your schedule and interests.
                        </p>
                     </div>
                  </div>
               </div>

               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".18s">
                  <div class="st-highlight-card">
                     <div class="st-highlight-thumb">
                        <div class="st-highlight-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/private-transportation.jpg') }}" alt="Comfortable private tourist transportation in Sri Lanka" loading="lazy">
                        </div>
                        <span class="st-highlight-badge"><i class="fas fa-car-side"></i></span>
                     </div>
                     <div class="st-highlight-body">
                        <h3 class="h5 fw-bold mb-2" style="color: var(--st-ink);">Comfortable Private Transportation</h3>
                        <p class="mb-0" style="color: var(--st-muted); font-size: 15px; line-height: 1.68;">
                           Travel smoothly between coastal beaches, cultural cities, and mountain towns with private transportation arranged for your group.
                        </p>
                     </div>
                  </div>
               </div>

               <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration=".7s" data-wow-delay=".26s">
                  <div class="st-highlight-card">
                     <div class="st-highlight-thumb">
                        <div class="st-highlight-thumb-clip">
                           <img src="{{ asset('assets/img/about/services/airport-transfers.jpg') }}" alt="Friendly Sri Lanka travel assistance and airport pickup" loading="lazy">
                        </div>
                        <span class="st-highlight-badge"><i class="fas fa-hands-helping"></i></span>
                     </div>
                     <div class="st-highlight-body">
                        <h3 class="h5 fw-bold mb-2" style="color: var(--st-ink);">Friendly Travel Assistance</h3>
                        <p class="mb-0" style="color: var(--st-muted); font-size: 15px; line-height: 1.68;">
                           Count on clear communication in English and attentive local support before and during your Sri Lankan holiday.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- FINAL CTA -->
      <section class="st-final-cta text-center" style="background-image: url('{{ asset('assets/img/breadcrumb/bg-2.jpg') }}');">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-9 col-lg-10 wow fadeInUp" data-wow-duration=".8s" data-wow-delay=".15s">
                  <span class="st-eyebrow justify-content-center" style="color: #f6d591;">Senuka Tours · Sri Lanka</span>
                  <h2 class="text-white fw-bold mb-4" style="font-size: clamp(30px, 4vw, 48px); letter-spacing: -0.02em;">
                     Your Sri Lankan Adventure Starts with a Conversation
                  </h2>
                  <div class="d-flex flex-wrap justify-content-center gap-3">
                     <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" class="st-btn-whatsapp" style="padding: 14px 30px; font-size: 15px;">
                        <i class="fab fa-whatsapp"></i>
                        Contact Us on WhatsApp
                     </a>
                     <a href="{{ route('tours.index') }}" class="st-btn-outline-light">
                        Explore Our Tours
                        <i class="fas fa-arrow-right"></i>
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
                           <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                           <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                           <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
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
                              <li><a href="{{ route('contact.index') }}">Contact</a></li>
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
                           <a href="tel:+94718075933" class="phone d-block mb-10">0718075933</a>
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
   <script src="{{ asset('assets/js/typed.js') }}"></script>
   <script src="{{ asset('assets/js/wow.min.js') }}"></script>
   <script src="{{ asset('assets/js/main.js') }}"></script>
   <script>
      (function () {
         var form = document.getElementById('senukaContactForm');
         var btn = document.getElementById('contactSubmitBtn');
         if (!form || !btn) return;

         var submitted = false;
         form.addEventListener('submit', function (e) {
            if (submitted) {
               e.preventDefault();
               return;
            }
            if (!form.checkValidity()) {
               return;
            }
            submitted = true;
            btn.disabled = true;
            var label = btn.querySelector('.btn-label');
            var icon = btn.querySelector('.btn-icon');
            if (label) label.textContent = 'Sending Enquiry...';
            if (icon) icon.className = 'fas fa-spinner fa-spin btn-icon';
         });
      })();
   </script>
   @include('partials.whatsapp-float')
</body>

</html>
