<!doctype html>
<html lang="{{ $lang ?? 'de' }}" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="apple-mobile-web-app-title" content="Wow Tour" />
    <meta name="mobile-web-app-capable" content="yes" />
    <link rel="manifest" href="/manifest.webmanifest" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @if(!empty($googleSiteVerification))
    <meta name="google-site-verification" content="{{ $googleSiteVerification }}" />
    @endif
    <title>{{ $seo['title'] ?? 'Wow Tour Hurghada — Private Ausflüge ab €25 | Ohne Verkaufsstopps' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Private Ausflüge ab Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam mit deutschsprachigen Guides — garantiert ohne Verkaufsstopps.' }}" />
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}" />
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}" />
    <link rel="alternate" hreflang="de" href="{{ $hreflangs['de'] ?? url()->current() }}" />
    <link rel="alternate" hreflang="en" href="{{ $hreflangs['en'] ?? url()->current().'?lang=en' }}" />
    <link rel="alternate" hreflang="fr" href="{{ $hreflangs['fr'] ?? url()->current().'?lang=fr' }}" />
    <link rel="alternate" hreflang="x-default" href="{{ $hreflangs['x-default'] ?? url()->current() }}" />
    <meta name="theme-color" content="#26A4A6" />
    <link rel="icon" type="image/svg+xml" href="/assets/icons/favicon-16.svg" />
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/icons/favicon-32.png" />

    <!-- LCP Hero Preload for Core Web Vitals & Google Ads Landing Page Speed -->
    @if(!empty($seo['preloadImage']))
    <link rel="preload" as="image" href="{{ $seo['preloadImage'] }}" fetchpriority="high" />
    @endif

    <!-- Open Graph & Twitter -->
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}" />
    <meta property="og:site_name" content="Wow Tour Hurghada" />
    <meta property="og:locale" content="{{ match($lang ?? 'de') { 'en' => 'en_US', 'fr' => 'fr_FR', default => 'de_DE' } }}" />
    @foreach(['de_DE', 'en_US', 'fr_FR'] as $altLocale)
      @if($altLocale !== match($lang ?? 'de') { 'en' => 'en_US', 'fr' => 'fr_FR', default => 'de_DE' })
    <meta property="og:locale:alternate" content="{{ $altLocale }}" />
      @endif
    @endforeach
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}" />
    <meta property="og:title" content="{{ $seo['title'] ?? 'Wow Tour Hurghada' }}" />
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}" />
    <meta property="og:image" content="{{ $seo['image'] ?? '/assets/images/w/WowTour-01-hero-desert-sunrise.webp' }}" />
    <meta property="og:image:alt" content="{{ $seo['imageAlt'] ?? $seo['title'] ?? 'Wow Tour Hurghada' }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'Wow Tour Hurghada' }}" />
    <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}" />
    <meta name="twitter:image" content="{{ $seo['image'] ?? '/assets/images/w/WowTour-01-hero-desert-sunrise.webp' }}" />
    <meta name="twitter:image:alt" content="{{ $seo['imageAlt'] ?? $seo['title'] ?? 'Wow Tour Hurghada' }}" />

    <!-- Brand Typography: Alegreya Sans (DE/EN/FR) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:ital,wght@0,400;0,500;0,700;0,800;1,400&display=swap"
      rel="stylesheet"
    />

    <!-- Google Consent Mode v2 (DACH / EU GDPR Compliant Default) -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){ dataLayer.push(arguments); }
      gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
        wait_for_update: 500
      });
    </script>
    @if(!empty($googleTagId))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleTagId }}"></script>
    <script>
      gtag('js', new Date());
      gtag('config', '{{ $googleTagId }}', { send_page_view: true });
    </script>
    @endif

    <!-- Server-Side Dynamic SEO / GEO / AEO Structured Data -->
    @foreach(($schemas ?? []) as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @endforeach

    <!-- Prevent FOUC of pre-rendered SEO fallback HTML until Vue mounts (crawlers without JS still see full SSR HTML) -->
    <script>
      document.documentElement.classList.add('js-loading');
      window.__wowRevealTimer = setTimeout(function () {
        document.documentElement.classList.remove('js-loading');
      }, 5000);
    </script>
    <style>
      html.js-loading,
      html.js-loading body {
        margin: 0;
        background-color: #ffffff;
      }
      html.js-loading #app {
        opacity: 0;
        visibility: hidden;
      }
    </style>

    @if(!empty($initialSiteData))
    <script>window.__INITIAL_SITE_DATA__ = {!! json_encode($initialSiteData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body>
    <div id="app">{!! $ssrHtml ?? '' !!}</div>
  </body>
</html>
