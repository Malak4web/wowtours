<?php

namespace App\Support;

class TourCatalogDetails
{
    /**
     * Authoritative wow-tour.de tiered prices, child policies, pickup notes,
     * exclusions ("Not included"), good-to-know checklists, and flagship overrides
     * for all 38 excursions.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'privater-ausflug-kairo' => [
                'price_eur' => 99,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 185,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 165,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 135,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 125,
                        'highlight' => false,
                    ],
                    4 => [
                        'label' => [
                            'de' => '9-11 Personen — Privater Mini-Bus',
                            'en' => '9-11 persons — Private minibus',
                            'fr' => '9-11 personnes — Minibus privé',
                        ],
                        'price_eur' => 99,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 18–20 Std.)',
                    'en' => 'Full day (approx. 18–20 hrs)',
                    'fr' => 'Journée complète (env. 18–20 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 01:30–03:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 01:30–03:00 · Daily',
                    'fr' => 'Départ vers 01h30–03h00 · Tous les jours',
                ],
                'overview' => [
                    'de' => 'Abholung direkt an Ihrem Hotel in Hurghada ca. 01:30–03:00 Uhr, Fahrt nach Kairo im modernen klimatisierten Privatfahrzeug mit viel Beinfreiheit inklusive 30-minütiger Pause. Wasser und gekühlte Softgetränke sind an Bord inklusive. In Kairo erleben Sie die Pyramiden von Gizeh, den Panorama-Punkt und die Große Sphinx (ca. 3 Std.), genießen ein Mittagessen nahe der Pyramiden und besuchen das neue Grand Egyptian Museum (GEM, ca. 2 Std.) mit Ihrem lizenzierten deutschsprachigen Ägyptologen — garantiert ohne Verkaufsstopps. Rückkehr ins Hotel ca. 21:00–21:30 Uhr.',
                    'en' => 'Pick-up directly from your hotel in Hurghada at approx. 01:30–03:00, private drive to Cairo in a modern air-conditioned vehicle with extra legroom and a 30-minute rest stop. Water and chilled soft drinks are included on board. Explore the Giza Pyramids, Panorama Point, and the Great Sphinx (approx. 3 hrs), enjoy lunch near the pyramids, and visit the new Grand Egyptian Museum (GEM, approx. 2 hrs) with your licensed Egyptologist guide — guaranteed zero shopping stops. Return to your hotel approx. 21:00–21:30.',
                    'fr' => 'Prise en charge directe à votre hôtel à Hurghada vers 01h30–03h00, trajet privé vers Le Caire en véhicule moderne climatisé spacieux avec une pause de 30 minutes. Eau et boissons fraîches incluses à bord. Visite des pyramides de Gizeh, du point panoramique et du Grand Sphinx (env. 3 h), déjeuner près des pyramides, puis visite du nouveau Grand Musée Égyptien (GEM, env. 2 h) avec votre égyptologue diplômé — garanti sans aucun arrêt shopping. Retour à l’hôtel vers 21h00–21h30.',
                ],
                'itinerary' => [
                    'de' => [
                        0 => '01:30–03:00 Uhr: Direkte Abholung an Ihrer Hotellobby & Fahrt im klimatisierten Privatfahrzeug (inkl. 30 Min. Pause)',
                        1 => '08:00–09:00 Uhr: Pyramiden von Gizeh, Panorama-Punkt & Große Sphinx (ca. 3 Stunden)',
                        2 => '12:30 Uhr: Mittagessen in einem ausgewählten Restaurant nahe den Pyramiden',
                        3 => '14:00 Uhr: Besuch im neuen Grand Egyptian Museum (GEM) mit Ihrem Ägyptologen (ca. 2 Stunden)',
                        4 => '16:30 Uhr: Entspannte Rückfahrt im Privatfahrzeug Richtung Hurghada / Rotes Meer',
                        5 => '21:00–21:30 Uhr: Ankunft direkt an Ihrem Hotel',
                    ],
                    'en' => [
                        0 => '01:30–03:00: Direct hotel lobby pick-up & drive to Cairo in private A/C vehicle (incl. 30-min rest stop)',
                        1 => '08:00–09:00: Giza Pyramids, Panorama Point & Great Sphinx (approx. 3 hours)',
                        2 => '12:30: Lunch at a quality restaurant near the pyramids',
                        3 => '14:00: Guided visit to the new Grand Egyptian Museum (GEM) (approx. 2 hours)',
                        4 => '16:30: Relaxed private drive back to Hurghada / Red Sea',
                        5 => '21:00–21:30: Arrival back at your hotel',
                    ],
                    'fr' => [
                        0 => '01h30–03h00 : Prise en charge directe à votre hôtel & trajet vers Le Caire en véhicule privé climatisé (pause 30 min incluse)',
                        1 => '08h00–09h00 : Pyramides de Gizeh, point panoramique & Grand Sphinx (env. 3 heures)',
                        2 => '12h30 : Déjeuner dans un restaurant sélectionné près des pyramides',
                        3 => '14h00 : Visite guidée du nouveau Grand Musée Égyptien (GEM) (env. 2 heures)',
                        4 => '16h30 : Trajet retour confortable vers Hurghada / mer Rouge',
                        5 => '21h00–21h30 : Arrivée directement à votre hôtel',
                    ],
                ],
                'inclusions' => [
                    'de' => [
                        0 => 'Direkte Hotelabholung & Rücktransfer im modernen klimatisierten Privatfahrzeug (Limousine oder Mini-Bus)',
                        1 => 'Eigener deutschsprachiger, lizenzierter Ägyptologe (100 % privat)',
                        2 => 'Alle Eintrittsgelder: Pyramiden von Gizeh, Große Sphinx & Grand Egyptian Museum (GEM)',
                        3 => 'Mittagessen in einem ausgewählten Restaurant nahe der Pyramiden',
                        4 => 'Gekühlte Softgetränke & Wasser während der Fahrt inklusive',
                        5 => 'Garantiert 0 Verkaufsstopps · Barzahlung bei Abholung · Kostenlose Stornierung bis 24h vorher',
                    ],
                    'en' => [
                        0 => 'Direct hotel pick-up & drop-off in a modern air-conditioned private vehicle with extra legroom',
                        1 => 'Private licensed English/German-speaking Egyptologist guide',
                        2 => 'All entrance fees: Giza Pyramids, Great Sphinx & Grand Egyptian Museum (GEM)',
                        3 => 'Lunch at a quality restaurant near the pyramids',
                        4 => 'Chilled water & soft drinks during the drive included',
                        5 => 'Guaranteed 0 shopping stops · Pay cash on pick-up · Free cancellation up to 24h before',
                    ],
                    'fr' => [
                        0 => 'Prise en charge et retour directs à l’hôtel en véhicule privé climatisé spacieux',
                        1 => 'Égyptologue diplômé privé francophone / germanophone',
                        2 => 'Tous les billets d’entrée : Pyramides de Gizeh, Grand Sphinx & Grand Musée Égyptien (GEM)',
                        3 => 'Déjeuner dans un restaurant sélectionné près des pyramides',
                        4 => 'Eau et boissons fraîches incluses pendant le trajet',
                        5 => 'Garanti 0 arrêt shopping · Paiement sur place · Annulation gratuite jusqu’à 24h avant',
                    ],
                ],
            ],
            'tagesausflug-kairo-flugzeug' => [
                'price_eur' => 250,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 300,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-5 Personen',
                            'en' => '4-5 persons',
                            'fr' => '4-5 personnes',
                        ],
                        'price_eur' => 275,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 250,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kleinkinder (< 2 J.) auf Anfrage',
                        'en' => 'Infants (< 2 yrs) on request',
                        'fr' => 'Bébés (< 2 ans) sur demande',
                    ],
                    'half_label' => [
                        'de' => 'Kinderpreise inkl. Flug auf Anfrage',
                        'en' => 'Child rates incl. flight on request',
                        'fr' => 'Tarifs enfants vol inclus sur demande',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 14 Std. · 50 Min. Flug)',
                    'en' => 'Full day (approx. 14 hrs · 50-min flight)',
                    'fr' => 'Journée complète (env. 14 h · vol 50 min)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 04:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 04:00 · Daily',
                    'fr' => 'Départ vers 04h00 · Tous les jours',
                ],
                'overview' => [
                    'de' => 'Fliegen Sie entspannt in ca. 50 Minuten direkt von Hurghada nach Kairo — Ankunft ca. 07:00 Uhr mit rund 12 Stunden Aufenthalt vor Ort. Besichtigen Sie mit Ihrem eigenen deutschsprachigen Ägyptologen die Pyramiden von Gizeh, die Große Sphinx und das neue Grand Egyptian Museum (GEM) inklusive Mittagessen und aller Privattransfers — garantiert ohne Verkaufsstopps.',
                    'en' => 'Fly comfortably in approx. 50 minutes directly from Hurghada to Cairo — arriving around 07:00 for approx. 12 full hours in Cairo. Explore the Giza Pyramids, Great Sphinx, and the new Grand Egyptian Museum (GEM) with your private licensed Egyptologist, lunch, and all transfers included — zero shopping stops.',
                    'fr' => 'Rejoignez Le Caire en 50 minutes de vol direct depuis Hurghada — arrivée vers 07h00 pour environ 12 heures sur place. Découvrez les pyramides de Gizeh, le Grand Sphinx et le nouveau Grand Musée Égyptien (GEM) avec votre égyptologue privé, déjeuner et transferts inclus — zéro arrêt shopping.',
                ],
            ],
            'pyramiden-sakkara-dahschur-gizeh' => [
                'price_eur' => 95,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen',
                            'en' => '2 persons',
                            'fr' => '2 personnes',
                        ],
                        'price_eur' => 165,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen',
                            'en' => '3-4 persons',
                            'fr' => '3-4 personnes',
                        ],
                        'price_eur' => 150,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen',
                            'en' => '5-6 persons',
                            'fr' => '5-6 personnes',
                        ],
                        'price_eur' => 135,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen',
                            'en' => '7-8 persons',
                            'fr' => '7-8 personnes',
                        ],
                        'price_eur' => 95,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'kairo-a-la-carte' => [
                'price_eur' => 95,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 160,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-6 Personen',
                            'en' => '4-6 persons',
                            'fr' => '4-6 personnes',
                        ],
                        'price_eur' => 115,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 95,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'kairo-2-tage-privat' => [
                'price_eur' => 295,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 325,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-5 Personen — Privater Mini-Bus',
                            'en' => '3-5 persons — Private minibus',
                            'fr' => '3-5 personnes — Minibus privé',
                        ],
                        'price_eur' => 310,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen — Privater Mini-Bus',
                            'en' => '6-8 persons — Private minibus',
                            'fr' => '6-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 295,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            '2-tagestour-kairo-alexandria' => [
                'price_eur' => 315,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen',
                            'en' => '2 persons',
                            'fr' => '2 personnes',
                        ],
                        'price_eur' => 364,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-5 Personen',
                            'en' => '3-5 persons',
                            'fr' => '3-5 personnes',
                        ],
                        'price_eur' => 345,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 315,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'kairo-safari-fayoum-3-tage' => [
                'price_eur' => 295,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 495,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-5 Personen — Privater Mini-Bus',
                            'en' => '3-5 persons — Private minibus',
                            'fr' => '3-5 personnes — Minibus privé',
                        ],
                        'price_eur' => 395,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen — Privater Mini-Bus',
                            'en' => '6-8 persons — Private minibus',
                            'fr' => '6-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 295,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'privater-ausflug-luxor' => [
                'price_eur' => 110,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 165,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 140,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 130,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 110,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 14 Std.)',
                    'en' => 'Full day (approx. 14 hrs)',
                    'fr' => 'Journée complète (env. 14 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 06:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 06:00 · Daily',
                    'fr' => 'Départ vers 06h00 · Tous les jours',
                ],
            ],
            'luxor-mit-heissluftballon' => [
                'price_eur' => 240,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 340,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3 Personen — Privater Mini-Bus',
                            'en' => '3 persons — Private minibus',
                            'fr' => '3 personnes — Minibus privé',
                        ],
                        'price_eur' => 300,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '4 Personen — Privater Mini-Bus',
                            'en' => '4 persons — Private minibus',
                            'fr' => '4 personnes — Minibus privé',
                        ],
                        'price_eur' => 275,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '5 Personen — Privater Mini-Bus',
                            'en' => '5 persons — Private minibus',
                            'fr' => '5 personnes — Minibus privé',
                        ],
                        'price_eur' => 265,
                        'highlight' => false,
                    ],
                    4 => [
                        'label' => [
                            'de' => '6 Personen — Privater Mini-Bus',
                            'en' => '6 persons — Private minibus',
                            'fr' => '6 personnes — Minibus privé',
                        ],
                        'price_eur' => 240,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => '1 Tag / 1 Nacht',
                    'en' => '1 Day / 1 Night',
                    'fr' => '1 jour / 1 nuit',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 17:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 17:00 · Daily',
                    'fr' => 'Départ vers 17h00 · Tous les jours',
                ],
            ],
            'luxor-mal-anders-privat' => [
                'price_eur' => 99,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 174,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 154,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 124,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 114,
                        'highlight' => false,
                    ],
                    4 => [
                        'label' => [
                            'de' => '9-11 Personen — Privater Mini-Bus',
                            'en' => '9-11 persons — Private minibus',
                            'fr' => '9-11 personnes — Minibus privé',
                        ],
                        'price_eur' => 99,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 14–15 Std.)',
                    'en' => 'Full day (approx. 14–15 hrs)',
                    'fr' => 'Journée complète (env. 14–15 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 05:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 05:00 · Daily',
                    'fr' => 'Départ vers 05h00 · Tous les jours',
                ],
            ],
            'dendera-abydos-privat' => [
                'price_eur' => 90,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 160,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3 Personen — Privater Mini-Bus',
                            'en' => '3 persons — Private minibus',
                            'fr' => '3 personnes — Minibus privé',
                        ],
                        'price_eur' => 144,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '4 Personen — Privater Mini-Bus',
                            'en' => '4 persons — Private minibus',
                            'fr' => '4 personnes — Minibus privé',
                        ],
                        'price_eur' => 124,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '5 Personen — Privater Mini-Bus',
                            'en' => '5 persons — Private minibus',
                            'fr' => '5 personnes — Minibus privé',
                        ],
                        'price_eur' => 110,
                        'highlight' => false,
                    ],
                    4 => [
                        'label' => [
                            'de' => '6 Personen — Privater Mini-Bus',
                            'en' => '6 persons — Private minibus',
                            'fr' => '6 personnes — Minibus privé',
                        ],
                        'price_eur' => 105,
                        'highlight' => false,
                    ],
                    5 => [
                        'label' => [
                            'de' => '7 Personen — Privater Mini-Bus',
                            'en' => '7 persons — Private minibus',
                            'fr' => '7 personnes — Minibus privé',
                        ],
                        'price_eur' => 95,
                        'highlight' => false,
                    ],
                    6 => [
                        'label' => [
                            'de' => '8 Personen — Privater Mini-Bus',
                            'en' => '8 persons — Private minibus',
                            'fr' => '8 personnes — Minibus privé',
                        ],
                        'price_eur' => 90,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 13 Std.)',
                    'en' => 'Full day (approx. 13 hrs)',
                    'fr' => 'Journée complète (env. 13 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 05:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 05:00 · Daily',
                    'fr' => 'Départ vers 05h00 · Tous les jours',
                ],
            ],
            'assuan-abu-simbel-luxor-3-tage' => [
                'price_eur' => 375,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen',
                            'en' => '2 persons',
                            'fr' => '2 personnes',
                        ],
                        'price_eur' => 450,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen',
                            'en' => '3-4 persons',
                            'fr' => '3-4 personnes',
                        ],
                        'price_eur' => 425,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen',
                            'en' => '5-6 persons',
                            'fr' => '5-6 personnes',
                        ],
                        'price_eur' => 400,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen',
                            'en' => '7-8 persons',
                            'fr' => '7-8 personnes',
                        ],
                        'price_eur' => 375,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'koptische-kloester' => [
                'price_eur' => 70,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 100,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 90,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 80,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 70,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'paradise-insel-schnorchel-tour' => [
                'price_eur' => 49,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '1 Person',
                            'en' => '1 person',
                            'fr' => '1 personne',
                        ],
                        'price_eur' => 49,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
            ],
            'utopia-insel-schnorcheln' => [
                'price_eur' => 49,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '1 Person',
                            'en' => '1 person',
                            'fr' => '1 personne',
                        ],
                        'price_eur' => 49,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
            ],
            'delfin-ausflug-vip-elite' => [
                'price_eur' => 65,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'Erwachsene (ab 12 Jahre)',
                            'en' => 'Adults (12+ years)',
                            'fr' => 'Adultes (12 ans et +)',
                        ],
                        'price_eur' => 65,
                        'highlight' => true,
                    ],
                    1 => [
                        'label' => [
                            'de' => 'Kinder (6–11 Jahre)',
                            'en' => 'Children (6–11 years)',
                            'fr' => 'Enfants (6–11 ans)',
                        ],
                        'price_eur' => 33,
                        'highlight' => false,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 9 Std.)',
                    'en' => 'Full day (approx. 9 hrs)',
                    'fr' => 'Journée complète (env. 9 h)',
                ],
                'pickup' => [
                    'de' => 'ca. 06:30 Uhr · Mittwoch & Samstag',
                    'en' => 'Approx. 06:30 · Wed & Sat',
                    'fr' => 'Vers 06h30 · Mercredi & Samedi',
                ],
            ],
            'schnorcheln-abu-dabab' => [
                'price_eur' => 80,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 150,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3 Personen — Privater Mini-Bus',
                            'en' => '3 persons — Private minibus',
                            'fr' => '3 personnes — Minibus privé',
                        ],
                        'price_eur' => 125,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '4 Personen — Privater Mini-Bus',
                            'en' => '4 persons — Private minibus',
                            'fr' => '4 personnes — Minibus privé',
                        ],
                        'price_eur' => 105,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '5 Personen — Privater Mini-Bus',
                            'en' => '5 persons — Private minibus',
                            'fr' => '5 personnes — Minibus privé',
                        ],
                        'price_eur' => 95,
                        'highlight' => false,
                    ],
                    4 => [
                        'label' => [
                            'de' => '6 Personen — Privater Mini-Bus',
                            'en' => '6 persons — Private minibus',
                            'fr' => '6 personnes — Minibus privé',
                        ],
                        'price_eur' => 90,
                        'highlight' => false,
                    ],
                    5 => [
                        'label' => [
                            'de' => '7 Personen — Privater Mini-Bus',
                            'en' => '7 persons — Private minibus',
                            'fr' => '7 personnes — Minibus privé',
                        ],
                        'price_eur' => 85,
                        'highlight' => false,
                    ],
                    6 => [
                        'label' => [
                            'de' => '8 Personen — Privater Mini-Bus',
                            'en' => '8 persons — Private minibus',
                            'fr' => '8 personnes — Minibus privé',
                        ],
                        'price_eur' => 80,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 13 Std.)',
                    'en' => 'Full day (approx. 13 hrs)',
                    'fr' => 'Journée complète (env. 13 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 06:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 06:00 · Daily',
                    'fr' => 'Départ vers 06h00 · Tous les jours',
                ],
            ],
            'sharm-el-naga-schnorcheln' => [
                'price_eur' => 40,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 70,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 65,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 55,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 40,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
                'duration' => [
                    'de' => 'Tagestour (ca. 7–8 Std.)',
                    'en' => 'Full day (approx. 7–8 hrs)',
                    'fr' => 'Journée complète (env. 7–8 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 07:30–08:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 07:30–08:00 · Daily',
                    'fr' => 'Départ vers 07h30–08h00 · Tous les jours',
                ],
            ],
            'glasbodenboot-hurghada' => [
                'price_eur' => 30,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'Hurghada, El Gouna, Makadi Bay, Sahl Hasheesh & Soma Bay',
                            'en' => 'Hurghada, El Gouna, Makadi, Sahl Hasheesh & Soma Bay',
                            'fr' => 'Hurghada, El Gouna, Makadi, Sahl Hasheesh & Soma Bay',
                        ],
                        'price_eur' => 30,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
            ],
            'quad-tour-vormittag-nachmittag' => [
                'price_eur' => 45,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'Vormittagstour (3 Std.) — Erwachsene',
                            'en' => 'Morning Tour (3 hrs) — Adults',
                            'fr' => 'Tour du matin (3 h) — Adultes',
                        ],
                        'price_eur' => 45,
                        'highlight' => true,
                    ],
                    1 => [
                        'label' => [
                            'de' => 'Vormittagstour (3 Std.) — Kinder bis 12 J.',
                            'en' => 'Morning Tour (3 hrs) — Children up to 12',
                            'fr' => 'Tour du matin (3 h) — Enfants jusqu’à 12 ans',
                        ],
                        'price_eur' => 20,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => 'Nachmittagstour (5 Std.) — Erwachsene',
                            'en' => 'Afternoon Tour (5 hrs) — Adults',
                            'fr' => 'Tour après-midi (5 h) — Adultes',
                        ],
                        'price_eur' => 50,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => 'Nachmittagstour (5 Std.) — Kinder bis 12 J.',
                            'en' => 'Afternoon Tour (5 hrs) — Children up to 12',
                            'fr' => 'Tour après-midi (5 h) — Enfants jusqu’à 12 ans',
                        ],
                        'price_eur' => 25,
                        'highlight' => false,
                    ],
                    4 => [
                        'label' => [
                            'de' => 'Quad Galaxie (5 Std. inkl. Abendessen)',
                            'en' => 'Quad Galaxy (5 hrs incl. dinner)',
                            'fr' => 'Quad Galaxy (5 h dîner inclus)',
                        ],
                        'price_eur' => 60,
                        'highlight' => false,
                    ],
                    5 => [
                        'label' => [
                            'de' => 'Quad-Tagestour (8 Std. für Fortgeschrittene)',
                            'en' => 'Full-Day Quad (8 hrs experienced riders)',
                            'fr' => 'Journée Quad (8 h pilotes confirmés)',
                        ],
                        'price_eur' => 119,
                        'highlight' => false,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder bis 12 J.: €20 / €25',
                        'en' => 'Children up to 12: €20 / €25',
                        'fr' => 'Enfants jusqu’à 12 ans : 20 € / 25 €',
                    ],
                    'half_label' => [
                        'de' => 'Beifahrer auf Eltern-Quad',
                        'en' => 'Passenger on parent’s quad',
                        'fr' => 'Passager sur le quad parental',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Beduinen-Tuch (Arafat-Schal) & Staubbrille (vor Ort günstig erhältlich)',
                        1 => 'Optionale Fotos / Videos während der Safari',
                        2 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Desert scarf (shemagh) & dust goggles (available locally for a small fee)',
                        1 => 'Optional safari photos / videos',
                        2 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Foulard du désert (chèche) & lunettes anti-poussière (disponibles sur place)',
                        1 => 'Photos / vidéos du safari en option',
                        2 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Feste, geschlossene Schuhe (Turnschuhe) & bequeme Kleidung, die etwas Staub verträgt',
                        1 => 'Sonnenbrille & Beduinen-Tuch gegen Wüstensand empfehlenswert',
                        2 => 'Sonnenschutz & im Winter eine leichte Jacke für den Abend in der Wüste',
                        3 => 'Kamera / Smartphone für unvergessliche Wüsten- & Sonnenuntergangsfotos',
                    ],
                    'en' => [
                        0 => 'Closed-toe comfortable shoes (sneakers) & casual clothes suitable for desert dust',
                        1 => 'Sunglasses & desert scarf recommended against sand',
                        2 => 'Sunscreen & a light jacket for desert evenings in winter',
                        3 => 'Camera / smartphone for unforgettable desert & sunset photos',
                    ],
                    'fr' => [
                        0 => 'Chaussures fermées confortables (baskets) & tenue décontractée adaptée à la poussière',
                        1 => 'Lunettes de soleil & foulard recommandés contre le sable',
                        2 => 'Crème solaire & veste légère pour les soirées fraîches en hiver',
                        3 => 'Appareil photo / smartphone pour les panoramas du désert',
                    ],
                ],
            ],
            'quad-galaxie-ganztag' => [
                'price_eur' => 60,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'Quad Galaxie (5 Std. · 1 Person)',
                            'en' => 'Quad Galaxy (5 hrs · 1 person)',
                            'fr' => 'Quad Galaxy (5 h · 1 personne)',
                        ],
                        'price_eur' => 60,
                        'highlight' => true,
                    ],
                    1 => [
                        'label' => [
                            'de' => 'Quad & Jeep Privat (2 Personen)',
                            'en' => 'Private Quad & Jeep (2 persons)',
                            'fr' => 'Quad & 4x4 privé (2 personnes)',
                        ],
                        'price_eur' => null,
                        'price_text' => [
                            'de' => 'Auf Anfrage',
                            'en' => 'On request',
                            'fr' => 'Sur demande',
                        ],
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => 'Quad-Tagestour (8 Std. · 1 Person)',
                            'en' => 'Full-Day Quad (8 hrs · 1 person)',
                            'fr' => 'Journée Quad (8 h · 1 personne)',
                        ],
                        'price_eur' => 119,
                        'highlight' => false,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Beduinen-Tuch (Arafat-Schal) & Staubbrille (vor Ort günstig erhältlich)',
                        1 => 'Optionale Fotos / Videos während der Safari',
                        2 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Desert scarf (shemagh) & dust goggles (available locally for a small fee)',
                        1 => 'Optional safari photos / videos',
                        2 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Foulard du désert (chèche) & lunettes anti-poussière (disponibles sur place)',
                        1 => 'Photos / vidéos du safari en option',
                        2 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Feste, geschlossene Schuhe (Turnschuhe) & bequeme Kleidung, die etwas Staub verträgt',
                        1 => 'Sonnenbrille & Beduinen-Tuch gegen Wüstensand empfehlenswert',
                        2 => 'Sonnenschutz & im Winter eine leichte Jacke für den Abend in der Wüste',
                        3 => 'Kamera / Smartphone für unvergessliche Wüsten- & Sonnenuntergangsfotos',
                    ],
                    'en' => [
                        0 => 'Closed-toe comfortable shoes (sneakers) & casual clothes suitable for desert dust',
                        1 => 'Sunglasses & desert scarf recommended against sand',
                        2 => 'Sunscreen & a light jacket for desert evenings in winter',
                        3 => 'Camera / smartphone for unforgettable desert & sunset photos',
                    ],
                    'fr' => [
                        0 => 'Chaussures fermées confortables (baskets) & tenue décontractée adaptée à la poussière',
                        1 => 'Lunettes de soleil & foulard recommandés contre le sable',
                        2 => 'Crème solaire & veste légère pour les soirées fraîches en hiver',
                        3 => 'Appareil photo / smartphone pour les panoramas du désert',
                    ],
                ],
            ],
            'private-jeep-safari-reiten' => [
                'price_eur' => 55,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'Private Jeep-Safari (ab 2 Personen)',
                            'en' => 'Private Jeep Safari (from 2 persons)',
                            'fr' => 'Safari 4x4 privé (dès 2 personnes)',
                        ],
                        'price_eur' => 55,
                        'highlight' => true,
                    ],
                    1 => [
                        'label' => [
                            'de' => 'Kombi mit Strand- & Wüstenreiten',
                            'en' => 'Combo with beach & desert horse riding',
                            'fr' => 'Combiné balade à cheval plage & désert',
                        ],
                        'price_eur' => null,
                        'price_text' => [
                            'de' => 'Auf Anfrage',
                            'en' => 'On request',
                            'fr' => 'Sur demande',
                        ],
                        'highlight' => false,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Beduinen-Tuch (Arafat-Schal) & Staubbrille (vor Ort günstig erhältlich)',
                        1 => 'Optionale Fotos / Videos während der Safari',
                        2 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Desert scarf (shemagh) & dust goggles (available locally for a small fee)',
                        1 => 'Optional safari photos / videos',
                        2 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Foulard du désert (chèche) & lunettes anti-poussière (disponibles sur place)',
                        1 => 'Photos / vidéos du safari en option',
                        2 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Feste, geschlossene Schuhe (Turnschuhe) & bequeme Kleidung, die etwas Staub verträgt',
                        1 => 'Sonnenbrille & Beduinen-Tuch gegen Wüstensand empfehlenswert',
                        2 => 'Sonnenschutz & im Winter eine leichte Jacke für den Abend in der Wüste',
                        3 => 'Kamera / Smartphone für unvergessliche Wüsten- & Sonnenuntergangsfotos',
                    ],
                    'en' => [
                        0 => 'Closed-toe comfortable shoes (sneakers) & casual clothes suitable for desert dust',
                        1 => 'Sunglasses & desert scarf recommended against sand',
                        2 => 'Sunscreen & a light jacket for desert evenings in winter',
                        3 => 'Camera / smartphone for unforgettable desert & sunset photos',
                    ],
                    'fr' => [
                        0 => 'Chaussures fermées confortables (baskets) & tenue décontractée adaptée à la poussière',
                        1 => 'Lunettes de soleil & foulard recommandés contre le sable',
                        2 => 'Crème solaire & veste légère pour les soirées fraîches en hiver',
                        3 => 'Appareil photo / smartphone pour les panoramas du désert',
                    ],
                ],
            ],
            'hurghada-stadtrundfahrt-privat' => [
                'price_eur' => 25,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen',
                            'en' => '2 persons',
                            'fr' => '2 personnes',
                        ],
                        'price_eur' => 35,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen',
                            'en' => '3-4 persons',
                            'fr' => '3-4 personnes',
                        ],
                        'price_eur' => 30,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen',
                            'en' => '5-6 persons',
                            'fr' => '5-6 personnes',
                        ],
                        'price_eur' => 25,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke nicht ausdrücklich genannt',
                        1 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks not explicitly listed',
                        1 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons non mentionnées',
                        1 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Bequeme Schuhe & leichte, respektvolle Kleidung (für Moscheebesuch Schultern/Knie bedeckt)',
                        1 => 'Kamera & etwas Bargeld für Souvenirs, frischen Saft oder Gewürze nach eigenem Wunsch',
                        2 => 'Garantiert keine aufgezwungenen Verkaufsstopps — Sie bestimmen das Tempo',
                    ],
                    'en' => [
                        0 => 'Comfortable shoes & light modest clothing (shoulders/knees covered for mosque visit)',
                        1 => 'Camera & cash for optional souvenirs, fresh juice, or spices if you wish',
                        2 => 'Guaranteed zero forced shopping stops — you set the pace',
                    ],
                    'fr' => [
                        0 => 'Chaussures confortables & tenue légère et respectueuse (épaules/genoux couverts pour la mosquée)',
                        1 => 'Appareil photo & espèces pour souvenirs, jus frais ou épices selon vos envies',
                        2 => 'Garanti sans aucun arrêt commercial forcé — vous choisissez le rythme',
                    ],
                ],
            ],
            'el-gouna-stadtrundfahrt-privat' => [
                'price_eur' => 59,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'ab 2 Personen',
                            'en' => 'from 2 persons',
                            'fr' => 'dès 2 personnes',
                        ],
                        'price_eur' => 59,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke nicht ausdrücklich genannt',
                        1 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks not explicitly listed',
                        1 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons non mentionnées',
                        1 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Bequeme Schuhe & leichte, respektvolle Kleidung (für Moscheebesuch Schultern/Knie bedeckt)',
                        1 => 'Kamera & etwas Bargeld für Souvenirs, frischen Saft oder Gewürze nach eigenem Wunsch',
                        2 => 'Garantiert keine aufgezwungenen Verkaufsstopps — Sie bestimmen das Tempo',
                    ],
                    'en' => [
                        0 => 'Comfortable shoes & light modest clothing (shoulders/knees covered for mosque visit)',
                        1 => 'Camera & cash for optional souvenirs, fresh juice, or spices if you wish',
                        2 => 'Guaranteed zero forced shopping stops — you set the pace',
                    ],
                    'fr' => [
                        0 => 'Chaussures confortables & tenue légère et respectueuse (épaules/genoux couverts pour la mosquée)',
                        1 => 'Appareil photo & espèces pour souvenirs, jus frais ou épices selon vos envies',
                        2 => 'Garanti sans aucun arrêt commercial forcé — vous choisissez le rythme',
                    ],
                ],
            ],
            '3-tage-kairo-weisse-wueste' => [
                'price_eur' => 390,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen',
                            'en' => '2 persons',
                            'fr' => '2 personnes',
                        ],
                        'price_eur' => 590,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen',
                            'en' => '3-4 persons',
                            'fr' => '3-4 personnes',
                        ],
                        'price_eur' => 490,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-8 Personen',
                            'en' => '5-8 persons',
                            'fr' => '5-8 personnes',
                        ],
                        'price_eur' => 390,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zu den Mahlzeiten',
                        1 => 'Optionale Zusatztickets (z. B. Pyramiden-Innenbesichtigung, Sondertickets)',
                        2 => 'Einzelzimmerzuschlag (bei Buchung eines Einzelzimmers)',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks with meals',
                        1 => 'Optional extra tickets (e.g. inside the Great Pyramid, special tombs)',
                        2 => 'Single-room supplement (if booking a single room)',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant les repas',
                        1 => 'Billets supplémentaires en option (intérieur des pyramides, tombes spéciales)',
                        2 => 'Supplément chambre individuelle (si demandé)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            '5-tage-luxor-oasen-weisse-wueste-kairo' => [
                'price_eur' => 650,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 980,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-5 Personen',
                            'en' => '4-5 persons',
                            'fr' => '4-5 personnes',
                        ],
                        'price_eur' => 815,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 650,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zu den Mahlzeiten',
                        1 => 'Optionale Zusatztickets (z. B. Pyramiden-Innenbesichtigung, Sondertickets)',
                        2 => 'Einzelzimmerzuschlag (bei Buchung eines Einzelzimmers)',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks with meals',
                        1 => 'Optional extra tickets (e.g. inside the Great Pyramid, special tombs)',
                        2 => 'Single-room supplement (if booking a single room)',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant les repas',
                        1 => 'Billets supplémentaires en option (intérieur des pyramides, tombes spéciales)',
                        2 => 'Supplément chambre individuelle (si demandé)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            '7-tage-suedaegypten-rundreise' => [
                'price_eur' => 760,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 860,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-5 Personen',
                            'en' => '4-5 persons',
                            'fr' => '4-5 personnes',
                        ],
                        'price_eur' => 810,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 760,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zu den Mahlzeiten',
                        1 => 'Optionale Zusatztickets (z. B. Pyramiden-Innenbesichtigung, Sondertickets)',
                        2 => 'Einzelzimmerzuschlag (bei Buchung eines Einzelzimmers)',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks with meals',
                        1 => 'Optional extra tickets (e.g. inside the Great Pyramid, special tombs)',
                        2 => 'Single-room supplement (if booking a single room)',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant les repas',
                        1 => 'Billets supplémentaires en option (intérieur des pyramides, tombes spéciales)',
                        2 => 'Supplément chambre individuelle (si demandé)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            '7-tage-assuan-oasen-kairo' => [
                'price_eur' => 910,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 1375,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-5 Personen',
                            'en' => '4-5 persons',
                            'fr' => '4-5 personnes',
                        ],
                        'price_eur' => 1140,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 910,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zu den Mahlzeiten',
                        1 => 'Optionale Zusatztickets (z. B. Pyramiden-Innenbesichtigung, Sondertickets)',
                        2 => 'Einzelzimmerzuschlag (bei Buchung eines Einzelzimmers)',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks with meals',
                        1 => 'Optional extra tickets (e.g. inside the Great Pyramid, special tombs)',
                        2 => 'Single-room supplement (if booking a single room)',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant les repas',
                        1 => 'Billets supplémentaires en option (intérieur des pyramides, tombes spéciales)',
                        2 => 'Supplément chambre individuelle (si demandé)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            '11-tage-rundreise-aegypten' => [
                'price_eur' => 1750,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 2200,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-5 Personen',
                            'en' => '4-5 persons',
                            'fr' => '4-5 personnes',
                        ],
                        'price_eur' => 1950,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 1750,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zu den Mahlzeiten',
                        1 => 'Optionale Zusatztickets (z. B. Pyramiden-Innenbesichtigung, Sondertickets)',
                        2 => 'Einzelzimmerzuschlag (bei Buchung eines Einzelzimmers)',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks with meals',
                        1 => 'Optional extra tickets (e.g. inside the Great Pyramid, special tombs)',
                        2 => 'Single-room supplement (if booking a single room)',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant les repas',
                        1 => 'Billets supplémentaires en option (intérieur des pyramides, tombes spéciales)',
                        2 => 'Supplément chambre individuelle (si demandé)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'kairo-2-tage-mit-flugzeug' => [
                'price_eur' => 440,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 530,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 480,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 470,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 440,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kleinkinder (< 2 J.) auf Anfrage',
                        'en' => 'Infants (< 2 yrs) on request',
                        'fr' => 'Bébés (< 2 ans) sur demande',
                    ],
                    'half_label' => [
                        'de' => 'Kinderpreise inkl. Flug auf Anfrage',
                        'en' => 'Child rates incl. flight on request',
                        'fr' => 'Tarifs enfants vol inclus sur demande',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Besichtigung der Pyramiden von innen (optional, ca. 1.500 EGP)',
                        2 => 'Kamel- oder Pferderitt an den Pyramiden (optional)',
                        3 => 'Kurze Nilbootsfahrt (optional, ca. 600 EGP)',
                        4 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Entrance inside a pyramid (optional, approx. 1,500 EGP)',
                        2 => 'Camel or horse ride at the pyramids (optional)',
                        3 => 'Short Nile boat ride (optional, approx. 600 EGP)',
                        4 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Entrée à l’intérieur d’une pyramide (en option, env. 1 500 EGP)',
                        2 => 'Balade à dos de chameau ou à cheval (en option)',
                        3 => 'Courte promenade en bateau sur le Nil (en option, env. 600 EGP)',
                        4 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'luxor-2-tage-privat' => [
                'price_eur' => 225,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 300,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 275,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 250,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 225,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            '3-tage-luxor-dendera-abydos' => [
                'price_eur' => 375,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 454,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-4 Personen — Privater Mini-Bus',
                            'en' => '3-4 persons — Private minibus',
                            'fr' => '3-4 personnes — Minibus privé',
                        ],
                        'price_eur' => 425,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '5-6 Personen — Privater Mini-Bus',
                            'en' => '5-6 persons — Private minibus',
                            'fr' => '5-6 personnes — Minibus privé',
                        ],
                        'price_eur' => 400,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '7-8 Personen — Privater Mini-Bus',
                            'en' => '7-8 persons — Private minibus',
                            'fr' => '7-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 375,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'dendera-halber-tag' => [
                'price_eur' => 90,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Personen — Privater PKW',
                            'en' => '2 persons — Private car',
                            'fr' => '2 personnes — Voiture privée',
                        ],
                        'price_eur' => 120,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3-5 Personen — Privater Mini-Bus',
                            'en' => '3-5 persons — Private minibus',
                            'fr' => '3-5 personnes — Minibus privé',
                        ],
                        'price_eur' => 100,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen — Privater Mini-Bus',
                            'en' => '6-8 persons — Private minibus',
                            'fr' => '6-8 personnes — Minibus privé',
                        ],
                        'price_eur' => 90,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
                'duration' => [
                    'de' => 'Halbtagestour (ca. 7 Std.)',
                    'en' => 'Half day (approx. 7 hrs)',
                    'fr' => 'Demi-journée (env. 7 h)',
                ],
                'pickup' => [
                    'de' => 'Abholung ca. 06:00 Uhr · Täglich',
                    'en' => 'Pick-up approx. 06:00 · Daily',
                    'fr' => 'Départ vers 06h00 · Tous les jours',
                ],
            ],
            'assuan-1-tag-und-2-tage-abu-simbel' => [
                'price_eur' => 256,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Tage Assuan & Abu Simbel · 2 Personen — Privater PKW',
                            'en' => '2 Days Aswan & Abu Simbel · 2 persons — Private car',
                            'fr' => '2 jours Assouan & Abou Simbel · 2 personnes — Voiture privée',
                        ],
                        'price_eur' => 456,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '2 Tage Assuan & Abu Simbel · 3–4 Personen — Mini-Bus',
                            'en' => '2 Days Aswan & Abu Simbel · 3–4 persons — Minibus',
                            'fr' => '2 jours Assouan & Abou Simbel · 3–4 personnes — Minibus',
                        ],
                        'price_eur' => 432,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '2 Tage Assuan & Abu Simbel · 5–6 Personen — Mini-Bus',
                            'en' => '2 Days Aswan & Abu Simbel · 5–6 persons — Minibus',
                            'fr' => '2 jours Assouan & Abou Simbel · 5–6 personnes — Minibus',
                        ],
                        'price_eur' => 327,
                        'highlight' => false,
                    ],
                    3 => [
                        'label' => [
                            'de' => '2 Tage Assuan & Abu Simbel · 7–8 Personen — Mini-Bus',
                            'en' => '2 Days Aswan & Abu Simbel · 7–8 persons — Minibus',
                            'fr' => '2 jours Assouan & Abou Simbel · 7–8 personnes — Minibus',
                        ],
                        'price_eur' => 256,
                        'highlight' => true,
                    ],
                    4 => [
                        'label' => [
                            'de' => '1 Tag Assuan privat (ab 2–8 Personen)',
                            'en' => '1 Day Aswan private (2–8 persons)',
                            'fr' => '1 jour Assouan privé (2–8 personnes)',
                        ],
                        'price_eur' => null,
                        'price_text' => [
                            'de' => 'Auf Anfrage',
                            'en' => 'On request',
                            'fr' => 'Sur demande',
                        ],
                        'highlight' => false,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zum Mittagessen',
                        1 => 'Optionale Sondertickets (z. B. Grab des Tutanchamun oder Nefertari)',
                        2 => 'Optionale Felukenfahrt / Bananeninsel auf dem Nil',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks during lunch',
                        1 => 'Optional special tomb tickets (e.g. Tutankhamun or Nefertari)',
                        2 => 'Optional Nile felucca / Banana Island boat ride',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant le déjeuner',
                        1 => 'Billets spéciaux en option (ex. tombe de Toutânkhamon ou Néfertari)',
                        2 => 'Promenade en felouque / Île aux Bananes sur le Nil (en option)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass / Ausweiskopie mitnehmen',
                        1 => 'Bequeme Schuhe, Sonnenschutz, Sonnenbrille & Kopfbedeckung',
                        2 => 'Frühstückspaket am Vortag an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld für Getränke beim Mittagessen & optionale Extras',
                        4 => 'Genaue Abholzeit wird 1 Tag vorab per WhatsApp bestätigt',
                    ],
                    'en' => [
                        0 => 'Bring your passport or passport copy',
                        1 => 'Comfortable walking shoes, sunscreen, sunglasses & sun hat',
                        2 => 'Order a breakfast box at your hotel reception the evening before',
                        3 => 'Bring cash for lunch drinks & optional extras',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day prior',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport ou une copie',
                        1 => 'Chaussures confortables, crème solaire, lunettes de soleil & chapeau',
                        2 => 'Commandez un panier petit-déjeuner à la réception la veille',
                        3 => 'Prévoyez des espèces pour les boissons du déjeuner & options',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
            'schnorchelausflug-hurghada-ganztag' => [
                'price_eur' => 50,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '1 Person',
                            'en' => '1 person',
                            'fr' => '1 personne',
                        ],
                        'price_eur' => 50,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
            ],
            'el-gouna-bbq-bootstour' => [
                'price_eur' => 55,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => 'ab 2 Personen',
                            'en' => 'from 2 persons',
                            'fr' => 'dès 2 personnes',
                        ],
                        'price_eur' => 55,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Persönliche Ausgaben & freiwillige Trinkgelder für die Bootscrew',
                        1 => 'Optionale Unterwasserfotos / -videos',
                        2 => 'Optionaler Schnuppertauchgang / Tauchen (auf Anfrage)',
                    ],
                    'en' => [
                        0 => 'Personal expenses & optional tips for the boat crew',
                        1 => 'Optional underwater photos / videos',
                        2 => 'Optional intro dive / scuba diving (on request)',
                    ],
                    'fr' => [
                        0 => 'Dépenses personnelles & pourboires facultatifs pour l’équipage',
                        1 => 'Photos / vidéos sous-marines en option',
                        2 => 'Baptême de plongée / plongée en option (sur demande)',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Badekleidung, Handtuch, Sonnencreme (hoher LSF) & Sonnenbrille mitbringen',
                        1 => 'Schnorchelausrüstung stellen wir kostenlos — eigene Maske darf gern mitgebracht werden',
                        2 => 'Leichte Jacke / Windbreaker für die Rückfahrt auf dem Meer (besonders Herbst/Winter)',
                        3 => 'Unterwasserkamera oder wasserdichte Handyhülle empfehlenswert',
                    ],
                    'en' => [
                        0 => 'Bring swimwear, beach towel, high-SPF sunscreen & sunglasses',
                        1 => 'Snorkeling gear is provided free of charge — you are welcome to bring your own mask',
                        2 => 'Light jacket or windbreaker for the boat ride back (especially autumn/winter)',
                        3 => 'Underwater camera or waterproof phone pouch recommended',
                    ],
                    'fr' => [
                        0 => 'Apportez maillot de bain, serviette, crème solaire haute protection & lunettes de soleil',
                        1 => 'Équipement de snorkeling fourni gratuitement — vous pouvez apporter votre propre masque',
                        2 => 'Veste légère ou coupe-vent pour le retour en bateau (surtout automne/hiver)',
                        3 => 'Caméra sous-marine ou pochette étanche recommandée',
                    ],
                ],
            ],
            'reiten-wueste-und-meer' => [
                'price_eur' => 39,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2 Stunden am Strand & Wüste',
                            'en' => '2 hours beach & desert',
                            'fr' => '2 h plage & désert',
                        ],
                        'price_eur' => 39,
                        'highlight' => true,
                    ],
                    1 => [
                        'label' => [
                            'de' => '3 Stunden am Strand & Wüste',
                            'en' => '3 hours beach & desert',
                            'fr' => '3 h plage & désert',
                        ],
                        'price_eur' => 59,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '3 Stunden am Strand & Wüste & Schwimmen mit den Pferden',
                            'en' => '3 hours beach, desert & swimming with horses',
                            'fr' => '3 h plage, désert & baignade à cheval',
                        ],
                        'price_eur' => 64,
                        'highlight' => false,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Beduinen-Tuch (Arafat-Schal) & Staubbrille (vor Ort günstig erhältlich)',
                        1 => 'Optionale Fotos / Videos während der Safari',
                        2 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Desert scarf (shemagh) & dust goggles (available locally for a small fee)',
                        1 => 'Optional safari photos / videos',
                        2 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Foulard du désert (chèche) & lunettes anti-poussière (disponibles sur place)',
                        1 => 'Photos / vidéos du safari en option',
                        2 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Feste, geschlossene Schuhe (Turnschuhe) & bequeme Kleidung, die etwas Staub verträgt',
                        1 => 'Sonnenbrille & Beduinen-Tuch gegen Wüstensand empfehlenswert',
                        2 => 'Sonnenschutz & im Winter eine leichte Jacke für den Abend in der Wüste',
                        3 => 'Kamera / Smartphone für unvergessliche Wüsten- & Sonnenuntergangsfotos',
                    ],
                    'en' => [
                        0 => 'Closed-toe comfortable shoes (sneakers) & casual clothes suitable for desert dust',
                        1 => 'Sunglasses & desert scarf recommended against sand',
                        2 => 'Sunscreen & a light jacket for desert evenings in winter',
                        3 => 'Camera / smartphone for unforgettable desert & sunset photos',
                    ],
                    'fr' => [
                        0 => 'Chaussures fermées confortables (baskets) & tenue décontractée adaptée à la poussière',
                        1 => 'Lunettes de soleil & foulard recommandés contre le sable',
                        2 => 'Crème solaire & veste légère pour les soirées fraîches en hiver',
                        3 => 'Appareil photo / smartphone pour les panoramas du désert',
                    ],
                ],
            ],
            'rundreise-7-tage-nordaegypten' => [
                'price_eur' => 760,
                'price_tiers' => [
                    0 => [
                        'label' => [
                            'de' => '2-3 Personen',
                            'en' => '2-3 persons',
                            'fr' => '2-3 personnes',
                        ],
                        'price_eur' => 860,
                        'highlight' => false,
                    ],
                    1 => [
                        'label' => [
                            'de' => '4-5 Personen',
                            'en' => '4-5 persons',
                            'fr' => '4-5 personnes',
                        ],
                        'price_eur' => 810,
                        'highlight' => false,
                    ],
                    2 => [
                        'label' => [
                            'de' => '6-8 Personen',
                            'en' => '6-8 persons',
                            'fr' => '6-8 personnes',
                        ],
                        'price_eur' => 760,
                        'highlight' => true,
                    ],
                ],
                'child_policy' => [
                    'free_label' => [
                        'de' => 'Kinder unter 6 J. frei',
                        'en' => 'Children under 6 free',
                        'fr' => 'Enfants < 6 ans gratuits',
                    ],
                    'half_label' => [
                        'de' => '6–12 Jahre halber Preis',
                        'en' => '6–12 years half price',
                        'fr' => '6–12 ans demi-tarif',
                    ],
                ],
                'pickup_note' => [
                    'de' => 'Abholung ab Hurghada inklusive; für El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam geringer Transfer-Aufpreis je nach Lage.',
                    'en' => 'Pick-up included from Hurghada; small transfer supplement for El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam depending on location.',
                    'fr' => 'Prise en charge incluse depuis Hurghada ; léger supplément de transfert selon la zone (El Gouna, Makadi Bay, Sahl Hasheesh, Soma Bay, Safaga, El Quseir & Marsa Alam).',
                ],
                'exclusions' => [
                    'de' => [
                        0 => 'Getränke zu den Mahlzeiten',
                        1 => 'Optionale Zusatztickets (z. B. Pyramiden-Innenbesichtigung, Sondertickets)',
                        2 => 'Einzelzimmerzuschlag (bei Buchung eines Einzelzimmers)',
                        3 => 'Persönliche Ausgaben & freiwillige Trinkgelder',
                    ],
                    'en' => [
                        0 => 'Drinks with meals',
                        1 => 'Optional extra tickets (e.g. inside the Great Pyramid, special tombs)',
                        2 => 'Single-room supplement (if booking a single room)',
                        3 => 'Personal expenses & optional tips',
                    ],
                    'fr' => [
                        0 => 'Boissons pendant les repas',
                        1 => 'Billets supplémentaires en option (intérieur des pyramides, tombes spéciales)',
                        2 => 'Supplément chambre individuelle (si demandé)',
                        3 => 'Dépenses personnelles & pourboires facultatifs',
                    ],
                ],
                'good_to_know' => [
                    'de' => [
                        0 => 'Reisepass oder Passkopie unbedingt mitnehmen (für Kontrollpunkte / Inlandsflug Originalpass)',
                        1 => 'Bequeme Schuhe, Sonnenbrille, Kopfbedeckung & leichte Jacke für den klimatisierten Bus',
                        2 => 'Frühstückspaket (Lunchbox) & Weckruf am Vortag kostenlos an der Hotelrezeption bestellen',
                        3 => 'Etwas Bargeld (EUR / USD / EGP) für optionale Extras, Getränke & Trinkgelder',
                        4 => 'Genaue Abholzeit erhalten Sie 1 Tag vor Ausflug per WhatsApp',
                    ],
                    'en' => [
                        0 => 'Bring your passport (original passport mandatory for flights; copy/photo sufficient for road trips)',
                        1 => 'Comfortable walking shoes, sunglasses, sun hat & light jacket for the A/C vehicle',
                        2 => 'Order a free breakfast box & wake-up call at your hotel reception the evening before',
                        3 => 'Bring cash (EUR / USD / EGP) for optional extras, drinks & tips',
                        4 => 'Exact hotel pick-up time is confirmed via WhatsApp 1 day before departure',
                    ],
                    'fr' => [
                        0 => 'Emportez votre passeport (original obligatoire pour les vols ; copie suffisante par la route)',
                        1 => 'Chaussures confortables, lunettes de soleil, chapeau & veste légère pour le véhicule climatisé',
                        2 => 'Commandez gratuitement un panier petit-déjeuner à la réception de votre hôtel la veille',
                        3 => 'Prévoyez des espèces (EUR / USD / EGP) pour les options, boissons & pourboires',
                        4 => 'L’heure exacte de prise en charge est confirmée par WhatsApp la veille',
                    ],
                ],
            ],
        ];
    }
}
