<!doctype html>
<html class="no-js" lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   @include('partials.seo-head', [
      'seoMeta' => \App\Services\SeoManager::pageMeta('gallery', [
         'schemas' => [
            \App\Services\SeoManager::breadcrumbSchema([
               ['name' => 'Home', 'url' => '/'],
               ['name' => 'Gallery', 'url' => '/gallery'],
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
         --st-forest-dark: #0c2b1f;
         --st-forest-light: #1c5c43;
         --st-gold: #D2912A;
         --st-sage: #f4f8f5;
         --st-ink: #0f1f18;
         --st-muted: #55655e;
         --st-border: #d5e0d9;
      }

      /* A. Hero Section */
      .st-gallery-hero {
         position: relative;
         min-height: 430px;
         display: flex;
         align-items: center;
         padding: 108px 0 92px;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-gallery-hero::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(105deg, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.52) 58%, rgba(0, 0, 0, 0.28) 100%);
         z-index: 1;
      }
      .st-gallery-hero .container {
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
         margin-bottom: 22px;
      }
      .st-breadcrumb-nav a {
         color: #f6d591;
         text-decoration: none;
         font-weight: 600;
      }
      .st-gallery-hero h1 {
         font-size: clamp(36px, 4.8vw, 58px);
         font-weight: 700;
         line-height: 1.1;
         letter-spacing: -0.025em;
         color: #ffffff;
         margin-bottom: 18px;
      }
      .st-gallery-hero p {
         font-size: 17.5px;
         line-height: 1.72;
         color: rgba(255, 255, 255, 0.9);
         max-width: 640px;
         margin-bottom: 0;
      }

      /* B. Category Filter Bar */
      .st-filter-bar {
         display: flex;
         align-items: center;
         gap: 10px;
         overflow-x: auto;
         padding: 6px 2px 10px;
         scrollbar-width: none;
         -webkit-overflow-scrolling: touch;
      }
      .st-filter-bar::-webkit-scrollbar {
         display: none;
      }
      .st-filter-pill {
         flex: 0 0 auto;
         padding: 10px 20px;
         border-radius: 999px;
         border: 1.5px solid var(--st-border);
         background: #ffffff;
         color: var(--st-ink);
         font-size: 14px;
         font-weight: 600;
         cursor: pointer;
         white-space: nowrap;
         transition: all 0.22s ease;
      }
      .st-filter-pill:hover {
         border-color: var(--st-forest);
         color: var(--st-forest);
      }
      .st-filter-pill.active {
         background: var(--st-forest);
         border-color: var(--st-forest);
         color: #ffffff;
         box-shadow: 0 8px 20px rgba(20, 66, 48, 0.22);
      }

      /* C. Editorial Asymmetric Masonry Grid (12-column intentional rhythm) */
      .st-editorial-grid {
         display: grid;
         grid-template-columns: repeat(12, minmax(0, 1fr));
         grid-auto-rows: 108px;
         grid-auto-flow: dense;
         gap: 18px;
         transition: opacity 0.25s ease;
      }
      .st-editorial-grid.is-loading {
         opacity: 0.48;
      }
      .st-masonry-item {
         position: relative;
         border-radius: 16px;
         overflow: hidden;
         background: #e9efec;
         cursor: pointer;
         padding: 0;
         border: 0;
         text-align: left;
         display: block;
         width: 100%;
         height: 100%;
         box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
      }
      .st-masonry-item img {
         width: 100%;
         height: 100%;
         object-fit: cover;
         display: block;
         transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
      }
      .st-masonry-item:hover img,
      .st-masonry-item:focus-visible img {
         transform: scale(1.06);
      }
      .st-masonry-overlay {
         position: absolute;
         inset: 0;
         background: linear-gradient(180deg, rgba(0, 0, 0, 0.0) 35%, rgba(0, 0, 0, 0.78) 100%);
         opacity: 0;
         display: flex;
         flex-direction: column;
         justify-content: flex-end;
         padding: 22px 22px 20px;
         color: #ffffff;
         transition: opacity 0.28s ease;
      }
      .st-masonry-item:hover .st-masonry-overlay,
      .st-masonry-item:focus-visible .st-masonry-overlay {
         opacity: 1;
      }
      .st-masonry-cat {
         display: inline-block;
         align-self: flex-start;
         padding: 4px 11px;
         border-radius: 999px;
         background: rgba(210, 145, 42, 0.92);
         color: #ffffff;
         font-size: 11px;
         font-weight: 700;
         letter-spacing: 0.06em;
         text-transform: uppercase;
         margin-bottom: 8px;
      }
      .st-masonry-title {
         font-size: 17px;
         font-weight: 700;
         line-height: 1.3;
         margin: 0 0 4px;
         color: #ffffff;
      }
      .st-masonry-caption {
         font-size: 13.5px;
         line-height: 1.5;
         color: rgba(255, 255, 255, 0.88);
         margin: 0;
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         overflow: hidden;
      }

      /* Deliberate Asymmetric Editorial Pattern (12-tile cycle — never a uniform grid) */
      .st-tile-0  { grid-column: span 7; grid-row: span 4; }
      .st-tile-1  { grid-column: span 5; grid-row: span 5; }
      .st-tile-2  { grid-column: span 3; grid-row: span 3; }
      .st-tile-3  { grid-column: span 4; grid-row: span 3; }
      .st-tile-4  { grid-column: span 5; grid-row: span 3; }
      .st-tile-5  { grid-column: span 7; grid-row: span 4; }
      .st-tile-6  { grid-column: span 5; grid-row: span 4; }
      .st-tile-7  { grid-column: span 4; grid-row: span 4; }
      .st-tile-8  { grid-column: span 8; grid-row: span 3; }
      .st-tile-9  { grid-column: span 4; grid-row: span 3; }
      .st-tile-10 { grid-column: span 6; grid-row: span 4; }
      .st-tile-11 { grid-column: span 6; grid-row: span 3; }
      .st-tile-featured { grid-column: span 7; grid-row: span 4; }

      /* Tablet responsive editorial adaptation */
      @media (max-width: 991.98px) {
         .st-editorial-grid {
            grid-template-columns: repeat(6, minmax(0, 1fr));
            grid-auto-rows: 96px;
            gap: 14px;
         }
         .st-tile-0, .st-tile-5, .st-tile-8, .st-tile-featured { grid-column: span 6; grid-row: span 3; }
         .st-tile-1, .st-tile-6, .st-tile-7 { grid-column: span 3; grid-row: span 4; }
         .st-tile-2, .st-tile-3, .st-tile-4, .st-tile-9, .st-tile-10, .st-tile-11 { grid-column: span 3; grid-row: span 3; }
      }

      /* Mobile responsive adaptation (retains visual rhythm without forcing desktop spans) */
      @media (max-width: 575.98px) {
         .st-editorial-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 105px;
            gap: 12px;
         }
         .st-tile-0, .st-tile-5, .st-tile-8, .st-tile-featured { grid-column: span 2; grid-row: span 2; }
         .st-tile-1, .st-tile-6 { grid-column: span 1; grid-row: span 3; }
         .st-tile-2, .st-tile-3, .st-tile-4, .st-tile-7, .st-tile-9, .st-tile-10, .st-tile-11 { grid-column: span 1; grid-row: span 2; }
         .st-masonry-overlay {
            opacity: 1;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.0) 55%, rgba(0, 0, 0, 0.65) 100%);
            padding: 14px;
         }
         .st-masonry-title { font-size: 14px; }
         .st-masonry-caption { display: none; }
      }

      /* Load More Button */
      .st-btn-load-more {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 14px 36px;
         border-radius: 999px;
         background: var(--st-forest);
         color: #ffffff;
         border: 2px solid var(--st-forest);
         font-size: 15px;
         font-weight: 600;
         cursor: pointer;
         transition: all 0.25s ease;
      }
      .st-btn-load-more:hover:not(:disabled) {
         background: var(--st-gold);
         border-color: var(--st-gold);
         transform: translateY(-2px);
      }
      .st-btn-load-more:disabled {
         opacity: 0.7;
         cursor: wait;
      }

      /* Empty State */
      .st-empty-gallery {
         background: var(--st-sage);
         border: 1px solid var(--st-border);
         border-radius: 22px;
         padding: 72px 28px;
         text-align: center;
      }

      /* E. Full-Screen Lightbox */
      .st-lightbox {
         position: fixed;
         inset: 0;
         z-index: 10500;
         background: rgba(8, 12, 10, 0.94);
         backdrop-filter: blur(8px);
         display: none;
         flex-direction: column;
         justify-content: center;
         align-items: center;
         padding: 24px 68px;
      }
      .st-lightbox.is-open {
         display: flex;
      }
      .st-lightbox-stage {
         max-width: 1180px;
         max-height: 78vh;
         display: flex;
         align-items: center;
         justify-content: center;
      }
      .st-lightbox-stage img {
         max-width: 100%;
         max-height: 78vh;
         border-radius: 12px;
         object-fit: contain;
         box-shadow: 0 24px 64px rgba(0, 0, 0, 0.55);
      }
      .st-lightbox-meta {
         margin-top: 18px;
         text-align: center;
         max-width: 720px;
         color: #ffffff;
      }
      .st-lightbox-meta h3 {
         font-size: 19px;
         font-weight: 700;
         color: #ffffff;
         margin: 0 0 6px;
      }
      .st-lightbox-meta p {
         font-size: 14.5px;
         color: rgba(255, 255, 255, 0.8);
         margin: 0;
      }
      .st-lightbox-counter {
         position: absolute;
         top: 22px;
         left: 26px;
         color: rgba(255, 255, 255, 0.8);
         font-size: 14px;
         font-weight: 600;
      }
      .st-lightbox-close {
         position: absolute;
         top: 18px;
         right: 22px;
         width: 46px;
         height: 46px;
         border-radius: 50%;
         border: 1px solid rgba(255, 255, 255, 0.28);
         background: rgba(255, 255, 255, 0.1);
         color: #ffffff;
         font-size: 20px;
         cursor: pointer;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         transition: background 0.2s ease;
      }
      .st-lightbox-close:hover {
         background: rgba(255, 255, 255, 0.24);
      }
      .st-lightbox-nav {
         position: absolute;
         top: 50%;
         transform: translateY(-50%);
         width: 50px;
         height: 50px;
         border-radius: 50%;
         border: 1px solid rgba(255, 255, 255, 0.28);
         background: rgba(255, 255, 255, 0.1);
         color: #ffffff;
         font-size: 18px;
         cursor: pointer;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         transition: background 0.2s ease;
      }
      .st-lightbox-nav:hover {
         background: var(--st-gold);
         border-color: var(--st-gold);
      }
      .st-lightbox-prev { left: 20px; }
      .st-lightbox-next { right: 20px; }
      @media (max-width: 767.98px) {
         .st-lightbox { padding: 20px 16px; }
         .st-lightbox-nav { width: 42px; height: 42px; top: auto; bottom: 20px; transform: none; }
         .st-lightbox-prev { left: 20px; }
         .st-lightbox-next { right: 20px; }
      }

      /* F. Closing CTA */
      .st-gallery-cta {
         position: relative;
         padding: 104px 0;
         background-size: cover;
         background-position: center;
         overflow: hidden;
      }
      .st-gallery-cta::before {
         content: '';
         position: absolute;
         inset: 0;
         background: linear-gradient(180deg, rgba(0, 0, 0, 0.64) 0%, rgba(0, 0, 0, 0.78) 100%);
      }
      .st-gallery-cta .container {
         position: relative;
         z-index: 2;
      }
      .st-btn-gold {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         padding: 14px 32px;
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
               <li class="active"><a href="{{ route('gallery.index') }}">Gallery</a></li>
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
               <div class="col-xl-8 col-6">
                  <div class="tp-header-left d-flex align-items-center">
                     <div class="tp-header-logo mr-40">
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
                              <li class="active"><a href="{{ route('gallery.index') }}">Gallery</a></li>
                              <li><a href="{{ route('about') }}">About Us</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ route('contact.index') }}">Contact</a></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
               <div class="col-xl-4 col-6">
                  <div class="tp-header-option d-flex align-items-center justify-content-end">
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
      <!-- A. HERO SECTION -->
      <section class="st-gallery-hero" style="background-image: url('{{ asset('assets/img/breadcrumb/bg-9.jpg') }}');">
         <div class="container">
            <div class="row">
               <div class="col-xl-8 col-lg-10">
                  <nav aria-label="Breadcrumb" class="st-breadcrumb-nav">
                     <a href="{{ route('home') }}">Home</a>
                     <i class="fas fa-chevron-right" style="font-size: 10px; opacity: 0.7;"></i>
                     <span>Gallery</span>
                  </nav>
                  <h1>Moments Across Sri Lanka</h1>
                  <p>
                     Explore the beauty, culture, landscapes, and unforgettable experiences of Sri Lanka through our travel gallery.
                  </p>
               </div>
            </div>
         </div>
      </section>

      <!-- B & C. CATEGORY FILTERS + EDITORIAL MASONRY GALLERY -->
      <section class="py-5" style="padding-top: 72px !important; padding-bottom: 92px !important;">
         <div class="container">
            <!-- Dynamic Category Filter Bar -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-2">
               <div class="st-filter-bar" role="tablist" aria-label="Gallery categories" id="galleryFilterBar">
                  <button
                     type="button"
                     class="st-filter-pill {{ $activeCategorySlug === '' || $activeCategorySlug === 'all' ? 'active' : '' }}"
                     data-category="">
                     All Photos
                  </button>
                  @foreach($categories as $category)
                     <button
                        type="button"
                        class="st-filter-pill {{ $activeCategorySlug === $category->slug ? 'active' : '' }}"
                        data-category="{{ $category->slug }}">
                        {{ $category->name }}
                     </button>
                  @endforeach
               </div>
               <div class="small text-muted" id="galleryCountLabel">
                  @if($totalImages > 0)
                     Showing <span id="galleryShownCount">{{ count($images) }}</span> of <span id="galleryTotalCount">{{ $totalImages }}</span> photos
                  @endif
               </div>
            </div>

            <!-- Asymmetric Editorial Masonry Grid -->
            <div id="galleryGridWrap">
               @if(count($images) > 0)
                  <div class="st-editorial-grid" id="galleryGrid">
                     @foreach($images as $idx => $img)
                        @php
                           $tileClass = ($img->is_featured && $idx % 5 === 0) ? 'st-tile-featured' : 'st-tile-' . ($idx % 12);
                        @endphp
                        <button
                           type="button"
                           class="st-masonry-item {{ $tileClass }}"
                           data-index="{{ $idx }}"
                           aria-label="{{ $img->title ?: $img->alt_text }}">
                           <img
                              src="{{ $img->thumbnail_url }}"
                              alt="{{ $img->alt_text }}"
                              @if($img->width && $img->height) width="{{ $img->width }}" height="{{ $img->height }}" @endif
                              loading="lazy"
                              onerror="this.onerror=null;this.src='{{ asset('assets/img/about/hero-sri-lanka.jpg') }}';">
                           <div class="st-masonry-overlay">
                              @if($img->category)
                                 <span class="st-masonry-cat">{{ $img->category->name }}</span>
                              @endif
                              @if($img->title)
                                 <h2 class="st-masonry-title">{{ $img->title }}</h2>
                              @endif
                              @if($img->caption)
                                 <p class="st-masonry-caption">{{ $img->caption }}</p>
                              @endif
                           </div>
                        </button>
                     @endforeach
                  </div>
               @else
                  <div class="st-editorial-grid d-none" id="galleryGrid"></div>
               @endif

               <!-- Attractive Empty State -->
               <div class="st-empty-gallery {{ count($images) > 0 ? 'd-none' : '' }}" id="galleryEmptyState">
                  <div class="mb-3" style="font-size: 42px; color: var(--st-forest); opacity: 0.65;">
                     <i class="fas fa-camera-retro"></i>
                  </div>
                  <h2 class="h4 fw-bold mb-2" style="color: var(--st-ink);">Our Sri Lanka Gallery Is Growing</h2>
                  <p class="mx-auto mb-4" style="color: var(--st-muted); max-width: 520px; line-height: 1.7;">
                     No published photos are available in this category just yet. Explore our curated Sri Lanka tours or check back soon as we add new moments from across the island.
                  </p>
                  <a href="{{ route('tours.index') }}" class="st-btn-gold">
                     Explore Our Tours <i class="fas fa-arrow-right"></i>
                  </a>
               </div>
            </div>

            <!-- D. LOAD MORE -->
            <div class="text-center mt-5 {{ $hasMore ? '' : 'd-none' }}" id="galleryLoadMoreWrap">
               <button type="button" class="st-btn-load-more" id="galleryLoadMoreBtn">
                  <span class="load-more-label">Load More Photos</span>
                  <i class="fas fa-plus load-more-icon"></i>
               </button>
            </div>
         </div>
      </section>

      <!-- F. CLOSING CTA -->
      <section class="st-gallery-cta text-center" style="background-image: url('{{ asset('assets/img/breadcrumb/bg-15.jpg') }}');">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-8 col-lg-9">
                  <h2 class="text-white fw-bold mb-3" style="font-size: clamp(30px, 4vw, 48px); letter-spacing: -0.02em;">
                     Your Next Sri Lankan Adventure Starts Here
                  </h2>
                  <p class="mb-4 mx-auto" style="color: rgba(255,255,255,0.88); font-size: 17.5px; line-height: 1.72; max-width: 600px;">
                     Let us help you experience the beauty of Sri Lanka with a journey designed around you.
                  </p>
                  <a href="{{ route('tours.index') }}" class="st-btn-gold">
                     Explore Our Tours
                     <i class="fas fa-arrow-right"></i>
                  </a>
               </div>
            </div>
         </div>
      </section>
   </main>

   <!-- E. FULL-SCREEN ACCESSIBLE LIGHTBOX -->
   <div class="st-lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Full-screen photo viewer" aria-hidden="true">
      <div class="st-lightbox-counter" id="lightboxCounter">1 / 1</div>
      <button type="button" class="st-lightbox-close" id="lightboxClose" aria-label="Close photo viewer">
         <i class="fas fa-times"></i>
      </button>
      <button type="button" class="st-lightbox-nav st-lightbox-prev" id="lightboxPrev" aria-label="Previous photo">
         <i class="fas fa-chevron-left"></i>
      </button>
      <div class="st-lightbox-stage">
         <img id="lightboxImg" src="" alt="">
      </div>
      <button type="button" class="st-lightbox-nav st-lightbox-next" id="lightboxNext" aria-label="Next photo">
         <i class="fas fa-chevron-right"></i>
      </button>
      <div class="st-lightbox-meta">
         <h3 id="lightboxTitle"></h3>
         <p id="lightboxCaption"></p>
      </div>
   </div>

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
   <script src="{{ asset('assets/js/wow.min.js') }}"></script>
   <script src="{{ asset('assets/js/main.js') }}"></script>
   <script>
      (function () {
         var feedUrl = @json(route('gallery.feed'));
         var fallbackImg = @json(asset('assets/img/about/hero-sri-lanka.jpg'));
         var items = @json(collect($images)->map(fn ($img) => $img->toPublicArray())->values());
         var activeCategory = @json($activeCategorySlug);
         var nextPage = @json($hasMore ? $nextPage : null);
         var totalCount = @json($totalImages);

         var grid = document.getElementById('galleryGrid');
         var emptyState = document.getElementById('galleryEmptyState');
         var loadMoreWrap = document.getElementById('galleryLoadMoreWrap');
         var loadMoreBtn = document.getElementById('galleryLoadMoreBtn');
         var countLabel = document.getElementById('galleryCountLabel');
         var filterBar = document.getElementById('galleryFilterBar');

         var lightbox = document.getElementById('galleryLightbox');
         var lbImg = document.getElementById('lightboxImg');
         var lbTitle = document.getElementById('lightboxTitle');
         var lbCaption = document.getElementById('lightboxCaption');
         var lbCounter = document.getElementById('lightboxCounter');
         var lbClose = document.getElementById('lightboxClose');
         var lbPrev = document.getElementById('lightboxPrev');
         var lbNext = document.getElementById('lightboxNext');
         var currentIdx = 0;

         function escapeHtml(str) {
            return String(str || '')
               .replace(/&/g, '&amp;')
               .replace(/</g, '&lt;')
               .replace(/>/g, '&gt;')
               .replace(/"/g, '&quot;');
         }

         function createTileElement(item, index) {
            var btn = document.createElement('button');
            btn.type = 'button';
            var tileClass = (item.is_featured && index % 5 === 0) ? 'st-tile-featured' : ('st-tile-' + (index % 12));
            btn.className = 'st-masonry-item ' + tileClass;
            btn.setAttribute('data-index', String(index));
            btn.setAttribute('aria-label', item.title || item.alt_text || 'Gallery photo');

            var img = document.createElement('img');
            img.src = item.thumbnail_url || item.image_url;
            img.alt = item.alt_text || 'Sri Lanka travel photo';
            img.loading = 'lazy';
            if (item.width && item.height) {
               img.width = item.width;
               img.height = item.height;
            }
            img.onerror = function () {
               this.onerror = null;
               this.src = fallbackImg;
            };
            btn.appendChild(img);

            var overlay = document.createElement('div');
            overlay.className = 'st-masonry-overlay';
            var html = '';
            if (item.category && item.category.name) {
               html += '<span class="st-masonry-cat">' + escapeHtml(item.category.name) + '</span>';
            }
            if (item.title) {
               html += '<h2 class="st-masonry-title">' + escapeHtml(item.title) + '</h2>';
            }
            if (item.caption) {
               html += '<p class="st-masonry-caption">' + escapeHtml(item.caption) + '</p>';
            }
            overlay.innerHTML = html;
            btn.appendChild(overlay);

            return btn;
         }

         function updateCounters() {
            if (totalCount > 0) {
               countLabel.innerHTML = 'Showing <span id="galleryShownCount">' + items.length + '</span> of <span id="galleryTotalCount">' + totalCount + '</span> photos';
            } else {
               countLabel.innerHTML = '';
            }
            loadMoreWrap.classList.toggle('d-none', !nextPage);
         }

         function fetchFeed(category, page, append) {
            var params = new URLSearchParams();
            if (category) params.set('category', category);
            params.set('page', String(page));

            if (!append) {
               grid.classList.add('is-loading');
            } else if (loadMoreBtn) {
               loadMoreBtn.disabled = true;
               loadMoreBtn.querySelector('.load-more-label').textContent = 'Loading...';
               loadMoreBtn.querySelector('.load-more-icon').className = 'fas fa-spinner fa-spin load-more-icon';
            }

            fetch(feedUrl + '?' + params.toString(), { headers: { Accept: 'application/json' } })
               .then(function (res) { return res.json(); })
               .then(function (data) {
                  var incoming = data.images || [];
                  totalCount = data.total || 0;
                  nextPage = data.has_more ? data.next_page : null;

                  if (!append) {
                     items = incoming;
                     grid.innerHTML = '';
                  } else {
                     items = items.concat(incoming);
                  }

                  var startIndex = append ? (items.length - incoming.length) : 0;
                  incoming.forEach(function (item, i) {
                     grid.appendChild(createTileElement(item, startIndex + i));
                  });

                  var hasItems = items.length > 0;
                  grid.classList.toggle('d-none', !hasItems);
                  emptyState.classList.toggle('d-none', hasItems);
                  updateCounters();
               })
               .catch(function () {})
               .finally(function () {
                  grid.classList.remove('is-loading');
                  if (loadMoreBtn) {
                     loadMoreBtn.disabled = false;
                     loadMoreBtn.querySelector('.load-more-label').textContent = 'Load More Photos';
                     loadMoreBtn.querySelector('.load-more-icon').className = 'fas fa-plus load-more-icon';
                  }
               });
         }

         if (filterBar) {
            filterBar.addEventListener('click', function (e) {
               var pill = e.target.closest('.st-filter-pill');
               if (!pill) return;
               var cat = pill.getAttribute('data-category') || '';
               if (cat === activeCategory) return;

               activeCategory = cat;
               filterBar.querySelectorAll('.st-filter-pill').forEach(function (p) {
                  p.classList.toggle('active', p === pill);
               });

               var newUrl = cat ? (window.location.pathname + '?category=' + encodeURIComponent(cat)) : window.location.pathname;
               window.history.replaceState({}, '', newUrl);
               fetchFeed(cat, 1, false);
            });
         }

         if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function () {
               if (!nextPage) return;
               fetchFeed(activeCategory, nextPage, true);
            });
         }

         // Lightbox controls
         function openLightbox(index) {
            if (!items.length) return;
            currentIdx = (index + items.length) % items.length;
            var item = items[currentIdx];
            lbImg.src = item.image_url || item.thumbnail_url || fallbackImg;
            lbImg.alt = item.alt_text || '';
            lbTitle.textContent = item.title || (item.category ? item.category.name : '');
            lbCaption.textContent = item.caption || '';
            lbCounter.textContent = (currentIdx + 1) + ' / ' + items.length;
            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            lbClose.focus();
         }

         function closeLightbox() {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
         }

         grid.addEventListener('click', function (e) {
            var tile = e.target.closest('.st-masonry-item');
            if (!tile) return;
            openLightbox(parseInt(tile.getAttribute('data-index') || '0', 10));
         });

         lbClose.addEventListener('click', closeLightbox);
         lbPrev.addEventListener('click', function () { openLightbox(currentIdx - 1); });
         lbNext.addEventListener('click', function () { openLightbox(currentIdx + 1); });

         lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) closeLightbox();
         });

         document.addEventListener('keydown', function (e) {
            if (!lightbox.classList.contains('is-open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') openLightbox(currentIdx - 1);
            if (e.key === 'ArrowRight') openLightbox(currentIdx + 1);
         });

         // Touch swipe gestures for mobile lightbox
         var touchStartX = 0;
         lightbox.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
         }, { passive: true });
         lightbox.addEventListener('touchend', function (e) {
            var diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 45) {
               if (diff > 0) openLightbox(currentIdx - 1);
               else openLightbox(currentIdx + 1);
            }
         }, { passive: true });
      })();
   </script>
   @include('partials.whatsapp-float')
</body>

</html>
