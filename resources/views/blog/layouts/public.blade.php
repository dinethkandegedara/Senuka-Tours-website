<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   @php
      $blogSchemas = [];
      if (isset($post) && $post instanceof \App\Models\BlogPost) {
         $blogSchemas[] = \App\Services\SeoManager::blogPostingSchema($post);
         $blogSchemas[] = \App\Services\SeoManager::breadcrumbSchema([
            ['name' => 'Home', 'url' => '/'],
            ['name' => 'Blog', 'url' => '/blog'],
            ['name' => $post->title, 'url' => '/blog/' . $post->slug],
         ]);
      } else {
         $blogSchemas[] = \App\Services\SeoManager::breadcrumbSchema([
            ['name' => 'Home', 'url' => '/'],
            ['name' => 'Blog', 'url' => '/blog'],
         ]);
      }
      $blogSeoOverrides = array_filter([
         'title' => $seoTitle ?? null,
         'description' => $metaDescription ?? null,
         'keywords' => $metaKeywords ?? null,
         'canonical' => $canonicalUrl ?? null,
         'og_type' => $ogType ?? (isset($post) ? 'article' : 'website'),
         'og_title' => $ogTitle ?? null,
         'og_description' => $ogDescription ?? null,
         'og_image' => $ogImage ?? null,
         'noindex' => !empty($isPreview),
         'schemas' => $blogSchemas,
      ], fn ($v) => $v !== null);
   @endphp
   @include('partials.seo-head', ['seoMeta' => \App\Services\SeoManager::pageMeta('blog', $blogSeoOverrides)])
   @yield('head_meta')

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
   @stack('styles')
</head>

<body>
   @if(!empty($isPreview))
   <div style="background: #144230; color: #fff; padding: 10px 20px; font-size: 14px; position: sticky; top: 0; z-index: 9999; border-bottom: 3px solid #D2912A;">
      <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
         <div>
            <strong><i class="fas fa-eye me-1"></i> Administrator Preview Mode</strong>
            <span class="ms-2 badge bg-warning text-dark">
               {{ !empty($isUnsavedPreview) ? 'Unsaved Editor Preview' : 'Status: ' . ucfirst($post->display_status ?? $post->status ?? 'Draft') }}
            </span>
            <span class="ms-2 opacity-75 d-none d-md-inline">Draft & future scheduled articles remain hidden from public visitors.</span>
         </div>
         <div class="d-flex gap-2">
            @if(!empty($post?->id))
               <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-sm btn-light fw-semibold py-1 px-3">Back to Editor</a>
            @endif
            <a href="{{ route('admin.blog.index') }}" class="btn btn-sm btn-outline-light py-1 px-3">All Posts</a>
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
            <a href="{{ url('index.html') }}"><img data-width="108" width="145" src="{{ asset('assets/img/logo/logo.png') }}?v=2" alt="Senuka Tours"></a>
         </div>
         <div class="tp-offcanvas-close">
            <button class="tp-offcanvas-close-button"><i class="fal fa-times"></i></button>
         </div>
      </div>
      <div class="tp-header-search p-relative mb-30">
         <form action="{{ route('blog.index') }}" method="GET">
            <input class="tp-input" type="text" name="search" value="{{ request('search') }}" placeholder="Search travel articles...">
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
               <li><a href="{{ route('tours.index') }}">Tours</a></li>
               <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
               <li><a href="{{ route('activities.index') }}">Activities</a></li>
               <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
               <li><a href="{{ url('about.html') }}">About Us</a></li>
               <li class="active"><a href="{{ route('blog.index') }}">Blog</a></li>
               <li><a href="{{ url('contact.html') }}">Contact</a></li>
            </ul>
         </nav>
      </div>
      <div class="tp-offcanvas-content mb-40">
         <h3 class="tp-offcanvas-title">Explore Sri Lanka!</h3>
         <p>Discover authentic Sri Lankan heritage, misty mountains, wildlife safaris, and tropical coastlines.</p>
      </div>
      <div class="tp-offcanvas-gallery mb-50">
         <a class="popup-image" href="{{ asset('assets/img/tour/01.jpg') }}"><img src="{{ asset('assets/img/tour/01.jpg') }}" alt="tour"></a>
         <a class="popup-image" href="{{ asset('assets/img/tour/02.jpg') }}"><img src="{{ asset('assets/img/tour/02.jpg') }}" alt="tour"></a>
         <a class="popup-image" href="{{ asset('assets/img/tour/03.jpg') }}"><img src="{{ asset('assets/img/tour/03.jpg') }}" alt="tour"></a>
         <a class="popup-image" href="{{ asset('assets/img/tour/04.jpg') }}"><img src="{{ asset('assets/img/tour/04.jpg') }}" alt="tour"></a>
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

   <header class="tp-header-height">
      <!-- header-area-start -->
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
                              <li><a href="{{ route('tours.index') }}">Tours</a></li>
                              <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
               <li><a href="{{ route('activities.index') }}">Activities</a></li>
                              <li><a href="{{ url('about.html') }}">About Us</a></li>
                              <li class="active"><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ url('contact.html') }}">Contact</a></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
               <div class="col-xl-5 col-6">
                  <div class="tp-header-option d-flex align-items-center justify-content-end">
                     <div class="tp-header-search p-relative d-none d-xl-block">
                        <form action="{{ route('blog.index') }}" method="GET">
                           @if(empty(request('search')))
                           <div class="tp-header-typing-wrap">
                              <span class="typed-text"></span>
                              <div class="typed-strings d-none">
                                 <span>Kandy</span>
                                 <span>Ella Rock</span>
                                 <span>Yala Safari</span>
                                 <span>Mirissa</span>
                                 <span>Trincomalee</span>
                                 <span>Sri Lanka</span>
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
      <!-- header-area-end -->
   </header>

   <main>
      @yield('content')
   </main>

   <footer>
      <!-- tp-footer-area-start -->
      <div class="tp-footer-area tp-footer-two z-index-2">
         <div class="container">
            <div class="row">
               <div class="tp-footer-two-shape">
                  <img class="100%" src="{{ asset('assets/img/footer/two/shae.png') }}" alt="Senuka Tours">
               </div>
            </div>
            <div class="tp-footer-widget-wrap pt-95 pb-70">
               <div class="row">
                  <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-1 mb-30">
                        <div class="tp-footer-logo mb-20">
                           <a href="{{ url('index.html') }}">
                              <img data-width="150" width="150" src="{{ asset('assets/img/logo/logo.png') }}?v=2" alt="Senuka Tours">
                           </a>
                        </div>
                        <p class="tp-footer-dec">This service has taken my business to a<br>
                        whole new level. The design and functionality<br>
                        and user friendly.</p>
                        <div class="tp-footer-social">
                           <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M1.62839 7.77713C0.911363 7.77713 0.761719 7.91782 0.761719 8.59194V9.81416C0.761719 10.4883 0.911363 10.629 1.62839 10.629H3.36172V15.5179C3.36172 16.192 3.51136 16.3327 4.22839 16.3327H5.96172C6.67874 16.3327 6.82839 16.192 6.82839 15.5179V10.629H8.77466C9.31846 10.629 9.45859 10.5296 9.60798 10.038L9.97941 8.81579C10.2353 7.97368 10.0776 7.77713 9.14609 7.77713H6.82839V5.74009C6.82839 5.29008 7.21641 4.92527 7.69505 4.92527H10.1617C10.8787 4.92527 11.0284 4.78458 11.0284 4.11046V2.48083C11.0284 1.80671 10.8787 1.66602 10.1617 1.66602H7.69505C5.30182 1.66602 3.36172 3.49004 3.36172 5.74009V7.77713H1.62839Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></a>
                           <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.28884 0.714844H0.666992L6.14691 7.9153L1.01754 13.9556H3.38746L7.26697 9.38713L10.7118 13.9136H15.3337L9.69453 6.50391L9.70451 6.51669L14.5599 0.798959H12.19L8.58427 5.04503L5.28884 0.714844ZM3.21817 1.97588H4.65702L12.7825 12.6525H11.3436L3.21817 1.97588Z" fill="currentColor"/></svg></a>
                           <a href="#"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.66602 8.99935C1.66602 5.54238 1.66602 3.8139 2.73996 2.73996C3.8139 1.66602 5.54238 1.66602 8.99935 1.66602C12.4563 1.66602 14.1848 1.66602 15.2587 2.73996C16.3327 3.8139 16.3327 5.54238 16.3327 8.99935C16.3327 12.4563 16.3327 14.1848 15.2587 15.2587C14.1848 16.3327 12.4563 16.3327 8.99935 16.3327C5.54238 16.3327 3.8139 16.3327 2.73996 15.2587C1.66602 14.1848 1.66602 12.4563 1.66602 8.99935Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M12.4747 9.00103C12.4747 10.9195 10.9195 12.4747 9.00103 12.4747C7.08256 12.4747 5.52734 10.9195 5.52734 9.00103C5.52734 7.08256 7.08256 5.52734 9.00103 5.52734C10.9195 5.52734 12.4747 7.08256 12.4747 9.00103Z" stroke="currentColor" stroke-width="1.5"/><path d="M13.251 4.75391L13.242 4.75391" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-4 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-2 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Company</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="{{ url('about.html') }}">About Us</a></li>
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
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Blog Categories</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              @foreach(($categories ?? collect())->take(4) as $footerCat)
                                 <li><a href="{{ route('blog.category', $footerCat->slug) }}">{{ $footerCat->name }}</a></li>
                              @endforeach
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-5 mb-30">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Contact</h3>
                        <div class="tp-footer-contact">
                           <a href="https://www.google.com/maps" target="_blank" class="location mb-20 d-inline-block">4140 Parker Rd. Allentown New Mexico 31134</a>
                           <span class="support d-block mb-10">Supporter :</span>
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
      <!-- tp-footer-area-end -->
   </footer>

   <!-- JS here -->
   <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
   <script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
   <script src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
   <script src="{{ asset('assets/js/magnific-popup.js') }}"></script>
   <script src="{{ asset('assets/js/nice-select.js') }}"></script>
   <script src="{{ asset('assets/js/range-slider.js') }}"></script>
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


