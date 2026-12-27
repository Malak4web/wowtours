<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\Review;
use App\Models\TransferRoute;
use Illuminate\Database\Seeder;

class DestinationsAndGuidesSeeder extends Seeder
{
    public function run(): void
    {
        Destination::query()->delete();
        TransferRoute::query()->delete();
        Review::query()->delete();
        Faq::query()->delete();
        Guide::query()->delete();

        $destinations = [
            [
                'slug' => 'hurghada',
                'sort_order' => 1,
                'image' => '/assets/images/w/WowTour-12-paradise-island-reef.webp',
                'name' => ['de' => 'Hurghada', 'en' => 'Hurghada', 'fr' => 'Hurghada'],
                'tagline' => ['de' => 'Zentrale Basis für Kultur-, Insel- & Wüstenausflüge', 'en' => 'Central hub for culture, islands & desert safaris', 'fr' => 'Point de départ central pour la culture, les îles et le désert'],
                'description' => ['de' => 'Ab allen Hotels in Hurghada holen wir Sie pünktlich direkt an der Lobby ab — für private Ausflüge nach Kairo, Luxor, Dendera, Paradise Island, Delfin-Touren und Quad-Safaris.', 'en' => 'Direct lobby pick-up from every hotel in Hurghada for private trips to Cairo, Luxor, Dendera, Paradise Island, dolphin tours, and desert quad safaris.', 'fr' => 'Prise en charge directe dans le hall de tous les hôtels d’Hurghada pour des excursions privées au Caire, à Louxor, Dendérah, Paradise Island, des sorties dauphins et des safaris en quad.'],
                'transfer_time' => ['de' => '15 – 25 Min. ab HRG', 'en' => '15 – 25 min from HRG', 'fr' => '15 – 25 min depuis HRG'],
                'transfer_from_eur' => 15,
                'highlights' => [
                    'de' => ['Direkte Bootsabfahrt zu Paradise Island & Dolphin House', 'Inlandsflug nach Kairo in 60 Minuten', 'Private Stadtrundfahrt ohne Kaffeefahrt ab 25 €'],
                    'en' => ['Direct boat departures to Paradise Island & Dolphin House', '60-minute domestic flights to Cairo', 'Private city tour without shopping stops from €25'],
                    'fr' => ['Départs directs en bateau vers Paradise Island et Dolphin House', 'Vols intérieurs vers Le Caire en 60 minutes', 'Visite privée de la ville sans arrêts shopping dès 25 €'],
                ],
            ],
            [
                'slug' => 'el-gouna',
                'sort_order' => 2,
                'image' => '/assets/images/w/WowTour-06-red-sea-boat.webp',
                'name' => ['de' => 'El Gouna', 'en' => 'El Gouna', 'fr' => 'El Gouna'],
                'tagline' => ['de' => 'Die stilvolle Lagunenstadt nördlich von Hurghada', 'en' => 'The tranquil lagoon town north of Hurghada', 'fr' => 'L’élégante ville lagunaire au nord d’Hurghada'],
                'description' => ['de' => 'Kurze Wege nach Kairo und zu den Koptischen Klöstern sowie private Bootstouren und Lagunenfahrten ab Ihrem Hotel oder Ihrer Villa in El Gouna.', 'en' => 'Shorter drives north to Cairo and the Coptic Monasteries plus private reef boats and lagoon tours directly from your El Gouna hotel or villa.', 'fr' => 'Trajets plus courts vers Le Caire et les monastères coptes, ainsi que sorties privées en bateau sur les récifs et croisières dans les lagunes directement depuis votre hôtel ou villa à El Gouna.'],
                'transfer_time' => ['de' => '35 – 45 Min. ab HRG', 'en' => '35 – 45 min from HRG', 'fr' => '35 – 45 min depuis HRG'],
                'transfer_from_eur' => 20,
                'highlights' => [
                    'de' => ['Direkter Privattransfer vom Flughafen HRG ab 20 €', 'Kürzere Fahrzeit nach Kairo & St. Antonius/Paulus', 'Private El Gouna Lagunen- & Marina-Tour ab 59 €'],
                    'en' => ['Direct private airport transfer from €20', 'Shorter drive north to Cairo & Coptic Monasteries', 'Private El Gouna lagoon & marina tour from €59'],
                    'fr' => ['Transfert privé direct depuis l’aéroport HRG dès 20 €', 'Trajet plus court vers Le Caire et les monastères coptes', 'Visite privée des lagunes et de la marina d’El Gouna dès 59 €'],
                ],
            ],
            [
                'slug' => 'sahl-hasheesh',
                'sort_order' => 3,
                'image' => '/assets/images/w/WowTour-12-paradise-island-reef.webp',
                'name' => ['de' => 'Sahl Hasheesh', 'en' => 'Sahl Hasheesh', 'fr' => 'Sahl Hasheesh'],
                'tagline' => ['de' => 'Weite Bucht & ruhige Resorts südlich von Hurghada', 'en' => 'Wide golden bay & serene resorts south of Hurghada', 'fr' => 'Grande baie dorée et complexes paisibles au sud d’Hurghada'],
                'description' => ['de' => 'Alle unsere Kultur-, Schnorchel- und Wüstenausflüge sowie direkte Flughafentransfers starten pünktlich direkt an Ihrer Hotellobby in Sahl Hasheesh.', 'en' => 'All culture, snorkeling, and desert excursions plus direct airport transfers depart punctually from your hotel lobby in Sahl Hasheesh.', 'fr' => 'Toutes nos excursions culturelles, sorties snorkeling, safaris dans le désert et transferts directs aéroport partent ponctuellement depuis le hall de votre hôtel à Sahl Hasheesh.'],
                'transfer_time' => ['de' => '25 – 35 Min. ab HRG', 'en' => '25 – 35 min from HRG', 'fr' => '25 – 35 min depuis HRG'],
                'transfer_from_eur' => 20,
                'highlights' => [
                    'de' => ['Flughafentransfer HRG ↔ Sahl Hasheesh ab 20 €', 'Schneller Zugang zu Sharm El Naga & Makadi Riffen', 'Alle Privattouren nach Luxor & Kairo ab Lobby'],
                    'en' => ['HRG Airport transfer from €20', 'Quick access to Sharm El Naga & Red Sea reefs', 'All private Luxor & Cairo tours from your lobby'],
                    'fr' => ['Transfert aéroport HRG ↔ Sahl Hasheesh dès 20 €', 'Accès rapide à Sharm El Naga et aux récifs de la mer Rouge', 'Toutes les excursions privées à Louxor et au Caire depuis votre hall'],
                ],
            ],
            [
                'slug' => 'makadi-bay',
                'sort_order' => 4,
                'image' => '/assets/images/w/WowTour-08-hospitality-karkadeh.webp',
                'name' => ['de' => 'Makadi Bay', 'en' => 'Makadi Bay', 'fr' => 'Makadi Bay'],
                'tagline' => ['de' => 'Unser Heimatstandort am Roten Meer', 'en' => 'Our home base on the Red Sea', 'fr' => 'Notre port d’attache sur la mer Rouge'],
                'description' => ['de' => 'Mit unserem Büro direkt im Makadi Resort sind wir für alle Gäste in Makadi Bay besonders schnell persönlich vor Ort — ideal für Familienausflüge, Luxor, Dendera und Schnorcheln.', 'en' => 'With our office right in Makadi Bay, we are minutes away from every resort — ideal for family snorkeling, Luxor, Dendera, and private airport transfers.', 'fr' => 'Avec notre bureau situé directement à Makadi Bay, nous sommes à quelques minutes de chaque complexe — idéal pour les familles, le snorkeling, Louxor, Dendérah et les transferts privés.'],
                'transfer_time' => ['de' => '35 – 45 Min. ab HRG', 'en' => '35 – 45 min from HRG', 'fr' => '35 – 45 min depuis HRG'],
                'transfer_from_eur' => 20,
                'highlights' => [
                    'de' => ['Direkter Firmensitz vor Ort (16 Makadi Resort)', 'Perfekte Lage für Luxor, Dendera & Sharm El Naga', 'Privater Flughafentransfer ab 20 €'],
                    'en' => ['Local Wow Tour office right in Makadi Bay', 'Ideal position for Luxor, Dendera & Sharm El Naga', 'Private airport transfer from €20'],
                    'fr' => ['Bureau local Wow Tour directement à Makadi Bay (16 Makadi Resort)', 'Emplacement idéal pour Louxor, Dendérah et Sharm El Naga', 'Transfert privé aéroport dès 20 €'],
                ],
            ],
            [
                'slug' => 'soma-bay',
                'sort_order' => 5,
                'image' => '/assets/images/w/WowTour-06-red-sea-boat.webp',
                'name' => ['de' => 'Soma Bay', 'en' => 'Soma Bay', 'fr' => 'Soma Bay'],
                'tagline' => ['de' => 'Exklusive Halbinsel mit kristallklarem Wasser', 'en' => 'Exclusive peninsula with crystal-clear waters', 'fr' => 'Péninsule exclusive aux eaux cristallines'],
                'description' => ['de' => 'Perfekt gelegen für kürzere Anfahrten nach Luxor, Dendera und Abydos sowie zur traumhaften Sandbank-Insel Utopia bei Safaga.', 'en' => 'Ideally situated for shorter drives to Luxor, Dendera, and Abydos as well as Utopia Island sandbank near Safaga.', 'fr' => 'Idéalement située pour des trajets plus courts vers Louxor, Dendérah et Abydos, ainsi que vers le banc de sable paradisiaque d’Utopia Island près de Safaga.'],
                'transfer_time' => ['de' => '45 – 55 Min. ab HRG', 'en' => '45 – 55 min from HRG', 'fr' => '45 – 55 min depuis HRG'],
                'transfer_from_eur' => 25,
                'highlights' => [
                    'de' => ['Direkte Nähe zu Utopia Island & Sharm El Naga', 'Verkürzte Fahrzeit nach Luxor & Dendera', 'Privater Flughafentransfer ab 25 €'],
                    'en' => ['Close proximity to Utopia Island & Sharm El Naga', 'Shorter drive to Luxor & Dendera', 'Private airport transfer from €25'],
                    'fr' => ['Proximité immédiate d’Utopia Island et de Sharm El Naga', 'Temps de trajet réduit vers Louxor et Dendérah', 'Transfert privé aéroport dès 25 €'],
                ],
            ],
            [
                'slug' => 'safaga-hafen',
                'sort_order' => 6,
                'image' => '/assets/images/w/WowTour-04-karnak-luxor.webp',
                'name' => ['de' => 'Safaga & Hafen', 'en' => 'Safaga & Cruise Port', 'fr' => 'Safaga & Port de croisière'],
                'tagline' => ['de' => 'Landausflüge für Kreuzfahrtgäste & Hotels in Safaga', 'en' => 'Shore excursions for cruise guests & Safaga hotels', 'fr' => 'Excursions à terre pour les croisiéristes et hôtels de Safaga'],
                'description' => ['de' => 'Spezialisierte private Landausflüge direkt ab Safaga Hafen mit pünktlicher Rückkehr-Garantie zum Schiff — nach Luxor, Dendera oder zur Insel Utopia.', 'en' => 'Dedicated private shore excursions directly from Safaga Cruise Port with guaranteed on-time return to your ship — to Luxor, Dendera, or Utopia Island.', 'fr' => 'Excursions privées dédiées directement depuis le port de croisière de Safaga avec garantie de retour ponctuel au navire — vers Louxor, Dendérah ou Utopia Island.'],
                'transfer_time' => ['de' => '50 – 60 Min. ab HRG', 'en' => '50 – 60 min from HRG', 'fr' => '50 – 60 min depuis HRG'],
                'transfer_from_eur' => 25,
                'highlights' => [
                    'de' => ['Abholung direkt am Hafenausgang Safaga', 'Pünktliche Rückkehr-Garantie zu Ihrem Kreuzfahrtschiff', 'Kürzeste Anfahrt nach Luxor & Dendera'],
                    'en' => ['Direct pick-up at Safaga Port gate', 'Guaranteed on-time return to your cruise ship', 'Shortest Red Sea drive to Luxor & Dendera'],
                    'fr' => ['Prise en charge directe à la sortie du port de Safaga', 'Garantie de retour ponctuel à votre navire de croisière', 'Trajet le plus court depuis la mer Rouge vers Louxor et Dendérah'],
                ],
            ],
            [
                'slug' => 'el-quseir',
                'sort_order' => 7,
                'image' => '/assets/images/w/WowTour-11-dendera-hathor-temple.webp',
                'name' => ['de' => 'El Quseir', 'en' => 'El Quseir', 'fr' => 'El Quseir'],
                'tagline' => ['de' => 'Historische Hafenstadt & unberührte Hausriffe', 'en' => 'Historic coastal town & pristine house reefs', 'fr' => 'Ville côtière historique et récifs préservés'],
                'description' => ['de' => 'Privater Transfer ab Flughafen Hurghada (ab 50 €) sowie maßgeschneiderte Kulturausflüge nach Luxor, Dendera, Assuan und Abu Dabab direkt ab El Quseir.', 'en' => 'Private Hurghada Airport transfers (from €50) and custom private excursions to Luxor, Dendera, Aswan, and Abu Dabab from El Quseir.', 'fr' => 'Transferts privés depuis l’aéroport d’Hurghada (dès 50 €) et excursions privées sur mesure vers Louxor, Dendérah, Assouan et Abu Dabab au départ d’El Quseir.'],
                'transfer_time' => ['de' => 'ca. 95 Min. ab HRG', 'en' => 'Approx. 95 min from HRG', 'fr' => 'Env. 95 min depuis HRG'],
                'transfer_from_eur' => 50,
                'highlights' => [
                    'de' => ['Komfortabler Privattransfer ab Flughafen HRG ab 50 €', 'Bequeme Tagesausflüge nach Luxor & Abu Dabab', 'Persönliche Betreuung ohne Zwischenstopps'],
                    'en' => ['Comfortable private HRG transfer from €50', 'Easy private day trips to Luxor & Abu Dabab', 'Direct service with zero hotel-hopping'],
                    'fr' => ['Transfert privé confortable depuis l’aéroport HRG dès 50 €', 'Excursions privées d’une journée vers Louxor et Abu Dabab', 'Service direct sans arrêts intermédiaires dans d’autres hôtels'],
                ],
            ],
            [
                'slug' => 'marsa-alam',
                'sort_order' => 8,
                'image' => '/assets/images/w/WowTour-10-abu-simbel-aswan.webp',
                'name' => ['de' => 'Marsa Alam', 'en' => 'Marsa Alam', 'fr' => 'Marsa Alam'],
                'tagline' => ['de' => 'Tor zu Abu Dabab, Assuan, Abu Simbel & Luxor', 'en' => 'Gateway to Abu Dabab, Aswan, Abu Simbel & Luxor', 'fr' => 'Porte d’entrée vers Abu Dabab, Assouan, Abou Simbel et Louxor'],
                'description' => ['de' => 'Entdecken Sie ab Marsa Alam nicht nur die Schildkrötenbucht Abu Dabab, sondern auch Assuan (Tagesausflug), Abu Simbel (2 Tage), Luxor und bequeme Transfers ab HRG (ab 60 €).', 'en' => 'From Marsa Alam explore Abu Dabab turtles, Aswan (1 day), Abu Simbel (2 days), Luxor, and direct private transfers from Hurghada Airport (from €60).', 'fr' => 'Depuis Marsa Alam, découvrez la baie aux tortues d’Abu Dabab, Assouan (1 jour), Abou Simbel (2 jours), Louxor, ainsi que nos transferts privés depuis l’aéroport d’Hurghada (dès 60 €).'],
                'transfer_time' => ['de' => 'ca. 3 Std. ab HRG', 'en' => 'Approx. 3 hrs from HRG', 'fr' => 'Env. 3 h depuis HRG'],
                'transfer_from_eur' => 60,
                'highlights' => [
                    'de' => ['Direkter 1-Tagesausflug nach Assuan (ca. 4,5 Std.)', 'Abu Dabab Schildkröten & Dugongs direkt vor der Tür', 'Privattransfer Hurghada ↔ Marsa Alam ab 60 €'],
                    'en' => ['Direct 1-day excursion to Aswan', 'Abu Dabab turtles & dugongs right nearby', 'Private transfer Hurghada ↔ Marsa Alam from €60'],
                    'fr' => ['Excursion directe d’une journée à Assouan (env. 4 h 30)', 'Tortues et dugongs d’Abu Dabab à deux pas', 'Transfert privé Hurghada ↔ Marsa Alam dès 60 €'],
                ],
            ],
            [
                'slug' => 'kairo',
                'sort_order' => 9,
                'image' => '/assets/images/w/WowTour-03-giza-pyramids.webp',
                'name' => ['de' => 'Kairo', 'en' => 'Cairo', 'fr' => 'Le Caire'],
                'tagline' => ['de' => 'Private Ausflüge direkt ab Ihrem Hotel in Kairo', 'en' => 'Private excursions directly from your Cairo hotel', 'fr' => 'Excursions privées directement depuis votre hôtel au Caire'],
                'description' => ['de' => 'Auch wenn Sie direkt in Kairo oder Gizeh übernachten, begleitet Sie unser Team privat zu den Pyramiden, Sakkara, Dahschur, Alexandria, in die Fayoum-Oase oder Weiße Wüste.', 'en' => 'Staying directly in Cairo or Giza? Our private team guides you to the Pyramids, Saqqara, Dahshur, Alexandria, Fayoum Oasis, and the White Desert.', 'fr' => 'Vous séjournez directement au Caire ou à Gizeh ? Notre équipe vous accompagne en privé aux Pyramides, à Saqqarah, Dahchour, Alexandrie, l’oasis du Fayoum et le Désert Blanc.'],
                'transfer_time' => ['de' => 'Ab Hotel in Kairo/Gizeh', 'en' => 'From Cairo/Giza hotels', 'fr' => 'Depuis les hôtels du Caire/Gizeh'],
                'transfer_from_eur' => null,
                'highlights' => [
                    'de' => ['Pyramiden Sakkara, Dahschur & Gizeh ab 95 €', 'Kairo à la carte nach Ihren Wünschen ab 95 €', 'Tages- & Mehrtagesausflüge nach Alexandria & Weiße Wüste'],
                    'en' => ['Saqqara, Dahshur & Giza Pyramids from €95', 'Custom Cairo À la Carte from €95', 'Day & multi-day trips to Alexandria & White Desert'],
                    'fr' => ['Pyramides de Saqqarah, Dahchour et Gizeh dès 95 €', 'Le Caire à la carte selon vos envies dès 95 €', 'Excursions d’un ou plusieurs jours à Alexandrie et dans le Désert Blanc'],
                ],
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create($dest);
        }

        // Exact Airport Transfers from wow-tour.de/flughafentransfer/
        $transfers = [
            ['slug' => 'hrg', 'sort_order' => 1, 'region' => ['de' => 'Hurghada Hotels', 'en' => 'Hurghada Hotels', 'fr' => 'Hôtels d’Hurghada'], 'drive_time' => ['de' => '15 – 25 Min.', 'en' => '15 – 25 min', 'fr' => '15 – 25 min'], 'one_way_eur' => 15, 'round_trip_eur' => 30],
            ['slug' => 'gouna', 'sort_order' => 2, 'region' => ['de' => 'El Gouna', 'en' => 'El Gouna', 'fr' => 'El Gouna'], 'drive_time' => ['de' => '35 – 45 Min.', 'en' => '35 – 45 min', 'fr' => '35 – 45 min'], 'one_way_eur' => 20, 'round_trip_eur' => 40],
            ['slug' => 'sahl', 'sort_order' => 3, 'region' => ['de' => 'Sahl Hasheesh', 'en' => 'Sahl Hasheesh', 'fr' => 'Sahl Hasheesh'], 'drive_time' => ['de' => '25 – 35 Min.', 'en' => '25 – 35 min', 'fr' => '25 – 35 min'], 'one_way_eur' => 20, 'round_trip_eur' => 40],
            ['slug' => 'makadi', 'sort_order' => 4, 'region' => ['de' => 'Makadi Bay', 'en' => 'Makadi Bay', 'fr' => 'Makadi Bay'], 'drive_time' => ['de' => '35 – 45 Min.', 'en' => '35 – 45 min', 'fr' => '35 – 45 min'], 'one_way_eur' => 20, 'round_trip_eur' => 40],
            ['slug' => 'soma', 'sort_order' => 5, 'region' => ['de' => 'Soma Bay', 'en' => 'Soma Bay', 'fr' => 'Soma Bay'], 'drive_time' => ['de' => '45 – 55 Min.', 'en' => '45 – 55 min', 'fr' => '45 – 55 min'], 'one_way_eur' => 25, 'round_trip_eur' => 50],
            ['slug' => 'safaga', 'sort_order' => 6, 'region' => ['de' => 'Safaga', 'en' => 'Safaga', 'fr' => 'Safaga'], 'drive_time' => ['de' => '50 – 60 Min.', 'en' => '50 – 60 min', 'fr' => '50 – 60 min'], 'one_way_eur' => 25, 'round_trip_eur' => 50],
            ['slug' => 'quseir', 'sort_order' => 7, 'region' => ['de' => 'El Quseir', 'en' => 'El Quseir', 'fr' => 'El Quseir'], 'drive_time' => ['de' => 'ca. 95 Min.', 'en' => 'Approx. 95 min', 'fr' => 'Env. 95 min'], 'one_way_eur' => 50, 'round_trip_eur' => 100],
            ['slug' => 'marsa', 'sort_order' => 8, 'region' => ['de' => 'Marsa Alam', 'en' => 'Marsa Alam', 'fr' => 'Marsa Alam'], 'drive_time' => ['de' => 'ca. 3 Std.', 'en' => 'Approx. 3 hrs', 'fr' => 'Env. 3 h'], 'one_way_eur' => 60, 'round_trip_eur' => 120],
        ];

        foreach ($transfers as $t) {
            TransferRoute::create($t);
        }

        // 8 Real Guest Reviews directly from wow-tour.de/gaestebuch/
        $reviews = [
            [
                'author' => 'Katrin Kambach',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Kairo Kleingruppe (3 Personen)', 'en' => 'Cairo Small Group (3 guests)', 'fr' => 'Le Caire en petit groupe (3 personnes)'],
                'quote' => [
                    'de' => 'Wir haben mit Wow Ausflüge einen unvergesslichen Tag in Kairo erlebt. Super ist, dass die Ausflüge in kleinen Gruppen durchgeführt werden (wir waren nur zu dritt). Ein Lob an das gesamte Team und unseren Reiseleiter Sherif, der perfekt Deutsch spricht.',
                    'en' => 'We experienced an unforgettable day in Cairo with Wow Tour. Travelling in small groups (just three of us) made all the difference. Big praise to the entire team and our guide Sherif, who speaks fluent German.',
                    'fr' => 'Nous avons passé une journée inoubliable au Caire avec Wow Tour. Le fait que les excursions se fassent en petits groupes (nous n’étions que trois) fait toute la différence. Un grand bravo à toute l’équipe et à notre guide Sherif, qui parle parfaitement allemand.',
                ],
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'author' => 'Kerstin & Andrew Zarnekow',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Privater Ausflug nach Luxor', 'en' => 'Private Excursion to Luxor', 'fr' => 'Excursion privée à Louxor'],
                'quote' => [
                    'de' => 'Wir waren mit unserem Guide Awad in Luxor und es war super. Awad ist sehr kompetent, aufmerksam und immer auf unsere Wünsche eingegangen. Auch die Fahrt vom Hotel nach Luxor und zurück war sehr gut organisiert.',
                    'en' => 'We visited Luxor with our guide Awad and it was wonderful. He was knowledgeable, attentive, and always adapted to our wishes. The private drive from our hotel and back was also perfectly organized.',
                    'fr' => 'Nous avons visité Louxor avec notre guide Awad et c’était formidable. Il est très compétent, attentif et s’est toujours adapté à nos envies. Le trajet aller-retour depuis notre hôtel était également parfaitement organisé.',
                ],
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'author' => 'Steffi Basten',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Ausflüge & Privater Transfer', 'en' => 'Excursions & Private Transfer', 'fr' => 'Excursions & Transfert privé'],
                'quote' => [
                    'de' => 'Super nett und stressfrei! Nicht nur Ausflüge, sondern auch Transfers zu weiter entfernten Zielen — ein bisschen Luxus im Vergleich zum Linienbus — sind perfekt organisiert!',
                    'en' => 'Super friendly and stress-free! Not only the excursions, but also transfers to farther destinations are seamlessly organized.',
                    'fr' => 'Très sympathiques et sans aucun stress ! Non seulement les excursions, mais aussi les transferts vers des destinations plus éloignées sont organisés à la perfection.',
                ],
                'rating' => 5,
                'sort_order' => 3,
            ],
            [
                'author' => 'Melanie Weber',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Kairo mit dem Flugzeug', 'en' => 'Cairo by Flight', 'fr' => 'Le Caire en avion'],
                'quote' => [
                    'de' => 'Wir haben Kairo mit dem Flugzeug gebucht. Es war alles perfekt organisiert — vom ersten Kontakt bis zur Rückkehr ins Hotel. Danke für diesen unvergesslichen Tag!',
                    'en' => 'We booked Cairo by flight. Everything was organized to perfection — from the first message until returning to our hotel. Thank you for an unforgettable day!',
                    'fr' => 'Nous avons réservé Le Caire en avion. Tout était organisé à la perfection — du premier contact jusqu’au retour à l’hôtel. Merci pour cette journée inoubliable !',
                ],
                'rating' => 5,
                'sort_order' => 4,
            ],
            [
                'author' => 'Manfred Reitz',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Kairo & Quad-Tour', 'en' => 'Cairo & Quad Tour', 'fr' => 'Le Caire & Safari en quad'],
                'quote' => [
                    'de' => 'Wir haben zwei Ausflüge gebucht: einmal den Tagesausflug nach Kairo und eine Quadtour. Beide Ausflüge waren top — super Organisation und sehr zuverlässiges Team.',
                    'en' => 'We booked two excursions: the Cairo day trip and a quad safari. Both trips were top-notch with great organization and a very reliable team.',
                    'fr' => 'Nous avons réservé deux excursions : la journée au Caire et un safari en quad. Les deux étaient au top — excellente organisation et équipe très fiable.',
                ],
                'rating' => 5,
                'sort_order' => 5,
            ],
            [
                'author' => 'Claudia Jando',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Tagesausflug Kairo & Pyramiden', 'en' => 'Cairo & Pyramids Day Trip', 'fr' => 'Journée au Caire & Pyramides'],
                'quote' => [
                    'de' => 'Tagesausflug nach Kairo und zu den Pyramiden — individuell, privat und super organisiert! Absolut empfehlenswert für alle, die Ägypten in Ruhe genießen möchten.',
                    'en' => 'Day trip to Cairo and the Pyramids — individual, private, and wonderfully organized! Wholeheartedly recommended for anyone wanting to enjoy Egypt calmly.',
                    'fr' => 'Excursion d’une journée au Caire et aux Pyramides — sur mesure, privée et superbement organisée ! Vivement recommandée à tous ceux qui souhaitent découvrir l’Égypte en toute sérénité.',
                ],
                'rating' => 5,
                'sort_order' => 6,
            ],
            [
                'author' => 'Ulrike Koch',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Luxor, Kairo & Quad-Nachmittagstour', 'en' => 'Luxor, Cairo & Afternoon Quad Tour', 'fr' => 'Louxor, Le Caire & Quad l’après-midi'],
                'quote' => [
                    'de' => 'Wir machten mit Wow Ausflüge die Luxor Tour, die Kairo Tour und die Quad Nachmittagstour. Wir waren begeistert — individuell, zuverlässig und absolut stressfrei.',
                    'en' => 'We did the Luxor tour, Cairo tour, and afternoon quad safari with Wow Tour. We were thrilled — individual, reliable, and completely stress-free.',
                    'fr' => 'Nous avons fait avec Wow Tour l’excursion à Louxor, celle au Caire et le safari en quad l’après-midi. Nous avons été ravis — personnalisé, fiable et totalement sans stress.',
                ],
                'rating' => 5,
                'sort_order' => 7,
            ],
            [
                'author' => 'Steffi Eggers',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => '2 Ausflüge ab Hurghada', 'en' => '2 Excursions from Hurghada', 'fr' => '2 excursions depuis Hurghada'],
                'quote' => [
                    'de' => 'Meine Eltern haben zwei Ausflüge über Wow Tour gemacht und waren einfach nur begeistert! Herzliche Betreuung und alles genau wie versprochen.',
                    'en' => 'My parents took two excursions with Wow Tour and were simply delighted! Warm care and everything exactly as promised.',
                    'fr' => 'Mes parents ont effectué deux excursions avec Wow Tour et ont été tout simplement enchantés ! Un accueil chaleureux et tout exactement comme promis.',
                ],
                'rating' => 5,
                'sort_order' => 8,
            ],
            [
                'author' => 'Klaus Klausner',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'fr' => 'Avis vérifié · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Private Jeep-Safari durch die Wüste', 'en' => 'Private Desert Jeep Safari', 'fr' => 'Safari privé en Jeep dans le désert'],
                'quote' => [
                    'de' => 'Super tolle Jeeptour mit Moni heute gemacht. Wir waren sehr zufrieden und begeistert — herzlichen Dank an das gesamte Team!',
                    'en' => 'Had a wonderful Jeep tour with Moni today. We were very satisfied and thrilled — heartfelt thanks to the whole team!',
                    'fr' => 'Superbe sortie en Jeep dans le désert avec Moni aujourd’hui. Nous sommes très satisfaits et ravis — un grand merci à toute l’équipe !',
                ],
                'rating' => 5,
                'sort_order' => 9,
            ],
            [
                'author' => 'Silvia Wiedmer',
                'origin' => ['de' => 'Verifizierte Bewertung · Google', 'en' => 'Verified Review · Google', 'fr' => 'Avis vérifié · Google'],
                'platform' => 'Google',
                'tour_name' => ['de' => 'Kairo & Großes Ägyptisches Museum', 'en' => 'Cairo & Grand Egyptian Museum', 'fr' => 'Le Caire & Grand Musée Égyptien'],
                'quote' => [
                    'de' => 'Wir waren im März in Ägypten und wollten nochmal nach Kairo, hauptsächlich ins neue Museum. Also Ahmed von Wow Tour angeschrieben und gebucht — es war super organisiert und rundum perfekt!',
                    'en' => 'We returned to Egypt in March and wanted to visit Cairo again, especially the new museum. We messaged Ahmed at Wow Tour and booked — superbly organized from start to finish!',
                    'fr' => 'Nous sommes retournés en Égypte en mars pour revoir Le Caire et surtout le nouveau musée. Nous avons écrit à Ahmed de Wow Tour — tout était superbement organisé !',
                ],
                'rating' => 5,
                'sort_order' => 10,
            ],
            [
                'author' => 'Wendelin Bielecki',
                'origin' => ['de' => 'Verifizierte Bewertung · Google', 'en' => 'Verified Review · Google', 'fr' => 'Avis vérifié · Google'],
                'platform' => 'Google',
                'tour_name' => ['de' => '3 Tage Kairo, Schwarze & Weiße Wüste', 'en' => '3 Days Cairo, Black & White Desert', 'fr' => '3 jours Le Caire, Désert Noir & Désert Blanc'],
                'quote' => [
                    'de' => 'Ein unvergesslicher Trip: Kairo, Schwarze Wüste, Kristallwüste und Weiße Wüste — 3 Tage Ägypten mal anders! Abholung am Hotel sehr pünktlich im privaten PKW, absolut professionell.',
                    'en' => 'An unforgettable trip: Cairo, Black Desert, Crystal Mountain, and White Desert — 3 days experiencing a different side of Egypt! Punctual hotel pick-up by private car, completely professional.',
                    'fr' => 'Un voyage inoubliable : Le Caire, Désert Noir, Montagne de Cristal et Désert Blanc — 3 jours pour découvrir une autre facette de l’Égypte ! Prise en charge très ponctuelle en voiture privée.',
                ],
                'rating' => 5,
                'sort_order' => 11,
            ],
            [
                'author' => 'Martin Feiten',
                'origin' => ['de' => 'Verifizierte Bewertung · Google', 'en' => 'Verified Review · Google', 'fr' => 'Avis vérifié · Google'],
                'platform' => 'Google',
                'tour_name' => ['de' => 'Private Quad-Safari durch die Wüste', 'en' => 'Private Desert Quad Safari', 'fr' => 'Safari privé en quad dans le désert'],
                'quote' => [
                    'de' => 'Es war wieder eine Spitzen-Quadtour mit allem was dazu gehört: kleine Gruppe, Getränke, klasse Tourguide und weite Strecke in einer tollen Landschaft. Würde Wow Tour jederzeit weiterempfehlen!',
                    'en' => 'Another top-notch quad tour with everything included: small group, drinks, fantastic guide, and long desert trails through stunning scenery. Would recommend Wow Tour anytime!',
                    'fr' => 'Encore une sortie en quad exceptionnelle : petit groupe, boissons, guide formidable et long parcours dans des paysages magnifiques. Je recommande Wow Tour les yeux fermés !',
                ],
                'rating' => 5,
                'sort_order' => 12,
            ],
            [
                'author' => 'Elke Mayer',
                'origin' => ['de' => 'Verifizierte Bewertung · Google', 'en' => 'Verified Review · Google', 'fr' => 'Avis vérifié · Google'],
                'platform' => 'Google',
                'tour_name' => ['de' => '2-Tages-Privattour nach Kairo', 'en' => '2-Day Private Cairo Tour', 'fr' => 'Circuit privé 2 jours au Caire'],
                'quote' => [
                    'de' => 'Wir haben die 2-Tages-Tour mit dem Auto nach Kairo gemacht. Vor 24 Jahren machten wir fast dieselbe Tour mit einem großen Veranstalter — kurz und knapp: mit Wow Tour ein Unterschied wie Tag und Nacht!',
                    'en' => 'We took the 2-day private car tour to Cairo. 24 years ago we did a similar trip with a big tour operator — in short: with Wow Tour it is a night-and-day difference!',
                    'fr' => 'Nous avons fait le circuit privé de 2 jours au Caire en voiture. Il y a 24 ans nous avions fait presque le même avec un grand voyagiste — en un mot : avec Wow Tour, c’est le jour et la nuit !',
                ],
                'rating' => 5,
                'sort_order' => 13,
            ],
            [
                'author' => 'Gabriele Rustige',
                'origin' => ['de' => 'Verifizierte Bewertung · Google', 'en' => 'Verified Review · Google', 'fr' => 'Avis vérifié · Google'],
                'platform' => 'Google',
                'tour_name' => ['de' => 'Quad-Tour mit Wüsten-Guide', 'en' => 'Guided Desert Quad Tour', 'fr' => 'Excursion quad avec guide'],
                'quote' => [
                    'de' => 'Danke für die tolle Quad-Tour mit Ahmed durch die Wüste — mit spannenden, informativen Stopps über die Geschichte, Tiere und Pflanzen der Wüste. Kein Massenbetrieb, sondern echtes Erlebnis!',
                    'en' => 'Thank you for the amazing quad tour with Ahmed through the desert — with fascinating stops about desert history, wildlife, and flora. No crowds, just an authentic experience!',
                    'fr' => 'Merci pour cette superbe sortie en quad avec Ahmed dans le désert — avec des arrêts passionnants sur l’histoire, la faune et la flore. Zéro tourisme de masse, une vraie expérience !',
                ],
                'rating' => 5,
                'sort_order' => 14,
            ],
            [
                'author' => 'Petra Held',
                'origin' => ['de' => 'Stammgast · Google', 'en' => 'Returning Guest · Google', 'fr' => 'Hôte fidèle · Google'],
                'platform' => 'Google',
                'tour_name' => ['de' => 'Hurghada Stadtrundfahrt & Ausflüge', 'en' => 'Hurghada City Tour & Excursions', 'fr' => 'Visite d’Hurghada & Excursions'],
                'quote' => [
                    'de' => 'Mit Wow Tour einen Ausflug zu erleben ist einfach WOW. Immer individuell und in kleinen Gruppen — ich buche hier schon seit mehreren Jahren, ob Stadtrundfahrt durch Hurghada oder Tagesausflug.',
                    'en' => 'Experiencing an excursion with Wow Tour is simply WOW. Always personal and in small groups — I have been booking with them for years, from Hurghada city tours to full-day trips.',
                    'fr' => 'Faire une excursion avec Wow Tour, c’est tout simplement WOW. Toujours sur mesure et en petits groupes — je réserve chez eux depuis plusieurs années, autant pour Hurghada que pour les grandes journées.',
                ],
                'rating' => 5,
                'sort_order' => 15,
            ],
            [
                'author' => 'Familie Schneider',
                'origin' => ['de' => 'Verifizierte Bewertung · TripAdvisor', 'en' => 'Verified Review · TripAdvisor', 'fr' => 'Avis vérifié · TripAdvisor'],
                'platform' => 'TripAdvisor',
                'tour_name' => ['de' => 'Paradise Insel & Schnorchelausflug', 'en' => 'Paradise Island & Snorkeling Trip', 'fr' => 'Île Paradise & Snorkeling'],
                'quote' => [
                    'de' => 'Traumhafter Tag auf dem Roten Meer ohne überfülltes Partyboot! Pünktliche Abholung in Makadi Bay, klares Wasser, tolle Korallenriffe und null Verkaufsdruck — genau so wünscht man sich Ägypten.',
                    'en' => 'Dreamy day on the Red Sea without a crowded party boat! Punctual pick-up in Makadi Bay, crystal-clear reefs, and zero sales pressure — exactly how Egypt should feel.',
                    'fr' => 'Journée de rêve sur la mer Rouge loin des bateaux bondés ! Prise en charge ponctuelle à Makadi Bay, récifs magnifiques et zéro pression commerciale — exactement l’Égypte qu’on aime.',
                ],
                'rating' => 5,
                'sort_order' => 16,
            ],
        ];

        foreach ($reviews as $r) {
            Review::create($r);
        }

        // FAQs
        $faqs = [
            [
                'slug' => 'faq-shopping',
                'sort_order' => 1,
                'question' => ['de' => 'Gibt es wirklich keine Verkaufsstopps oder Kaffeefahrten?', 'en' => 'Are there truly zero mandatory shopping stops?', 'fr' => 'N’y a-t-il vraiment aucun arrêt shopping obligatoire ?'],
                'answer' => ['de' => 'Ja, das ist unser festes Versprechen. Wir fahren keine Parfümerien, Papyrus-Werkstätten oder Alabaster-Fabriken an — es sei denn, Sie wünschen es ausdrücklich selbst.', 'en' => 'Yes, that is our firm promise. We never take guests to perfume shops, papyrus workshops, or alabaster factories unless you explicitly ask.', 'fr' => 'Oui, c’est notre engagement ferme. Nous ne vous emmenons jamais dans des parfumeries, ateliers de papyrus ou fabriques d’albâtre, sauf si vous en faites expressément la demande.'],
            ],
            [
                'slug' => 'faq-payment',
                'sort_order' => 2,
                'question' => ['de' => 'Wie funktioniert die Buchung und Bezahlung?', 'en' => 'How do booking and payment work?', 'fr' => 'Comment fonctionnent la réservation et le paiement ?'],
                'answer' => ['de' => 'Sie senden uns unverbindlich Ihre Anfrage per Formular, WhatsApp (24/7) oder E-Mail. Unser Team bestätigt Festpreis und Abholzeit schriftlich. Die Bezahlung erfolgt bei Tagesausflügen und Transfers bequem in Bar bei Abholung (EUR, USD oder EGP).', 'en' => 'Send your inquiry via the form, WhatsApp (24/7), or email. Our team confirms your fixed price and pick-up time in writing. Pay comfortably in cash upon pick-up (EUR, USD, or EGP).', 'fr' => 'Envoyez-nous votre demande sans engagement via le formulaire, WhatsApp (24/7) ou par e-mail. Notre équipe confirme par écrit le tarif fixe et l’heure de prise en charge. Pour les excursions d’une journée et les transferts, le paiement s’effectue simplement en espèces lors de la prise en charge (EUR, USD ou EGP).'],
            ],
            [
                'slug' => 'faq-flights',
                'sort_order' => 3,
                'question' => ['de' => 'Was passiert bei Flugverspätungen beim Flughafentransfer?', 'en' => 'What happens if my flight is delayed?', 'fr' => 'Que se passe-t-il en cas de retard de vol pour le transfert aéroport ?'],
                'answer' => ['de' => 'Wir behalten Ihre Flugzeiten aktiv im Blick. Ihr Fahrer wartet pünktlich bei Ihrer tatsächlichen Ankunft mit einem gut lesbaren Namensschild direkt am Ausgang.', 'en' => 'We actively monitor your flight arrival times. Your driver meets you on time at the terminal exit with a clearly printed name sign.', 'fr' => 'Nous suivons activement les horaires de votre vol. Votre chauffeur vous attend ponctuellement à votre arrivée réelle à la sortie du terminal avec une pancarte nominative bien lisible.'],
            ],
            [
                'slug' => 'faq-visa',
                'sort_order' => 4,
                'question' => ['de' => 'Wo bekomme ich am günstigsten das Ägypten-Visum am Flughafen?', 'en' => 'Where is the best place to buy the Egypt airport visa?', 'fr' => 'Où acheter le visa pour l’Égypte au meilleur prix à l’aéroport ?'],
                'answer' => ['de' => 'Direkt am offiziellen Bankschalter vor der Passkontrolle kostet das Visum regulär 25 USD (zahlbar in USD oder Euro) — günstiger als bei vielen Veranstalter-Schaltern.', 'en' => 'Directly at the official bank counter before passport control, the standard tourist visa costs 25 USD (payable in USD or EUR).', 'fr' => 'Directement au guichet bancaire officiel avant le contrôle des passeports, le visa touristique coûte le tarif réglementaire de 25 USD (payable en USD ou en EUR) — moins cher que chez de nombreux tour-opérateurs.'],
            ],
            [
                'slug' => 'faq-kids',
                'sort_order' => 5,
                'question' => ['de' => 'Sind die Ausflüge für Familien mit Kindern geeignet?', 'en' => 'Are the excursions suitable for families with children?', 'fr' => 'Les excursions sont-elles adaptées aux familles avec enfants ?'],
                'answer' => ['de' => 'Sehr gerne — Familien und Stammgäste stehen bei uns im Mittelpunkt. Auf Wunsch stellen wir Kindersitze bereit, passen das Tempo individuell an und bieten faire Kinderermäßigungen.', 'en' => 'Yes — families and repeat guests are at the heart of what we do. On request we provide child seats, adapt the pace, and offer fair children’s rates.', 'fr' => 'Tout à fait — les familles et nos clients fidèles sont au cœur de nos priorités. Sur demande, nous fournissons des sièges enfants, adaptons le rythme individuellement et proposons des tarifs enfants avantageux.'],
            ],
        ];

        foreach ($faqs as $f) {
            Faq::create($f);
        }

        // Guides & Legal Pages migrated from wow-tour.de
        $guides = [
            [
                'slug' => 'aegypten-visum-am-flughafen',
                'type' => 'tip',
                'sort_order' => 1,
                'image' => '/assets/images/w/WowTour-01-hero-desert-sunrise.webp',
                'title' => ['de' => 'Ägypten-Visum am Flughafen Hurghada — Tipps zur Einreise', 'en' => 'Egypt Airport Visa in Hurghada — Arrival Guide', 'fr' => 'Visa pour l’Égypte à l’aéroport d’Hurghada — Guide d’arrivée'],
                'summary' => ['de' => 'Alles Wichtige rund um das Touristenvisum am Flughafen Hurghada: offizieller Bankschalter, Kosten (25 USD), Gültigkeit und schneller Ablauf ohne Wartezeit.', 'en' => 'Everything you need to know about the tourist visa at Hurghada Airport: official bank counter, 25 USD fee, validity, and smooth arrival.', 'fr' => 'Tout ce qu’il faut savoir sur le visa touristique à l’aéroport d’Hurghada : guichet bancaire officiel, tarif (25 USD), validité et arrivée fluide.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Offizieller Bankschalter statt Zwischenhändler', 'body' => 'Gehen Sie nach der Landung direkt zu den offiziellen ägyptischen Bankschaltern (z. B. Banque Misr oder National Bank of Egypt) links vor der Passkontrolle. Dort erhalten Sie die offizielle Visumsmarke zum staatlichen Preis von 25 USD (30 Tage gültig).'],
                        ['heading' => 'Einreisekarte & Reisepass', 'body' => 'Ihr Reisepass muss bei Einreise noch mindestens 6 Monate gültig sein. Füllen Sie die kleine Einreisekarte kurz aus, kleben Sie die Marke ein und passieren Sie die Passkontrolle.'],
                        ['heading' => 'Direkter Empfang durch Ihren Wow Tour Fahrer', 'body' => 'Nach der Gepäckausgabe wartet Ihr persönlicher Fahrer bereits mit Ihrem Namensschild vor dem Terminal — ohne Umwege direkt zu Ihrem Hotel.'],
                    ],
                    'en' => [
                        ['heading' => 'Use the Official Bank Counter', 'body' => 'Upon landing, walk straight to the official Egyptian bank counters (e.g., Banque Misr or National Bank of Egypt) before passport control. The official 30-day visa sticker costs 25 USD.'],
                        ['heading' => 'Passport Validity', 'body' => 'Ensure your passport is valid for at least 6 months from your arrival date.'],
                        ['heading' => 'Direct Meet & Greet', 'body' => 'Right after baggage claim, your Wow Tour driver meets you with a printed name sign and takes you straight to your hotel.'],
                    ],
                    'fr' => [
                        ['heading' => 'Utilisez le guichet bancaire officiel', 'body' => 'Dès votre atterrissage, rendez-vous directement aux guichets officiels des banques égyptiennes (Banque Misr ou National Bank of Egypt) avant le contrôle des passeports. La vignette officielle de visa de 30 jours coûte 25 USD.'],
                        ['heading' => 'Validité du passeport', 'body' => 'Assurez-vous que votre passeport est encore valable au moins 6 mois à compter de votre date d’arrivée.'],
                        ['heading' => 'Accueil direct par votre chauffeur Wow Tour', 'body' => 'Juste après la récupération des bagages, votre chauffeur Wow Tour vous accueille avec une pancarte à votre nom et vous conduit directement à votre hôtel.'],
                    ],
                ],
            ],
            [
                'slug' => 'hurghada-tipps',
                'type' => 'tip',
                'sort_order' => 2,
                'image' => '/assets/images/w/WowTour-08-hospitality-karkadeh.webp',
                'title' => ['de' => 'Hurghada Urlaubstipps — Gut vorbereitet ans Rote Meer', 'en' => 'Hurghada Travel Tips — Prepared for the Red Sea', 'fr' => 'Conseils de voyage à Hurghada — Bien préparer son séjour sur la mer Rouge'],
                'summary' => ['de' => 'Praktische Empfehlungen für Familien und Ägypten-Reisende: beste Reisezeit, Kleidung für Tempel & Wüste, Währung, Trinkgeld und entspanntes Planen.', 'en' => 'Practical advice for families and Egypt travelers: best seasons, what to wear for temples & desert, currency, and stress-free planning.', 'fr' => 'Conseils pratiques pour les familles et les voyageurs en Égypte : meilleures saisons, tenues pour les temples et le désert, devise et organisation sereine.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Beste Reisezeit & Kleidung', 'body' => 'Von Oktober bis Mai herrschen ideale Temperaturen für Kulturausflüge nach Luxor und Kairo. Für Tempel und Wüste empfehlen sich luftige Baumwollkleidung, Sonnenhut, bequeme Schuhe und morgens eine leichte Jacke.'],
                        ['heading' => 'Währung & Zahlung', 'body' => 'In Hurghada und bei unseren Ausflügen können Sie bequem in Euro, US-Dollar oder ägyptischen Pfund bezahlen. Kleine Scheine sind für Trinkgelder sehr hilfreich.'],
                        ['heading' => 'Ausflüge rechtzeitig reservieren', 'body' => 'Besonders für Inlandsflüge nach Kairo, Heißluftballonfahrten in Luxor und private Familienfahrzeuge lohnt sich eine kurze Anfrage per WhatsApp bereits wenige Tage vorab.'],
                    ],
                    'en' => [
                        ['heading' => 'Best Seasons & Packing', 'body' => 'October to May offers ideal weather for Luxor and Cairo. Pack breathable cotton clothing, sun protection, comfortable walking shoes, and a light layer for early mornings.'],
                        ['heading' => 'Currency & Cash', 'body' => 'EUR, USD, and EGP are widely accepted across Hurghada and for all Wow Tour excursions and transfers.'],
                    ],
                    'fr' => [
                        ['heading' => 'Meilleure période & tenues', 'body' => 'D’octobre à mai, les températures sont idéales pour les excursions culturelles à Louxor et au Caire. Prévoyez des vêtements légers en coton, une protection solaire, des chaussures confortables et une petite veste pour le matin.'],
                        ['heading' => 'Devise & paiement', 'body' => 'Les euros (EUR), dollars américains (USD) et livres égyptiennes (EGP) sont largement acceptés à Hurghada ainsi que pour toutes les excursions et transferts Wow Tour.'],
                    ],
                ],
            ],
            [
                'slug' => 'senzo-mall',
                'type' => 'tip',
                'sort_order' => 3,
                'image' => '/assets/images/w/WowTour-09-khan-el-khalili.webp',
                'title' => ['de' => 'Senzo Mall Hurghada — Entspannt einkaufen mit Festpreisen', 'en' => 'Senzo Mall Hurghada — Relaxed Fixed-Price Shopping', 'fr' => 'Senzo Mall Hurghada — Shopping détendu à prix fixes'],
                'summary' => ['de' => 'Das größte moderne Einkaufszentrum im Süden Hurghadas mit Supermarkt, Apotheken, Cafés und Festpreisen — ideal für Familien auf dem Weg zwischen Hurghada und Makadi Bay.', 'en' => 'Hurghada’s largest modern shopping center with supermarket, pharmacies, cafés, and fixed prices — conveniently located between Hurghada and Makadi Bay.', 'fr' => 'Le plus grand centre commercial moderne du sud d’Hurghada, avec supermarché, pharmacies, cafés et prix fixes — idéalement situé entre Hurghada et Makadi Bay.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Einkaufen ohne Handeln', 'body' => 'In der klimatisierten Senzo Mall finden Sie internationale Marken, einen großen Spinneys-Supermarkt, Apotheken mit Festpreisen sowie Cafés und einen Spielbereich für Kinder.'],
                        ['heading' => 'Privater Transfer auf Wunsch', 'body' => 'Auf Wunsch organisieren wir gerne einen entspannten Hin- und Rücktransfer ab Ihrem Hotel in Hurghada, Sahl Hasheesh oder Makadi Bay.'],
                    ],
                    'en' => [
                        ['heading' => 'Fixed-Price Shopping', 'body' => 'Inside air-conditioned Senzo Mall you will find international stores, a large supermarket, fixed-price pharmacies, cafés, and family dining.'],
                    ],
                    'fr' => [
                        ['heading' => 'Shopping à prix fixes', 'body' => 'Dans la galerie climatisée du Senzo Mall, vous trouverez des boutiques internationales, un grand supermarché, des pharmacies à prix fixes, des cafés et des restaurants familiaux sans négociation.'],
                    ],
                ],
            ],
            [
                'slug' => 'impressum',
                'type' => 'legal',
                'sort_order' => 4,
                'image' => null,
                'title' => ['de' => 'Impressum', 'en' => 'Legal Notice (Impressum)', 'fr' => 'Mentions légales (Impressum)'],
                'summary' => ['de' => 'Offizielle Unternehmensangaben von Wow Tour / WOW Ausflüge in Makadi Bay, Ägypten.', 'en' => 'Official company registration details of Wow Tour / WOW Ausflüge in Makadi Bay, Egypt.', 'fr' => 'Informations légales officielles de Wow Tour / WOW Ausflüge à Makadi Bay, Égypte.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Angaben gemäß § 5 TMG', 'body' => "WOW Ausflüge / Wow Tour\n16 Makadi Resort, Makadi Bay, Red Sea, Ägypten\nRegisternr.: 47425 · Steuernr.: 5/11039/555/3/2\nTelefon / WhatsApp (24/7): +20 102 238 8594 · +49 176 87338564 · +20 109 921 1918\nE-Mail: kontakt@wow-tour.de / kontakt@wow-ausfluege.de"],
                        ['heading' => 'Haftung für Inhalte & Links', 'body' => 'Wir bemühen uns, alle Informationen, Programme und Preise auf dieser Website stets aktuell und sorgfältig zu pflegen. Verbindlich für jede Buchung ist stets die individuelle schriftliche Bestätigung per WhatsApp oder E-Mail.'],
                    ],
                    'en' => [
                        ['heading' => 'Company Details', 'body' => "WOW Ausflüge / Wow Tour\n16 Makadi Resort, Makadi Bay, Red Sea, Egypt\nRegistration No.: 47425 · Tax No.: 5/11039/555/3/2\nWhatsApp (24/7): +20 102 238 8594 · +49 176 87338564\nEmail: kontakt@wow-tour.de"],
                    ],
                    'fr' => [
                        ['heading' => 'Coordonnées de l’entreprise', 'body' => "WOW Ausflüge / Wow Tour\n16 Makadi Resort, Makadi Bay, Mer Rouge, Égypte\nN° d’enregistrement : 47425 · N° fiscal : 5/11039/555/3/2\nWhatsApp (24/7) : +20 102 238 8594 · +49 176 87338564\nE-mail : kontakt@wow-tour.de"],
                    ],
                ],
            ],
            [
                'slug' => 'datenschutz',
                'type' => 'legal',
                'sort_order' => 5,
                'image' => null,
                'title' => ['de' => 'Datenschutz', 'en' => 'Privacy Policy', 'fr' => 'Politique de confidentialité'],
                'summary' => ['de' => 'Informationen zur Verarbeitung Ihrer Anfrage- und Buchungsdaten bei Wow Tour.', 'en' => 'How Wow Tour handles your inquiry and booking details.', 'fr' => 'Comment Wow Tour traite vos données de demande et de réservation.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Zweck der Datenverarbeitung', 'body' => 'Wenn Sie uns über das Anfrageformular, per WhatsApp oder per E-Mail kontaktieren, speichern wir Ihre Angaben (Name, Hotel, Wunschdatum, Personenanzahl) ausschließlich zur Bearbeitung Ihrer Anfrage und zur sicheren Durchführung Ihres Ausflugs oder Transfers.'],
                        ['heading' => 'Keine Weitergabe an Dritte', 'body' => 'Ihre Daten werden niemals zu Werbezwecken verkauft oder an unbeteiligte Dritte weitergegeben. Sie können jederzeit Auskunft über Ihre gespeicherten Daten oder deren Löschung per E-Mail an kontakt@wow-tour.de verlangen.'],
                    ],
                    'en' => [
                        ['heading' => 'Use of Your Data', 'body' => 'Details submitted through our inquiry form, WhatsApp, or email are used strictly to prepare your written quote and coordinate your excursion or airport transfer.'],
                        ['heading' => 'No Third-Party Sharing', 'body' => 'We never sell your data or share it with unrelated third parties. You may request deletion anytime via kontakt@wow-tour.de.'],
                    ],
                    'fr' => [
                        ['heading' => 'Utilisation de vos données', 'body' => 'Les informations transmises via notre formulaire de demande, WhatsApp ou par e-mail sont utilisées exclusivement pour préparer votre devis écrit et organiser votre excursion ou transfert aéroport.'],
                        ['heading' => 'Aucune transmission à des tiers', 'body' => 'Nous ne vendons jamais vos données et ne les partageons pas avec des tiers non concernés. Vous pouvez en demander la suppression à tout moment à l’adresse kontakt@wow-tour.de.'],
                    ],
                ],
            ],
        ];

        foreach ($guides as $g) {
            Guide::create($g);
        }
    }
}
