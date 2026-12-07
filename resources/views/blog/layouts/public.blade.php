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
                              <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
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

      @include('partials.footer')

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


