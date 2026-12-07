<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   @include('partials.seo-head', [
      'seoMeta' => \App\Services\SeoManager::pageMeta('faq', [
         'schemas' => [
            \App\Services\SeoManager::breadcrumbSchema([
               ['name' => 'Home', 'url' => '/'],
               ['name' => 'FAQ', 'url' => '/faq'],
            ]),
            \App\Services\SeoManager::faqPageSchema([
               ['question' => 'How can I arrange a private tour in Sri Lanka?', 'answer' => 'You can submit your preferred travel dates, destinations, and number of travellers through our Contact page, message us on WhatsApp at +94 71 807 5933, or email us at info@senukatours.lk.'],
               ['question' => 'Can I customize my travel itinerary?', 'answer' => 'Yes. Every journey can be tailored around the destinations, sights, and travel pace you prefer across Sri Lanka.'],
               ['question' => 'Can I arrange a multi-day tour?', 'answer' => 'Yes. We arrange multi-day island-wide tours connecting multiple destinations across Sri Lanka with private transportation arranged throughout your journey.'],
               ['question' => 'Do you provide airport transfers?', 'answer' => 'Yes. We provide convenient private airport transfers between the airport and your hotel or chosen destination anywhere in Sri Lanka.'],
               ['question' => 'How can I contact Senuka Tours?', 'answer' => 'You can reach us by submitting our Contact Form, calling 0718075933, messaging us on WhatsApp at +94 71 807 5933, or emailing info@senukatours.lk.'],
            ]),
         ],
      ]),
   ])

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
   <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v=7">

   <style>
      :root {
         --st-forest: #144230;
         --st-forest-light: #1c5c43;
         --st-gold: #D2912A;
         --st-sage: #f4f8f5;
         --st-ink: #0f1f18;
         --st-muted: #55655e;
         --st-border: #d5e0d9;
      }

      .st-page-hero {
         position: relative;
         min-height: 390px;
         display: flex;
         align-items: center;
         padding: 100px 0 84px;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-page-hero::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(105deg, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.56) 60%, rgba(0, 0, 0, 0.36) 100%);
         z-index: 1;
      }
      .st-page-hero .container {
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
         color: rgba(255, 255, 255, 0.9);
         margin-bottom: 20px;
      }
      .st-breadcrumb-nav a {
         color: #f6d591;
         text-decoration: none;
         font-weight: 600;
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
         margin-bottom: 10px;
      }
      .st-eyebrow::before {
         content: '';
         width: 22px;
         height: 2px;
         background: var(--st-gold);
         border-radius: 2px;
      }
      .st-faq-search-wrap {
         max-width: 580px;
         position: relative;
      }
      .st-faq-search-wrap input {
         width: 100%;
         padding: 14px 20px 14px 48px;
         border-radius: 999px;
         border: 1.5px solid #cbd5e1;
         font-size: 15.5px;
         background: #ffffff;
         color: var(--st-ink);
         box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
      }
      .st-faq-search-wrap input:focus {
         outline: none;
         border-color: var(--st-forest);
         box-shadow: 0 0 0 3px rgba(20, 66, 48, 0.14);
      }
      .st-faq-search-wrap i {
         position: absolute;
         left: 18px;
         top: 50%;
         transform: translateY(-50%);
         color: var(--st-muted);
      }
      .st-faq-group-title {
         font-size: 22px;
         font-weight: 700;
         color: var(--st-ink);
         margin-bottom: 18px;
         display: flex;
         align-items: center;
         gap: 10px;
      }
      .st-faq-group-title i {
         width: 38px;
         height: 38px;
         border-radius: 10px;
         background: #ebf5ef;
         color: var(--st-forest);
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 16px;
      }
      .st-faq-accordion .accordion-item {
         border: 1px solid var(--st-border);
         border-radius: 14px !important;
         overflow: hidden;
         margin-bottom: 14px;
         background: #ffffff;
         box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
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
         line-height: 1.75;
         color: var(--st-muted);
      }
      .st-faq-cta-box {
         background: var(--st-sage);
         border: 1px solid var(--st-border);
         border-radius: 22px;
         padding: 46px 36px;
      }
      .st-btn-primary {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 9px;
         padding: 13px 28px;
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
      }
      .st-btn-whatsapp {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 9px;
         padding: 13px 28px;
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
      }
      .st-btn-outline {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 9px;
         padding: 13px 26px;
         border-radius: 999px;
         background: #ffffff;
         color: var(--st-forest) !important;
         font-size: 15px;
         font-weight: 600;
         text-decoration: none !important;
         border: 1.5px solid var(--st-forest);
         transition: all 0.25s ease;
      }
      .st-btn-outline:hover {
         background: var(--st-forest);
         color: #ffffff !important;
      }
   </style>
</head>

<body>
   <!-- preloader -->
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

   <!-- back to top -->
   <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn" aria-label="Back to top">
         <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
         </svg>
      </button>
   </div>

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
               <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
               <li><a href="{{ route('about') }}">About Us</a></li>
               <li><a href="{{ route('blog.index') }}">Blog</a></li>
               <li><a href="{{ route('contact.index') }}">Contact</a></li>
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
         <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
         <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
         <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
      </div>
   </div>
   <div class="tp-offcanvas-overlay"></div>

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
                              <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                              <li><a href="{{ route('about') }}">About Us</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ route('contact.index') }}">Contact</a></li>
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
      <!-- Hero -->
      <section class="st-page-hero" style="background-image: url('{{ asset('assets/img/breadcrumb/bg-3.jpg') }}');">
         <div class="container">
            <div class="row">
               <div class="col-xl-8 col-lg-10">
                  <nav aria-label="Breadcrumb" class="st-breadcrumb-nav">
                     <a href="{{ route('home') }}">Home</a>
                     <i class="fas fa-chevron-right" style="font-size: 10px; opacity: 0.7;"></i>
                     <span>Frequently Asked Questions</span>
                  </nav>
                  <h1 class="text-white fw-bold mb-3" style="font-size: clamp(34px, 4.4vw, 52px); line-height: 1.12; letter-spacing: -0.02em;">
                     Frequently Asked Questions
                  </h1>
                  <p class="mb-0" style="color: rgba(255,255,255,0.9); font-size: 17.5px; line-height: 1.7; max-width: 620px;">
                     Helpful answers about arranging private tours, airport transfers, custom itineraries, and travelling comfortably across Sri Lanka with Senuka Tours.
                  </p>
               </div>
            </div>
         </div>
      </section>

      <!-- FAQ Content -->
      <section class="py-5" style="padding-top: 84px !important; padding-bottom: 92px !important;">
         <div class="container">
            <div class="row justify-content-center mb-5">
               <div class="col-lg-8 text-center">
                  <span class="st-eyebrow">Help Center</span>
                  <h2 class="fw-bold mb-3" style="color: var(--st-ink); font-size: clamp(26px, 3vw, 38px);">Everything You Need to Know</h2>
                  <div class="st-faq-search-wrap mx-auto mt-4">
                     <i class="fas fa-search"></i>
                     <input type="text" id="faqSearchInput" placeholder="Filter questions (e.g. airport, itinerary, multi-day, WhatsApp)...">
                  </div>
               </div>
            </div>

            <div class="row justify-content-center">
               <div class="col-lg-9">
                  <!-- Category 1: Tours & Itinerary Planning -->
                  <div class="mb-5 faq-category-block">
                     <h3 class="st-faq-group-title">
                        <i class="fas fa-route"></i>
                        Tours &amp; Itinerary Planning
                     </h3>
                     <div class="accordion st-faq-accordion" id="faqGroupTours">
                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h1">
                              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c1" aria-expanded="true" aria-controls="faq-c1">
                                 How can I arrange a private tour in Sri Lanka?
                              </button>
                           </h4>
                           <div id="faq-c1" class="accordion-collapse collapse show" aria-labelledby="faq-h1" data-bs-parent="#faqGroupTours">
                              <div class="accordion-body">
                                 You can submit your preferred travel dates, destinations, and number of travellers through our <a href="{{ route('contact.index') }}" style="color: var(--st-forest); font-weight: 600;">Contact page</a>, message us on WhatsApp at <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" style="color: var(--st-forest); font-weight: 600;">+94 71 807 5933</a>, or email us at <a href="mailto:info@senukatours.lk" style="color: var(--st-forest); font-weight: 600;">info@senukatours.lk</a>. We will discuss your preferences and arrange a personalized private tour.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h2">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c2" aria-expanded="false" aria-controls="faq-c2">
                                 Can I customize my travel itinerary?
                              </button>
                           </h4>
                           <div id="faq-c2" class="accordion-collapse collapse" aria-labelledby="faq-h2" data-bs-parent="#faqGroupTours">
                              <div class="accordion-body">
                                 Yes. Every journey can be tailored around the destinations, sights, and travel pace you prefer — whether you want hill-country scenery in Ella and Nuwara Eliya, wildlife in Yala, cultural landmarks in Kandy and Sigiriya, or relaxing beaches along the Southern Coast.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h3">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c3" aria-expanded="false" aria-controls="faq-c3">
                                 Can I arrange a multi-day tour?
                              </button>
                           </h4>
                           <div id="faq-c3" class="accordion-collapse collapse" aria-labelledby="faq-h3" data-bs-parent="#faqGroupTours">
                              <div class="accordion-body">
                                 Yes. We arrange multi-day island-wide tours connecting multiple destinations across Sri Lanka with private transportation arranged throughout your entire journey.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h4">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c4" aria-expanded="false" aria-controls="faq-c4">
                                 Can I enquire even if my travel dates are still flexible?
                              </button>
                           </h4>
                           <div id="faq-c4" class="accordion-collapse collapse" aria-labelledby="faq-h4" data-bs-parent="#faqGroupTours">
                              <div class="accordion-body">
                                 Of course. Preferred travel dates and traveller counts are optional on our enquiry form. Simply share your rough timeframe or destinations of interest and we will help you plan from there.
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <!-- Category 2: Private Transport & Airport Transfers -->
                  <div class="mb-5 faq-category-block">
                     <h3 class="st-faq-group-title">
                        <i class="fas fa-car-side"></i>
                        Private Transportation &amp; Airport Transfers
                     </h3>
                     <div class="accordion st-faq-accordion" id="faqGroupTransport">
                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h5">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c5" aria-expanded="false" aria-controls="faq-c5">
                                 Do you provide airport transfers?
                              </button>
                           </h4>
                           <div id="faq-c5" class="accordion-collapse collapse" aria-labelledby="faq-h5" data-bs-parent="#faqGroupTransport">
                              <div class="accordion-body">
                                 Yes. We provide convenient private airport transfers between the airport and your hotel or chosen destination anywhere in Sri Lanka.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h6">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c6" aria-expanded="false" aria-controls="faq-c6">
                                 Is private transportation dedicated only to my group?
                              </button>
                           </h4>
                           <div id="faq-c6" class="accordion-collapse collapse" aria-labelledby="faq-h6" data-bs-parent="#faqGroupTransport">
                              <div class="accordion-body">
                                 Yes. Our private tourist transportation is arranged exclusively around your travel party and schedule, giving you comfort, privacy, and flexibility throughout your trip.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h7">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c7" aria-expanded="false" aria-controls="faq-c7">
                                 Can we make scenic stops along the way during our journey?
                              </button>
                           </h4>
                           <div id="faq-c7" class="accordion-collapse collapse" aria-labelledby="faq-h7" data-bs-parent="#faqGroupTransport">
                              <div class="accordion-body">
                                 Yes. One of the main advantages of travelling privately is the flexibility to pause at scenic viewpoints, waterfalls, tea estates, or local attractions at your own pace.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h8">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c8" aria-expanded="false" aria-controls="faq-c8">
                                 Which destinations in Sri Lanka do you cover?
                              </button>
                           </h4>
                           <div id="faq-c8" class="accordion-collapse collapse" aria-labelledby="faq-h8" data-bs-parent="#faqGroupTransport">
                              <div class="accordion-body">
                                 We arrange travel island-wide across Sri Lanka, including Ella, Yala, Mirissa, Galle Fort, Bentota, Kandy, Nuwara Eliya, Sigiriya, Trincomalee, Colombo, and more. You can browse ideas on our <a href="{{ route('destinations.index') }}" style="color: var(--st-forest); font-weight: 600;">Destinations page</a>.
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <!-- Category 3: Contact & General Information -->
                  <div class="mb-5 faq-category-block">
                     <h3 class="st-faq-group-title">
                        <i class="fas fa-comments"></i>
                        Contact &amp; General Information
                     </h3>
                     <div class="accordion st-faq-accordion" id="faqGroupContact">
                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h9">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c9" aria-expanded="false" aria-controls="faq-c9">
                                 How can I contact Senuka Tours?
                              </button>
                           </h4>
                           <div id="faq-c9" class="accordion-collapse collapse" aria-labelledby="faq-h9" data-bs-parent="#faqGroupContact">
                              <div class="accordion-body">
                                 You can reach us by submitting our <a href="{{ route('contact.index') }}" style="color: var(--st-forest); font-weight: 600;">Contact Form</a>, calling <a href="tel:+94718075933" style="color: var(--st-forest); font-weight: 600;">0718075933</a>, messaging us on WhatsApp at <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" style="color: var(--st-forest); font-weight: 600;">+94 71 807 5933</a>, or emailing <a href="mailto:info@senukatours.lk" style="color: var(--st-forest); font-weight: 600;">info@senukatours.lk</a>.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h10">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c10" aria-expanded="false" aria-controls="faq-c10">
                                 What language is communication available in?
                              </button>
                           </h4>
                           <div id="faq-c10" class="accordion-collapse collapse" aria-labelledby="faq-h10" data-bs-parent="#faqGroupContact">
                              <div class="accordion-body">
                                 All enquiries, itinerary planning, and customer communication are handled clearly in English.
                              </div>
                           </div>
                        </div>

                        <div class="accordion-item faq-searchable">
                           <h4 class="accordion-header" id="faq-h11">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-c11" aria-expanded="false" aria-controls="faq-c11">
                                 Where is Senuka Tours located?
                              </button>
                           </h4>
                           <div id="faq-c11" class="accordion-collapse collapse" aria-labelledby="faq-h11" data-bs-parent="#faqGroupContact">
                              <div class="accordion-body">
                                 Senuka Tours is a registered company in Sri Lanka located at Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522, arranging travel and transportation island-wide.
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div id="faqEmptyState" class="text-center py-4 text-muted d-none">
                     No matching questions found. Please contact us directly and we will be happy to help!
                  </div>

                  <!-- Still have questions CTA -->
                  <div class="st-faq-cta-box text-center mt-4">
                     <h3 class="fw-bold mb-2" style="color: var(--st-ink);">Still Have Questions?</h3>
                     <p class="mb-4 mx-auto" style="color: var(--st-muted); max-width: 560px;">
                        We are happy to help you plan your Sri Lanka tour, airport transfer, or custom itinerary.
                     </p>
                     <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('contact.index') }}" class="st-btn-primary">
                           Contact Us <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer" class="st-btn-whatsapp">
                           <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                        </a>
                        <a href="mailto:info@senukatours.lk" class="st-btn-outline">
                           <i class="fas fa-envelope"></i> info@senukatours.lk
                        </a>
                     </div>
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
                              <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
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
                              <li><a href="{{ route('faq') }}">FAQ</a></li>
                              <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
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
         var input = document.getElementById('faqSearchInput');
         var empty = document.getElementById('faqEmptyState');
         if (!input) return;

         input.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            var visibleCount = 0;

            document.querySelectorAll('.faq-category-block').forEach(function (group) {
               var groupVisible = 0;
               group.querySelectorAll('.faq-searchable').forEach(function (item) {
                  var match = !q || item.textContent.toLowerCase().indexOf(q) !== -1;
                  item.style.display = match ? '' : 'none';
                  if (match) {
                     groupVisible++;
                     visibleCount++;
                  }
               });
               group.style.display = groupVisible > 0 ? '' : 'none';
            });

            if (empty) {
               empty.classList.toggle('d-none', visibleCount > 0);
            }
         });
      })();
   </script>
   @include('partials.whatsapp-float')
</body>

</html>
