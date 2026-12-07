<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   @include('partials.seo-head', [
      'seoMeta' => \App\Services\SeoManager::pageMeta('privacy_policy', [
         'schemas' => [
            \App\Services\SeoManager::breadcrumbSchema([
               ['name' => 'Home', 'url' => '/'],
               ['name' => 'Privacy Policy', 'url' => '/privacy-policy'],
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
         --st-gold: #D2912A;
         --st-sage: #f4f8f5;
         --st-ink: #0f1f18;
         --st-muted: #4b5b54;
         --st-border: #d5e0d9;
      }

      .st-page-hero {
         position: relative;
         min-height: 360px;
         display: flex;
         align-items: center;
         padding: 96px 0 80px;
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
      .st-toc-card {
         position: sticky;
         top: 110px;
         background: var(--st-sage);
         border: 1px solid var(--st-border);
         border-radius: 18px;
         padding: 26px 24px;
      }
      .st-toc-list {
         list-style: none;
         padding: 0;
         margin: 0;
      }
      .st-toc-list li {
         margin-bottom: 10px;
      }
      .st-toc-list a {
         font-size: 14.5px;
         font-weight: 500;
         color: var(--st-muted);
         text-decoration: none;
         transition: color 0.2s ease;
      }
      .st-toc-list a:hover {
         color: var(--st-forest);
      }
      .st-policy-card {
         background: #ffffff;
         border: 1px solid var(--st-border);
         border-radius: 20px;
         padding: 44px 42px;
         box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
      }
      .st-policy-section {
         padding-bottom: 28px;
         margin-bottom: 28px;
         border-bottom: 1px solid #e6eee9;
         scroll-margin-top: 110px;
      }
      .st-policy-section:last-child {
         padding-bottom: 0;
         margin-bottom: 0;
         border-bottom: none;
      }
      .st-policy-section h2 {
         font-size: 22px;
         font-weight: 700;
         color: var(--st-ink);
         margin-bottom: 12px;
      }
      .st-policy-section p,
      .st-policy-section li {
         font-size: 15.5px;
         line-height: 1.78;
         color: var(--st-muted);
      }
      .st-policy-section ul {
         padding-left: 20px;
         margin-bottom: 12px;
      }
      .st-policy-section li {
         margin-bottom: 6px;
      }
      @media (max-width: 767.98px) {
         .st-policy-card {
            padding: 28px 22px;
         }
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
      <section class="st-page-hero" style="background-image: url('{{ asset('assets/img/breadcrumb/bg-4.jpg') }}');">
         <div class="container">
            <div class="row">
               <div class="col-xl-8 col-lg-10">
                  <nav aria-label="Breadcrumb" class="st-breadcrumb-nav">
                     <a href="{{ route('home') }}">Home</a>
                     <i class="fas fa-chevron-right" style="font-size: 10px; opacity: 0.7;"></i>
                     <span>Privacy Policy</span>
                  </nav>
                  <h1 class="text-white fw-bold mb-3" style="font-size: clamp(34px, 4.4vw, 52px); line-height: 1.12; letter-spacing: -0.02em;">
                     Privacy Policy
                  </h1>
                  <p class="mb-0" style="color: rgba(255,255,255,0.9); font-size: 17px; line-height: 1.7; max-width: 640px;">
                     Your privacy matters to Senuka Tours. This policy explains what information we collect when you contact us or plan a journey in Sri Lanka, and how we protect it.
                  </p>
               </div>
            </div>
         </div>
      </section>

      <!-- Policy Body -->
      <section class="py-5" style="padding-top: 76px !important; padding-bottom: 92px !important;">
         <div class="container">
            <div class="row g-4">
               <div class="col-lg-4">
                  <div class="st-toc-card">
                     <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--st-forest); letter-spacing: 0.08em;">Contents</h3>
                     <ul class="st-toc-list">
                        <li><a href="#pp-intro">1. Who We Are</a></li>
                        <li><a href="#pp-collect">2. Information We Collect</a></li>
                        <li><a href="#pp-use">3. How We Use Your Information</a></li>
                        <li><a href="#pp-cookies">4. Cookies &amp; Technical Data</a></li>
                        <li><a href="#pp-third-party">5. Third-Party Services &amp; Links</a></li>
                        <li><a href="#pp-security">6. Data Security &amp; Retention</a></li>
                        <li><a href="#pp-rights">7. Your Privacy Rights</a></li>
                        <li><a href="#pp-contact">8. Contact Us About Privacy</a></li>
                     </ul>
                  </div>
               </div>

               <div class="col-lg-8">
                  <div class="st-policy-card">
                     <div id="pp-intro" class="st-policy-section">
                        <h2>1. Who We Are</h2>
                        <p>
                           This Privacy Policy applies to the website and travel enquiry services operated by <strong>Senuka Tours</strong>, a registered company in Sri Lanka located at Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522.
                        </p>
                        <p class="mb-0">
                           By submitting an enquiry or browsing our website, you acknowledge the practices described in this Privacy Policy.
                        </p>
                     </div>

                     <div id="pp-collect" class="st-policy-section">
                        <h2>2. Information We Collect</h2>
                        <p>When you submit a contact or tour enquiry on our website, we collect only the information you choose to provide:</p>
                        <ul>
                           <li><strong>Contact details:</strong> Full name, email address, and phone or WhatsApp number.</li>
                           <li><strong>Travel preferences:</strong> Subject or type of enquiry, tour of interest, preferred travel date, number of travellers, and your message.</li>
                           <li><strong>Consent confirmation:</strong> Record of your agreement for us to respond to your enquiry.</li>
                           <li><strong>Basic technical information:</strong> IP address and standard server logs used strictly for security, spam prevention, and rate limiting.</li>
                        </ul>
                     </div>

                     <div id="pp-use" class="st-policy-section">
                        <h2>3. How We Use Your Information</h2>
                        <p>We use your personal information solely to serve your travel request:</p>
                        <ul>
                           <li>To respond to your questions about tours, private transportation, airport transfers, and custom itineraries.</li>
                           <li>To send an enquiry acknowledgement email with your reference number.</li>
                           <li>To coordinate travel arrangements you request with Senuka Tours.</li>
                           <li>To protect our website forms against automated spam and abuse.</li>
                        </ul>
                        <p class="mb-0">
                           We do <strong>not</strong> sell, rent, or trade your personal information to third-party marketers.
                        </p>
                     </div>

                     <div id="pp-cookies" class="st-policy-section">
                        <h2>4. Cookies &amp; Technical Data</h2>
                        <p class="mb-0">
                           Our website uses essential session and security cookies (such as CSRF protection tokens) required for forms and page navigation to function safely. You can manage or disable cookies in your browser settings, though disabling essential cookies may affect form submissions.
                        </p>
                     </div>

                     <div id="pp-third-party" class="st-policy-section">
                        <h2>5. Third-Party Services &amp; Links</h2>
                        <p class="mb-0">
                           Our website contains links to external platforms including WhatsApp, Google Maps, Facebook, Instagram, and TikTok. When you click those links or interact with embedded maps, your interaction is governed by the respective privacy policies of those third-party providers.
                        </p>
                     </div>

                     <div id="pp-security" class="st-policy-section">
                        <h2>6. Data Security &amp; Retention</h2>
                        <p class="mb-0">
                           Enquiry records are stored securely in our database with restricted role-based access limited strictly to authorized Senuka Tours administrators. We retain enquiry information only for as long as reasonably necessary to respond to your travel request, coordinate arranged services, or meet applicable legal requirements.
                        </p>
                     </div>

                     <div id="pp-rights" class="st-policy-section">
                        <h2>7. Your Privacy Rights</h2>
                        <p>You may contact us at any time to:</p>
                        <ul>
                           <li>Request a copy of the personal information you have submitted to us.</li>
                           <li>Ask us to correct inaccurate or outdated contact details.</li>
                           <li>Request deletion of your enquiry records where no longer required for active travel arrangements.</li>
                        </ul>
                     </div>

                     <div id="pp-contact" class="st-policy-section">
                        <h2>8. Contact Us About Privacy</h2>
                        <p>
                           If you have any questions about this Privacy Policy or wish to exercise your privacy rights, please contact Senuka Tours directly:
                        </p>
                        <ul class="mb-0">
                           <li><strong>Company:</strong> Senuka Tours</li>
                           <li><strong>Address:</strong> Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522</li>
                           <li><strong>Email:</strong> <a href="mailto:info@senukatours.lk" style="color: var(--st-forest); font-weight: 600;">info@senukatours.lk</a></li>
                           <li><strong>Phone &amp; WhatsApp:</strong> <a href="tel:+94718075933" style="color: var(--st-forest); font-weight: 600;">0718075933</a></li>
                        </ul>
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
   @include('partials.whatsapp-float')
</body>

</html>
