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
                        <a href="https://www.facebook.com/share/1FrLdnYYtP/" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx" target="_blank" rel="noopener noreferrer" aria-label="Senuka Tours on TikTok"><i class="fab fa-tiktok"></i></a>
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
                  <p class="tp-ff-inter mb-5 small" style="color: #55655e;">Developed by HDRLabs</p>
               </div>
            </div>
         </div>
      </div>
   </div>
</footer>
