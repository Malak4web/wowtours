<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TransferRoute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SiteDataController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $lang = $request->query('lang');
        $onlyLang = in_array($lang, ['de', 'en', 'fr'], true) ? $lang : null;

        return response()->json(self::buildPayload($onlyLang))
            ->header('Cache-Control', 'public, max-age=300');
    }

    private static function pickLang(mixed $value, ?string $onlyLang): mixed
    {
        if ($onlyLang === null || ! is_array($value)) {
            return $value;
        }
        if (array_key_exists('de', $value) || array_key_exists('en', $value) || array_key_exists('fr', $value)) {
            $chosen = $value[$onlyLang] ?? $value['de'] ?? reset($value);

            return [$onlyLang => $chosen];
        }

        return $value;
    }

    private static function pickPriceTiers(mixed $tiers, ?string $onlyLang): array
    {
        if (! is_array($tiers)) {
            return [];
        }

        return array_map(function (array $tier) use ($onlyLang): array {
            $item = [
                'label' => self::pickLang($tier['label'] ?? [], $onlyLang),
                'price_eur' => $tier['price_eur'] ?? null,
                'highlight' => (bool) ($tier['highlight'] ?? false),
            ];
            if (isset($tier['price_text'])) {
                $item['price_text'] = self::pickLang($tier['price_text'], $onlyLang);
            }

            return $item;
        }, $tiers);
    }

    private static function pickChildPolicy(mixed $policy, ?string $onlyLang): ?array
    {
        if (! is_array($policy)) {
            return null;
        }

        return [
            'free_label' => self::pickLang($policy['free_label'] ?? [], $onlyLang),
            'half_label' => self::pickLang($policy['half_label'] ?? [], $onlyLang),
        ];
    }

    public static function buildPayload(?string $onlyLang = null): array
    {
        $tours = Tour::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (Tour $t) use ($onlyLang): array {
                return [
                    'slug' => $t->slug,
                    'category' => $t->category,
                    'price_eur' => $t->price_eur,
                    'image' => $t->image,
                    'title' => self::pickLang($t->title, $onlyLang),
                    'badge' => self::pickLang($t->badge, $onlyLang),
                    'duration' => self::pickLang($t->duration, $onlyLang),
                    'group_type' => self::pickLang($t->group_type, $onlyLang),
                    'pickup' => self::pickLang($t->pickup, $onlyLang),
                    'price_note' => self::pickLang($t->price_note, $onlyLang),
                    'price_tiers' => self::pickPriceTiers($t->price_tiers, $onlyLang),
                    'child_policy' => self::pickChildPolicy($t->child_policy, $onlyLang),
                    'pickup_note' => self::pickLang($t->pickup_note, $onlyLang),
                    'summary' => self::pickLang($t->summary, $onlyLang),
                    'overview' => self::pickLang($t->overview, $onlyLang),
                    'image_alt' => self::pickLang($t->image_alt, $onlyLang),
                    'inclusions' => self::pickLang($t->inclusions, $onlyLang),
                    'exclusions' => self::pickLang($t->exclusions, $onlyLang),
                    'itinerary' => self::pickLang($t->itinerary, $onlyLang),
                    'good_to_know' => self::pickLang($t->good_to_know, $onlyLang),
                ];
            })
            ->all();

        $destinations = Destination::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (Destination $d) use ($onlyLang): array {
                return [
                    'slug' => $d->slug,
                    'image' => $d->image,
                    'transfer_from_eur' => $d->transfer_from_eur,
                    'name' => self::pickLang($d->name, $onlyLang),
                    'tagline' => self::pickLang($d->tagline, $onlyLang),
                    'description' => self::pickLang($d->description, $onlyLang),
                    'transfer_time' => self::pickLang($d->transfer_time, $onlyLang),
                    'highlights' => self::pickLang($d->highlights, $onlyLang),
                ];
            })
            ->all();

        $transfers = TransferRoute::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (TransferRoute $r) use ($onlyLang): array {
                return [
                    'slug' => $r->slug,
                    'one_way_eur' => $r->one_way_eur,
                    'round_trip_eur' => $r->round_trip_eur,
                    'region' => self::pickLang($r->region, $onlyLang),
                    'drive_time' => self::pickLang($r->drive_time, $onlyLang),
                ];
            })
            ->all();

        $reviews = Review::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (Review $r) use ($onlyLang): array {
                return [
                    'id' => $r->id,
                    'author' => $r->author,
                    'platform' => $r->platform,
                    'rating' => $r->rating,
                    'origin' => self::pickLang($r->origin, $onlyLang),
                    'tour_name' => self::pickLang($r->tour_name, $onlyLang),
                    'quote' => self::pickLang($r->quote, $onlyLang),
                ];
            })
            ->all();

        $faqs = Faq::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function (Faq $f) use ($onlyLang): array {
                return [
                    'slug' => $f->slug,
                    'question' => self::pickLang($f->question, $onlyLang),
                    'answer' => self::pickLang($f->answer, $onlyLang),
                ];
            })
            ->all();

        $guides = collect(self::allGuides())
            ->map(function (array $g) use ($onlyLang): array {
                return [
                    'slug' => $g['slug'] ?? '',
                    'type' => $g['type'] ?? 'tip',
                    'image' => $g['image'] ?? null,
                    'title' => self::pickLang($g['title'] ?? [], $onlyLang),
                    'summary' => self::pickLang($g['summary'] ?? [], $onlyLang),
                    'sections' => self::pickLang($g['sections'] ?? [], $onlyLang),
                ];
            })
            ->all();

        return [
            'payloadLang' => $onlyLang,
            'contact' => [
                'whatsappDe' => '+49 176 87338564',
                'whatsappDeDigits' => '4917687338564',
                'whatsappEg' => '+20 102 238 8594',
                'whatsappEgDigits' => '201022388594',
                'phoneOffice' => '+20 109 921 1918',
                'email' => 'kontakt@wow-tour.de',
                'emailAlt' => 'kontakt@wow-ausfluege.de',
                'domain' => 'wowtoureg.com',
                'social' => [
                    'facebook' => 'https://www.facebook.com/WowTourAegypten/',
                    'instagram' => 'https://www.instagram.com/wow_tour_aegypten/',
                    'tiktok' => 'https://www.tiktok.com/@wowtoureg',
                ],
                'address' => '16 Makadi Resort, Makadi Bay, Red Sea, Ägypten',
                'register' => 'Registernr. 47425 · Steuernr. 5/11039/555/3/2',
                'slogan' => 'We do with love',
            ],
            'reviewProfiles' => (new self)->reviewProfiles(),
            'pickupRegions' => [
                ['slug' => 'hurghada', 'de' => 'Hurghada', 'en' => 'Hurghada', 'fr' => 'Hurghada'],
                ['slug' => 'el-gouna', 'de' => 'El Gouna', 'en' => 'El Gouna', 'fr' => 'El Gouna'],
                ['slug' => 'sahl-hasheesh', 'de' => 'Sahl Hasheesh', 'en' => 'Sahl Hasheesh', 'fr' => 'Sahl Hasheesh'],
                ['slug' => 'makadi-bay', 'de' => 'Makadi Bay', 'en' => 'Makadi Bay', 'fr' => 'Makadi Bay'],
                ['slug' => 'soma-bay', 'de' => 'Soma Bay', 'en' => 'Soma Bay', 'fr' => 'Soma Bay'],
                ['slug' => 'safaga-hafen', 'de' => 'Safaga & Hafen', 'en' => 'Safaga & Port', 'fr' => 'Safaga & Port'],
                ['slug' => 'el-quseir', 'de' => 'El Quseir', 'en' => 'El Quseir', 'fr' => 'El Quseir'],
                ['slug' => 'marsa-alam', 'de' => 'Marsa Alam', 'en' => 'Marsa Alam', 'fr' => 'Marsa Alam'],
                ['slug' => 'kairo', 'de' => 'Kairo', 'en' => 'Cairo', 'fr' => 'Le Caire'],
            ],
            'tours' => $tours,
            'destinations' => $destinations,
            'transfers' => $transfers,
            'reviews' => $reviews,
            'faqs' => $faqs,
            'guides' => $guides,
        ];
    }

    public static function allGuides(): array
    {
        $dbGuides = Guide::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Guide $g) => $g->toArray())
            ->all();

        $existingSlugs = array_column($dbGuides, 'slug');
        foreach (self::evergreenAeoGuides() as $extra) {
            if (! in_array($extra['slug'], $existingSlugs, true)) {
                $dbGuides[] = $extra;
            }
        }

        return $dbGuides;
    }

    public static function evergreenAeoGuides(): array
    {
        return [
            [
                'slug' => 'kairo-ab-hurghada-auto-vs-flugzeug',
                'type' => 'tip',
                'sort_order' => 10,
                'image' => '/assets/images/w/WowTour-live-giza-welcome.webp',
                'title' => [
                    'de' => 'Kairo ab Hurghada: Privatauto vs. Bus vs. Flugzeug (Vergleich 2026)',
                    'en' => 'Cairo from Hurghada: Private Car vs. Bus vs. Flight (2026 Comparison)',
                    'fr' => 'Le Caire depuis Hurghada : voiture privée vs bus vs avion (comparatif 2026)',
                ],
                'summary' => [
                    'de' => 'Direkter Vergleich für Ihren Kairo-Ausflug ab Hurghada: Fahrzeit, Preise (ab €99 Privatwagen, ab €250 Flug), Komfort und warum Privattouren ohne Verkaufsstopps 3 Stunden sparen.',
                    'en' => 'Direct comparison for your Cairo day trip from Hurghada: travel time, prices (from €99 private car, from €250 flight), comfort, and why zero-shopping private tours save 3 hours.',
                    'fr' => 'Comparatif direct pour votre excursion au Caire depuis Hurghada : durée, tarifs (dès 99 € en voiture privée, dès 250 € en avion), confort et gain de temps sans arrêts shopping.',
                ],
                'sections' => [
                    'de' => [
                        ['heading' => 'Privater PKW / Minibus ab €99 (Beste Preis-Leistung)', 'body' => 'Direkte Abholung an Ihrer Hotellobby ohne 60 Minuten Hotelsammeln. Fahrzeit ca. 5,5 Stunden pro Strecke im modernen klimatisierten Fahrzeug mit Pausen nach Wunsch, eigenem deutschsprachigen Ägyptologen und garantiert null Verkaufsstopps.'],
                        ['heading' => 'Kairo mit dem Flugzeug ab €250 (Maximale Zeit vor Ort)', 'body' => 'Nur 50–60 Minuten Flugzeit ab Flughafen Hurghada (HRG) nach Kairo (CAI). Ideal für Familien mit Kindern, Senioren oder alle, die entspannt starten und abends ausgeruht zurück im Resort sein möchten.'],
                        ['heading' => 'Warum große Reisebusse oft enttäuschen', 'body' => 'Günstige Bus-Massenausflüge sammeln oft 60–90 Minuten lang Gäste in 15 Hotels ein und verlieren zusätzlich 2–3 Stunden in Parfümerien und Papyrus-Fabriken. Mit einer privaten Tour von Wow Tour verbringen Sie diese wertvolle Zeit direkt bei den Pyramiden von Gizeh und im Grand Egyptian Museum (GEM).'],
                    ],
                    'en' => [
                        ['heading' => 'Private Car / Minibus from €99 (Best Value)', 'body' => 'Direct hotel-lobby pick-up with zero hotel-hopping. Approx. 5.5 hours each way in a modern air-conditioned vehicle, private licensed Egyptologist guide, flexible stops, and guaranteed zero shopping detours.'],
                        ['heading' => 'Cairo by Direct Flight from €250 (Maximum Comfort)', 'body' => 'Only a 50–60 minute domestic flight from Hurghada (HRG) to Cairo (CAI). Perfect for families with children or travelers who want a relaxed full day at the Pyramids and Grand Egyptian Museum.'],
                        ['heading' => 'Why Mass Tour Buses Cost You Hours', 'body' => 'Large coach tours spend up to 90 minutes picking up other hotels plus 2–3 hours at commission perfume and papyrus shops. A private Wow Tour puts 100% of your day into Cairo’s monuments.'],
                    ],
                    'fr' => [
                        ['heading' => 'Voiture privée / Minibus dès 99 € (Meilleur rapport qualité-prix)', 'body' => 'Prise en charge directe devant votre hôtel sans tournée des hôtels. Environ 5 h 30 de route en véhicule privé climatisé avec égyptologue francophone et zéro arrêt commercial.'],
                        ['heading' => 'Le Caire en avion dès 250 € (Confort maximal)', 'body' => 'Seulement 50–60 minutes de vol direct depuis Hurghada (HRG). Idéal pour les familles et ceux qui souhaitent profiter pleinement des Pyramides et du Grand Musée Égyptien sans longue route.'],
                        ['heading' => 'Pourquoi éviter les grands bus touristiques', 'body' => 'Les excursions en grand bus perdent souvent 3 à 4 heures entre le ramassage des hôtels et les arrêts obligatoires en parfumerie ou papyrus.'],
                    ],
                ],
            ],
            [
                'slug' => 'hurghada-ausfluege-ohne-verkaufsstopps',
                'type' => 'tip',
                'sort_order' => 11,
                'image' => '/assets/images/w/WowTour-04-karnak-luxor.webp',
                'title' => [
                    'de' => 'Hurghada Ausflüge ohne Verkaufsstopps — Worauf Sie achten sollten',
                    'en' => 'Hurghada Excursions Without Shopping Stops — What to Look For',
                    'fr' => 'Excursions à Hurghada sans arrêts shopping — Comment bien choisir',
                ],
                'summary' => [
                    'de' => 'So vermeiden Sie lästige Kaffeefahrten (Parfüm, Papyrus, Alabaster) bei Ausflügen ab Hurghada, Makadi Bay & El Gouna — Checkliste mit 5 klaren Erkennungsmerkmalen.',
                    'en' => 'How to avoid forced perfume, papyrus, and alabaster shopping detours on excursions from Hurghada, Makadi Bay & El Gouna — a 5-point traveler checklist.',
                    'fr' => 'Comment éviter les arrêts commerciaux forcés (parfum, papyrus, albâtre) lors de vos excursions depuis Hurghada, Makadi Bay et El Gouna.',
                ],
                'sections' => [
                    'de' => [
                        ['heading' => 'Schriftliche Garantie vor Buchung', 'body' => 'Seriöse Anbieter wie Wow Tour bestätigen Ihnen schriftlich per WhatsApp oder E-Mail, dass keine Verkaufsstopps angefahren werden — außer Sie wünschen ausdrücklich einen Besuch.'],
                        ['heading' => 'Transparente Festpreise statt Lockpreise', 'body' => 'Extrem billige Ausflüge unter €40 nach Kairo oder Luxor finanzieren sich fast immer über Verkaufsprovisionen in Werkstätten. Ein fairer Festpreis ab €99 sichert Ihnen echten Kulturgenuss ohne Verkaufsdruck.'],
                        ['heading' => 'Barzahlung bei Abholung & echte Bewertungen', 'body' => 'Achten Sie auf geprüfte Bewertungen auf Google (5,0 ★ bei Wow Tour), Facebook und TripAdvisor sowie auf kostenlose Stornierung bis 24 Stunden vorab.'],
                    ],
                    'en' => [
                        ['heading' => 'Get a Written Zero-Shopping Guarantee', 'body' => 'Reputable local agencies like Wow Tour confirm in writing via WhatsApp or email that zero shopping stops are included unless you explicitly request one.'],
                        ['heading' => 'Avoid Suspiciously Cheap Bus Offers', 'body' => 'Rock-bottom Cairo or Luxor offers are subsidized by shop commissions. Transparent fixed pricing guarantees your time goes to temples and pyramids, not sales pitches.'],
                        ['heading' => 'Cash on Pick-up & Verified Reviews', 'body' => 'Check real Google (5.0 ★), Facebook, and TripAdvisor reviews and choose operators offering cash payment upon hotel pick-up and free 24-hour cancellation.'],
                    ],
                    'fr' => [
                        ['heading' => 'Exigez une garantie écrite sans arrêt shopping', 'body' => 'Les agences sérieuses comme Wow Tour confirment par écrit sur WhatsApp ou e-mail l’absence totale d’arrêts commerciaux.'],
                        ['heading' => 'Méfiez-vous des prix anormalement bas', 'body' => 'Les excursions bradées sont financées par les commissions des boutiques de parfum et d’albâtre. Un tarif fixe transparent vous garantit 100 % de visites culturelles.'],
                    ],
                ],
            ],
            [
                'slug' => 'beste-schnorchelausfluege-hurghada',
                'type' => 'tip',
                'sort_order' => 12,
                'image' => '/assets/images/w/WowTour-12-paradise-island-reef.webp',
                'title' => [
                    'de' => 'Beste Schnorchelausflüge ab Hurghada: Paradise Island, Utopia & Abu Dabab',
                    'en' => 'Best Snorkeling Excursions from Hurghada: Paradise Island, Utopia & Abu Dabab',
                    'fr' => 'Meilleures excursions snorkeling depuis Hurghada : Paradise Island, Utopia & Abu Dabab',
                ],
                'summary' => [
                    'de' => 'Welcher Schnorchelausflug am Roten Meer passt zu Ihnen? Vergleich von Paradise Island (€49), Utopia Island (€49), Sharm El Naga, Dolphin House VIP und Abu Dabab Schildkröten (€80).',
                    'en' => 'Which Red Sea snorkeling trip fits you best? Compare Paradise Island (€49), Utopia Island (€49), Sharm El Naga, VIP Dolphin House, and Abu Dabab sea turtles (€80).',
                    'fr' => 'Quelle sortie snorkeling en mer Rouge choisir ? Comparatif entre Paradise Island (49 €), Utopia Island (49 €), Sharm El Naga, Dolphin House VIP et les tortues d’Abu Dabab (80 €).',
                ],
                'sections' => [
                    'de' => [
                        ['heading' => 'Paradise Island & Utopia Island (€49 — Karibik-Feeling)', 'body' => 'Traumhafte Sandstrände, flaches türkisblaues Wasser und bunte Korallenriffe — ideal für Familien mit Kindern und Einsteiger.'],
                        ['heading' => 'Abu Dabab (€80 — Meeresschildkröten & Dugongs)', 'body' => 'Die berühmte Seegras-Bucht südlich von El Quseir bietet beste Chancen, große grüne Meeresschildkröten direkt vom Strand aus beim Schnorcheln zu erleben.'],
                        ['heading' => 'VIP Elite Delfin-Ausflug & Sharm El Naga', 'body' => 'Für entspanntes Schnorcheln ohne Massenboote empfehlen wir unsere kleine VIP-Delfintour oder das geschützte Hausriff von Sharm El Naga direkt ab Strand.'],
                    ],
                    'en' => [
                        ['heading' => 'Paradise Island & Utopia Island (€49 — Turquoise Sandbanks)', 'body' => 'Soft white sand, shallow crystal-clear water, and vibrant coral reefs — ideal for families and relaxed beach-and-reef days.'],
                        ['heading' => 'Abu Dabab (€80 — Sea Turtles & Dugongs)', 'body' => 'World-famous seagrass bay offering easy beach-entry snorkeling alongside green sea turtles and occasionally the rare dugong.'],
                        ['heading' => 'VIP Dolphin House & Sharm El Naga', 'body' => 'Prefer calm, uncrowded reefs? Choose our small-group VIP Dolphin boat or direct beach-entry snorkeling at Sharm El Naga marine reserve.'],
                    ],
                    'fr' => [
                        ['heading' => 'Paradise Island & Utopia Island (49 € — Eaux turquoise)', 'body' => 'Plages de sable blanc, eaux cristallines peu profondes et récifs colorés — parfait pour les familles.'],
                        ['heading' => 'Abu Dabab (80 € — Tortues marines & dugongs)', 'body' => 'Baie célèbre pour nager facilement depuis la plage aux côtés des grandes tortues vertes.'],
                    ],
                ],
            ],
        ];
    }

    public function showTour(string $slug): JsonResponse
    {
        $tour = Tour::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json($tour);
    }

    public function showDestination(string $slug): JsonResponse
    {
        $destination = Destination::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json($destination);
    }

    private function reviewProfiles(): array
    {
        $defaults = [
            'facebook' => [
                'name' => 'Facebook',
                'score' => '100 %',
                'count' => 407,
                'url' => 'https://www.facebook.com/WowTourAegypten/reviews/',
                'writeUrl' => 'https://www.facebook.com/WowTourAegypten/reviews/#write-review',
            ],
            'google' => [
                'name' => 'Google',
                'score' => '5,0 ★',
                'count' => 171,
                'url' => 'https://g.co/kgs/gTukmx',
                'writeUrl' => 'https://g.co/kgs/gTukmx',
            ],
            'tripadvisor' => [
                'name' => 'TripAdvisor',
                'score' => '4,9 ★',
                'count' => 68,
                'url' => 'https://www.tripadvisor.de/Attraction_Review-g297549-d25043977-Reviews-Wow_Tour-Hurghada_Red_Sea_and_Sinai.html',
                'writeUrl' => 'https://www.tripadvisor.de/UserReviewEdit-g297549-d25043977-Wow_Tour-Hurghada_Red_Sea_and_Sinai.html',
            ],
        ];

        $cached = Cache::get('wow_review_profiles', []);
        foreach (['facebook', 'google', 'tripadvisor'] as $key) {
            if (! empty($cached[$key]) && is_array($cached[$key])) {
                $defaults[$key] = array_merge($defaults[$key], $cached[$key]);
            }
        }

        return [
            'totalCount' => $defaults['facebook']['count'] + $defaults['google']['count'] + $defaults['tripadvisor']['count'],
            'averageRating' => '5,0',
            'facebook' => $defaults['facebook'],
            'google' => $defaults['google'],
            'tripadvisor' => $defaults['tripadvisor'],
        ];
    }
}
