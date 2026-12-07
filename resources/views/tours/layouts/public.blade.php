<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   @php
      $tourSeoKey = match ($activeNav ?? 'tours') {
         'destinations' => 'destinations',
         'activities' => 'activities',
         default => 'tours',
      };
      $tourSchemas = [];
      $tourGaEvent = null;
      if (isset($tour) && $tour instanceof \App\Models\Tour) {
         $tourSchemas[] = \App\Services\SeoManager::touristTripSchema($tour);
         $tourSchemas[] = \App\Services\SeoManager::breadcrumbSchema([
            ['name' => 'Home', 'url' => '/'],
            ['name' => 'Tours', 'url' => '/tours'],
            ['name' => $tour->title, 'url' => '/tours/' . $tour->slug],
         ]);
         $tourGaEvent = [
            'name' => 'view_item',
            'params' => [
               'item_id' => $tour->slug,
               'item_name' => $tour->title,
               'item_category' => $tour->category?->name ?? 'Sri Lanka Tour',
            ],
         ];
      } else {
         $tourSchemas[] = \App\Services\SeoManager::breadcrumbSchema([
            ['name' => 'Home', 'url' => '/'],
            ['name' => ucfirst($tourSeoKey), 'url' => '/' . $tourSeoKey],
         ]);
      }
      $tourSeoOverrides = array_filter([
         'title' => $seoTitle ?? null,
         'description' => $metaDescription ?? null,
         'keywords' => $metaKeywords ?? null,
         'canonical' => $canonicalUrl ?? null,
         'og_type' => $ogType ?? 'website',
         'og_title' => $ogTitle ?? null,
         'og_description' => $ogDescription ?? null,
         'og_image' => $ogImage ?? null,
         'noindex' => !empty($isPreview),
         'schemas' => $tourSchemas,
         'ga_event' => $tourGaEvent,
      ], fn ($v) => $v !== null);
   @endphp
   @include('partials.seo-head', ['seoMeta' => \App\Services\SeoManager::pageMeta($tourSeoKey, $tourSeoOverrides)])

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
   <link rel="stylesheet" href="{{ asset('assets/css/daterangepicker.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/range-slider.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v=7">
   <style>
      /* Senuka Tours — Polished Tour Card Shadow, Title & View Tour Button */
      .tp-tour-item.senuka-tour-card {
         display: flex;
         flex-direction: column;
         height: calc(100% - 30px);
         margin-bottom: 30px !important;
         background: #ffffff;
         border-radius: 16px;
         border: 1px solid #cbd5e1 !important;
         box-shadow: 0 6px 22px rgba(15, 23, 42, 0.09) !important;
         overflow: hidden;
         transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      }
      .tp-tour-item.senuka-tour-card:hover {
         transform: translateY(-4px);
         border-color: #94a3b8 !important;
         box-shadow: 0 16px 36px rgba(20, 66, 48, 0.16) !important;
      }
      /* Tour Page Filter Sidebar — Visible Dividers & Checkboxes */
      .tp-filter-sidebar {
         background: #ffffff;
         border: 1px solid #cbd5e1;
         border-radius: 16px;
         padding: 22px 20px;
         box-shadow: 0 6px 20px rgba(15, 23, 42, 0.07);
      }
      .tp-filter-sidebar .tp-filter-item {
         border-bottom: 1px solid #cbd5e1 !important;
         padding-bottom: 18px !important;
         margin-bottom: 18px !important;
      }
      .tp-filter-sidebar .tp-filter-item:last-of-type {
         border-bottom: none !important;
      }
      .tp-filter-sidebar .tp-filter-search input.tp-input {
         border: 1px solid #94a3b8 !important;
         border-radius: 8px;
      }
      .tp-filter-checkbox ul li label::after {
         z-index: 1 !important;
         border: 1.5px solid #64748b !important;
         background-color: #ffffff !important;
         border-radius: 4px !important;
      }
      .tp-filter-checkbox ul li input:checked ~ label::after {
         background-color: #144230 !important;
         border-color: #144230 !important;
      }
      .tp-filter-checkbox ul li label::before {
         z-index: 2 !important;
         border: none !important;
         background: transparent !important;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-content {
         display: flex;
         flex-direction: column;
         flex: 1 1 auto;
         padding: 20px 20px 22px;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-title {
         font-size: 19px;
         line-height: 1.38;
         min-height: 2.76em;
         max-height: 2.76em;
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         overflow: hidden;
         margin-bottom: 12px !important;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-title a {
         color: #0e1f18;
         transition: color 0.2s ease;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-title a:hover {
         color: #144230;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-footer {
         margin-top: auto;
         padding-top: 16px;
         border-top: 1px solid #edf2ef;
         display: flex;
         align-items: center;
         justify-content: space-between;
         gap: 12px;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-price {
         min-width: 0;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-new-price {
         font-size: 17px;
         color: #144230;
         white-space: nowrap;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-suffix {
         font-size: 12px;
         color: #6b7280;
         display: block;
         line-height: 1.2;
      }
      .senuka-view-tour-btn {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 7px;
         padding: 10px 18px;
         border-radius: 999px;
         background: linear-gradient(135deg, #144230 0%, #1c5c43 100%);
         color: #ffffff !important;
         font-family: 'Inter', sans-serif;
         font-size: 13.5px;
         font-weight: 600;
         letter-spacing: 0.01em;
         white-space: nowrap;
         flex-shrink: 0;
         text-decoration: none !important;
         box-shadow: 0 4px 12px rgba(20, 66, 48, 0.22);
         transition: all 0.22s ease;
      }
      .senuka-view-tour-btn svg {
         transition: transform 0.22s ease;
      }
      .senuka-view-tour-btn:hover {
         background: linear-gradient(135deg, #D2912A 0%, #B65920 100%);
         color: #ffffff !important;
         box-shadow: 0 6px 16px rgba(182, 89, 32, 0.28);
         transform: translateY(-1px);
      }
      .senuka-view-tour-btn:hover svg {
         transform: translateX(3px);
      }
   </style>
   @stack('styles')
</head>

<body>
   @if(!empty($isPreview))
   <div style="background: #144230; color: #fff; padding: 10px 20px; font-size: 14px; position: sticky; top: 0; z-index: 9999; border-bottom: 3px solid #D2912A;">
      <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
         <div>
            <strong><i class="fas fa-eye me-1"></i> Administrator Tour Preview Mode</strong>
            <span class="ms-2 badge bg-warning text-dark">Status: {{ ucfirst($tour->display_status ?? 'Draft') }}</span>
            <span class="ms-2 opacity-75 d-none d-md-inline">Draft and scheduled tours remain hidden from public visitors.</span>
         </div>
         <div class="d-flex gap-2">
            @if(!empty($tour?->id))
               <a href="{{ route('admin.tours.edit', $tour) }}" class="btn btn-sm btn-light fw-semibold py-1 px-3">Back to Editor</a>
            @endif
            <a href="{{ route('admin.tours.index') }}" class="btn btn-sm btn-outline-light py-1 px-3">All Tours</a>
         </div>
      </div>
   </div>
   @endif

   <!-- preloader-here start -->
   <div id="loading">
      <div class="loader">
         <div class="plane">
            <img src="{{ asset('assets/img/preloader/fly.png') }}" class="plane-img" alt="Loading">
         </div>
         <div class="earth-wrapper">
            <div class="earth"></div>
         </div>
      </div>
   </div>
   <!-- preloader-here end -->

   <!-- back to top start -->
   <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn">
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
            <a href="{{ url('index.html') }}"><img width="145" src="{{ asset('assets/img/logo/logo.png') }}?v=2" alt="Senuka Tours"></a>
         </div>
         <div class="tp-offcanvas-close">
            <button class="tp-offcanvas-close-button"><i class="fal fa-times"></i></button>
         </div>
      </div>
      <div class="tp-header-search p-relative mb-30">
         <form action="{{ route('tours.index') }}" method="GET">
            <input class="tp-input" type="text" name="search" value="{{ request('search') }}" placeholder="Search Sri Lanka tours...">
            <button class="tp-header-search-btn" type="submit">
               <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M5.64267 10.7857C8.48288 10.7857 10.7853 8.48318 10.7853 5.64286C10.7853 2.80254 8.48288 0.5 5.64267 0.5C2.80245 0.5 0.5 2.80254 0.5 5.64286C0.5 8.48318 2.80245 10.7857 5.64267 10.7857Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.5 12.5L9.92871 9.92857" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
               </svg>
            </button>
         </form>
      </div>
      <div class="tp-offcanvas-menu mb-50">
         <nav>
            <ul>
               <li><a href="{{ url('index.html') }}">Home</a></li>
               <li class="{{ ($activeNav ?? 'tours') === 'tours' ? 'active' : '' }}"><a href="{{ route('tours.index') }}">Tours</a></li>
               <li class="{{ ($activeNav ?? '') === 'destinations' ? 'active' : '' }}"><a href="{{ route('destinations.index') }}">Destinations</a></li>
               <li class="{{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}"><a href="{{ route('activities.index') }}">Activities</a></li>
               <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
               <li><a href="{{ url('about.html') }}">About Us</a></li>
               <li><a href="{{ route('blog.index') }}">Blog</a></li>
               <li><a href="{{ url('contact.html') }}">Contact</a></li>
            </ul>
         </nav>
      </div>
      <div class="tp-offcanvas-info mb-50">
         <h3 class="tp-offcanvas-title">Information</h3>
         <span><a href="tel:(406)555-0120">(406) 555-0120</a></span>
         <span><a href="mailto:info@senukatours.lk">info@senukatours.lk</a></span>
         <span><a href="{{ url('contact.html') }}">Colombo, Sri Lanka</a></span>
      </div>
   </div>
   <div class="tp-offcanvas-overlay"></div>
   <!-- tp-offcanvas end -->

   @yield('before_header')

   <header class="tp-header-height">
      <div id="header-sticky" class="tp-header-blur tp-header-area {{ $headerExtraClass ?? '' }} tp-header-lg-ptb">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-xl-7 col-6">
                  <div class="tp-header-left d-flex align-items-center">
                     <div class="tp-header-logo mr-60">
                        <a href="{{ url('index.html') }}">
                           <img width="155" src="{{ asset('assets/img/logo/logo.png') }}?v=2" alt="Senuka Tours">
                        </a>
                     </div>
                     <div class="tp-main-menu tp-menu-dropdown d-none d-xl-block">
                        <nav class="tp-mobile-menu-active">
                           <ul>
                              <li><a href="{{ url('index.html') }}">Home</a></li>
                              <li class="{{ ($activeNav ?? 'tours') === 'tours' ? 'active' : '' }}"><a href="{{ route('tours.index') }}">Tours</a></li>
                              <li class="{{ ($activeNav ?? '') === 'destinations' ? 'active' : '' }}"><a href="{{ route('destinations.index') }}">Destinations</a></li>
               <li class="{{ ($activeNav ?? '') === 'activities' ? 'active' : '' }}"><a href="{{ route('activities.index') }}">Activities</a></li>
                              <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                              <li><a href="{{ url('about.html') }}">About Us</a></li>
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
                           @if(empty(request('search')))
                           <div class="tp-header-typing-wrap">
                              <span class="typed-text"></span>
                              <div class="typed-strings d-none">
                                 <span>Kandy</span>
                                 <span>Ella</span>
                                 <span>Yala Safari</span>
                                 <span>Sigiriya</span>
                                 <span>Mirissa</span>
                                 <span>Trincomalee</span>
                              </div>
                           </div>
                           @endif
                           <input class="tp-input" type="text" name="search" value="{{ request('search') }}" placeholder="Search for">
                           <button class="tp-header-search-btn" type="submit">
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
                        <button class="tp-header-toogle">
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
      @yield('content')
   </main>

   <footer>
      <div class="tp-footer-area tp-footer-two z-index-2">
         <div class="container">
            <div class="tp-footer-widget-wrap pt-95 pb-70">
               <div class="row">
                  <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-1 mb-30">
                        <div class="tp-footer-logo mb-20">
                           <a href="{{ url('index.html') }}">
                              <img width="150" src="{{ asset('assets/img/logo/logo.png') }}?v=2" alt="Senuka Tours">
                           </a>
                        </div>
                        <p class="tp-footer-dec">Curated Sri Lanka cultural, wildlife, hill-country, and coastal tours crafted by local specialists.</p>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-4 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-2 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Company</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="{{ url('about.html') }}">About Us</a></li>
                              <li><a href="{{ route('tours.index') }}">Tours</a></li>
                              <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ url('contact.html') }}">Contact</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-3 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Useful Links</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="{{ url('privacy-policy.html') }}">Privacy Policy</a></li>
                              <li><a href="{{ url('faq.html') }}">FAQ</a></li>
                              <li><a href="{{ url('contact.html') }}">Contact Us</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-3 col-xl-2 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-4 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Services</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="{{ route('tours.index') }}">Tour Packages</a></li>
                              <li><a href="{{ route('blog.index') }}">Travel Guides & Tips</a></li>
                              <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-5 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Contact</h3>
                        <div class="tp-footer-contact">
                           <a href="{{ url('contact.html') }}" class="location mb-20 d-inline-block">Colombo, Sri Lanka</a>
                           <span class="support d-block mb-10">Support :</span>
                           <a href="tel:+(704)555-0127" class="phone">+(704) 555-0127</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tp-copyright-wrap pt-25 pb-15">
               <div class="row align-items-center">
                  <div class="col-lg-5">
                     <div class="tp-copyright-text">
                        <p class="tp-ff-inter mb-5">{{ date('Y') }} <a href="{{ url('index.html') }}">Senuka Tours</a> © All rights reserved</p>
                     </div>
                  </div>
                  <div class="col-lg-7">
                     <div class="tp-copyright-payment d-flex flex-wrap align-items-center justify-content-lg-end">
                        <p class="fw-600 mb-5">Payment Channels :</p>
                        <a href="#"><img src="{{ asset('assets/img/footer/payment.png') }}" alt="Payments"></a>
                     </div>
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
   <script src="{{ asset('assets/js/nice-select.js') }}"></script>
   <script src="{{ asset('assets/js/purecounter.js') }}"></script>
   <script src="{{ asset('assets/js/moment.min.js') }}"></script>
   <script src="{{ asset('assets/js/daterangepicker.js') }}"></script>
   <script src="{{ asset('assets/js/btnloadmore.js') }}"></script>
   <script src="{{ asset('assets/js/typed.js') }}"></script>
   <script src="{{ asset('assets/js/wow.min.js') }}"></script>
   <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
   <script src="{{ asset('assets/js/slider-init.js') }}"></script>
   <script src="{{ asset('assets/js/main.js') }}"></script>
   @stack('scripts')
   @include('partials.whatsapp-float')
</body>

</html>


