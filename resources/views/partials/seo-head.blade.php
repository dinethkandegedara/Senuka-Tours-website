@php
    $meta = $seoMeta ?? \App\Services\SeoManager::pageMeta($seoPageKey ?? 'home');
    $ga4Id = trim((string) config('seo.ga4_measurement_id', ''));
    $gscToken = trim((string) config('seo.google_site_verification', ''));
@endphp

<title>{{ $meta['title'] }}</title>
<meta name="description" content="{{ $meta['description'] }}">
@if(!empty($meta['keywords']))
<meta name="keywords" content="{{ $meta['keywords'] }}">
@endif
<meta name="robots" content="{{ $meta['robots'] }}">
@if(!empty($meta['canonical']))
<link rel="canonical" href="{{ $meta['canonical'] }}">
@endif
@if($gscToken !== '')
<meta name="google-site-verification" content="{{ $gscToken }}">
@endif

<!-- Open Graph -->
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="{{ config('seo.business.name', 'Senuka Tours') }}">
<meta property="og:type" content="{{ $meta['og_type'] }}">
<meta property="og:title" content="{{ $meta['og_title'] }}">
<meta property="og:description" content="{{ $meta['og_description'] }}">
@if(!empty($meta['canonical']))
<meta property="og:url" content="{{ $meta['canonical'] }}">
@endif
<meta property="og:image" content="{{ $meta['og_image'] }}">

<!-- Twitter / X Card -->
<meta name="twitter:card" content="{{ $meta['twitter_card'] }}">
<meta name="twitter:title" content="{{ $meta['og_title'] }}">
<meta name="twitter:description" content="{{ $meta['og_description'] }}">
<meta name="twitter:image" content="{{ $meta['og_image'] }}">

@if(!empty($meta['schemas']))
@foreach($meta['schemas'] as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@endif

@if($ga4Id !== '' && !request()->is('control-center*'))
<!-- Google Analytics 4 (Loaded once on public pages only; never sends PII) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
<script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', @json($ga4Id), { anonymize_ip: true });

   document.addEventListener('click', function (e) {
      var link = e.target.closest('a[href]');
      if (!link) return;
      var href = link.getAttribute('href') || '';
      if (href.indexOf('wa.me/') !== -1 || href.indexOf('whatsapp.com') !== -1) {
         gtag('event', 'whatsapp_click', { event_category: 'engagement', page_path: window.location.pathname });
      } else if (href.indexOf('tel:') === 0) {
         gtag('event', 'phone_click', { event_category: 'engagement', page_path: window.location.pathname });
      }
   });
   @if(!empty($meta['ga_event']))
   gtag('event', @json($meta['ga_event']['name']), @json($meta['ga_event']['params'] ?? []));
   @endif
   @if(session('contact_success'))
   gtag('event', 'generate_lead', { event_category: 'contact_form', page_path: window.location.pathname });
   @endif
   @if(session('inquiry_success'))
   gtag('event', 'generate_lead', { event_category: 'tour_inquiry', page_path: window.location.pathname });
   @endif
</script>
@endif
