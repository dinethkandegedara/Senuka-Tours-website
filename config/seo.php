<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Canonical Base URL & Redirect Rules
    |--------------------------------------------------------------------------
    | Set SEO_CANONICAL_URL (or APP_URL) to your production domain (e.g.
    | https://senukatours.lk). Set SEO_FORCE_HTTPS=true and SEO_PREFERRED_HOST
    | in production once SSL and DNS are configured.
    */
    'canonical_url' => env('SEO_CANONICAL_URL', env('APP_URL', 'http://localhost')),
    'force_https' => filter_var(env('SEO_FORCE_HTTPS', false), FILTER_VALIDATE_BOOLEAN),
    'preferred_host' => env('SEO_PREFERRED_HOST', ''),

    /*
    |--------------------------------------------------------------------------
    | Google Analytics 4 & Google Search Console
    |--------------------------------------------------------------------------
    | Leave empty until you have your real GA4 Measurement ID (G-XXXXXXXXXX)
    | and Search Console HTML tag verification token.
    */
    'ga4_measurement_id' => env('GA4_MEASUREMENT_ID', ''),
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION', ''),

    /*
    |--------------------------------------------------------------------------
    | Verified Business Identity (Used for JSON-LD Structured Data)
    |--------------------------------------------------------------------------
    */
    'business' => [
        'name' => 'Senuka Tours',
        'telephone' => '+94718075933',
        'email' => 'info@senukatours.lk',
        'founding_year' => '2025',
        'logo' => 'assets/img/logo/logo.png',
        'default_og_image' => 'assets/img/about/hero-sri-lanka.jpg',
        'address' => [
            'streetAddress' => 'Siwmadura Pahala Gokarella',
            'addressLocality' => 'Gokarella',
            'postalCode' => '60522',
            'addressCountry' => 'LK',
        ],
        'same_as' => [
            'https://www.facebook.com/share/1FrLdnYYtP/',
            'https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i',
            'https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Initial Default Metadata for Static Pages (Editable via Admin Panel)
    |--------------------------------------------------------------------------
    */
    'pages' => [
        'home' => [
            'label' => 'Homepage',
            'title' => 'Senuka Tours | Private Tours & Travel in Sri Lanka',
            'description' => 'Discover Sri Lanka with Senuka Tours. Enjoy personalized tour packages, comfortable private transportation, airport transfers and unforgettable island-wide journeys.',
            'og_image' => 'assets/img/about/hero-sri-lanka.jpg',
        ],
        'about' => [
            'label' => 'About Us',
            'title' => 'About Senuka Tours | Your Sri Lanka Travel Partner',
            'description' => 'Discover Senuka Tours, a Sri Lankan travel company offering personalized travel experiences, private transportation and customized journeys across the island.',
            'og_image' => 'assets/img/about/hero-sri-lanka.jpg',
        ],
        'tours' => [
            'label' => 'Tours Catalogue',
            'title' => 'Sri Lanka Tour Packages | Senuka Tours',
            'description' => 'Explore Sri Lanka with personalized tours, wildlife experiences, cultural journeys and scenic adventures. Discover tour packages with Senuka Tours.',
            'og_image' => 'assets/img/tour/01.jpg',
        ],
        'destinations' => [
            'label' => 'Destinations',
            'title' => 'Explore Sri Lanka Destinations | Senuka Tours',
            'description' => "Discover beautiful Sri Lankan destinations, from Ella's mountains and Yala's wildlife to the Southern Coast and cultural attractions.",
            'og_image' => 'assets/img/tour/02.jpg',
        ],
        'activities' => [
            'label' => 'Activities',
            'title' => 'Sri Lanka Travel Activities & Experiences | Senuka Tours',
            'description' => 'Explore Sri Lanka activities including wildlife safaris, cultural heritage visits, tea country hikes, and coastal adventures with Senuka Tours.',
            'og_image' => 'assets/img/tour/03.jpg',
        ],
        'blog' => [
            'label' => 'Blog',
            'title' => 'Sri Lanka Travel Guide & Tips | Senuka Tours',
            'description' => 'Explore Sri Lanka travel guides, destination inspiration, travel tips, culture and advice for planning your next journey.',
            'og_image' => 'assets/img/blog/three/thumb.jpg',
        ],
        'gallery' => [
            'label' => 'Gallery',
            'title' => 'Sri Lanka Travel Gallery | Senuka Tours',
            'description' => 'Explore beautiful Sri Lankan landscapes, beaches, wildlife, culture and travel experiences in the Senuka Tours photo gallery.',
            'og_image' => 'assets/img/breadcrumb/bg-9.jpg',
        ],
        'contact' => [
            'label' => 'Contact Us',
            'title' => 'Contact Senuka Tours | Plan Your Sri Lanka Trip',
            'description' => 'Contact Senuka Tours to arrange private transportation, airport transfers and personalized travel experiences across Sri Lanka.',
            'og_image' => 'assets/img/contact/hero-contact.jpg',
        ],
        'faq' => [
            'label' => 'FAQ',
            'title' => 'Frequently Asked Questions | Senuka Tours',
            'description' => 'Find answers to common questions about Senuka Tours, travel arrangements, private transportation and Sri Lankan tour experiences.',
            'og_image' => 'assets/img/breadcrumb/bg-3.jpg',
        ],
        'privacy_policy' => [
            'label' => 'Privacy Policy',
            'title' => 'Privacy Policy | Senuka Tours',
            'description' => 'Read how Senuka Tours collects, uses, and protects your personal information when you enquire about Sri Lanka tours, private transportation, or airport transfers.',
            'og_image' => 'assets/img/breadcrumb/bg-4.jpg',
        ],
    ],
];
