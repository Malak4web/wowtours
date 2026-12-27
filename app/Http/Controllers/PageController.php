<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TransferRoute;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(Request $request): Response|View
    {
        $path = trim($request->path(), '/');
        $lang = in_array($request->query('lang'), ['de', 'en', 'fr'], true) ? $request->query('lang') : 'de';
        $baseUrl = rtrim(config('app.url', 'https://wow-tour.de'), '/');
        $cleanUrl = $path === '' ? $baseUrl.'/' : $baseUrl.'/'.$path;
        $canonical = $lang === 'de' ? $cleanUrl : $cleanUrl.'?lang='.$lang;

        $hreflangs = [
            'de' => $cleanUrl,
            'en' => $cleanUrl.'?lang=en',
            'fr' => $cleanUrl.'?lang=fr',
            'x-default' => $cleanUrl,
        ];

        $seo = [
            'title' => match ($lang) {
                'en' => 'Private Excursions in Egypt & Hurghada from €25 | Wow Tour',
                'fr' => 'Excursions privées en Égypte & à Hurghada dès 25 € | Wow Tour',
                default => 'Private Ausflüge in Ägypten & Hurghada ab €25 | Wow Tour',
            },
            'description' => match ($lang) {
                'en' => 'Private excursions in Egypt from Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam: Cairo, Luxor & Red Sea. 5.0 ★ Google (171 reviews), German guides, zero shopping stops.',
                'fr' => 'Excursions privées en Égypte au départ d’Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam : Le Caire, Louxor & mer Rouge. 5,0 ★ Google (171 avis), sans arrêts commerciaux.',
                default => 'Private Ausflüge in Ägypten ab Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam: Kairo, Luxor & Rotes Meer. 5,0 ★ Google (171 Bewertungen) · Ohne Verkaufsstopps.',
            },
            'canonical' => $canonical,
            'image' => $baseUrl.'/assets/images/w/WowTour-01-hero-desert-sunrise.webp',
            'type' => 'website',
        ];

        $schemas = [$this->organizationSchema($baseUrl)];
        $status = 200;
        $ssrHtml = '';

        if ($path === '') {
            $schemas[] = $this->faqSchema($lang);
            $ssrHtml = $this->renderHomeSsr($lang);
        } elseif ($path === 'ausfluege') {
            $seo['title'] = match ($lang) {
                'en' => 'All 38 Excursions & Egypt Roundtrips from Hurghada | Wow Tour',
                'fr' => 'Toutes les 38 excursions & circuits en Égypte depuis Hurghada | Wow Tour',
                default => 'Alle 38 Ausflüge & Ägypten-Rundreisen ab Hurghada | Wow Tour',
            };
            $ssrHtml = $this->renderExcursionsSsr($lang);
        } elseif (str_starts_with($path, 'ausfluege/')) {
            $slug = substr($path, strlen('ausfluege/'));
            $tour = Tour::query()->where('slug', $slug)->where('is_active', true)->first();
            if (! $tour) {
                $status = 404;
                $seo['title'] = '404 — Ausflug nicht gefunden | Wow Tour';
                $ssrHtml = '<main><h1>404 — Ausflug nicht gefunden</h1><p><a href="/ausfluege">Alle Ausflüge ansehen</a></p></main>';
            } else {
                $title = $tour->title[$lang] ?? $tour->title['de'];
                $summary = $tour->summary[$lang] ?? $tour->summary['de'];
                $seo['title'] = sprintf('%s (€%d) | Wow Tour Hurghada', $title, $tour->price_eur);
                $seo['description'] = mb_substr($summary, 0, 158);
                $seo['image'] = $baseUrl.$tour->image;
                $seo['type'] = 'product';
                $schemas[] = $this->tourSchema($tour, $baseUrl, $canonical, $lang);
                $schemas[] = $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => $baseUrl.'/'],
                    ['name' => 'Ausflüge', 'url' => $baseUrl.'/ausfluege'],
                    ['name' => $title, 'url' => $canonical],
                ]);
                $ssrHtml = $this->renderTourSsr($tour, $lang);
            }
        } elseif ($path === 'regionen') {
            $seo['title'] = match ($lang) {
                'en' => '9 Red Sea & Egypt Departure Regions | Wow Tour',
                'fr' => '9 régions de prise en charge en mer Rouge & Égypte | Wow Tour',
                default => 'Alle 9 Abholregionen am Roten Meer & Kairo | Wow Tour',
            };
            $ssrHtml = $this->renderRegionsSsr($lang);
        } elseif (str_starts_with($path, 'regionen/')) {
            $slug = substr($path, strlen('regionen/'));
            $dest = Destination::query()->where('slug', $slug)->where('is_active', true)->first();
            if (! $dest) {
                $status = 404;
                $seo['title'] = '404 — Region nicht gefunden | Wow Tour';
                $ssrHtml = '<main><h1>404 — Region nicht gefunden</h1></main>';
            } else {
                $name = $dest->name[$lang] ?? $dest->name['de'];
                $seo['title'] = sprintf('Private Ausflüge & Flughafentransfer ab %s | Wow Tour', $name);
                $seo['description'] = mb_substr($dest->description[$lang] ?? $dest->description['de'], 0, 158);
                $seo['image'] = $baseUrl.$dest->image;
                $schemas[] = $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => $baseUrl.'/'],
                    ['name' => 'Regionen', 'url' => $baseUrl.'/regionen'],
                    ['name' => $name, 'url' => $canonical],
                ]);
                $ssrHtml = $this->renderRegionDetailSsr($dest, $lang);
            }
        } elseif ($path === 'flughafentransfer') {
            $seo['title'] = 'Privater Flughafentransfer Hurghada (HRG) ab €15 | Wow Tour';
            $seo['description'] = 'Direkter privater Flughafentransfer ab Hurghada: Hurghada €15, El Gouna/Makadi/Sahl Hasheesh €20, Soma Bay/Safaga €25, El Quseir €50, Marsa Alam €60.';
            $ssrHtml = $this->renderTransfersSsr($lang);
        } elseif ($path === 'preisliste') {
            $seo['title'] = 'Offizielle Preisliste 2026/2027 — Alle 38 Ausflüge & Transfers | Wow Tour';
            $ssrHtml = $this->renderExcursionsSsr($lang);
        } elseif ($path === 'tipps') {
            $seo['title'] = 'Ägypten-Visum am Flughafen, Hurghada Tipps & FAQ | Wow Tour';
            $schemas[] = $this->faqSchema($lang);
            $ssrHtml = $this->renderGuidesSsr($lang);
        } elseif ($path === 'gaestebuch') {
            $seo['title'] = 'Gästebuch & Bewertungen (5,0 ★ Google · 100 % Facebook) | Wow Tour';
            $schemas[] = $this->reviewsSchema($baseUrl, $lang);
            $ssrHtml = $this->renderReviewsSsr($lang);
        } elseif (in_array($path, ['ueber-uns', 'kontakt', 'impressum', 'datenschutz'], true)) {
            $seo['title'] = match ($path) {
                'ueber-uns' => 'Über Wow Tour Hurghada — We do with love | Qualität durch Individualität',
                'kontakt' => 'Ausflug oder Transfer unverbindlich anfragen (24/7 WhatsApp) | Wow Tour',
                'impressum' => 'Impressum — Wow Tour Hurghada / Makadi Bay',
                'datenschutz' => 'Datenschutz — Wow Tour Hurghada',
            };
            $ssrHtml = '<main><h1>'.e($seo['title']).'</h1><p>'.e($seo['description']).'</p></main>';
        } else {
            // True HTTP 404 for unknown paths (eliminates Google Soft-404s)
            $status = 404;
            $seo['title'] = '404 — Seite nicht gefunden | Wow Tour Hurghada';
            $ssrHtml = '<main><h1>404 — Seite nicht gefunden</h1><p><a href="/">Zur Startseite</a></p></main>';
        }

        return response()->view('app', [
            'lang' => $lang,
            'seo' => $seo,
            'hreflangs' => $hreflangs,
            'schemas' => $schemas,
            'ssrHtml' => $ssrHtml,
            'googleTagId' => config('services.google.tag_id'),
        ], $status);
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim(config('app.url', 'https://wow-tour.de'), '/');
        $today = now()->toDateString();

        $urls = [
            ['loc' => $baseUrl.'/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl.'/ausfluege', 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl.'/flughafentransfer', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl.'/preisliste', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl.'/regionen', 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl.'/tipps', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl.'/gaestebuch', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl.'/ueber-uns', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl.'/kontakt', 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl.'/impressum', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => $baseUrl.'/datenschutz', 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (Tour::query()->where('is_active', true)->orderBy('sort_order')->get(['slug', 'updated_at']) as $tour) {
            $urls[] = [
                'loc' => $baseUrl.'/ausfluege/'.$tour->slug,
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'lastmod' => optional($tour->updated_at)->toDateString() ?? $today,
            ];
        }

        foreach (Destination::query()->where('is_active', true)->orderBy('sort_order')->get(['slug', 'updated_at']) as $dest) {
            $urls[] = [
                'loc' => $baseUrl.'/regionen/'.$dest->slug,
                'priority' => '0.85',
                'changefreq' => 'monthly',
                'lastmod' => optional($dest->updated_at)->toDateString() ?? $today,
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($u['loc'])."</loc>\n";
            $xml .= '    <lastmod>'.($u['lastmod'] ?? $today)."</lastmod>\n";
            $xml .= '    <changefreq>'.$u['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$u['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function organizationSchema(string $baseUrl): array
    {
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->take(12)->get(['slug', 'title', 'price_eur']);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            '@id' => $baseUrl.'/#organization',
            'name' => 'Wow Tour Hurghada',
            'alternateName' => ['Wow Tour', 'WOW Ausflüge', 'Wow Tour Ägypten', 'Wow Tour Égypte'],
            'url' => $baseUrl,
            'logo' => $baseUrl.'/assets/logo/WowTour-Latin-horizontal-full-colour.svg',
            'image' => $baseUrl.'/assets/images/w/WowTour-01-hero-desert-sunrise.webp',
            'slogan' => 'We do with love',
            'description' => 'Private und Kleingruppen-Ausflüge sowie Flughafentransfers ab Hurghada, El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir und Marsa Alam mit deutschsprachigen Guides — garantiert ohne Verkaufsstopps.',
            'telephone' => ['+20 102 238 8594', '+49 176 87338564'],
            'email' => 'kontakt@wow-tour.de',
            'priceRange' => '€15 - €1750',
            'sameAs' => [
                'https://www.facebook.com/WowTourAegypten/reviews/',
                'https://www.tripadvisor.de/Attraction_Review-g297549-d25043977-Reviews-Wow_Tour-Hurghada_Red_Sea_and_Sinai.html',
                'https://www.instagram.com/wow_tour_aegypten/',
                'https://www.tiktok.com/@wowtoureg',
                'https://g.co/kgs/gTukmx',
            ],
            'knowsAbout' => [
                'Private Excursions from Hurghada',
                'Cairo Pyramids Day Trips',
                'Luxor Valley of the Kings Tours',
                'Hurghada Airport Transfers',
                'Red Sea Snorkeling & Desert Safaris',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '16 Makadi Resort, Makadi Bay',
                'addressLocality' => 'Hurghada',
                'addressRegion' => 'Red Sea Governorate',
                'addressCountry' => 'EG',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 26.9912,
                'longitude' => 33.8995,
            ],
            'areaServed' => [
                'Hurghada', 'El Gouna', 'Sahl Hasheesh', 'Makadi Bay',
                'Soma Bay', 'Safaga', 'El Quseir', 'Marsa Alam', 'Cairo', 'Luxor',
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '00:00',
                'closes' => '23:59',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '5.0',
                'reviewCount' => '646',
                'bestRating' => '5',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Wow Tour Hurghada Ausflüge & Transfers',
                'itemListElement' => $tours->map(fn (Tour $t) => [
                    '@type' => 'Offer',
                    'name' => $t->title['de'] ?? '',
                    'price' => (string) $t->price_eur,
                    'priceCurrency' => 'EUR',
                    'url' => $baseUrl.'/ausfluege/'.$t->slug,
                ])->values()->all(),
            ],
        ];
    }

    private function tourSchema(Tour $tour, string $baseUrl, string $canonical, string $lang): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $tour->title[$lang] ?? $tour->title['de'] ?? '',
            'description' => $tour->summary[$lang] ?? $tour->summary['de'] ?? '',
            'image' => $baseUrl.$tour->image,
            'url' => $canonical,
            'touristType' => ['Families', 'Couples', 'German-speaking travelers'],
            'provider' => [
                '@type' => 'TravelAgency',
                '@id' => $baseUrl.'/#organization',
                'name' => 'Wow Tour Hurghada',
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '5.0',
                'reviewCount' => '646',
                'bestRating' => '5',
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => (string) $tour->price_eur,
                'priceCurrency' => 'EUR',
                'availability' => 'https://schema.org/InStock',
                'url' => $canonical,
                'validFrom' => '2026-01-01',
            ],
        ];
    }

    private function faqSchema(string $lang): array
    {
        $faqs = Faq::query()->where('is_published', true)->orderBy('sort_order')->get();
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn (Faq $f) => [
                '@type' => 'Question',
                'name' => $f->question[$lang] ?? $f->question['de'] ?? '',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $f->answer[$lang] ?? $f->answer['de'] ?? '',
                ],
            ])->values()->all(),
        ];
    }

    private function reviewsSchema(string $baseUrl, string $lang): array
    {
        $reviews = Review::query()->where('is_published', true)->orderBy('sort_order')->get();
        return [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            '@id' => $baseUrl.'/#organization',
            'name' => 'Wow Tour Hurghada',
            'review' => $reviews->map(fn (Review $r) => [
                '@type' => 'Review',
                'author' => ['@type' => 'Person', 'name' => $r->author],
                'reviewRating' => ['@type' => 'Rating', 'ratingValue' => (string) $r->rating, 'bestRating' => '5'],
                'reviewBody' => $r->quote[$lang] ?? $r->quote['de'] ?? '',
            ])->values()->all(),
        ];
    }

    private function breadcrumbSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ])->all(),
        ];
    }

    // === Server-Rendered Semantic HTML Snapshots for Googlebot & AI Crawlers (AEO/GEO) ===

    private function renderHomeSsr(string $lang): string
    {
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->take(12)->get();
        $h1 = match ($lang) {
            'en' => 'Private Excursions in Egypt & Hurghada — We do with love',
            'fr' => 'Excursions privées en Égypte & à Hurghada — We do with love',
            default => 'Private Ausflüge in Ägypten & Hurghada — We do with love',
        };
        $items = $tours->map(fn (Tour $t) => sprintf(
            '<li><a href="/ausfluege/%s">%s — ab €%d</a></li>',
            e($t->slug),
            e($t->title[$lang] ?? $t->title['de']),
            $t->price_eur
        ))->implode('');

        return '<main><h1>'.e($h1).'</h1><p>Private Ausflüge ab Hurghada, El Gouna, Makadi Bay, Soma Bay &amp; Marsa Alam — garantiert ohne Verkaufsstopps. 5,0 ★ Google (171 Bewertungen), 100 % Facebook (407).</p><nav><a href="/ausfluege">Alle 38 Ausflüge</a> · <a href="/flughafentransfer">Flughafentransfer ab €15</a> · <a href="/preisliste">Preisliste</a> · <a href="/regionen">9 Regionen</a> · <a href="/tipps">Tipps &amp; FAQ</a> · <a href="/gaestebuch">Gästebuch</a> · <a href="/kontakt">Kontakt</a></nav><ul>'.$items.'</ul></main>';
    }

    private function renderExcursionsSsr(string $lang): string
    {
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->get();
        $items = $tours->map(fn (Tour $t) => sprintf(
            '<li><a href="/ausfluege/%s">%s</a> — €%d (%s)</li>',
            e($t->slug),
            e($t->title[$lang] ?? $t->title['de']),
            $t->price_eur,
            e($t->duration[$lang] ?? $t->duration['de'])
        ))->implode('');

        return '<main><h1>Wow Tour Hurghada — Alle 38 Ausflüge &amp; Rundreisen</h1><ul>'.$items.'</ul></main>';
    }

    private function renderTourSsr(Tour $tour, string $lang): string
    {
        $title = $tour->title[$lang] ?? $tour->title['de'];
        $summary = $tour->summary[$lang] ?? $tour->summary['de'];
        $inclusions = collect($tour->inclusions[$lang] ?? $tour->inclusions['de'] ?? [])
            ->map(fn ($i) => '<li>'.e($i).'</li>')->implode('');
        $itinerary = collect($tour->itinerary[$lang] ?? $tour->itinerary['de'] ?? [])
            ->map(fn ($s) => '<li>'.e($s).'</li>')->implode('');

        return '<main><h1>'.e($title).'</h1><p>ab €'.$tour->price_eur.' — '.e($summary).'</p><h2>Inklusive</h2><ul>'.$inclusions.'</ul><h2>Ablauf</h2><ol>'.$itinerary.'</ol></main>';
    }

    private function renderRegionsSsr(string $lang): string
    {
        $dests = Destination::query()->where('is_active', true)->orderBy('sort_order')->get();
        $items = $dests->map(fn (Destination $d) => sprintf(
            '<li><a href="/regionen/%s">%s</a> — %s</li>',
            e($d->slug),
            e($d->name[$lang] ?? $d->name['de']),
            e($d->tagline[$lang] ?? $d->tagline['de'])
        ))->implode('');

        return '<main><h1>Unsere 9 Abholregionen in Ägypten</h1><ul>'.$items.'</ul></main>';
    }

    private function renderRegionDetailSsr(Destination $dest, string $lang): string
    {
        $name = $dest->name[$lang] ?? $dest->name['de'];
        $desc = $dest->description[$lang] ?? $dest->description['de'];
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->take(12)->get();
        $tourLinks = $tours->map(fn (Tour $t) => sprintf(
            '<li><a href="/ausfluege/%s">%s — ab €%d</a></li>',
            e($t->slug),
            e($t->title[$lang] ?? $t->title['de']),
            $t->price_eur
        ))->implode('');

        return '<main><h1>Private Ausflüge &amp; Flughafentransfer ab '.e($name).'</h1><p>'.e($desc).'</p><h2>Beliebte Ausflüge ab '.e($name).'</h2><ul>'.$tourLinks.'</ul><p><a href="/flughafentransfer">Privater Flughafentransfer ab €15</a> · <a href="/ausfluege">Alle 38 Ausflüge ansehen</a></p></main>';
    }

    private function renderTransfersSsr(string $lang): string
    {
        $routes = TransferRoute::query()->where('is_active', true)->orderBy('sort_order')->get();
        $items = $routes->map(fn (TransferRoute $r) => sprintf(
            '<li>Flughafen Hurghada ↔ %s: ab €%d (Hin &amp; Zurück €%d)</li>',
            e($r->region[$lang] ?? $r->region['de']),
            $r->one_way_eur,
            $r->round_trip_eur
        ))->implode('');

        return '<main><h1>Privater Flughafentransfer Hurghada (HRG) ab €15</h1><ul>'.$items.'</ul></main>';
    }

    private function renderGuidesSsr(string $lang): string
    {
        $guides = Guide::query()->where('is_published', true)->where('type', 'tip')->orderBy('sort_order')->get();
        $html = $guides->map(fn (Guide $g) => '<article><h2>'.e($g->title[$lang] ?? $g->title['de']).'</h2><p>'.e($g->summary[$lang] ?? $g->summary['de']).'</p></article>')->implode('');

        return '<main><h1>Ägypten-Ratgeber, Visum-Tipps &amp; FAQ</h1>'.$html.'</main>';
    }

    private function renderReviewsSsr(string $lang): string
    {
        $reviews = Review::query()->where('is_published', true)->orderBy('sort_order')->get();
        $html = $reviews->map(fn (Review $r) => '<article><h3>'.e($r->author).'</h3><p>'.e($r->quote[$lang] ?? $r->quote['de']).'</p></article>')->implode('');

        return '<main><h1>Gästebuch &amp; Bewertungen — Wow Tour Hurghada</h1>'.$html.'</main>';
    }
}
