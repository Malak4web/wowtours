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
    private const LOCAL_SEO_TOUR_SLUGS = [
        'privater-ausflug-kairo',
        'tagesausflug-kairo-flugzeug',
        'privater-ausflug-luxor',
        'paradise-insel-schnorchel-tour',
        'quad-tour-vormittag-nachmittag',
    ];

    public function show(Request $request): Response|View
    {
        $rawPath = trim($request->path(), '/');
        $lang = 'de';
        $path = $rawPath;

        if ($rawPath === 'en' || str_starts_with($rawPath, 'en/')) {
            $lang = 'en';
            $path = ltrim(substr($rawPath, 2), '/');
        } elseif ($rawPath === 'fr' || str_starts_with($rawPath, 'fr/')) {
            $lang = 'fr';
            $path = ltrim(substr($rawPath, 2), '/');
        } elseif (in_array($request->query('lang'), ['de', 'en', 'fr'], true)) {
            $lang = $request->query('lang');
        }

        $baseUrl = rtrim(config('app.url', 'https://wowtoureg.com'), '/');
        $deUrl = $path === '' ? $baseUrl.'/' : $baseUrl.'/'.$path;
        $enUrl = $path === '' ? $baseUrl.'/en' : $baseUrl.'/en/'.$path;
        $frUrl = $path === '' ? $baseUrl.'/fr' : $baseUrl.'/fr/'.$path;
        $canonical = match ($lang) {
            'en' => $enUrl,
            'fr' => $frUrl,
            default => $deUrl,
        };

        $hreflangs = [
            'de' => $deUrl,
            'en' => $enUrl,
            'fr' => $frUrl,
            'x-default' => $deUrl,
        ];

        $defaultImagePath = '/assets/images/w/WowTour-01-hero-desert-sunrise.webp';
        $seo = [
            'title' => match ($lang) {
                'en' => 'Private Excursions in Egypt & Hurghada from €25 | Wow Tour',
                'fr' => 'Excursions privées en Égypte & à Hurghada dès 25 € | Wow Tour',
                default => 'Private Ausflüge in Ägypten & Hurghada ab €25 | Wow Tour',
            },
            'description' => match ($lang) {
                'en' => 'Private excursions in Egypt from Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam: Cairo, Luxor & Red Sea. 5.0 ★ Google (171 reviews), German & English guides, zero shopping stops.',
                'fr' => 'Excursions privées en Égypte au départ d’Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam : Le Caire, Louxor & mer Rouge. 5,0 ★ Google (171 avis), sans arrêts commerciaux.',
                default => 'Private Ausflüge in Ägypten ab Hurghada, El Gouna, Makadi Bay, Soma Bay & Marsa Alam: Kairo, Luxor & Rotes Meer. 5,0 ★ Google (171 Bewertungen) · Ohne Verkaufsstopps.',
            },
            'canonical' => $canonical,
            'image' => $baseUrl.$defaultImagePath,
            'imageAlt' => match ($lang) {
                'en' => 'Wow Tour Hurghada — Private Excursions in Egypt',
                'fr' => 'Wow Tour Hurghada — Excursions privées en Égypte',
                default => 'Wow Tour Hurghada — Private Ausflüge in Ägypten',
            },
            'preloadImage' => $path === '' ? $defaultImagePath : null,
            'type' => 'website',
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        ];

        $schemas = [
            $this->organizationSchema($baseUrl),
            $this->websiteSchema($baseUrl),
        ];
        $status = 200;
        $ssrHtml = '';

        if ($path === '') {
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'WebPage');
            $schemas[] = $this->faqSchema($lang);
            $ssrHtml = $this->renderHomeSsr($lang);
        } elseif ($path === 'ausfluege') {
            $seo['title'] = match ($lang) {
                'en' => 'All 38 Excursions & Egypt Roundtrips from Hurghada | Wow Tour',
                'fr' => 'Toutes les 38 excursions & circuits en Égypte depuis Hurghada | Wow Tour',
                default => 'Alle 38 Ausflüge & Ägypten-Rundreisen ab Hurghada | Wow Tour',
            };
            $seo['description'] = match ($lang) {
                'en' => 'Explore 38 private & small-group excursions from Hurghada: Cairo Pyramids, Luxor, Abu Simbel, Red Sea snorkeling, desert quad safaris & multi-day roundtrips. Zero shopping stops.',
                'fr' => 'Découvrez 38 excursions privées depuis Hurghada : Le Caire, Louxor, Abou Simbel, snorkeling en mer Rouge, safari quad & circuits. Sans arrêts commerciaux.',
                default => 'Alle 38 privaten & Kleingruppen-Ausflüge ab Hurghada: Kairo, Luxor, Abu Simbel, Schnorcheln, Quad-Safari & Ägypten-Rundreisen. Garantiert ohne Verkaufsstopps.',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'CollectionPage');
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => match ($lang) {
                    'en' => 'Excursions', 'fr' => 'Excursions', default => 'Ausflüge'
                }, 'url' => $canonical],
            ]);
            $schemas[] = $this->tourListSchema($baseUrl, $lang);
            $ssrHtml = $this->renderExcursionsSsr($lang);
        } elseif (str_starts_with($path, 'ausfluege/')) {
            $slug = substr($path, strlen('ausfluege/'));
            $tour = Tour::query()->where('slug', $slug)->where('is_active', true)->first();
            if (! $tour) {
                $status = 404;
                $seo['robots'] = 'noindex, follow';
                $seo['title'] = '404 — Ausflug nicht gefunden | Wow Tour';
                $ssrHtml = '<main><h1>404 — Ausflug nicht gefunden</h1><p><a href="/ausfluege">Alle 38 Ausflüge ansehen</a></p></main>';
            } else {
                $title = $tour->title[$lang] ?? $tour->title['de'];
                $summary = $tour->summary[$lang] ?? $tour->summary['de'];
                $imagePath = $this->toLightImagePath($tour->image);
                $seo['title'] = sprintf('%s (ab €%d) | Wow Tour Hurghada', $title, $tour->price_eur);
                if ($lang === 'en') {
                    $seo['title'] = sprintf('%s (from €%d) | Wow Tour Hurghada', $title, $tour->price_eur);
                } elseif ($lang === 'fr') {
                    $seo['title'] = sprintf('%s (dès %d €) | Wow Tour Hurghada', $title, $tour->price_eur);
                }
                $seo['description'] = $this->truncateMeta($summary, 152);
                $seo['image'] = $baseUrl.$imagePath;
                $seo['imageAlt'] = $tour->image_alt[$lang] ?? $tour->image_alt['de'] ?? $title;
                $seo['preloadImage'] = $imagePath;
                $seo['type'] = 'product';
                $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'ItemPage');
                $schemas[] = $this->tourSchema($tour, $baseUrl, $canonical, $lang);
                $schemas[] = $this->tourFaqSchema($tour, $lang);
                $schemas[] = $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => $baseUrl.'/'],
                    ['name' => match ($lang) {
                        'en' => 'Excursions', 'fr' => 'Excursions', default => 'Ausflüge'
                    }, 'url' => $baseUrl.'/ausfluege'],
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
            $seo['description'] = match ($lang) {
                'en' => 'Direct hotel pick-up for private excursions & airport transfers across Hurghada, El Gouna, Sahl Hasheesh, Makadi Bay, Soma Bay, Safaga, El Quseir, Marsa Alam & Cairo.',
                'fr' => 'Prise en charge directe à votre hôtel pour excursions privées & transferts à Hurghada, El Gouna, Sahl Hasheesh, Makadi Bay, Soma Bay, Safaga, El Quseir, Marsa Alam & Le Caire.',
                default => 'Direkte Hotelabholung für private Ausflüge & Flughafentransfers in Hurghada, El Gouna, Sahl Hasheesh, Makadi Bay, Soma Bay, Safaga, El Quseir, Marsa Alam & Kairo.',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'CollectionPage');
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => match ($lang) {
                    'en' => 'Regions', 'fr' => 'Régions', default => 'Regionen'
                }, 'url' => $canonical],
            ]);
            $schemas[] = $this->destinationListSchema($baseUrl, $lang);
            $ssrHtml = $this->renderRegionsSsr($lang);
        } elseif (str_starts_with($path, 'regionen/')) {
            $segments = explode('/', substr($path, strlen('regionen/')));
            $regionSlug = $segments[0] ?? '';
            $tourSlug = $segments[1] ?? null;
            $dest = Destination::query()->where('slug', $regionSlug)->where('is_active', true)->first();

            if ($tourSlug !== null && count($segments) === 2) {
                $tour = Tour::query()->where('slug', $tourSlug)->where('is_active', true)->first();
                if (! $dest || ! $tour) {
                    $status = 404;
                    $seo['robots'] = 'noindex, follow';
                    $seo['title'] = '404 — Ausflug oder Region nicht gefunden | Wow Tour';
                    $ssrHtml = '<main><h1>404 — Seite nicht gefunden</h1><p><a href="/ausfluege">Alle 38 Ausflüge ansehen</a></p></main>';
                } else {
                    $regionName = $dest->name[$lang] ?? $dest->name['de'];
                    $tourTitle = $tour->title[$lang] ?? $tour->title['de'];
                    $imagePath = $this->toLightImagePath($tour->image);
                    $seo['title'] = match ($lang) {
                        'en' => sprintf('%s from %s (from €%d) | Wow Tour', $tourTitle, $regionName, $tour->price_eur),
                        'fr' => sprintf('%s depuis %s (dès %d €) | Wow Tour', $tourTitle, $regionName, $tour->price_eur),
                        default => sprintf('%s ab %s (ab €%d) | Wow Tour', $tourTitle, $regionName, $tour->price_eur),
                    };
                    $seo['description'] = match ($lang) {
                        'en' => sprintf('Direct hotel pick-up in %s for %s from €%d. Private vehicle, licensed guide, guaranteed zero shopping stops, cash payment on pick-up.', $regionName, $tourTitle, $tour->price_eur),
                        'fr' => sprintf('Prise en charge directe à %s pour %s dès %d €. Véhicule privé, guide agréé, zéro arrêt shopping, paiement sur place.', $regionName, $tourTitle, $tour->price_eur),
                        default => sprintf('Direkte Hotelabholung in %s: %s ab €%d. Privates Fahrzeug, deutschsprachiger Guide, garantiert ohne Verkaufsstopps, Barzahlung bei Abholung.', $regionName, $tourTitle, $tour->price_eur),
                    };
                    $seo['image'] = $baseUrl.$imagePath;
                    $seo['imageAlt'] = $tourTitle.' — '.$regionName;
                    $seo['preloadImage'] = $imagePath;
                    $seo['type'] = 'product';
                    $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'ItemPage');
                    $schemas[] = $this->tourSchema($tour, $baseUrl, $canonical, $lang);
                    $schemas[] = $this->tourFaqSchema($tour, $lang);
                    $schemas[] = $this->breadcrumbSchema([
                        ['name' => 'Home', 'url' => $baseUrl.'/'],
                        ['name' => match ($lang) {
                            'en' => 'Regions', 'fr' => 'Régions', default => 'Regionen'
                        }, 'url' => $baseUrl.'/regionen'],
                        ['name' => $regionName, 'url' => $baseUrl.'/regionen/'.$dest->slug],
                        ['name' => $tourTitle, 'url' => $canonical],
                    ]);
                    $ssrHtml = $this->renderLocalTourSsr($dest, $tour, $lang);
                }
            } elseif (! $dest || count($segments) > 1) {
                $status = 404;
                $seo['robots'] = 'noindex, follow';
                $seo['title'] = '404 — Region nicht gefunden | Wow Tour';
                $ssrHtml = '<main><h1>404 — Region nicht gefunden</h1><p><a href="/regionen">Alle 9 Regionen ansehen</a></p></main>';
            } else {
                $name = $dest->name[$lang] ?? $dest->name['de'];
                $imagePath = $this->toLightImagePath($dest->image);
                $seo['title'] = match ($lang) {
                    'en' => sprintf('Private Excursions & Airport Transfers from %s | Wow Tour', $name),
                    'fr' => sprintf('Excursions privées & transferts aéroport depuis %s | Wow Tour', $name),
                    default => sprintf('Private Ausflüge & Flughafentransfer ab %s | Wow Tour', $name),
                };
                $seo['description'] = $this->truncateMeta($dest->description[$lang] ?? $dest->description['de'], 152);
                $seo['image'] = $baseUrl.$imagePath;
                $seo['imageAlt'] = $name.' — Wow Tour';
                $seo['preloadImage'] = $imagePath;
                $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'WebPage');
                $schemas[] = $this->destinationSchema($dest, $baseUrl, $canonical, $lang);
                $schemas[] = $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => $baseUrl.'/'],
                    ['name' => match ($lang) {
                        'en' => 'Regions', 'fr' => 'Régions', default => 'Regionen'
                    }, 'url' => $baseUrl.'/regionen'],
                    ['name' => $name, 'url' => $canonical],
                ]);
                $ssrHtml = $this->renderRegionDetailSsr($dest, $lang);
            }
        } elseif ($path === 'flughafentransfer') {
            $seo['title'] = match ($lang) {
                'en' => 'Private Hurghada Airport Transfer (HRG) from €15 | Wow Tour',
                'fr' => 'Transfert privé aéroport Hurghada (HRG) dès 15 € | Wow Tour',
                default => 'Privater Flughafentransfer Hurghada (HRG) ab €15 | Wow Tour',
            };
            $seo['description'] = match ($lang) {
                'en' => 'Direct private Hurghada Airport (HRG) transfers per vehicle (1–4 guests): Hurghada €15, El Gouna/Makadi/Sahl Hasheesh €20, Soma Bay/Safaga €25, El Quseir €50, Marsa Alam €60. Pay on arrival.',
                'fr' => 'Transferts privés directs depuis l’aéroport d’Hurghada (HRG) par véhicule : Hurghada 15 €, El Gouna/Makadi/Sahl Hasheesh 20 €, Soma Bay/Safaga 25 €, El Quseir 50 €, Marsa Alam 60 €.',
                default => 'Direkter privater Flughafentransfer ab Hurghada (HRG): Hurghada €15, El Gouna/Makadi/Sahl Hasheesh €20, Soma Bay/Safaga €25, El Quseir €50, Marsa Alam €60. Barzahlung bei Ankunft.',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'WebPage');
            $schemas[] = $this->transferServiceSchema($baseUrl, $canonical, $lang);
            $schemas[] = $this->transferFaqSchema($lang);
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => match ($lang) {
                    'en' => 'Airport Transfer', 'fr' => 'Transfert aéroport', default => 'Flughafentransfer'
                }, 'url' => $canonical],
            ]);
            $ssrHtml = $this->renderTransfersSsr($lang);
        } elseif ($path === 'preisliste') {
            $seo['title'] = match ($lang) {
                'en' => 'Official Price List 2026/2027 — All 38 Excursions & Transfers | Wow Tour',
                'fr' => 'Tarifs officiels 2026/2027 — 38 excursions & transferts | Wow Tour',
                default => 'Offizielle Preisliste 2026/2027 — Alle 38 Ausflüge & Transfers | Wow Tour',
            };
            $seo['description'] = match ($lang) {
                'en' => 'Transparent fixed EUR prices for all 38 private Egypt excursions & Hurghada airport transfers. Zero hidden fees, free 24h cancellation, cash payment on pick-up.',
                'fr' => 'Tarifs fixes et transparents en euros pour nos 38 excursions privées en Égypte et transferts aéroport Hurghada. Annulation gratuite 24h avant.',
                default => 'Transparente Festpreise in Euro für alle 38 privaten Ägypten-Ausflüge & Flughafentransfers ab Hurghada. Keine versteckten Kosten, Barzahlung bei Abholung.',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'WebPage');
            $schemas[] = $this->tourListSchema($baseUrl, $lang);
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => match ($lang) {
                    'en' => 'Price List', 'fr' => 'Tarifs', default => 'Preisliste'
                }, 'url' => $canonical],
            ]);
            $ssrHtml = $this->renderPriceListSsr($lang);
        } elseif ($path === 'tipps') {
            $seo['title'] = match ($lang) {
                'en' => 'Egypt Airport Visa ($25 Guide), Hurghada Tips & FAQ | Wow Tour',
                'fr' => 'Visa Égypte aéroport (25 $), conseils Hurghada & FAQ | Wow Tour',
                default => 'Ägypten-Visum am Flughafen ($25), Hurghada Tipps & FAQ | Wow Tour',
            };
            $seo['description'] = match ($lang) {
                'en' => 'Practical Egypt travel guides from local experts: official $25 Hurghada airport bank visa, Senzo Mall, tipping etiquette, weather & frequently asked questions.',
                'fr' => 'Guides pratiques pour l’Égypte : visa officiel à 25 $ au guichet bancaire de l’aéroport d’Hurghada, conseils locaux, Senzo Mall & réponses aux questions fréquentes.',
                default => 'Insider-Tipps für Ihren Ägypten-Urlaub: $25-Visum direkt am Bankschalter im Flughafen Hurghada, Senzo Mall, Trinkgeld, Kleidung & Antworten auf alle häufigen Fragen.',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'WebPage');
            $schemas[] = $this->faqSchema($lang);
            $schemas[] = $this->guidesArticleSchemas($baseUrl, $canonical, $lang);
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => match ($lang) {
                    'en' => 'Guides & FAQ', 'fr' => 'Conseils & FAQ', default => 'Tipps & FAQ'
                }, 'url' => $canonical],
            ]);
            $ssrHtml = $this->renderGuidesSsr($lang);
        } elseif (str_starts_with($path, 'tipps/')) {
            $slug = substr($path, strlen('tipps/'));
            $guide = collect(SiteDataController::allGuides())
                ->first(fn (array $g) => ($g['type'] ?? '') === 'tip' && ($g['slug'] ?? '') === $slug);
            if (! $guide) {
                $status = 404;
                $seo['robots'] = 'noindex, follow';
                $seo['title'] = '404 — Ratgeber nicht gefunden | Wow Tour';
                $ssrHtml = '<main><h1>404 — Ratgeber nicht gefunden</h1><p><a href="/tipps">Alle Ägypten-Tipps ansehen</a></p></main>';
            } else {
                $gTitle = $guide['title'][$lang] ?? $guide['title']['de'] ?? $slug;
                $gSummary = $guide['summary'][$lang] ?? $guide['summary']['de'] ?? '';
                $imagePath = $this->toLightImagePath($guide['image'] ?? null);
                $seo['title'] = $gTitle.' | Wow Tour';
                $seo['description'] = $this->truncateMeta($gSummary, 152);
                $seo['image'] = $baseUrl.$imagePath;
                $seo['imageAlt'] = $gTitle;
                $seo['preloadImage'] = $imagePath;
                $seo['type'] = 'article';
                $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'Article');
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Article',
                    'headline' => $gTitle,
                    'description' => $gSummary,
                    'image' => $baseUrl.$imagePath,
                    'url' => $canonical,
                    'inLanguage' => $lang,
                    'author' => ['@id' => $baseUrl.'/#founder'],
                    'publisher' => ['@id' => $baseUrl.'/#organization'],
                ];
                $schemas[] = $this->breadcrumbSchema([
                    ['name' => 'Home', 'url' => $baseUrl.'/'],
                    ['name' => match ($lang) {
                        'en' => 'Guides & FAQ', 'fr' => 'Conseils & FAQ', default => 'Tipps & FAQ'
                    }, 'url' => $baseUrl.'/tipps'],
                    ['name' => $gTitle, 'url' => $canonical],
                ]);
                $ssrHtml = $this->renderGuideDetailSsr($guide, $lang);
            }
        } elseif ($path === 'gaestebuch') {
            $seo['title'] = match ($lang) {
                'en' => 'Guestbook & 646+ Verified Reviews (5.0 ★ Google) | Wow Tour',
                'fr' => 'Livre d’or & 646+ avis vérifiés (5,0 ★ Google) | Wow Tour',
                default => 'Gästebuch & 646+ Bewertungen (5,0 ★ Google · 100 % Facebook) | Wow Tour',
            };
            $seo['description'] = match ($lang) {
                'en' => 'Read real verified traveler reviews for Wow Tour Hurghada: 5.0 ★ on Google (171 reviews), 100% Recommended on Facebook (407), and 4.9 ★ on TripAdvisor (68).',
                'fr' => 'Découvrez les avis vérifiés des voyageurs Wow Tour Hurghada : 5,0 ★ sur Google (171 avis), 100 % recommandé sur Facebook (407) et 4,9 ★ sur TripAdvisor.',
                default => 'Echte Gästebewertungen über Wow Tour Hurghada: 5,0 ★ auf Google (171 Bewertungen), 100 % Empfehlung auf Facebook (407) und 4,9 ★ auf TripAdvisor.',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, 'WebPage');
            $schemas[] = $this->reviewsSchema($baseUrl, $lang);
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => match ($lang) {
                    'en' => 'Guestbook', 'fr' => 'Livre d’or', default => 'Gästebuch'
                }, 'url' => $canonical],
            ]);
            $ssrHtml = $this->renderReviewsSsr($lang);
        } elseif (in_array($path, ['ueber-uns', 'kontakt', 'impressum', 'datenschutz'], true)) {
            $seo['title'] = match ($path) {
                'ueber-uns' => match ($lang) {
                    'en' => 'About Wow Tour Hurghada — We do with love | Licensed Local Agency',
                    'fr' => 'À propos de Wow Tour Hurghada — We do with love | Agence locale',
                    default => 'Über Wow Tour Hurghada — We do with love | Qualität durch Individualität',
                },
                'kontakt' => match ($lang) {
                    'en' => 'Book or Inquire About Egypt Excursions (24/7 WhatsApp) | Wow Tour',
                    'fr' => 'Réserver ou demander un devis excursion Égypte (WhatsApp 24/7) | Wow Tour',
                    default => 'Ausflug oder Transfer unverbindlich anfragen (24/7 WhatsApp) | Wow Tour',
                },
                'impressum' => match ($lang) {
                    'en' => 'Legal Notice (Impressum) — Wow Tour Hurghada / Makadi Bay',
                    'fr' => 'Mentions légales — Wow Tour Hurghada / Makadi Bay',
                    default => 'Impressum — Wow Tour Hurghada / Makadi Bay',
                },
                'datenschutz' => match ($lang) {
                    'en' => 'Privacy Policy — Wow Tour Hurghada',
                    'fr' => 'Politique de confidentialité — Wow Tour Hurghada',
                    default => 'Datenschutz — Wow Tour Hurghada',
                },
            };
            $seo['description'] = match ($path) {
                'ueber-uns' => match ($lang) {
                    'en' => 'Meet Ahmed & the Wow Tour team in Makadi Bay, Hurghada. Officially licensed Egyptian excursion agency (Reg. 47425) offering private tours without shopping stops.',
                    'fr' => 'Rencontrez Ahmed et l’équipe Wow Tour à Makadi Bay, Hurghada. Agence égyptienne agréée (Reg. 47425) spécialisée dans les excursions privées sans arrêts shopping.',
                    default => 'Lernen Sie Ahmed und das Team von Wow Tour in Makadi Bay, Hurghada kennen. Offiziell lizenzierte Agentur (Registernr. 47425) für private Ausflüge ohne Verkaufsstopps.',
                },
                'kontakt' => match ($lang) {
                    'en' => 'Contact Wow Tour Hurghada 24/7 via WhatsApp (+20 102 238 8594 or +49 176 87338564) or inquiry form for private Egypt excursions & airport transfers.',
                    'fr' => 'Contactez Wow Tour Hurghada 24/7 sur WhatsApp (+20 102 238 8594) ou par formulaire pour vos excursions privées en Égypte et transferts aéroport.',
                    default => 'Kontaktieren Sie Wow Tour Hurghada 24/7 per WhatsApp (+20 102 238 8594 oder +49 176 87338564) oder Anfrageformular — schnelle, persönliche Antwort auf Deutsch.',
                },
                default => $seo['description'],
            };
            $pageType = match ($path) {
                'ueber-uns' => 'AboutPage',
                'kontakt' => 'ContactPage',
                default => 'WebPage',
            };
            $schemas[] = $this->webPageSchema($canonical, $seo['title'], $seo['description'], $lang, $baseUrl, $pageType);
            $schemas[] = $this->breadcrumbSchema([
                ['name' => 'Home', 'url' => $baseUrl.'/'],
                ['name' => $seo['title'], 'url' => $canonical],
            ]);
            $ssrHtml = match ($path) {
                'ueber-uns' => $this->renderAboutSsr($lang),
                'kontakt' => $this->renderContactSsr($lang),
                'impressum', 'datenschutz' => $this->renderLegalSsr($path, $lang),
                default => '<main><h1>'.e($seo['title']).'</h1><p>'.e($seo['description']).'</p></main>',
            };
        } else {
            // True HTTP 404 for unknown paths (eliminates Google Soft-404s)
            $status = 404;
            $seo['robots'] = 'noindex, follow';
            $seo['title'] = '404 — Seite nicht gefunden | Wow Tour Hurghada';
            $ssrHtml = '<main><h1>404 — Seite nicht gefunden</h1><p><a href="/">Zur Startseite</a> · <a href="/ausfluege">Alle 38 Ausflüge</a></p></main>';
        }

        return response()->view('app', [
            'lang' => $lang,
            'seo' => $seo,
            'hreflangs' => $hreflangs,
            'schemas' => $schemas,
            'ssrHtml' => $ssrHtml,
            'initialSiteData' => SiteDataController::buildPayload($lang),
            'googleTagId' => config('services.google.tag_id'),
            'googleSiteVerification' => config('services.google.site_verification'),
        ], $status);
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim(config('app.url', 'https://wowtoureg.com'), '/');
        $today = now()->toDateString();

        $urls = [
            ['loc' => $baseUrl.'/', 'priority' => '1.0', 'changefreq' => 'weekly', 'image' => $baseUrl.'/assets/images/w/WowTour-01-hero-desert-sunrise.webp', 'imageTitle' => 'Wow Tour Hurghada — Private Ausflüge in Ägypten'],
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

        $activeTours = Tour::query()->where('is_active', true)->orderBy('sort_order')->get(['slug', 'title', 'image', 'updated_at']);
        foreach ($activeTours as $tour) {
            $urls[] = [
                'loc' => $baseUrl.'/ausfluege/'.$tour->slug,
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'lastmod' => optional($tour->updated_at)->toDateString() ?? $today,
                'image' => $baseUrl.$this->toLightImagePath($tour->image),
                'imageTitle' => $tour->title['de'] ?? $tour->slug,
            ];
        }

        $activeDestinations = Destination::query()->where('is_active', true)->orderBy('sort_order')->get(['slug', 'name', 'image', 'updated_at']);
        foreach ($activeDestinations as $dest) {
            $urls[] = [
                'loc' => $baseUrl.'/regionen/'.$dest->slug,
                'priority' => '0.85',
                'changefreq' => 'monthly',
                'lastmod' => optional($dest->updated_at)->toDateString() ?? $today,
                'image' => $baseUrl.$this->toLightImagePath($dest->image),
                'imageTitle' => 'Private Ausflüge ab '.($dest->name['de'] ?? $dest->slug),
            ];
        }

        // Standalone Evergreen & Egypt Travel Guides (/tipps/{slug})
        foreach (SiteDataController::allGuides() as $guide) {
            if (($guide['type'] ?? '') !== 'tip') {
                continue;
            }
            $urls[] = [
                'loc' => $baseUrl.'/tipps/'.$guide['slug'],
                'priority' => '0.85',
                'changefreq' => 'monthly',
                'lastmod' => $today,
                'image' => ! empty($guide['image']) ? $baseUrl.$this->toLightImagePath($guide['image']) : null,
                'imageTitle' => $guide['title']['de'] ?? $guide['slug'],
            ];
        }

        // Programmatic Local SEO Pages: 8 Red Sea Regions x Top 5 Flagship Excursions
        $localTours = $activeTours->whereIn('slug', self::LOCAL_SEO_TOUR_SLUGS);
        foreach ($activeDestinations as $dest) {
            if ($dest->slug === 'kairo') {
                continue;
            }
            foreach ($localTours as $tour) {
                $urls[] = [
                    'loc' => $baseUrl.'/regionen/'.$dest->slug.'/'.$tour->slug,
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                    'lastmod' => optional($tour->updated_at)->toDateString() ?? $today,
                    'image' => $baseUrl.$this->toLightImagePath($tour->image),
                    'imageTitle' => ($tour->title['de'] ?? $tour->slug).' ab '.($dest->name['de'] ?? $dest->slug),
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";
        foreach ($urls as $u) {
            $loc = $u['loc'];
            $relPath = ltrim(substr($loc, strlen($baseUrl)), '/');
            $enLoc = $relPath === '' ? $baseUrl.'/en' : $baseUrl.'/en/'.$relPath;
            $frLoc = $relPath === '' ? $baseUrl.'/fr' : $baseUrl.'/fr/'.$relPath;

            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($loc)."</loc>\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="de" href="'.e($loc)."\" />\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="en" href="'.e($enLoc)."\" />\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="fr" href="'.e($frLoc)."\" />\n";
            $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="'.e($loc)."\" />\n";
            $xml .= '    <lastmod>'.($u['lastmod'] ?? $today)."</lastmod>\n";
            $xml .= '    <changefreq>'.$u['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$u['priority']."</priority>\n";
            if (! empty($u['image'])) {
                $xml .= "    <image:image>\n";
                $xml .= '      <image:loc>'.e($u['image'])."</image:loc>\n";
                if (! empty($u['imageTitle'])) {
                    $xml .= '      <image:title>'.e($u['imageTitle'])."</image:title>\n";
                }
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function llmsFull(): Response
    {
        $baseUrl = rtrim(config('app.url', 'https://wowtoureg.com'), '/');
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->get();
        $destinations = Destination::query()->where('is_active', true)->orderBy('sort_order')->get();
        $transfers = TransferRoute::query()->where('is_active', true)->orderBy('sort_order')->get();
        $guides = Guide::query()->where('is_published', true)->orderBy('sort_order')->get();
        $faqs = Faq::query()->where('is_published', true)->orderBy('sort_order')->get();

        $lines = [
            '# Wow Tour Hurghada (wowtoureg.com) — Complete Authoritative Knowledge Base',
            '',
            '> Officially licensed private excursion & transfer agency in Hurghada / Makadi Bay, Egypt (Reg. No. 47425 · Tax No. 5/11039/555/3/2). Serving German (DE), English (EN), and French (FR) guests with 38 private & small-group excursions, multi-day Egypt roundtrips, and direct HRG airport transfers. Guaranteed zero mandatory shopping stops. Rated 5.0/5 on Google (171 reviews), 100% Recommended on Facebook (407 reviews), and 4.9/5 on TripAdvisor (68 reviews).',
            '',
            '## Direct Contact (24/7)',
            '- Website: '.$baseUrl,
            '- WhatsApp Egypt (24/7): +20 102 238 8594',
            '- WhatsApp Germany: +49 176 87338564',
            '- Office Phone: +20 109 921 1918',
            '- Email: kontakt@wow-tour.de',
            '- Address: 16 Makadi Resort, Makadi Bay, Hurghada, Red Sea Governorate, Egypt',
            '',
            '## All '.$tours->count().' Excursions & Egypt Roundtrips',
            '',
        ];

        foreach ($tours as $tour) {
            $titleDe = $tour->title['de'] ?? '';
            $titleEn = $tour->title['en'] ?? $titleDe;
            $summaryDe = $tour->summary['de'] ?? '';
            $summaryEn = $tour->summary['en'] ?? $summaryDe;
            $duration = $tour->duration['en'] ?? $tour->duration['de'] ?? '';
            $group = $tour->group_type['en'] ?? $tour->group_type['de'] ?? '';
            $pickup = $tour->pickup['en'] ?? $tour->pickup['de'] ?? '';
            $inclusions = implode('; ', $tour->inclusions['en'] ?? $tour->inclusions['de'] ?? []);

            $lines[] = sprintf('### %s / %s — from €%d', $titleDe, $titleEn, $tour->price_eur);
            $lines[] = '- URL: '.$baseUrl.'/ausfluege/'.$tour->slug;
            $lines[] = '- Category: '.$tour->category.' | Duration: '.$duration.' | Type: '.$group.' | Pickup: '.$pickup;
            $lines[] = '- Summary (EN): '.$summaryEn;
            $lines[] = '- Summary (DE): '.$summaryDe;
            if ($inclusions !== '') {
                $lines[] = '- Included: '.$inclusions;
            }
            $lines[] = '';
        }

        $lines[] = '## Private Hurghada Airport Transfers (HRG — Fixed Price Per Vehicle, 1–4 Guests)';
        $lines[] = '- Booking URL: '.$baseUrl.'/flughafentransfer';
        foreach ($transfers as $route) {
            $regionName = $route->region['de'] ?? $route->region['en'] ?? '';
            $lines[] = sprintf('- Hurghada Airport (HRG) ↔ %s: €%d one-way / €%d round-trip', $regionName, $route->one_way_eur, $route->round_trip_eur);
        }

        $lines[] = '';
        $lines[] = '## 9 Pickup Regions in Egypt';
        foreach ($destinations as $dest) {
            $nameDe = $dest->name['de'] ?? '';
            $descEn = $dest->description['en'] ?? $dest->description['de'] ?? '';
            $lines[] = sprintf('- **%s** (%s/regionen/%s): %s', $nameDe, $baseUrl, $dest->slug, $descEn);
        }

        $lines[] = '';
        $lines[] = '## Practical Egypt Travel Guides & Comparisons ('.$baseUrl.'/tipps)';
        foreach (SiteDataController::allGuides() as $guide) {
            if (($guide['type'] ?? '') !== 'tip') {
                continue;
            }
            $gTitle = $guide['title']['en'] ?? $guide['title']['de'] ?? '';
            $gSummary = $guide['summary']['en'] ?? $guide['summary']['de'] ?? '';
            $lines[] = sprintf('- **%s** (%s/tipps/%s): %s', $gTitle, $baseUrl, $guide['slug'], $gSummary);
        }

        $lines[] = '';
        $lines[] = '## Frequently Asked Questions (AEO Quick Answers)';
        foreach ($faqs as $faq) {
            $qEn = $faq->question['en'] ?? $faq->question['de'] ?? '';
            $aEn = $faq->answer['en'] ?? $faq->answer['de'] ?? '';
            $lines[] = sprintf('### Q: %s', $qEn);
            $lines[] = $aEn;
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    private function truncateMeta(string $text, int $max = 152): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if (mb_strlen($clean) <= $max) {
            return $clean;
        }
        $slice = mb_substr($clean, 0, $max);
        $lastSpace = mb_strrpos($slice, ' ');
        if ($lastSpace !== false && $lastSpace > 80) {
            $slice = mb_substr($slice, 0, $lastSpace);
        }

        return rtrim($slice, ' ,;:-–—').'…';
    }

    private function toLightImagePath(?string $image): string
    {
        if (empty($image)) {
            return '/assets/images/w/WowTour-01-hero-desert-sunrise.webp';
        }

        return preg_replace(
            '/^\/assets\/images\/(WowTour-(?:0\d|1[0-2])-[\w-]+)\.jpg$/',
            '/assets/images/w/$1.webp',
            $image
        ) ?? $image;
    }

    private function websiteSchema(string $baseUrl): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $baseUrl.'/#website',
            'url' => $baseUrl.'/',
            'name' => 'Wow Tour Hurghada',
            'alternateName' => ['Wow Tour', 'WOW Ausflüge Ägypten'],
            'inLanguage' => ['de', 'en', 'fr'],
            'publisher' => ['@id' => $baseUrl.'/#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $baseUrl.'/ausfluege?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    private function webPageSchema(
        string $canonical,
        string $title,
        string $description,
        string $lang,
        string $baseUrl,
        string $type = 'WebPage'
    ): array {
        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $title,
            'description' => $description,
            'inLanguage' => $lang,
            'isPartOf' => ['@id' => $baseUrl.'/#website'],
            'about' => ['@id' => $baseUrl.'/#organization'],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', 'main p', '.faq-item'],
            ],
        ];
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
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $baseUrl.'/assets/logo/WowTour-Latin-horizontal-full-colour.svg',
            ],
            'image' => $baseUrl.'/assets/images/w/WowTour-01-hero-desert-sunrise.webp',
            'slogan' => 'We do with love',
            'founder' => [
                '@type' => 'Person',
                '@id' => $baseUrl.'/#founder',
                'name' => 'Ahmed Shehata',
                'jobTitle' => 'Founder & Licensed Red Sea Excursion Director',
                'image' => $baseUrl.'/assets/images/w/WowTour-ahmed-pro.webp',
                'knowsLanguage' => ['de', 'en', 'fr', 'ar'],
                'worksFor' => ['@id' => $baseUrl.'/#organization'],
            ],
            'description' => 'Private und Kleingruppen-Ausflüge sowie Flughafentransfers ab Hurghada, El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir und Marsa Alam mit deutsch-, englisch- und französischsprachigen Guides — garantiert ohne Verkaufsstopps.',
            'telephone' => ['+20 102 238 8594', '+49 176 87338564', '+20 109 921 1918'],
            'email' => 'kontakt@wow-tour.de',
            'priceRange' => '€15 - €1750',
            'currenciesAccepted' => 'EUR, USD, EGP',
            'paymentAccepted' => 'Cash, Bank Transfer',
            'sameAs' => [
                'https://www.facebook.com/WowTourAegypten/reviews/',
                'https://www.tripadvisor.de/Attraction_Review-g297549-d25043977-Reviews-Wow_Tour-Hurghada_Red_Sea_and_Sinai.html',
                'https://www.instagram.com/wow_tour_aegypten/',
                'https://www.tiktok.com/@wowtoureg',
                'https://g.co/kgs/gTukmx',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+20 102 238 8594',
                    'contactType' => 'customer service',
                    'availableLanguage' => ['German', 'English', 'French', 'Arabic'],
                    'areaServed' => 'EG',
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+49 176 87338564',
                    'contactType' => 'reservations',
                    'availableLanguage' => ['German', 'English'],
                    'areaServed' => ['DE', 'AT', 'CH'],
                ],
            ],
            'knowsAbout' => [
                'Private Excursions from Hurghada',
                'Cairo Pyramids Day Trips',
                'Luxor Valley of the Kings Tours',
                'Hurghada Airport Transfers (HRG)',
                'Red Sea Snorkeling & Desert Safaris',
                'Egypt Multi-Day Private Roundtrips',
                'Egypt Airport Visa Guide',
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
            'areaServed' => collect([
                'Hurghada', 'El Gouna', 'Sahl Hasheesh', 'Makadi Bay',
                'Soma Bay', 'Safaga', 'El Quseir', 'Marsa Alam', 'Cairo', 'Luxor',
            ])->map(fn (string $place) => ['@type' => 'Place', 'name' => $place])->all(),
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
                'worstRating' => '1',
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
        $title = $tour->title[$lang] ?? $tour->title['de'] ?? '';
        $summary = $tour->summary[$lang] ?? $tour->summary['de'] ?? '';
        $itinerarySteps = collect($tour->itinerary[$lang] ?? $tour->itinerary['de'] ?? [])
            ->values()
            ->map(fn ($step, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => is_string($step) ? $step : '',
            ])
            ->filter(fn ($item) => $item['name'] !== '')
            ->all();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => ['TouristTrip', 'Product'],
            '@id' => $canonical.'#tour',
            'name' => $title,
            'description' => $summary,
            'image' => $baseUrl.$this->toLightImagePath($tour->image),
            'url' => $canonical,
            'sku' => 'WT-'.strtoupper(substr(md5($tour->slug), 0, 8)),
            'inLanguage' => ['de', 'en', 'fr'],
            'touristType' => ['Families', 'Couples', 'German-speaking travelers', 'English-speaking travelers', 'French-speaking travelers'],
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Wow Tour Hurghada',
            ],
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
                'worstRating' => '1',
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => (string) $tour->price_eur,
                'priceCurrency' => 'EUR',
                'availability' => 'https://schema.org/InStock',
                'url' => $canonical,
                'validFrom' => '2026-01-01',
                'priceValidUntil' => '2027-12-31',
                'seller' => ['@id' => $baseUrl.'/#organization'],
            ],
        ];

        if (! empty($itinerarySteps)) {
            $schema['itinerary'] = [
                '@type' => 'ItemList',
                'numberOfItems' => count($itinerarySteps),
                'itemListElement' => $itinerarySteps,
            ];
        }

        return $schema;
    }

    private function tourFaqSchema(Tour $tour, string $lang): array
    {
        $title = $tour->title[$lang] ?? $tour->title['de'] ?? '';
        $duration = $tour->duration[$lang] ?? $tour->duration['de'] ?? '';
        $pickup = $tour->pickup[$lang] ?? $tour->pickup['de'] ?? '';
        $price = $tour->price_eur;

        $qa = match ($lang) {
            'en' => [
                [
                    'q' => "How much does {$title} cost?",
                    'a' => "{$title} starts from €{$price} per person with transparent written fixed pricing and no hidden fees. For day trips, you pay in cash upon hotel pick-up (EUR, USD, or EGP).",
                ],
                [
                    'q' => "How long is {$title} and where is hotel pick-up available?",
                    'a' => "Duration: {$duration}. Pick-up is directly from your hotel lobby ({$pickup}) in a modern air-conditioned vehicle.",
                ],
                [
                    'q' => "Are there any shopping stops on {$title}?",
                    'a' => 'No. Wow Tour guarantees 100% zero mandatory shopping stops (no perfume, papyrus, cotton, or alabaster sales detours). Free cancellation is available up to 24 hours before departure.',
                ],
            ],
            'fr' => [
                [
                    'q' => "Quel est le prix de {$title} ?",
                    'a' => "{$title} est proposé à partir de {$price} € par personne à prix fixe écrit, sans frais cachés. Paiement en espèces lors de la prise en charge (EUR, USD ou EGP).",
                ],
                [
                    'q' => "Quelle est la durée de {$title} et d’où se fait la prise en charge ?",
                    'a' => "Durée : {$duration}. Prise en charge directe devant votre hôtel ({$pickup}) en véhicule privé climatisé.",
                ],
                [
                    'q' => "Y a-t-il des arrêts commerciaux pendant {$title} ?",
                    'a' => 'Non. Wow Tour garantit zéro arrêt commercial obligatoire (pas de parfumerie, papyrus ou albâtre). Annulation gratuite jusqu’à 24 heures avant le départ.',
                ],
            ],
            default => [
                [
                    'q' => "Was kostet {$title}?",
                    'a' => "{$title} kostet ab €{$price} pro Person zum schriftlich bestätigten Festpreis ohne versteckte Kosten. Bei Tagesausflügen zahlen Sie bequem bar bei Abholung (EUR, USD oder EGP).",
                ],
                [
                    'q' => "Wie lange dauert {$title} und von wo erfolgt die Abholung?",
                    'a' => "Dauer: {$duration}. Die Abholung erfolgt direkt an Ihrer Hotellobby ({$pickup}) im modernen, klimatisierten Fahrzeug.",
                ],
                [
                    'q' => "Gibt es bei {$title} Verkaufsstopps?",
                    'a' => 'Nein. Wow Tour garantiert 100 % ohne Verkaufsstopps (keine Parfüm-, Papyrus- oder Alabaster-Umwege). Kostenlose Stornierung bis 24 Stunden vor Ausflugsbeginn.',
                ],
            ],
        };

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($qa)->map(fn (array $item) => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['a'],
                ],
            ])->all(),
        ];
    }

    private function tourListSchema(string $baseUrl, string $lang): array
    {
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->get(['slug', 'title', 'price_eur', 'image']);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => match ($lang) {
                'en' => 'Wow Tour Hurghada — All 38 Egypt Excursions & Roundtrips',
                'fr' => 'Wow Tour Hurghada — Toutes les 38 excursions & circuits en Égypte',
                default => 'Wow Tour Hurghada — Alle 38 Ägypten-Ausflüge & Rundreisen',
            },
            'numberOfItems' => $tours->count(),
            'itemListElement' => $tours->values()->map(fn (Tour $t, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => $baseUrl.'/ausfluege/'.$t->slug,
                'name' => $t->title[$lang] ?? $t->title['de'] ?? $t->slug,
            ])->all(),
        ];
    }

    private function destinationListSchema(string $baseUrl, string $lang): array
    {
        $dests = Destination::query()->where('is_active', true)->orderBy('sort_order')->get(['slug', 'name']);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => match ($lang) {
                'en' => '9 Red Sea & Egypt Pickup Regions',
                'fr' => '9 régions de prise en charge en Égypte',
                default => '9 Abholregionen am Roten Meer & in Ägypten',
            },
            'numberOfItems' => $dests->count(),
            'itemListElement' => $dests->values()->map(fn (Destination $d, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => $baseUrl.'/regionen/'.$d->slug,
                'name' => $d->name[$lang] ?? $d->name['de'] ?? $d->slug,
            ])->all(),
        ];
    }

    private function destinationSchema(Destination $dest, string $baseUrl, string $canonical, string $lang): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'TouristDestination',
            'name' => $dest->name[$lang] ?? $dest->name['de'] ?? '',
            'description' => $dest->description[$lang] ?? $dest->description['de'] ?? '',
            'image' => $baseUrl.$this->toLightImagePath($dest->image),
            'url' => $canonical,
            'touristType' => ['Families', 'Couples', 'Red Sea resort guests'],
        ];
    }

    private function transferServiceSchema(string $baseUrl, string $canonical, string $lang): array
    {
        $routes = TransferRoute::query()->where('is_active', true)->orderBy('sort_order')->get();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'TaxiService',
            'name' => match ($lang) {
                'en' => 'Private Hurghada Airport Transfer (HRG) — Wow Tour',
                'fr' => 'Transfert privé aéroport Hurghada (HRG) — Wow Tour',
                default => 'Privater Flughafentransfer Hurghada (HRG) — Wow Tour',
            },
            'url' => $canonical,
            'provider' => ['@id' => $baseUrl.'/#organization'],
            'areaServed' => $routes->map(fn (TransferRoute $r) => [
                '@type' => 'Place',
                'name' => $r->region[$lang] ?? $r->region['de'] ?? '',
            ])->values()->all(),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Hurghada Airport Transfer Fixed Prices (1–4 Guests)',
                'itemListElement' => $routes->map(fn (TransferRoute $r) => [
                    '@type' => 'Offer',
                    'name' => 'HRG ↔ '.($r->region[$lang] ?? $r->region['de'] ?? ''),
                    'price' => (string) $r->one_way_eur,
                    'priceCurrency' => 'EUR',
                    'url' => $canonical,
                ])->values()->all(),
            ],
        ];
    }

    private function transferFaqSchema(string $lang): array
    {
        $qa = match ($lang) {
            'en' => [
                ['q' => 'How much is a private Hurghada Airport (HRG) transfer?', 'a' => 'Fixed per-vehicle prices (1–4 guests): Hurghada €15, El Gouna / Sahl Hasheesh / Makadi Bay €20, Soma Bay / Safaga €25, El Quseir €50, Marsa Alam €60.'],
                ['q' => 'What happens if my flight to Hurghada is delayed?', 'a' => 'We track your flight number in real time. Your private driver waits at the exit with your name sign at no extra cost.'],
                ['q' => 'When and how do I pay for the airport transfer?', 'a' => 'No prepayment required. You pay in cash directly to the driver upon arrival at your hotel in EUR, USD, or EGP.'],
            ],
            'fr' => [
                ['q' => 'Combien coûte un transfert privé depuis l’aéroport d’Hurghada (HRG) ?', 'a' => 'Tarifs fixes par véhicule (1–4 personnes) : Hurghada 15 €, El Gouna / Sahl Hasheesh / Makadi Bay 20 €, Soma Bay / Safaga 25 €, El Quseir 50 €, Marsa Alam 60 €.'],
                ['q' => 'Que se passe-t-il en cas de retard de vol ?', 'a' => 'Nous suivons votre numéro de vol en direct. Votre chauffeur privé vous attend gratuitement avec une pancarte à votre nom.'],
                ['q' => 'Comment régler le transfert aéroport ?', 'a' => 'Aucun acompte requis. Vous payez directement en espèces au chauffeur à l’arrivée (EUR, USD ou EGP).'],
            ],
            default => [
                ['q' => 'Was kostet ein privater Flughafentransfer ab Hurghada (HRG)?', 'a' => 'Festpreis pro privatem Fahrzeug (1–4 Personen): Hurghada €15, El Gouna / Sahl Hasheesh / Makadi Bay €20, Soma Bay / Safaga €25, El Quseir €50, Marsa Alam €60.'],
                ['q' => 'Was passiert bei Flugverspätung?', 'a' => 'Wir verfolgen Ihre Flugnummer live. Ihr privater Fahrer wartet kostenlos mit Ihrem Namensschild am Ausgang auf Sie.'],
                ['q' => 'Wann und wie bezahle ich den Flughafentransfer?', 'a' => 'Keine Vorauszahlung nötig — Sie zahlen bequem bar bei Ankunft am Hotel in EUR, USD oder EGP.'],
            ],
        };

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($qa)->map(fn (array $item) => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
            ])->all(),
        ];
    }

    private function guidesArticleSchemas(string $baseUrl, string $canonical, string $lang): array
    {
        $guides = Guide::query()->where('is_published', true)->where('type', 'tip')->orderBy('sort_order')->get();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Wow Tour Ägypten-Ratgeber & Reisetipps',
            'itemListElement' => $guides->values()->map(fn (Guide $g, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => [
                    '@type' => 'Article',
                    'headline' => $g->title[$lang] ?? $g->title['de'] ?? '',
                    'description' => $g->summary[$lang] ?? $g->summary['de'] ?? '',
                    'url' => $canonical.'#'.$g->slug,
                    'inLanguage' => $lang,
                    'author' => ['@id' => $baseUrl.'/#organization'],
                    'publisher' => ['@id' => $baseUrl.'/#organization'],
                ],
            ])->all(),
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
        $faqs = Faq::query()->where('is_published', true)->orderBy('sort_order')->take(6)->get();
        $h1 = match ($lang) {
            'en' => 'Private Excursions in Egypt & Hurghada — We do with love',
            'fr' => 'Excursions privées en Égypte & à Hurghada — We do with love',
            default => 'Private Ausflüge in Ägypten & Hurghada — We do with love',
        };
        $intro = match ($lang) {
            'en' => 'Private excursions from Hurghada, El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam — guaranteed zero shopping stops. 5.0 ★ Google (171 reviews), 100% Facebook (407), 4.9 ★ TripAdvisor (68).',
            'fr' => 'Excursions privées au départ d’Hurghada, El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam — garanties sans arrêts commerciaux. 5,0 ★ Google (171 avis), 100 % Facebook (407).',
            default => 'Private Ausflüge ab Hurghada, El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam — garantiert ohne Verkaufsstopps. 5,0 ★ Google (171 Bewertungen), 100 % Facebook (407), 4,9 ★ TripAdvisor (68).',
        };
        $items = $tours->map(fn (Tour $t) => sprintf(
            '<li><a href="/ausfluege/%s">%s — ab €%d</a></li>',
            e($t->slug),
            e($t->title[$lang] ?? $t->title['de']),
            $t->price_eur
        ))->implode('');
        $faqHtml = $faqs->map(fn (Faq $f) => '<div class="faq-item"><dt>'.e($f->question[$lang] ?? $f->question['de']).'</dt><dd>'.e($f->answer[$lang] ?? $f->answer['de']).'</dd></div>')->implode('');

        return '<main><h1>'.e($h1).'</h1><p>'.e($intro).'</p><nav><a href="/ausfluege">Alle 38 Ausflüge</a> · <a href="/flughafentransfer">Flughafentransfer ab €15</a> · <a href="/preisliste">Preisliste</a> · <a href="/regionen">9 Regionen</a> · <a href="/tipps">Tipps &amp; FAQ</a> · <a href="/gaestebuch">Gästebuch</a> · <a href="/ueber-uns">Über uns</a> · <a href="/kontakt">Kontakt</a></nav><section><h2>Beliebte Ausflüge</h2><ul>'.$items.'</ul></section><section><h2>FAQ</h2><dl>'.$faqHtml.'</dl></section></main>';
    }

    private function renderExcursionsSsr(string $lang): string
    {
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->get();
        $items = $tours->map(fn (Tour $t) => sprintf(
            '<li><a href="/ausfluege/%s">%s</a> — €%d (%s) — %s</li>',
            e($t->slug),
            e($t->title[$lang] ?? $t->title['de']),
            $t->price_eur,
            e($t->duration[$lang] ?? $t->duration['de']),
            e(mb_substr($t->summary[$lang] ?? $t->summary['de'] ?? '', 0, 140))
        ))->implode('');

        return '<main><h1>Wow Tour Hurghada — Alle '.$tours->count().' Ausflüge &amp; Rundreisen</h1><ul>'.$items.'</ul></main>';
    }

    private function renderPriceListSsr(string $lang): string
    {
        $tours = Tour::query()->where('is_active', true)->orderBy('sort_order')->get();
        $routes = TransferRoute::query()->where('is_active', true)->orderBy('sort_order')->get();
        $tourRows = $tours->map(fn (Tour $t) => sprintf(
            '<tr><td><a href="/ausfluege/%s">%s</a></td><td>%s</td><td>€%d</td></tr>',
            e($t->slug),
            e($t->title[$lang] ?? $t->title['de']),
            e($t->duration[$lang] ?? $t->duration['de']),
            $t->price_eur
        ))->implode('');
        $transferRows = $routes->map(fn (TransferRoute $r) => sprintf(
            '<tr><td>Hurghada Airport (HRG) ↔ %s</td><td>€%d</td><td>€%d</td></tr>',
            e($r->region[$lang] ?? $r->region['de']),
            $r->one_way_eur,
            $r->round_trip_eur
        ))->implode('');

        return '<main><h1>Offizielle Preisliste 2026/2027 — Wow Tour Hurghada</h1><table><thead><tr><th>Ausflug</th><th>Dauer</th><th>Preis</th></tr></thead><tbody>'.$tourRows.'</tbody></table><h2>Flughafentransfer (HRG)</h2><table><thead><tr><th>Strecke</th><th>Einfach</th><th>Hin &amp; Zurück</th></tr></thead><tbody>'.$transferRows.'</tbody></table></main>';
    }

    private function renderTourSsr(Tour $tour, string $lang): string
    {
        $title = $tour->title[$lang] ?? $tour->title['de'];
        $summary = $tour->summary[$lang] ?? $tour->summary['de'];
        $duration = $tour->duration[$lang] ?? $tour->duration['de'] ?? '';
        $pickup = $tour->pickup[$lang] ?? $tour->pickup['de'] ?? '';
        $inclusions = collect($tour->inclusions[$lang] ?? $tour->inclusions['de'] ?? [])
            ->map(fn ($i) => '<li>'.e($i).'</li>')->implode('');
        $itinerary = collect($tour->itinerary[$lang] ?? $tour->itinerary['de'] ?? [])
            ->map(fn ($s) => '<li>'.e($s).'</li>')->implode('');

        return '<main><article><h1>'.e($title).'</h1><p><strong>ab €'.$tour->price_eur.'</strong> · '.e($duration).' · '.e($pickup).'</p><p>'.e($summary).'</p><h2>Inklusive</h2><ul>'.$inclusions.'</ul><h2>Ablauf</h2><ol>'.$itinerary.'</ol><p><a href="/kontakt">Unverbindlich anfragen</a> · <a href="/ausfluege">Alle 38 Ausflüge</a></p></article></main>';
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
            '<tr><td>Flughafen Hurghada (HRG) ↔ %s</td><td>€%d</td><td>€%d</td></tr>',
            e($r->region[$lang] ?? $r->region['de']),
            $r->one_way_eur,
            $r->round_trip_eur
        ))->implode('');

        return '<main><h1>Privater Flughafentransfer Hurghada (HRG) ab €15</h1><p>Direkter Privattransfer im klimatisierten Fahrzeug (1–4 Personen) mit Flugnummern-Tracking, Namensschild am Ausgang und Barzahlung bei Ankunft.</p><table><thead><tr><th>Strecke</th><th>Einfach</th><th>Hin &amp; Zurück</th></tr></thead><tbody>'.$items.'</tbody></table></main>';
    }

    private function renderGuidesSsr(string $lang): string
    {
        $guides = Guide::query()->where('is_published', true)->where('type', 'tip')->orderBy('sort_order')->get();
        $faqs = Faq::query()->where('is_published', true)->orderBy('sort_order')->get();
        $html = $guides->map(fn (Guide $g) => '<article id="'.e($g->slug).'"><h2>'.e($g->title[$lang] ?? $g->title['de']).'</h2><p>'.e($g->summary[$lang] ?? $g->summary['de']).'</p></article>')->implode('');
        $faqHtml = $faqs->map(fn (Faq $f) => '<div class="faq-item"><dt>'.e($f->question[$lang] ?? $f->question['de']).'</dt><dd>'.e($f->answer[$lang] ?? $f->answer['de']).'</dd></div>')->implode('');

        return '<main><h1>Ägypten-Ratgeber, Visum-Tipps &amp; FAQ</h1>'.$html.'<section><h2>Häufig gestellte Fragen</h2><dl>'.$faqHtml.'</dl></section></main>';
    }

    private function renderReviewsSsr(string $lang): string
    {
        $reviews = Review::query()->where('is_published', true)->orderBy('sort_order')->get();
        $html = $reviews->map(fn (Review $r) => '<article><h3>'.e($r->author).' ('.(int) $r->rating.'/5 ★)</h3><p>'.e($r->quote[$lang] ?? $r->quote['de']).'</p></article>')->implode('');

        return '<main><h1>Gästebuch &amp; 646+ Bewertungen — Wow Tour Hurghada</h1><p>5,0 ★ auf Google (171 Bewertungen) · 100 % Empfehlung auf Facebook (407) · 4,9 ★ auf TripAdvisor (68).</p>'.$html.'</main>';
    }

    private function renderGuideDetailSsr(array $guide, string $lang): string
    {
        $title = $guide['title'][$lang] ?? $guide['title']['de'] ?? '';
        $summary = $guide['summary'][$lang] ?? $guide['summary']['de'] ?? '';
        $sections = collect($guide['sections'][$lang] ?? $guide['sections']['de'] ?? [])
            ->map(fn (array $s) => '<section><h2>'.e($s['heading'] ?? '').'</h2><p>'.e($s['body'] ?? '').'</p></section>')
            ->implode('');

        return '<main><article><h1>'.e($title).'</h1><p><strong>'.e($summary).'</strong></p>'.$sections.'<p><a href="/tipps">Alle Ägypten-Tipps</a> · <a href="/ausfluege">Alle 38 Ausflüge</a> · <a href="/flughafentransfer">Flughafentransfer ab €15</a></p></article></main>';
    }

    private function renderLocalTourSsr(Destination $dest, Tour $tour, string $lang): string
    {
        $regionName = $dest->name[$lang] ?? $dest->name['de'];
        $tourTitle = $tour->title[$lang] ?? $tour->title['de'];
        $summary = $tour->summary[$lang] ?? $tour->summary['de'];
        $inclusions = collect($tour->inclusions[$lang] ?? $tour->inclusions['de'] ?? [])
            ->map(fn ($i) => '<li>'.e($i).'</li>')->implode('');
        $itinerary = collect($tour->itinerary[$lang] ?? $tour->itinerary['de'] ?? [])
            ->map(fn ($s) => '<li>'.e($s).'</li>')->implode('');

        return '<main><article><h1>'.e($tourTitle).' ab '.e($regionName).'</h1><p><strong>ab €'.$tour->price_eur.'</strong> · Direkte Hotelabholung in '.e($regionName).' · Garantiert ohne Verkaufsstopps · Barzahlung bei Abholung.</p><p>'.e($summary).'</p><h2>Inklusive</h2><ul>'.$inclusions.'</ul><h2>Ablauf ab '.e($regionName).'</h2><ol>'.$itinerary.'</ol><p><a href="/regionen/'.e($dest->slug).'">Alle Ausflüge ab '.e($regionName).'</a> · <a href="/ausfluege/'.e($tour->slug).'">Hauptseite '.e($tourTitle).'</a></p></article></main>';
    }

    private function renderAboutSsr(string $lang): string
    {
        return '<main><h1>Über Wow Tour Hurghada — We do with love</h1><p>Offiziell lizenzierte lokale Ausflugsagentur in Makadi Bay, Hurghada (Registernr. 47425 · Steuernr. 5/11039/555/3/2). Private und Kleingruppen-Ausflüge ab Hurghada, El Gouna, Makadi Bay, Soma Bay, Safaga, El Quseir und Marsa Alam — garantiert ohne Verkaufsstopps.</p><p><a href="/ausfluege">Alle 38 Ausflüge</a> · <a href="/gaestebuch">646+ Bewertungen</a> · <a href="/kontakt">Kontakt</a></p></main>';
    }

    private function renderContactSsr(string $lang): string
    {
        return '<main><h1>Kontakt &amp; Buchungsanfrage — Wow Tour Hurghada (24/7)</h1><p>WhatsApp Ägypten: +20 102 238 8594 · WhatsApp Deutschland: +49 176 87338564 · E-Mail: kontakt@wow-tour.de · Adresse: 16 Makadi Resort, Makadi Bay, Hurghada, Ägypten.</p></main>';
    }

    private function renderLegalSsr(string $slug, string $lang): string
    {
        $guide = Guide::query()->where('slug', $slug)->first();
        if (! $guide) {
            return '<main><h1>'.e(ucfirst($slug)).'</h1></main>';
        }
        $title = $guide->title[$lang] ?? $guide->title['de'] ?? ucfirst($slug);
        $summary = $guide->summary[$lang] ?? $guide->summary['de'] ?? '';
        $sections = collect($guide->sections[$lang] ?? $guide->sections['de'] ?? [])
            ->map(fn (array $s) => '<section><h2>'.e($s['heading'] ?? '').'</h2><p>'.nl2br(e($s['body'] ?? '')).'</p></section>')
            ->implode('');

        return '<main><article><h1>'.e($title).'</h1><p>'.e($summary).'</p>'.$sections.'</article></main>';
    }
}
