<!-- tp-offcanvas start -->
<div class="tp-offcanvas">
   <div class="tp-offcanvas-header mb-25">
      <div class="tp-offcanvas-logo">
         <a href="{{ route('home') }}"><img width="170" src="{{ asset('assets/img/logo/logo.png') }}?v=3" alt="Senuka Tours"></a>
      </div>
      <div class="tp-offcanvas-close">
         <button type="button" class="tp-offcanvas-close-button" aria-label="Close navigation menu"><i class="fal fa-times"></i></button>
      </div>
   </div>
   <div class="tp-header-search p-relative mb-25">
      <form action="{{ route('tours.index') }}" method="GET">
         <input class="tp-input" type="text" name="search" value="{{ request('search') }}" placeholder="Search Sri Lanka tours...">
         <button class="tp-header-search-btn" type="submit" aria-label="Search tours">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path d="M5.64267 10.7857C8.48288 10.7857 10.7853 8.48318 10.7853 5.64286C10.7853 2.80254 8.48288 0.5 5.64267 0.5C2.80245 0.5 0.5 2.80254 0.5 5.64286C0.5 8.48318 2.80245 10.7857 5.64267 10.7857Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
               <path d="M12.5 12.5L9.92871 9.92857" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
         </button>
      </form>
   </div>
   <div class="tp-offcanvas-menu mb-30">
      <nav aria-label="Mobile navigation">
         <ul>
            <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
            <li class="{{ request()->routeIs('tours.*') ? 'active' : '' }}"><a href="{{ route('tours.index') }}">Tours</a></li>
            <li class="{{ request()->routeIs('destinations.*') ? 'active' : '' }}"><a href="{{ route('destinations.index') }}">Destinations</a></li>
            <li class="{{ request()->routeIs('activities.*') ? 'active' : '' }}"><a href="{{ route('activities.index') }}">Activities</a></li>
            <li class="{{ request()->routeIs('gallery.*') ? 'active' : '' }}"><a href="{{ route('gallery.index') }}">Gallery</a></li>
            <li class="{{ request()->routeIs('about*') ? 'active' : '' }}"><a href="{{ route('about') }}">About Us</a></li>
            <li class="{{ request()->routeIs('blog.*') ? 'active' : '' }}"><a href="{{ route('blog.index') }}">Blog</a></li>
            <li class="{{ request()->routeIs('contact.*') ? 'active' : '' }}"><a href="{{ route('contact.index') }}">Contact</a></li>
         </ul>
      </nav>
   </div>
   <div class="mb-30">
      <a href="{{ route('contact.index') }}" class="st-offcanvas-cta">
         <span>Plan a Trip</span>
         <i class="fas fa-arrow-right"></i>
      </a>
   </div>
   <div class="tp-offcanvas-info mb-30">
      <h3 class="tp-offcanvas-title">Contact Senuka Tours</h3>
      <span><a href="tel:+94718075933"><i class="fas fa-phone-alt me-2"></i>0718075933</a></span>
      <span><a href="mailto:info@senukatours.lk"><i class="fas fa-envelope me-2"></i>info@senukatours.lk</a></span>
      <span><a href="https://wa.me/94718075933" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp me-2" style="color:#25D366;"></i>WhatsApp: +94 71 807 5933</a></span>
      <span class="small text-muted d-block mt-2" style="line-height: 1.55;">Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522</span>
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
