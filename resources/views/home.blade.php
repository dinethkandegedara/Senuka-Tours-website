<!doctype html>
<html class="no-js" lang="zxx">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Senuka Tours</title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- Place favicon.ico in the root directory -->
   <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon.png">

   <!-- CSS here -->
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/swiper-bundle.css">
   <link rel="stylesheet" href="assets/css/magnific-popup.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/daterangepicker.css">
   <link rel="stylesheet" href="assets/css/range-slider.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/spacing.css">
   <link rel="stylesheet" href="assets/css/main.css?v=3">
   <style>
      /* Senuka Tours — Home Tour Cards & Button Consistency */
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
      .tp-tour-item.senuka-tour-card .tp-tour-content {
         display: flex;
         flex-direction: column;
         flex: 1 1 auto;
         padding: 20px 20px 22px;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-title {
         font-size: 18px;
         line-height: 1.38;
         min-height: 2.76em;
         max-height: 2.76em;
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         overflow: hidden;
         margin-bottom: 12px !important;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-title a { color: #0e1f18; transition: color 0.2s ease; }
      .tp-tour-item.senuka-tour-card .tp-tour-title a:hover { color: #144230; }
      .tp-tour-item.senuka-tour-card .tp-tour-footer {
         margin-top: auto;
         padding-top: 16px;
         border-top: 1px solid #edf2ef;
         display: flex;
         align-items: center;
         justify-content: space-between;
         gap: 10px;
      }
      .tp-tour-item.senuka-tour-card .tp-tour-price { min-width: 0; }
      .tp-tour-item.senuka-tour-card .tp-tour-new-price { font-size: 16px; color: #144230; white-space: nowrap; }
      .tp-tour-item.senuka-tour-card .tp-tour-suffix { font-size: 12px; color: #6b7280; display: block; line-height: 1.2; }
      .senuka-view-tour-btn {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         gap: 6px;
         padding: 9px 15px;
         border-radius: 999px;
         background: linear-gradient(135deg, #144230 0%, #1c5c43 100%);
         color: #ffffff !important;
         font-family: 'Inter', sans-serif;
         font-size: 13px;
         font-weight: 600;
         white-space: nowrap;
         flex-shrink: 0;
         text-decoration: none !important;
         box-shadow: 0 4px 12px rgba(20, 66, 48, 0.22);
         transition: all 0.22s ease;
      }
      .senuka-view-tour-btn svg { transition: transform 0.22s ease; }
      .senuka-view-tour-btn:hover {
         background: linear-gradient(135deg, #D2912A 0%, #B65920 100%);
         color: #ffffff !important;
         box-shadow: 0 6px 16px rgba(182, 89, 32, 0.28);
         transform: translateY(-1px);
      }
      .senuka-view-tour-btn:hover svg { transform: translateX(3px); }
      /* Hero Search Bar & Gallery */
      .senuka-hero-search {
         background: #ffffff;
         border-radius: 16px;
         padding: 14px;
         box-shadow: 0 18px 42px rgba(12, 43, 31, 0.14);
         border: 1px solid #e5ece8;
         max-width: 720px;
      }
      .senuka-hero-search .form-control,
      .senuka-hero-search .form-select {
         border: 1px solid #d1d5db !important;
         border-radius: 10px;
         height: 46px;
         font-size: 14px;
      }
      .tp-hero-5-gallery .tp-gallery-item img {
         height: 220px;
         width: 100%;
         object-fit: cover;
         border-radius: 14px;
      }
      /* About Us & Why Choose Us */
      .senuka-about-wrap {
         padding: 90px 0;
         background: #ffffff;
      }
      .senuka-about-img-wrap {
         position: relative;
         border-radius: 20px;
         overflow: hidden;
         box-shadow: 0 20px 45px rgba(20, 66, 48, 0.14);
      }
      .senuka-about-img-wrap img {
         width: 100%;
         height: 460px;
         object-fit: cover;
      }
      .senuka-about-badge {
         position: absolute;
         bottom: 20px;
         left: 20px;
         background: rgba(20, 66, 48, 0.94);
         color: #ffffff;
         padding: 14px 20px;
         border-radius: 14px;
         border-left: 4px solid #D2912A;
         box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
      }
      .senuka-why-wrap {
         padding: 90px 0;
         background: #f4f8f6;
      }
      .senuka-why-card {
         background: #ffffff;
         border: 1px solid #e3ece7;
         border-radius: 16px;
         padding: 28px 24px;
         height: 100%;
         transition: transform 0.24s ease, box-shadow 0.24s ease;
      }
      .senuka-why-card:hover {
         transform: translateY(-5px);
         box-shadow: 0 14px 32px rgba(20, 66, 48, 0.09);
      }
      .senuka-why-icon {
         width: 54px;
         height: 54px;
         border-radius: 14px;
         background: #ebf5f0;
         color: #144230;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 22px;
         margin-bottom: 18px;
      }
            /* Dark Sri Lanka Experiences Section */
      .senuka-exp-dark {
         background: linear-gradient(135deg, #092017 0%, #144230 60%, #0d2e21 100%);
         padding: 95px 0;
         position: relative;
         overflow: hidden;
      }
      .senuka-exp-card {
         background: rgba(255, 255, 255, 0.06);
         border: 1px solid rgba(255, 255, 255, 0.12);
         border-radius: 18px;
         padding: 32px 24px;
         height: 100%;
         text-align: center;
         transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease;
      }
      .senuka-exp-card:hover {
         transform: translateY(-6px);
         background: rgba(255, 255, 255, 0.11);
         border-color: rgba(210, 145, 42, 0.6);
      }
      .senuka-exp-icon {
         width: 62px;
         height: 62px;
         border-radius: 50%;
         background: rgba(210, 145, 42, 0.16);
         border: 1px solid rgba(210, 145, 42, 0.45);
         color: #f6c976;
         display: inline-flex;
         align-items: center;
         justify-content: center;
         font-size: 24px;
         margin-bottom: 20px;
      }
      /* Redesigned Editorial Why Choose Us Section */
      .senuka-why-wrap {
         padding: 95px 0;
         background: #faf9f6;
         border-top: 1px solid #edece6;
         border-bottom: 1px solid #edece6;
      }
      .senuka-why-feature {
         display: flex;
         gap: 18px;
         align-items: flex-start;
         padding: 22px 20px;
         border-radius: 14px;
         background: #ffffff;
         border: 1px solid #eceae2;
         border-left: 4px solid #144230;
         height: 100%;
         transition: border-left-color 0.22s ease, box-shadow 0.22s ease;
      }
      .senuka-why-feature:hover {
         border-left-color: #D2912A;
         box-shadow: 0 12px 28px rgba(20, 66, 48, 0.08);
      }
      .senuka-why-num {
         font-family: 'Marcellus', serif;
         font-size: 26px;
         line-height: 1;
         font-weight: 700;
         color: #D2912A;
         flex-shrink: 0;
         min-width: 34px;
      }
      /* Uniform Blog Card Image Height, Border, Shadow & Excerpt */
      .tp-blog-5-item.senuka-blog-card {
         background: #ffffff;
         border: 1px solid #cbd5e1 !important;
         border-radius: 16px;
         padding: 14px 14px 18px;
         box-shadow: 0 6px 22px rgba(15, 23, 42, 0.09) !important;
         height: calc(100% - 30px);
         margin-bottom: 30px !important;
         display: flex;
         flex-direction: column;
         transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
      }
      .tp-blog-5-item.senuka-blog-card:hover {
         transform: translateY(-4px);
         border-color: #94a3b8 !important;
         box-shadow: 0 16px 34px rgba(20, 66, 48, 0.14) !important;
      }
      .tp-blog-5-item.senuka-blog-card .tp-blog-5-content {
         display: flex;
         flex-direction: column;
         flex: 1 1 auto;
         padding: 0 4px;
      }
      .tp-blog-5-excerpt {
         font-size: 13.5px;
         line-height: 1.6;
         color: #64748b;
         margin: 8px 0 14px;
         display: -webkit-box;
         -webkit-line-clamp: 3;
         -webkit-box-orient: vertical;
         overflow: hidden;
      }
      .tp-blog-5-thumb {
         border-radius: 14px;
         overflow: hidden;
      }
      .tp-blog-5-thumb img {
         width: 100%;
         height: 215px !important;
         object-fit: cover !important;
         display: block;
         transition: transform 0.45s ease;
      }
      .tp-blog-5-item:hover .tp-blog-5-thumb img {
         transform: scale(1.05);
      }
      .tp-blog-5-title {
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         overflow: hidden;
         min-height: 2.75em;
         line-height: 1.38;
      }
      /* Keep home header fully visible on one crisp line above hero */
      header.tp-header-height {
         height: auto !important;
         position: relative;
         z-index: 999;
      }
      #header-sticky.tp-header-5 {
         position: relative;
         z-index: 999;
         background: #ffffff;
         padding-top: 16px;
         padding-bottom: 16px;
      }
      #header-sticky.tp-header-5.header-sticky {
         position: fixed;
      }
      .tp-header-5 .tp-main-menu ul {
         display: flex;
         align-items: center;
         flex-wrap: nowrap;
         gap: 24px;
         margin: 0;
         padding: 0;
      }
      .tp-header-5 .tp-main-menu ul li {
         margin: 0 !important;
      }
      .tp-header-5 .tp-main-menu ul li a {
         white-space: nowrap;
         padding: 10px 0 !important;
      }
   </style>
</head>

<body>
   <!--[if lte IE 9]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
      <![endif]-->

   <!-- preloader-here start -->
   <div id="loading">
      <div class="loader">
         <div class="plane">
            <img src="assets/img/preloader/fly.png" class="plane-img">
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
            <a href="index.html"><img width="108" src="assets/img/logo/logo.png" alt=""></a>
         </div>
         <div class="tp-offcanvas-close">
            <button class="tp-offcanvas-close-button"><i class="fal fa-times"></i></button>
         </div>
      </div>
      <div class="tp-header-search p-relative mb-30">
         <form action="#">
            <input class="tp-input" type="text" placeholder="Search for Thailand">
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
               <li><a href="index.html">Home</a></li>
               <li><a href="tours">Tours</a></li>
               <li><a href="destination.html">Destinations</a></li>
               <li><a href="activities.html">Activities</a></li>
               <li><a href="about.html">About Us</a></li>
               <li><a href="blog">Blog</a></li>
               <li><a href="contact.html">Contact</a></li>
            </ul>
         </nav>
      </div>
      <div class="tp-offcanvas-content mb-40">
         <h3 class="tp-offcanvas-title"> Hello There!</h3>
         <p>Lorem ipsum dolor sit amet, consect etur adipiscing elit. </p>
      </div>
      <div class="tp-offcanvas-gallery mb-50">
         <a class="popup-image" href="assets/img/tour/01.jpg"><img src="assets/img/tour/01.jpg" alt="tour"></a>
         <a class="popup-image" href="assets/img/tour/02.jpg"><img src="assets/img/tour/02.jpg" alt="tour"></a>
         <a class="popup-image" href="assets/img/tour/03.jpg"><img src="assets/img/tour/03.jpg" alt="tour"></a>
         <a class="popup-image" href="assets/img/tour/04.jpg"><img src="assets/img/tour/04.jpg" alt="tour"></a>
      </div>
      <div class="tp-offcanvas-info mb-50">
         <h3 class="tp-offcanvas-title">Information</h3>
         <span><a href="#">+ 4 20 7700 1007</a></span>
         <span><a href="#">info@senukatours.lk</a></span>
         <span><a href="#">Avenue de Roma 158b, Lisboa</a></span>
      </div>
      <div class="tp-offcanvas-social">
         <h3 class="tp-offcanvas-title"> Follow Us</h3>
         <a href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none">
               <path fill-rule="evenodd" clip-rule="evenodd" d="M1.62839 7.77713C0.911363 7.77713 0.761719 7.91782 0.761719 8.59194V9.81416C0.761719 10.4883 0.911363 10.629 1.62839 10.629H3.36172V15.5179C3.36172 16.192 3.51136 16.3327 4.22839 16.3327H5.96172C6.67874 16.3327 6.82839 16.192 6.82839 15.5179V10.629H8.77466C9.31846 10.629 9.45859 10.5296 9.60798 10.038L9.97941 8.81579C10.2353 7.97368 10.0776 7.77713 9.14609 7.77713H6.82839V5.74009C6.82839 5.29008 7.21641 4.92527 7.69505 4.92527H10.1617C10.8787 4.92527 11.0284 4.78458 11.0284 4.11046V2.48083C11.0284 1.80671 10.8787 1.66602 10.1617 1.66602H7.69505C5.30182 1.66602 3.36172 3.49004 3.36172 5.74009V7.77713H1.62839Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
            </svg>
         </a>
         <a href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14" fill="none">
               <path fill-rule="evenodd" clip-rule="evenodd" d="M5.28884 0.714844H0.666992L6.14691 7.9153L1.01754 13.9556H3.38746L7.26697 9.38713L10.7118 13.9136H15.3337L9.69453 6.50391L9.70451 6.51669L14.5599 0.798959H12.19L8.58427 5.04503L5.28884 0.714844ZM3.21817 1.97588H4.65702L12.7825 12.6525H11.3436L3.21817 1.97588Z" fill="currentColor"></path>
            </svg>
         </a>
         <a href="#">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
               <circle cx="9.99991" cy="9.99991" r="8.38077" stroke="currentColor" stroke-width="1.5"></circle>
               <path d="M18.3799 11.0604C17.6032 10.9148 16.8043 10.8389 15.9891 10.8389C11.5034 10.8389 7.51372 13.1373 4.9707 16.7054" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
               <path d="M15.8665 4.13281C13.2437 7.2064 9.30255 9.16128 4.8957 9.16128C3.76828 9.16128 2.67133 9.03332 1.61914 8.79143" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
               <path d="M12.1938 18.3815C12.4039 17.3641 12.5142 16.3104 12.5142 15.2309C12.5142 9.93756 9.86111 5.26259 5.80957 2.45801" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
            </svg>
         </a>
         <a href="#">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path d="M1.66602 8.99935C1.66602 5.54238 1.66602 3.8139 2.73996 2.73996C3.8139 1.66602 5.54238 1.66602 8.99935 1.66602C12.4563 1.66602 14.1848 1.66602 15.2587 2.73996C16.3327 3.8139 16.3327 5.54238 16.3327 8.99935C16.3327 12.4563 16.3327 14.1848 15.2587 15.2587C14.1848 16.3327 12.4563 16.3327 8.99935 16.3327C5.54238 16.3327 3.8139 16.3327 2.73996 15.2587C1.66602 14.1848 1.66602 12.4563 1.66602 8.99935Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
               <path d="M12.4747 9.00103C12.4747 10.9195 10.9195 12.4747 9.00103 12.4747C7.08256 12.4747 5.52734 10.9195 5.52734 9.00103C5.52734 7.08256 7.08256 5.52734 9.00103 5.52734C10.9195 5.52734 12.4747 7.08256 12.4747 9.00103Z" stroke="currentColor" stroke-width="1.5"></path>
               <path d="M13.251 4.75391L13.242 4.75391" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
         </a>
      </div>
   </div>
   <div class="tp-offcanvas-overlay"></div>
   <!-- tp-offcanvas end -->


   <header class="tp-header-height">

      <!-- header-area-start -->
      <div id="header-sticky" class="tp-header-area tp-header-lg-ptb tp-header-5 tp-header-blur">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-xl-8 col-6">
                  <div class="tp-header-left d-flex align-items-center">
                     <div class="tp-header-logo mr-35">
                        <a href="{{ route('home') }}">
                           <img width="115" src="assets/img/logo/logo.png" alt="Senuka Tours">
                        </a>
                     </div>
                     <div class="tp-main-menu tp-menu-dropdown d-none d-xl-block">
                        <nav class="tp-mobile-menu-active">
                           <ul>
                              <li class="active"><a href="{{ route('home') }}">Home</a></li>
                              <li><a href="{{ route('tours.index') }}">Tours</a></li>
                              <li><a href="{{ url('destination.html') }}">Destinations</a></li>
                              <li><a href="{{ url('activities.html') }}">Activities</a></li>
                              <li><a href="{{ url('about.html') }}">About Us</a></li>
                              <li><a href="{{ route('blog.index') }}">Blog</a></li>
                              <li><a href="{{ url('contact.html') }}">Contact</a></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
               <div class="col-xl-4 col-6">
                  <div class="tp-header-option d-flex align-items-center justify-content-end">
                     <div class="tp-header-search p-relative d-none d-xl-block">
                        <form action="{{ route('tours.index') }}" method="GET">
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
                           <input class="tp-input" type="text" name="search" placeholder="Search for">
                           <button class="tp-header-search-btn" type="submit">
                              <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M5.64267 10.7857C8.48288 10.7857 10.7853 8.48318 10.7853 5.64286C10.7853 2.80254 8.48288 0.5 5.64267 0.5C2.80245 0.5 0.5 2.80254 0.5 5.64286C0.5 8.48318 2.80245 10.7857 5.64267 10.7857Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M12.5 12.5L9.92871 9.92857" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </form>
                     </div>
                     <div class="tp-header-contact ml-10 d-none d-sm-block">
                        <a href="tel:(406)555-0120">(406) 555-0120</a>
                     </div>
                     <div class="tp-header-top-menu-item tp-header-login ml-10 d-none d-xl-block">
                        <span class="tp-header-login-btn" id="tp-header-login-btn">
                           <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6.84473 8.18158C10.3622 8.18158 13.3237 10.6105 13.5391 13.7441L13.5361 13.8535C13.5034 14.097 13.2968 14.2697 13.0654 14.289L13.0645 14.29C12.7649 14.313 12.5416 14.0808 12.5195 13.8163V13.8144C12.3342 11.2383 9.85653 9.20209 6.84473 9.20209C3.81703 9.20222 1.34055 11.2545 1.1709 13.83V13.832C1.15142 14.0657 0.978315 14.2535 0.763672 14.2968L0.668945 14.3056H0.625V14.3046C0.335307 14.282 0.128516 14.0353 0.151367 13.7597C0.366927 10.6106 3.32725 8.18171 6.84473 8.18158Z" fill="currentColor" stroke="currentColor" stroke-width="0.3" />
                              <path d="M6.84473 0.149597C8.94337 0.149833 10.6426 1.84973 10.6426 3.94843C10.6423 6.04692 8.94322 7.74604 6.84473 7.74628C4.74603 7.74628 3.04613 6.04707 3.0459 3.94843C3.0459 1.84958 4.74588 0.149597 6.84473 0.149597ZM6.84473 1.18573C5.32757 1.18573 4.08203 2.43127 4.08203 3.94843C4.08227 5.46538 5.32772 6.71014 6.84473 6.71014C8.36154 6.7099 9.60621 5.46524 9.60645 3.94843C9.60645 2.43141 8.36169 1.18597 6.84473 1.18573Z" fill="currentColor" stroke="currentColor" stroke-width="0.3" />
                           </svg>
                        </span>
                        <ul>
                            <li><a href="#"><i class="icon far fa-user"></i> My Account</a></li>
                            </ul>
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

      <!-- tp-hero-area-start -->
      <div class="tp-hero-area tp-hero-5-spacing p-relative z-index-2">
         <img class="tp-hero-5-shape d-none d-lg-block" src="{{ asset('assets/img/hero/five/shape.png') }}" alt="">
         <img class="tp-hero-5-shape-2 tptranslateX2 d-none d-lg-block" src="{{ asset('assets/img/hero/five/shape-2.png') }}" alt="">
         <img class="tp-hero-5-shape-3 tptranslateX2 d-none d-lg-block" src="{{ asset('assets/img/hero/five/shape-3.png') }}" alt="">
         <img class="tp-hero-5-shape-4 tpswing d-none d-lg-block" src="{{ asset('assets/img/hero/five/shape-4.png') }}" alt="">
         <div class="container container-1876">
            <div class="tp-hero-5-bg">
               <div class="row align-items-center g-4">
                  <div class="col-xxl-6 col-xl-6">
                     <div class="tp-hero-5-content">
                        <div class="wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                           <span class="tp-hero-5-subtitle text-uppercase d-inline-block fw-600" style="color: #D2912A;">Welcome to Senuka Tours</span>
                        </div>
                        <h1 class="tp-hero-5-title fw-400 tp-ff-marcellus mb-15 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".35s">Discover the Wonder of Sri Lanka</h1>
                        <p class="tp-hero-5-dec mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".45s">
                           Curated private tours, Yala wildlife safaris, scenic Ella train journeys, ancient UNESCO kingdoms, and golden Indian Ocean beaches — guided by trusted Sri Lankan locals.
                        </p>

                        <!-- Functional Hero Tour Search Bar -->
                        <div class="senuka-hero-search wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".55s">
                           <form action="{{ route('tours.index') }}" method="GET">
                              <div class="row g-2 align-items-center">
                                 <div class="col-md-5">
                                    <label for="heroSearchInput" class="visually-hidden">Search tours</label>
                                    <input id="heroSearchInput" type="text" name="search" class="form-control" placeholder="Search Kandy, Ella, Yala, Safari...">
                                 </div>
                                 <div class="col-md-4 col-sm-6">
                                    <label for="heroDestSelect" class="visually-hidden">Destination</label>
                                    <select id="heroDestSelect" name="destinations[]" class="form-select">
                                       <option value="">All Destinations</option>
                                       @foreach($heroDestinations as $hd)
                                          <option value="{{ $hd->slug }}">{{ $hd->name }}</option>
                                       @endforeach
                                    </select>
                                 </div>
                                 <div class="col-md-3 col-sm-6">
                                    <button type="submit" class="senuka-view-tour-btn w-100" style="height: 46px; border-radius: 10px; font-size: 14px;">
                                       <i class="fas fa-search"></i>
                                       <span>Search</span>
                                    </button>
                                 </div>
                              </div>
                           </form>
                           <div class="d-flex flex-wrap align-items-center gap-2 mt-3 small text-muted">
                              <span class="fw-semibold text-dark">Popular:</span>
                              @foreach($heroCategories->take(4) as $hc)
                                 <a href="{{ route('tours.category', $hc->slug) }}" class="badge rounded-pill text-decoration-none px-3 py-1" style="background: #ebf5f0; color: #144230; font-weight: 600;">{{ $hc->name }}</a>
                              @endforeach
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-6 col-xl-6">
                     <div class="tp-hero-5-gallery">
                        <div class="row gx-15">
                           <div class="col-4">
                              <div class="tp-gallery-wrap">
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/07.jpg') }}" alt="Sigiriya Lion Rock"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/01.jpg') }}" alt="Kandy Temple of the Tooth"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/04.jpg') }}" alt="Southern Beaches Sri Lanka"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/10.jpg') }}" alt="Sri Lankan Cuisine"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/07.jpg') }}" alt="Sigiriya Lion Rock"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/01.jpg') }}" alt="Kandy Temple of the Tooth"></div>
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="tp-gallery-wrap tp-gallery-wrap-2">
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/02.jpg') }}" alt="Ella Nine Arch Bridge"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/03.jpg') }}" alt="Yala Leopard Safari"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/08.jpg') }}" alt="Trincomalee Nilaveli Beach"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/05.jpg') }}" alt="Nuwara Eliya Tea Hills"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/02.jpg') }}" alt="Ella Nine Arch Bridge"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/03.jpg') }}" alt="Yala Leopard Safari"></div>
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="tp-gallery-wrap">
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/06.jpg') }}" alt="Knuckles Mountain Range"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/09.jpg') }}" alt="Sinharaja Rainforest"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/12.jpg') }}" alt="Anuradhapura Ancient Stupa"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/11.jpg') }}" alt="Kandy Twilight Lake"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/06.jpg') }}" alt="Knuckles Mountain Range"></div>
                                 <div class="tp-gallery-item mb-15"><img class="w-100" src="{{ asset('assets/img/tour/09.jpg') }}" alt="Sinharaja Rainforest"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- tp-hero-area-end -->

      

      <!-- tp-about-area-start -->
      <!-- Dark Sri Lanka Experiences Section -->
      <section class="senuka-exp-dark">
         <div class="container">
            <div class="row align-items-end mb-45">
               <div class="col-lg-8">
                  <span class="tp-section-two-subtitle d-inline-block mb-10" style="color: #f6c976;">Sri Lanka Experiences</span>
                  <h2 class="tp-section-title fw-600 text-white mb-10">Unforgettable Island Activities</h2>
                  <p class="mb-0" style="color: rgba(255, 255, 255, 0.78); max-width: 600px;">
                     Discover Sri Lanka's richest experiences — click any activity to browse all tours featuring it.
                  </p>
               </div>
               <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                  <a href="{{ url('activities.html') }}" class="senuka-view-tour-btn px-4 py-3" style="background: linear-gradient(135deg, #D2912A 0%, #B65920 100%); font-size: 14px;">
                     <span>View All Activities</span>
                     <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
               </div>
            </div>
            <div class="row g-4">
               @forelse($topActivities->take(4) as $aIdx => $activity)
                  <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".{{ 2 + ($aIdx * 2) }}s">
                     <a href="{{ route('tours.activity', $activity->slug) }}" class="text-decoration-none d-block h-100">
                        <div class="senuka-exp-card p-0 overflow-hidden text-start d-flex flex-column">
                           <div class="position-relative" style="height: 185px; overflow: hidden;">
                              <img src="{{ $activity->image_url ?: asset('assets/img/tour/02.jpg') }}" alt="{{ $activity->name }}" class="w-100 h-100" style="object-fit: cover;">
                              <span class="position-absolute top-0 end-0 m-3 badge rounded-pill" style="background: rgba(20, 66, 48, 0.92); color: #f6c976; font-size: 11.5px; padding: 6px 11px;">
                                 {{ $activity->published_tours_count }} {{ \Illuminate\Support\Str::plural('Tour', $activity->published_tours_count) }}
                              </span>
                           </div>
                           <div class="p-4 d-flex flex-column flex-grow-1">
                              <h4 class="text-white fw-600 mb-2" style="font-size: 18px;">{{ $activity->name }}</h4>
                              @if($activity->description)
                                 <p class="small mb-3" style="color: rgba(255, 255, 255, 0.76); line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $activity->description }}</p>
                              @endif
                              <span class="mt-auto small fw-semibold" style="color: #f6c976;">
                                 Explore Tours <i class="fas fa-arrow-right ms-1"></i>
                              </span>
                           </div>
                        </div>
                     </a>
                  </div>
               @empty
                  <div class="col-12 text-center text-white-50 py-4">No activities available yet.</div>
               @endforelse
            </div>
         </div>
      </section>

      <section class="senuka-about-wrap">
         <div class="container">
            <div class="row align-items-center g-5">
               <div class="col-lg-6 wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".2s">
                  <div class="senuka-about-img-wrap">
                     <img src="{{ asset('assets/img/tour/07.jpg') }}" alt="Explore Sri Lanka with Senuka Tours">
                     <div class="senuka-about-badge">
                        <div class="fw-bold fs-5">100% Local Specialists</div>
                        <div class="small opacity-85">Curating authentic Sri Lanka journeys</div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 wow fadeInRight" data-wow-duration=".9s" data-wow-delay=".3s">
                  <span class="tp-section-two-subtitle d-inline-block mb-10" style="color: #D2912A;">About Senuka Tours</span>
                  <h2 class="tp-section-title fw-600 mb-20">Your Trusted Sri Lanka Travel Partner</h2>
                  <p class="mb-20" style="color: #4b5563; line-height: 1.8;">
                     At <strong>Senuka Tours</strong>, we believe exploring Sri Lanka should feel effortless, deeply personal, and genuinely local. From sunrise climbs at Sigiriya and leopard tracking in Yala to scenic highland train rides and tranquil southern beaches, our team crafts every itinerary with care.
                  </p>
                  <p class="mb-25" style="color: #4b5563; line-height: 1.8;">
                     Whether you are planning a romantic honeymoon, a family holiday, or a solo photography expedition, our licensed English-speaking chauffeur-guides ensure comfort, safety, and unforgettable Sri Lankan hospitality at every stop.
                  </p>
                  <div class="row g-3 mb-30">
                     <div class="col-sm-4">
                        <div class="p-3 rounded-3 text-center" style="background: #f4f8f6; border: 1px solid #e3ece7;">
                           <div class="fw-bold fs-4" style="color: #144230;">12+</div>
                           <div class="small text-muted">Curated Tours</div>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="p-3 rounded-3 text-center" style="background: #f4f8f6; border: 1px solid #e3ece7;">
                           <div class="fw-bold fs-4" style="color: #144230;">10+</div>
                           <div class="small text-muted">Key Regions</div>
                        </div>
                     </div>
                     <div class="col-sm-4">
                        <div class="p-3 rounded-3 text-center" style="background: #f4f8f6; border: 1px solid #e3ece7;">
                           <div class="fw-bold fs-4" style="color: #144230;">24/7</div>
                           <div class="small text-muted">Local Support</div>
                        </div>
                     </div>
                  </div>
                  <a href="{{ url('about.html') }}" class="senuka-view-tour-btn px-4 py-3" style="font-size: 14.5px;">
                     <span>Read More About Us</span>
                     <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
               </div>
            </div>
         </div>
      </section>

      

      <!-- Redesigned Editorial Why Choose Senuka Tours Section -->
      <section class="senuka-why-wrap">
         <div class="container">
            <div class="row align-items-center g-5">
               <div class="col-lg-7 wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".2s">
                  <span class="tp-section-two-subtitle d-inline-block mb-10" style="color: #D2912A;">Why Travel With Us</span>
                  <h2 class="tp-section-title fw-600 mb-15">Why Choose Senuka Tours</h2>
                  <p class="mb-30" style="color: #4b5563; line-height: 1.8;">
                     Traveling across an island as diverse as Sri Lanka is best experienced with people who know every mountain shortcut, quiet safari track, and family-run boutique stay.
                  </p>
                  <div class="row g-3 mb-30">
                     <div class="col-md-6">
                        <div class="senuka-why-feature">
                           <div class="senuka-why-num">01</div>
                           <div>
                              <h5 class="fw-bold mb-1" style="color: #0e1f18; font-size: 16.5px;">Licensed Chauffeur-Guides</h5>
                              <p class="small text-muted mb-0" style="line-height: 1.6;">Friendly Sri Lankan experts with modern air-conditioned private vehicles.</p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="senuka-why-feature">
                           <div class="senuka-why-num">02</div>
                           <div>
                              <h5 class="fw-bold mb-1" style="color: #0e1f18; font-size: 16.5px;">Tailor-Made Itineraries</h5>
                              <p class="small text-muted mb-0" style="line-height: 1.6;">Every route, pace, and hotel tier customized around your travel style.</p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="senuka-why-feature">
                           <div class="senuka-why-num">03</div>
                           <div>
                              <h5 class="fw-bold mb-1" style="color: #0e1f18; font-size: 16.5px;">Transparent Local Pricing</h5>
                              <p class="small text-muted mb-0" style="line-height: 1.6;">Direct local agency rates with clear inclusions and zero surprise costs.</p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="senuka-why-feature">
                           <div class="senuka-why-num">04</div>
                           <div>
                              <h5 class="fw-bold mb-1" style="color: #0e1f18; font-size: 16.5px;">24/7 On-Trip Support</h5>
                              <p class="small text-muted mb-0" style="line-height: 1.6;">Dedicated Colombo coordinators reachable via WhatsApp throughout your trip.</p>
                           </div>
                        </div>
                     </div>
                  </div>
                  <a href="{{ route('tours.index') }}" class="senuka-view-tour-btn px-4 py-3" style="font-size: 14.5px;">
                     <span>Explore Curated Tours</span>
                     <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </a>
               </div>
               <div class="col-lg-5 wow fadeInRight" data-wow-duration=".9s" data-wow-delay=".3s">
                  <div class="senuka-about-img-wrap">
                     <img src="{{ asset('assets/img/tour/04.jpg') }}" alt="Why Choose Senuka Tours Sri Lanka" style="height: 510px;">
                     <div class="senuka-about-badge">
                        <div class="fw-bold fs-6"><i class="fas fa-shield-check me-2" style="color: #f6c976;"></i>Stress-Free Private Journeys</div>
                        <div class="small opacity-85">No hidden fees · Instant local WhatsApp care</div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- tp-about-area-end -->

      <!-- tp-destination-area-start -->
      <div class="tp-destination-area tp-section-pt pt-135">
         <div class="container">
            <div class="row align-items-end mb-10">
               <div class="col-lg-8">
                  <div class="tp-destinatin-6-title-wrap mb-30">
                     <span class="tp-section-two-subtitle d-inline-block mb-10 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".3s">Explore Sri Lanka</span>
                     <h2 class="tp-section-title fw-600 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".5s">Top Tour Destinations</h2>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="text-lg-end mb-40">
                     <a href="{{ url('destination.html') }}" class="tp-btn-solid wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".6s">
                        View all destinations
                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M9.89648 5.06116H0.749851" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M6.16925 9.37216C6.16925 9.37216 10.2344 6.19706 10.2344 5.06102C10.2344 3.92499 6.16918 0.75 6.16918 0.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </a>
                  </div>
               </div>
            </div>
            <div class="row">
               @forelse($topDestinations as $destIdx => $destination)
                  <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".{{ 3 + ($destIdx % 4) * 2 }}s">
                     <a href="{{ route('tours.destination', $destination->slug) }}" class="tp-destination-6-item d-inline-flex align-items-center mb-40">
                        <div class="tp-destination-6-thumb mr-15">
                           <img src="{{ $destination->image_url ?: asset('assets/img/tour/01.jpg') }}" alt="{{ $destination->name }}" style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">
                        </div>
                        <div class="tp-destination-6-content">
                           <h2 class="tp-destination-6-title fw-600 mb-0">{{ $destination->name }}</h2>
                           <span class="tp-destination-6-duration">{{ str_pad((string) $destination->published_tours_count, 2, '0', STR_PAD_LEFT) }} {{ \Illuminate\Support\Str::plural('Tour', $destination->published_tours_count) }}</span>
                        </div>
                     </a>
                  </div>
               @empty
                  <div class="col-12 mb-40 text-muted">No destinations available yet.</div>
               @endforelse
            </div>
         </div>
      </div>
      <!-- tp-destination-area-end -->

      <!-- tp-tour-area-start (Special Offers) -->
      <div class="tp-tour-area tp-tour-ptb tp-tour-red pt-90 pb-110">
         <div class="container">
            <div class="row align-items-end mb-10">
               <div class="col-lg-8">
                  <div class="tp-destinatin-6-title-wrap mb-30">
                     <span class="tp-section-two-subtitle d-inline-block mb-10 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".3s">Exclusive Seasonal Deals</span>
                     <h2 class="tp-section-title fw-600 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".5s">Special Sri Lanka Tour Offers</h2>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="text-lg-end mb-40">
                     <a href="{{ route('tours.index') }}" class="tp-btn-solid wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".7s">
                        View All Offers
                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M9.89648 5.06116H0.749851" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M6.16925 9.37216C6.16925 9.37216 10.2344 6.19706 10.2344 5.06102C10.2344 3.92499 6.16918 0.75 6.16918 0.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </a>
                  </div>
               </div>
            </div>
            <div class="row">
               @forelse($offerTours as $tour)
                  <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6">
                     @include('tours.partials.tour-card', ['tour' => $tour])
                  </div>
               @empty
                  <div class="col-12 text-center py-4 text-muted">
                     No special offer tours available right now. <a href="{{ route('tours.index') }}">Browse all tours</a>.
                  </div>
               @endforelse
            </div>
         </div>
      </div>
      <!-- tp-tour-area-end -->

      <!-- tp-offer-banner-area-start -->
      <div class="tp-offer-banner-area tp-offer-banner-six p-relative w-100"
           style="padding: 130px 0; overflow: hidden;">
         <img src="{{ asset('assets/img/offer/sri-lanka-adventure-banner.jpg') }}?v=2"
              alt="Sri Lanka Nine Arch Bridge Train Adventure"
              style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 48%; z-index: 0;">
         <div style="position: absolute; inset: 0; background: linear-gradient(90deg, rgba(9, 32, 23, 0.86) 0%, rgba(12, 43, 31, 0.52) 52%, rgba(12, 43, 31, 0.14) 100%); z-index: 1;"></div>
         <div class="container">
            <div class="row">
               <div class="col-xxl-7 col-xl-8 col-lg-10">
                  <div class="tp-offer-banner-content p-relative" style="z-index: 2;">
                     <span class="badge rounded-pill px-3 py-2 mb-20" style="background: rgba(210, 145, 42, 0.95); color: #ffffff; font-size: 13px; font-weight: 600;">
                        Curated Sri Lanka Journeys
                     </span>
                     <h2 class="tp-offer-banner-title text-white fw-600 mb-20 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".3s">
                        Book Exciting Tours and Adventures.
                     </h2>
                     <div class="tp-offer-banner-location mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".45s">
                        <span class="text-white" style="font-size: 16.5px; line-height: 1.7; opacity: 0.92; display: block; max-width: 580px;">
                           Ride the iconic hill-country train across Ella's Nine Arch Bridge, track wild leopards in Yala, climb Sigiriya at sunrise, and unwind on golden Indian Ocean beaches — all tailored around your schedule.
                        </span>
                     </div>
                     <a href="{{ route('tours.index') }}" class="senuka-view-tour-btn px-4 py-3 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".6s" style="font-size: 15px; background: linear-gradient(135deg, #D2912A 0%, #B65920 100%);">
                        <span>Explore All Tours</span>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M2.5 7H11.5M11.5 7L7.5 3M11.5 7L7.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- tp-offer-banner-area-end -->


      <!-- tp-tour-area-start (Day Tours & Short Escapes) -->
      <div class="tp-tour-area tp-tour-ptb tp-tour-red pt-130 pb-90" data-bg-color="#f7f6f9">
         <div class="container">
            <div class="row align-items-end mb-10">
               <div class="col-lg-8">
                  <div class="tp-destinatin-6-title-wrap mb-30">
                     <span class="tp-section-two-subtitle d-inline-block mb-10 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".3s">Quick Sri Lanka Getaways</span>
                     <h2 class="tp-section-title fw-600 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".5s">Day Tours &amp; Short Escapes</h2>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="text-lg-end mb-40 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".7s">
                     <a href="{{ route('tours.index', ['durations' => ['day_trip', 'short']]) }}" class="tp-btn-solid">
                        Explore Day Tours
                        <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M9.89648 5.06116H0.749851" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M6.16925 9.37216C6.16925 9.37216 10.2344 6.19706 10.2344 5.06102C10.2344 3.92499 6.16918 0.75 6.16918 0.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </a>
                  </div>
               </div>
            </div>
            <div class="row">
               @forelse($shortTours as $tour)
                  <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6">
                     @include('tours.partials.tour-card', ['tour' => $tour])
                  </div>
               @empty
                  <div class="col-12 text-center py-4 text-muted">
                     No short tours available right now.
                  </div>
               @endforelse
            </div>
         </div>
      </div>
      <!-- tp-tour-area-end -->

      <!-- tp-offer-banner-area-start -->
      <div class="tp-offer-banner-area pb-90" data-bg-color="#f7f6f9">
         <div class="container">
            <div class="row">
               <div class="col-lg-6 mb-30 wow fadeInLeft" data-wow-duration=".9s" data-wow-delay=".5s">
                  <div class="tp-offer-3-banner fix tp-offer-banner-overly h-100 p-relative bg-position" data-background="assets/img/offer/3/banner.jpg">
                     <div class="tp-offer-banner-content p-relative z-index-2">
                        <span class="tp-offer-banner-subtitle mb-10 d-inline-block">
                           <img src="assets/img/offer/offer.png" alt="">
                        </span>
                        <h2 class="tp-offer-banner-title fs-62 text-white fw-600 mb-15">50%</h2>
                        <h2 class="tp-offer-banner-title fs-30 text-white fw-600">Letâ€™s Explore The world</h2>
                        <div class="tp-offer-banner-location mb-20">
                           <svg width="14" height="17" viewBox="0 0 14 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M12.75 6.75C12.75 11.4167 6.75 15.4167 6.75 15.4167C6.75 15.4167 0.75 11.4167 0.75 6.75C0.75 5.1587 1.38214 3.63258 2.50736 2.50736C3.63258 1.38214 5.1587 0.75 6.75 0.75C8.3413 0.75 9.86742 1.38214 10.9926 2.50736C12.1179 3.63258 12.75 5.1587 12.75 6.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.75 8.75C7.85457 8.75 8.75 7.85457 8.75 6.75C8.75 5.64543 7.85457 4.75 6.75 4.75C5.64543 4.75 4.75 5.64543 4.75 6.75C4.75 7.85457 5.64543 8.75 6.75 8.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                           <span>Bangkok. Thailand</span>
                        </div>
                        <a href="tour-details-2.html" class="tp-btn">Booking Now</a>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 mb-30 wow fadeInRight" data-wow-duration=".9s" data-wow-delay=".5s">
                  <div class="tp-offer-3-banner fix tp-offer-banner-overly h-100 p-relative bg-position" data-background="assets/img/offer/3/banner-2.jpg">
                     <div class="tp-offer-banner-content p-relative z-index-2">
                        <h2 class="tp-offer-banner-title fs-42 text-white fw-600 mb-25">Clerlying<br> Hotel</h2>
                        <h2 class="tp-offer-banner-title fs-30 text-white fw-600">Get Hotels At 50% Off</h2>
                        <div class="tp-offer-banner-location mb-20">
                           <svg width="14" height="17" viewBox="0 0 14 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M12.75 6.75C12.75 11.4167 6.75 15.4167 6.75 15.4167C6.75 15.4167 0.75 11.4167 0.75 6.75C0.75 5.1587 1.38214 3.63258 2.50736 2.50736C3.63258 1.38214 5.1587 0.75 6.75 0.75C8.3413 0.75 9.86742 1.38214 10.9926 2.50736C12.1179 3.63258 12.75 5.1587 12.75 6.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.75 8.75C7.85457 8.75 8.75 7.85457 8.75 6.75C8.75 5.64543 7.85457 4.75 6.75 4.75C5.64543 4.75 4.75 5.64543 4.75 6.75C4.75 7.85457 5.64543 8.75 6.75 8.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                           <span>Bangkok. Thailand</span>
                        </div>
                        <a href="tour-details-2.html" class="tp-btn">Booking Now</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- tp-offer-banner-area-end -->

      <!-- tp-testimonial-area-start -->
      <div class="tp-testimonial-area tp-testimonial-5 tp-tour-ptb pt-130 pb-80">
         <div class="container p-relative z-index-2">
            <div class="row">
               <div class="col-xl-5 col-lg-6 mb-30">
                  <div class="tp-testimonial-two-title-wrap d-inline-block mb-35">
                     <span class="tp-section-two-subtitle d-inline-block mb-10 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".3s" style="color: #D2912A;">Our Testimonials</span>
                     <h2 class="tp-section-title fw-600 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".5s">Smiles From Our Wonderful Travelers</h2>
                  </div>
                  <div class="tp-testimonial-two-navigation tp-bounce d-none d-lg-flex wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".7s">
                     <button class="tp-testimonial-two-prev bounce" aria-label="Previous testimonial">
                        <svg width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M8.59948 14.6001C8.59948 14.6001 0.599623 9.44462 0.599609 7.60001C0.599596 5.7554 8.59961 0.600098 8.59961 0.600098" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span></span>
                     </button>
                     <button class="tp-testimonial-two-next bounce" aria-label="Next testimonial">
                        <svg width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M0.599743 14.6001C0.599743 14.6001 8.5996 9.44462 8.59961 7.60001C8.59962 5.7554 0.599609 0.600098 0.599609 0.600098" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span></span>
                     </button>
                  </div>
               </div>
               <div class="col-xl-7 col-lg-12">
                  <div class="swiper tp-testimonial-two-slider mb-30 ml-110 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".5s">
                     <div class="swiper-wrapper">
                        @forelse($testimonials as $t)
                           <div class="swiper-slide">
                              <div class="tp-testimonial-two-content p-relative">
                                 <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-25">
                                    <div>
                                       @for($s = 1; $s <= 5; $s++)
                                          <i class="fas fa-star {{ $s <= $t->rating ? 'text-warning' : 'text-muted opacity-25' }}"></i>
                                       @endfor
                                    </div>
                                    <span class="badge rounded-pill px-3 py-2" style="background: #ebf5f0; color: #144230; font-weight: 600;">
                                       {{ $t->source ?: 'Verified Traveler' }}
                                    </span>
                                 </div>
                                 <p>&ldquo;{{ $t->review }}&rdquo;</p>
                                 <div class="tp-testimonial-5-author d-flex align-items-center gap-3 mt-20">
                                    @if($t->avatar_url)
                                       <img src="{{ $t->avatar_url }}" alt="{{ $t->customer_name }}" class="rounded-circle object-fit-cover border" style="width: 52px; height: 52px;">
                                    @else
                                       <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width: 52px; height: 52px; background: #144230; font-size: 16px;">
                                          {{ $t->initials }}
                                       </div>
                                    @endif
                                    <div>
                                       <h2 class="mb-0">{{ $t->customer_name }}</h2>
                                       <span>
                                          {{ $t->customer_location ?: 'Sri Lanka Traveler' }}
                                          @if($t->tour && !$t->tour->trashed())
                                             &middot; <a href="{{ route('tours.show', $t->tour->slug) }}" class="text-decoration-none" style="color: #144230; font-weight: 600;">{{ $t->tour->title }}</a>
                                          @endif
                                       </span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        @empty
                           <div class="swiper-slide">
                              <div class="tp-testimonial-two-content p-relative">
                                 <p>&ldquo;Senuka Tours crafted an unforgettable Sri Lanka journey for our family — warm local guides, handpicked stays, and effortless planning.&rdquo;</p>
                                 <div class="tp-testimonial-5-author">
                                    <h2>Verified Traveler</h2>
                                    <span>Senuka Tours Guest</span>
                                 </div>
                              </div>
                           </div>
                        @endforelse
                     </div>
                  </div>
                  <div class="tp-testimonial-two-navigation tp-bounce d-lg-none">
                     <button class="tp-testimonial-two-prev bounce" aria-label="Previous testimonial">
                        <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M10 1L1 10L10 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span></span>
                     </button>
                     <button class="tp-testimonial-two-next bounce" aria-label="Next testimonial">
                        <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 1L10 10L1 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span></span>
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- tp-testimonial-area-end -->

      

      <!-- tp-activities-carousel-start -->
      <div class="tp-destination-area tp-tour-ptb pt-110 pb-100 p-relative z-index-2">
         <div class="container mb-35">
            <div class="row align-items-end">
               <div class="col-lg-8">
                  <span class="tp-section-two-subtitle d-inline-block mb-10" style="color: #D2912A;">Things To Do in Sri Lanka</span>
                  <h2 class="tp-section-title fw-600 mb-0">Explore By Activity</h2>
               </div>
               <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                  <a href="{{ url('activities.html') }}" class="tp-btn-solid">
                     View All Activities
                     <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.89648 5.06116H0.749851" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6.16925 9.37216C6.16925 9.37216 10.2344 6.19706 10.2344 5.06102C10.2344 3.92499 6.16918 0.75 6.16918 0.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                     </svg>
                  </a>
               </div>
            </div>
         </div>
         <div class="swiper tp-destination-7-slider mb-15 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".35s">
            <div class="swiper-wrapper slide-transtion">
               @foreach($topActivities as $activity)
                  <div class="swiper-slide">
                     <div class="tp-tour-dayfilter-item tp-destination-7-item p-relative mb-30">
                        <div class="tp-destination-one-thumb tp-tour-dayfilter-thumb p-relative fix" style="border-radius: 16px; overflow: hidden;">
                           <img class="w-100" src="{{ $activity->image_url ?: asset('assets/img/tour/02.jpg') }}" alt="{{ $activity->name }}" style="height: 430px; object-fit: cover;">
                           <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(10,30,22,0.05) 40%, rgba(10,30,22,0.82) 100%); pointer-events: none;"></div>
                           <div class="tp-destination-one-content tp-destination-content" style="z-index: 2;">
                              <div class="tp-destination-one-left">
                                 <span class="d-block small mb-1" style="color: #f6c976; font-weight: 600;">
                                    {{ $activity->published_tours_count }} {{ \Illuminate\Support\Str::plural('Tour', $activity->published_tours_count) }}
                                 </span>
                                 <h2 class="tp-destination-title common-underline mb-0">
                                    <a href="{{ route('tours.activity', $activity->slug) }}">{{ $activity->name }}</a>
                                 </h2>
                              </div>
                           </div>
                           <div class="tp-bounce" style="z-index: 2;">
                              <a href="{{ route('tours.activity', $activity->slug) }}" class="tp-destination-two-btn" aria-label="Explore {{ $activity->name }}">
                                 <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4922 5.8927H0.900117" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M7.17626 10.8854C7.17626 10.8854 11.8838 7.20828 11.8838 5.89264C11.8838 4.57699 7.17618 0.900024 7.17618 0.900024" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                                 <span></span>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               @endforeach
            </div>
         </div>
         <div class="tp-destination-5-pagination"></div>
      </div>
      <!-- tp-activities-carousel-end -->

      <!-- tp-blog-area-start -->
      <div class="tp-blog-area pt-80 pb-90">
         <div class="container">
            <div class="row">
               <div class="col-12">
                  <div class="tp-blog-5-title-wrap text-center mb-40">
                     <span class="tp-section-two-subtitle d-inline-block mb-10 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s" style="color: #D2912A;">Our Latest Blog</span>
                     <h2 class="tp-section-title fw-600 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".35s">Sri Lanka Travel Guides &amp; Stories</h2>
                  </div>
               </div>
               @forelse($latestPosts as $bIdx => $post)
                  <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".{{ 2 + ($bIdx * 2) }}s">
                     <div class="tp-blog-5-item senuka-blog-card">
                        <div class="tp-blog-5-thumb mb-15">
                           <a href="{{ route('blog.show', $post->slug) }}">
                              <img class="w-100" src="{{ $post->featured_image_url }}" alt="{{ $post->title }}">
                           </a>
                        </div>
                        <div class="tp-blog-5-content">
                           <div class="tp-blog-meta mb-5">
                              <span>{{ optional($post->published_at)->format('M d, Y') }}</span>
                              <span>{{ $post->author?->name ?? 'Senuka Tours' }}</span>
                           </div>
                           <h2 class="tp-blog-5-title fw-600 mb-0">
                              <a href="{{ route('blog.show', $post->slug) }}" class="common-underline">{{ $post->title }}</a>
                           </h2>
                           <p class="tp-blog-5-excerpt">
                              {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($post->excerpt ?: $post->content))), 120) }}
                           </p>
                           <a href="{{ route('blog.show', $post->slug) }}" class="mt-auto small fw-semibold text-decoration-none" style="color: #144230;">
                              Read More <i class="fas fa-arrow-right ms-1"></i>
                           </a>
                        </div>
                     </div>
                  </div>
               @empty
                  <div class="col-12 text-center text-muted py-4">No travel stories published yet.</div>
               @endforelse
            </div>
         </div>
      </div>
      <!-- tp-blog-area-end -->

      

   </main>


   <footer>
      <!-- tp-footer-area-start -->
      <div class="tp-footer-area tp-footer-two z-index-2">
         <div class="container">   
            <div class="tp-footer-widget-wrap pt-95 pb-70">
               <div class="row">
                  <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-1 mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".3s">
                        <div class="tp-footer-logo mb-20">
                           <a href="index.html">
                              <img width="112" src="assets/img/logo/logo.png" alt="">
                           </a>
                        </div>
                        <p class="tp-footer-dec">This service has taken my business to a<br>
                        whole new level. The design and functionality<br>
                        and user friendly.</p>
                        <div class="tp-footer-social">
                           <a href="#">
                              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M1.62839 7.77713C0.911363 7.77713 0.761719 7.91782 0.761719 8.59194V9.81416C0.761719 10.4883 0.911363 10.629 1.62839 10.629H3.36172V15.5179C3.36172 16.192 3.51136 16.3327 4.22839 16.3327H5.96172C6.67874 16.3327 6.82839 16.192 6.82839 15.5179V10.629H8.77466C9.31846 10.629 9.45859 10.5296 9.60798 10.038L9.97941 8.81579C10.2353 7.97368 10.0776 7.77713 9.14609 7.77713H6.82839V5.74009C6.82839 5.29008 7.21641 4.92527 7.69505 4.92527H10.1617C10.8787 4.92527 11.0284 4.78458 11.0284 4.11046V2.48083C11.0284 1.80671 10.8787 1.66602 10.1617 1.66602H7.69505C5.30182 1.66602 3.36172 3.49004 3.36172 5.74009V7.77713H1.62839Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                              </svg>
                           </a>
                           <a href="#">
                              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14" fill="none">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M5.28884 0.714844H0.666992L6.14691 7.9153L1.01754 13.9556H3.38746L7.26697 9.38713L10.7118 13.9136H15.3337L9.69453 6.50391L9.70451 6.51669L14.5599 0.798959H12.19L8.58427 5.04503L5.28884 0.714844ZM3.21817 1.97588H4.65702L12.7825 12.6525H11.3436L3.21817 1.97588Z" fill="currentColor"/>
                              </svg>
                           </a>
                           <a href="#">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <circle cx="9.99991" cy="9.99991" r="8.38077" stroke="currentColor" stroke-width="1.5"/>
                                 <path d="M18.3799 11.0604C17.6032 10.9148 16.8043 10.8389 15.9891 10.8389C11.5034 10.8389 7.51372 13.1373 4.9707 16.7054" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                 <path d="M15.8665 4.13281C13.2437 7.2064 9.30255 9.16128 4.8957 9.16128C3.76828 9.16128 2.67133 9.03332 1.61914 8.79143" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                 <path d="M12.1938 18.3815C12.4039 17.3641 12.5142 16.3104 12.5142 15.2309C12.5142 9.93756 9.86111 5.26259 5.80957 2.45801" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                              </svg>
                           </a>
                           <a href="#">
                              <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M1.66602 8.99935C1.66602 5.54238 1.66602 3.8139 2.73996 2.73996C3.8139 1.66602 5.54238 1.66602 8.99935 1.66602C12.4563 1.66602 14.1848 1.66602 15.2587 2.73996C16.3327 3.8139 16.3327 5.54238 16.3327 8.99935C16.3327 12.4563 16.3327 14.1848 15.2587 15.2587C14.1848 16.3327 12.4563 16.3327 8.99935 16.3327C5.54238 16.3327 3.8139 16.3327 2.73996 15.2587C1.66602 14.1848 1.66602 12.4563 1.66602 8.99935Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                 <path d="M12.4747 9.00103C12.4747 10.9195 10.9195 12.4747 9.00103 12.4747C7.08256 12.4747 5.52734 10.9195 5.52734 9.00103C5.52734 7.08256 7.08256 5.52734 9.00103 5.52734C10.9195 5.52734 12.4747 7.08256 12.4747 9.00103Z" stroke="currentColor" stroke-width="1.5"/>
                                 <path d="M13.251 4.75391L13.242 4.75391" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </a>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-4 col-md-6 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-2 mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".4s">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Company</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                               <li><a href="about.html">About Us</a></li>
                               <li><a href="blog">Blog</a></li>
                               <li><a href="contact.html">Contact</a></li>
                            </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-2 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-3 mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".5s">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Useful Links</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                               <li><a href="privacy-policy.html">Privacy Policy</a></li>
                               <li><a href="faq.html">FAQ</a></li>
                               <li><a href="contact.html">Contact Us</a></li>
                            </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-3 col-xl-2 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-4 mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".6s">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Services</h3>
                        <div class="tp-footer-widget-menu">
                           <ul>
                              <li><a href="#">Tour Packages</a></li>
                              <li><a href="#">Travel Guides & Tips</a></li>
                              <li><a href="#">Local Experiences</a></li>
                              <li><a href="#">Travel Insurance</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                     <div class="tp-footer-widget tp-footer-col-5 mb-30 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".7s">
                        <h3 class="tp-footer-widget-title fw-600 mb-15">Contact</h3>
                        <div class="tp-footer-contact">
                           <a href="https://www.google.com/maps" target="_blank" class="location mb-20 d-inline-block">4140 Parker Rd. Allentown New Mexico 31134</a>
                           <span class="support d-block mb-10">Supporter :</span>
                           <a href="mailto:+(704)555-0127" class="phone">+(704) 555-0127</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tp-copyright-wrap pt-25 pb-15">
               <div class="row align-items-center">
                  <div class="col-lg-5">
                     <div class="tp-copyright-text">
                        <p class="tp-ff-inter mb-5">2026 <a href="#">Themepure </a>Â© All rights reserved</p>
                     </div>
                  </div>
                  <div class="col-lg-7">
                     <div class="tp-copyright-payment d-flex flex-wrap align-items-center justify-content-lg-end">
                        <p class="fw-600 mb-5">Payment Channels :</p>
                        <a href="#"><img src="assets/img/footer/payment.png" alt=""></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- tp-footer-area-end -->
   </footer>


   <!-- JS here -->
   <script src="assets/js/vendor/jquery.js"></script>
   <script src="assets/js/bootstrap-bundle.js"></script>
   <script src="assets/js/swiper-bundle.js"></script>
   <script src="assets/js/magnific-popup.js"></script>
   <script src="assets/js/nice-select.js"></script>
   <script src="assets/js/range-slider.js"></script>
   <script src="assets/js/purecounter.js"></script>
   <script src="assets/js/moment.min.js"></script>
   <script src="assets/js/daterangepicker.js"></script>
   <script src="assets/js/btnloadmore.js"></script>
   <script src="assets/js/typed.js"></script>
   <script src="assets/js/wow.min.js"></script>
   <script src="assets/js/ajax-form.js"></script>
   <script src="assets/js/slider-init.js"></script>
   <script src="assets/js/main.js"></script>
</body>

</html>






