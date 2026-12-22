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
                'name' => ['de' => 'Hurghada', 'en' => 'Hurghada', 'ar' => 'الغردقة'],
                'tagline' => ['de' => 'Zentrale Basis für Kultur-, Insel- & Wüstenausflüge', 'en' => 'Central hub for culture, islands & desert safaris', 'ar' => 'نقطة الانطلاق الرئيسية للرحلات الثقافية والبحرية والسفاري'],
                'description' => ['de' => 'Ab allen Hotels in Hurghada holen wir Sie pünktlich direkt an der Lobby ab — für private Ausflüge nach Kairo, Luxor, Dendera, Paradise Island, Delfin-Touren und Quad-Safaris.', 'en' => 'Direct lobby pick-up from every hotel in Hurghada for private trips to Cairo, Luxor, Dendera, Paradise Island, dolphin tours, and desert quad safaris.', 'ar' => 'توصيل مباشر من لوبي جميع فنادق الغردقة لرحلات القاهرة والأقصر ودندرة وجزيرة بارادايس والدلافين وسفاري الصحراء.'],
                'transfer_time' => ['de' => '15 – 25 Min. ab HRG', 'en' => '15 – 25 min from HRG', 'ar' => '15 – 25 دقيقة من المطار'],
                'transfer_from_eur' => 15,
                'highlights' => [
                    'de' => ['Direkte Bootsabfahrt zu Paradise Island & Dolphin House', 'Inlandsflug nach Kairo in 60 Minuten', 'Private Stadtrundfahrt ohne Kaffeefahrt ab 25 €'],
                    'en' => ['Direct boat departures to Paradise Island & Dolphin House', '60-minute domestic flights to Cairo', 'Private city tour without shopping stops from €25'],
                    'ar' => ['إبحار مباشر لجزيرة بارادايس وبيت الدلافين', 'طيران داخلي للقاهرة في 60 دقيقة', 'جولة مدينة خاصة بدون وقفات تسوّق من 25€'],
                ],
            ],
            [
                'slug' => 'el-gouna',
                'sort_order' => 2,
                'image' => '/assets/images/w/WowTour-06-red-sea-boat.webp',
                'name' => ['de' => 'El Gouna', 'en' => 'El Gouna', 'ar' => 'الجونة'],
                'tagline' => ['de' => 'Die stilvolle Lagunenstadt nördlich von Hurghada', 'en' => 'The tranquil lagoon town north of Hurghada', 'ar' => 'مدينة البحيرات الهادئة شمال الغردقة'],
                'description' => ['de' => 'Kurze Wege nach Kairo und zu den Koptischen Klöstern sowie private Bootstouren und Lagunenfahrten ab Ihrem Hotel oder Ihrer Villa in El Gouna.', 'en' => 'Shorter drives north to Cairo and the Coptic Monasteries plus private reef boats and lagoon tours directly from your El Gouna hotel or villa.', 'ar' => 'مسافة أقصر نحو القاهرة والأديرة القبطية، مع رحلات بحرية خاصة وجولات بحيرات مباشرة من فندقك أو فيلتك في الجونة.'],
                'transfer_time' => ['de' => '35 – 45 Min. ab HRG', 'en' => '35 – 45 min from HRG', 'ar' => '35 – 45 دقيقة من المطار'],
                'transfer_from_eur' => 20,
                'highlights' => [
                    'de' => ['Direkter Privattransfer vom Flughafen HRG ab 20 €', 'Kürzere Fahrzeit nach Kairo & St. Antonius/Paulus', 'Private El Gouna Lagunen- & Marina-Tour ab 59 €'],
                    'en' => ['Direct private airport transfer from €20', 'Shorter drive north to Cairo & Coptic Monasteries', 'Private El Gouna lagoon & marina tour from €59'],
                    'ar' => ['توصيل خاص مباشر من المطار بدءاً من 20€', 'طريق أقصر للقاهرة والأديرة القبطية', 'جولة الجونة والبحيرات الخاصة من 59€'],
                ],
            ],
            [
                'slug' => 'sahl-hasheesh',
                'sort_order' => 3,
                'image' => '/assets/images/w/WowTour-12-paradise-island-reef.webp',
                'name' => ['de' => 'Sahl Hasheesh', 'en' => 'Sahl Hasheesh', 'ar' => 'سهل حشيش'],
                'tagline' => ['de' => 'Weite Bucht & ruhige Resorts südlich von Hurghada', 'en' => 'Wide golden bay & serene resorts south of Hurghada', 'ar' => 'خليج واسع ومنتجعات هادئة جنوب الغردقة'],
                'description' => ['de' => 'Alle unsere Kultur-, Schnorchel- und Wüstenausflüge sowie direkte Flughafentransfers starten pünktlich direkt an Ihrer Hotellobby in Sahl Hasheesh.', 'en' => 'All culture, snorkeling, and desert excursions plus direct airport transfers depart punctually from your hotel lobby in Sahl Hasheesh.', 'ar' => 'جميع رحلاتنا الثقافية والبحرية والسفاري وتوصيلات المطار تنطلق بدقة من لوبي فندقك في سهل حشيش.'],
                'transfer_time' => ['de' => '25 – 35 Min. ab HRG', 'en' => '25 – 35 min from HRG', 'ar' => '25 – 35 دقيقة من المطار'],
                'transfer_from_eur' => 20,
                'highlights' => [
                    'de' => ['Flughafentransfer HRG ↔ Sahl Hasheesh ab 20 €', 'Schneller Zugang zu Sharm El Naga & Makadi Riffen', 'Alle Privattouren nach Luxor & Kairo ab Lobby'],
                    'en' => ['HRG Airport transfer from €20', 'Quick access to Sharm El Naga & Red Sea reefs', 'All private Luxor & Cairo tours from your lobby'],
                    'ar' => ['توصيل المطار من 20€', 'قرب مباشر من شرم النجا والشعاب المرجانية', 'جميع رحلات الأقصر والقاهرة الخاصة من اللوبي'],
                ],
            ],
            [
                'slug' => 'makadi-bay',
                'sort_order' => 4,
                'image' => '/assets/images/w/WowTour-08-hospitality-karkadeh.webp',
                'name' => ['de' => 'Makadi Bay', 'en' => 'Makadi Bay', 'ar' => 'مكادي باي'],
                'tagline' => ['de' => 'Unser Heimatstandort am Roten Meer', 'en' => 'Our home base on the Red Sea', 'ar' => 'مقرنا الرئيسي على ساحل البحر الأحمر'],
                'description' => ['de' => 'Mit unserem Büro direkt im Makadi Resort sind wir für alle Gäste in Makadi Bay besonders schnell persönlich vor Ort — ideal für Familienausflüge, Luxor, Dendera und Schnorcheln.', 'en' => 'With our office right in Makadi Bay, we are minutes away from every resort — ideal for family snorkeling, Luxor, Dendera, and private airport transfers.', 'ar' => 'بوجود مقرنا الرئيسي مباشرة في مكادي باي نكون على بُعد دقائق من كل فندق — مثالي للعائلات ورحلات الأقصر ودندرة والبحر.'],
                'transfer_time' => ['de' => '35 – 45 Min. ab HRG', 'en' => '35 – 45 min from HRG', 'ar' => '35 – 45 دقيقة من المطار'],
                'transfer_from_eur' => 20,
                'highlights' => [
                    'de' => ['Direkter Firmensitz vor Ort (16 Makadi Resort)', 'Perfekte Lage für Luxor, Dendera & Sharm El Naga', 'Privater Flughafentransfer ab 20 €'],
                    'en' => ['Local Wow Tour office right in Makadi Bay', 'Ideal position for Luxor, Dendera & Sharm El Naga', 'Private airport transfer from €20'],
                    'ar' => ['مقر Wow Tour المحلي في مكادي باي', 'موقع مثالي للأقصر ودندرة وشرم النجا', 'توصيل مطار خاص بدءاً من 20€'],
                ],
            ],
            [
                'slug' => 'soma-bay',
                'sort_order' => 5,
                'image' => '/assets/images/w/WowTour-06-red-sea-boat.webp',
                'name' => ['de' => 'Soma Bay', 'en' => 'Soma Bay', 'ar' => 'سوما باي'],
                'tagline' => ['de' => 'Exklusive Halbinsel mit kristallklarem Wasser', 'en' => 'Exclusive peninsula with crystal-clear waters', 'ar' => 'شبه جزيرة هادئة بمياه فيروزية صافية'],
                'description' => ['de' => 'Perfekt gelegen für kürzere Anfahrten nach Luxor, Dendera und Abydos sowie zur traumhaften Sandbank-Insel Utopia bei Safaga.', 'en' => 'Ideally situated for shorter drives to Luxor, Dendera, and Abydos as well as Utopia Island sandbank near Safaga.', 'ar' => 'موقع مثالي لرحلات الأقصر ودندرة وأبيدوس بوقت طريق أقصر، وبالقرب من جزيرة يوتوبيا الساحرة.'],
                'transfer_time' => ['de' => '45 – 55 Min. ab HRG', 'en' => '45 – 55 min from HRG', 'ar' => '45 – 55 دقيقة من المطار'],
                'transfer_from_eur' => 25,
                'highlights' => [
                    'de' => ['Direkte Nähe zu Utopia Island & Sharm El Naga', 'Verkürzte Fahrzeit nach Luxor & Dendera', 'Privater Flughafentransfer ab 25 €'],
                    'en' => ['Close proximity to Utopia Island & Sharm El Naga', 'Shorter drive to Luxor & Dendera', 'Private airport transfer from €25'],
                    'ar' => ['قرب مباشر من جزيرة يوتوبيا وشرم النجا', 'مسافة أقصر للأقصر ودندرة', 'توصيل مطار خاص بدءاً من 25€'],
                ],
            ],
            [
                'slug' => 'safaga-hafen',
                'sort_order' => 6,
                'image' => '/assets/images/w/WowTour-04-karnak-luxor.webp',
                'name' => ['de' => 'Safaga & Hafen', 'en' => 'Safaga & Cruise Port', 'ar' => 'سفاجا وميناء الكروز'],
                'tagline' => ['de' => 'Landausflüge für Kreuzfahrtgäste & Hotels in Safaga', 'en' => 'Shore excursions for cruise guests & Safaga hotels', 'ar' => 'رحلات خاصة لضيوف السفن السياحية وفنادق سفاجا'],
                'description' => ['de' => 'Spezialisierte private Landausflüge direkt ab Safaga Hafen mit pünktlicher Rückkehr-Garantie zum Schiff — nach Luxor, Dendera oder zur Insel Utopia.', 'en' => 'Dedicated private shore excursions directly from Safaga Cruise Port with guaranteed on-time return to your ship — to Luxor, Dendera, or Utopia Island.', 'ar' => 'رحلات خاصة لضيوف الكروز مباشرة من ميناء سفاجا مع ضمان العودة في الموعد للسفينة — إلى الأقصر أو دندرة أو جزيرة يوتوبيا.'],
                'transfer_time' => ['de' => '50 – 60 Min. ab HRG', 'en' => '50 – 60 min from HRG', 'ar' => '50 – 60 دقيقة من المطار'],
                'transfer_from_eur' => 25,
                'highlights' => [
                    'de' => ['Abholung direkt am Hafenausgang Safaga', 'Pünktliche Rückkehr-Garantie zu Ihrem Kreuzfahrtschiff', 'Kürzeste Anfahrt nach Luxor & Dendera'],
                    'en' => ['Direct pick-up at Safaga Port gate', 'Guaranteed on-time return to your cruise ship', 'Shortest Red Sea drive to Luxor & Dendera'],
                    'ar' => ['استقبال مباشر عند بوابة ميناء سفاجا', 'ضمان العودة في الموعد للسفينة السياحية', 'أقصر طريق من البحر الأحمر للأقصر ودندرة'],
                ],
            ],
            [
                'slug' => 'el-quseir',
                'sort_order' => 7,
                'image' => '/assets/images/w/WowTour-11-dendera-hathor-temple.webp',
                'name' => ['de' => 'El Quseir', 'en' => 'El Quseir', 'ar' => 'القصير'],
                'tagline' => ['de' => 'Historische Hafenstadt & unberührte Hausriffe', 'en' => 'Historic coastal town & pristine house reefs', 'ar' => 'مدينة تاريخية وشعاب مرجانية بكر'],
                'description' => ['de' => 'Privater Transfer ab Flughafen Hurghada (ab 50 €) sowie maßgeschneiderte Kulturausflüge nach Luxor, Dendera, Assuan und Abu Dabab direkt ab El Quseir.', 'en' => 'Private Hurghada Airport transfers (from €50) and custom private excursions to Luxor, Dendera, Aswan, and Abu Dabab from El Quseir.', 'ar' => 'توصيلات خاصة من مطار الغردقة (من 50€) ورحلات خاصة إلى الأقصر ودندرة وأسوان وأبو دباب مباشرة من القصير.'],
                'transfer_time' => ['de' => 'ca. 95 Min. ab HRG', 'en' => 'Approx. 95 min from HRG', 'ar' => 'حوالي 95 دقيقة من المطار'],
                'transfer_from_eur' => 50,
                'highlights' => [
                    'de' => ['Komfortabler Privattransfer ab Flughafen HRG ab 50 €', 'Bequeme Tagesausflüge nach Luxor & Abu Dabab', 'Persönliche Betreuung ohne Zwischenstopps'],
                    'en' => ['Comfortable private HRG transfer from €50', 'Easy private day trips to Luxor & Abu Dabab', 'Direct service with zero hotel-hopping'],
                    'ar' => ['توصيل خاص مريح من مطار الغردقة من 50€', 'رحلات مريحة للأقصر وأبو دباب', 'خدمة مباشرة بدون توقفات إضافية'],
                ],
            ],
            [
                'slug' => 'marsa-alam',
                'sort_order' => 8,
                'image' => '/assets/images/w/WowTour-10-abu-simbel-aswan.webp',
                'name' => ['de' => 'Marsa Alam', 'en' => 'Marsa Alam', 'ar' => 'مرسى علم'],
                'tagline' => ['de' => 'Tor zu Abu Dabab, Assuan, Abu Simbel & Luxor', 'en' => 'Gateway to Abu Dabab, Aswan, Abu Simbel & Luxor', 'ar' => 'بوابة أبو دباب وأسوان وأبو سمبل والأقصر'],
                'description' => ['de' => 'Entdecken Sie ab Marsa Alam nicht nur die Schildkrötenbucht Abu Dabab, sondern auch Assuan (Tagesausflug), Abu Simbel (2 Tage), Luxor und bequeme Transfers ab HRG (ab 60 €).', 'en' => 'From Marsa Alam explore Abu Dabab turtles, Aswan (1 day), Abu Simbel (2 days), Luxor, and direct private transfers from Hurghada Airport (from €60).', 'ar' => 'انطلق من مرسى علم إلى أبو دباب، أسوان (يوم واحد)، أبو سمبل (يومان)، والأقصر، مع توصيلات خاصة من مطار الغردقة من 60€.'],
                'transfer_time' => ['de' => 'ca. 3 Std. ab HRG', 'en' => 'Approx. 3 hrs from HRG', 'ar' => 'حوالي 3 ساعات من المطار'],
                'transfer_from_eur' => 60,
                'highlights' => [
                    'de' => ['Direkter 1-Tagesausflug nach Assuan (ca. 4,5 Std.)', 'Abu Dabab Schildkröten & Dugongs direkt vor der Tür', 'Privattransfer Hurghada ↔ Marsa Alam ab 60 €'],
                    'en' => ['Direct 1-day excursion to Aswan', 'Abu Dabab turtles & dugongs right nearby', 'Private transfer Hurghada ↔ Marsa Alam from €60'],
                    'ar' => ['رحلة يوم واحد مباشرة إلى أسوان', 'خليج أبو دباب للسلاحف بالقرب منك', 'توصيل خاص الغردقة ↔ مرسى علم من 60€'],
                ],
            ],
            [
                'slug' => 'kairo',
                'sort_order' => 9,
                'image' => '/assets/images/w/WowTour-03-giza-pyramids.webp',
                'name' => ['de' => 'Kairo', 'en' => 'Cairo', 'ar' => 'القاهرة'],
                'tagline' => ['de' => 'Private Ausflüge direkt ab Ihrem Hotel in Kairo', 'en' => 'Private excursions directly from your Cairo hotel', 'ar' => 'رحلات خاصة مباشرة من فندقك في القاهرة'],
                'description' => ['de' => 'Auch wenn Sie direkt in Kairo oder Gizeh übernachten, begleitet Sie unser Team privat zu den Pyramiden, Sakkara, Dahschur, Alexandria, in die Fayoum-Oase oder Weiße Wüste.', 'en' => 'Staying directly in Cairo or Giza? Our private team guides you to the Pyramids, Saqqara, Dahshur, Alexandria, Fayoum Oasis, and the White Desert.', 'ar' => 'إذا كنت تقيم في القاهرة أو الجيزة مباشرة، يرافقك فريقنا الخاص للأهرامات وسقارة ودهشور والإسكندرية والفيوم والصحراء البيضاء.'],
                'transfer_time' => ['de' => 'Ab Hotel in Kairo/Gizeh', 'en' => 'From Cairo/Giza hotels', 'ar' => 'من فنادق القاهرة والجيزة'],
                'transfer_from_eur' => null,
                'highlights' => [
                    'de' => ['Pyramiden Sakkara, Dahschur & Gizeh ab 95 €', 'Kairo à la carte nach Ihren Wünschen ab 95 €', 'Tages- & Mehrtagesausflüge nach Alexandria & Weiße Wüste'],
                    'en' => ['Saqqara, Dahshur & Giza Pyramids from €95', 'Custom Cairo À la Carte from €95', 'Day & multi-day trips to Alexandria & White Desert'],
                    'ar' => ['أهرامات سقارة ودهشور والجيزة من 95€', 'جولة القاهرة حسب اختيارك من 95€', 'رحلات الإسكندرية والصحراء البيضاء'],
                ],
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create($dest);
        }

        // Exact Airport Transfers from wow-tour.de/flughafentransfer/
        $transfers = [
            ['slug' => 'hrg', 'sort_order' => 1, 'region' => ['de' => 'Hurghada Hotels', 'en' => 'Hurghada Hotels', 'ar' => 'فنادق الغردقة'], 'drive_time' => ['de' => '15 – 25 Min.', 'en' => '15 – 25 min', 'ar' => '15 – 25 دقيقة'], 'one_way_eur' => 15, 'round_trip_eur' => 30],
            ['slug' => 'gouna', 'sort_order' => 2, 'region' => ['de' => 'El Gouna', 'en' => 'El Gouna', 'ar' => 'الجونة'], 'drive_time' => ['de' => '35 – 45 Min.', 'en' => '35 – 45 min', 'ar' => '35 – 45 دقيقة'], 'one_way_eur' => 20, 'round_trip_eur' => 40],
            ['slug' => 'sahl', 'sort_order' => 3, 'region' => ['de' => 'Sahl Hasheesh', 'en' => 'Sahl Hasheesh', 'ar' => 'سهل حشيش'], 'drive_time' => ['de' => '25 – 35 Min.', 'en' => '25 – 35 min', 'ar' => '25 – 35 دقيقة'], 'one_way_eur' => 20, 'round_trip_eur' => 40],
            ['slug' => 'makadi', 'sort_order' => 4, 'region' => ['de' => 'Makadi Bay', 'en' => 'Makadi Bay', 'ar' => 'مكادي باي'], 'drive_time' => ['de' => '35 – 45 Min.', 'en' => '35 – 45 min', 'ar' => '35 – 45 دقيقة'], 'one_way_eur' => 20, 'round_trip_eur' => 40],
            ['slug' => 'soma', 'sort_order' => 5, 'region' => ['de' => 'Soma Bay', 'en' => 'Soma Bay', 'ar' => 'سوما باي'], 'drive_time' => ['de' => '45 – 55 Min.', 'en' => '45 – 55 min', 'ar' => '45 – 55 دقيقة'], 'one_way_eur' => 25, 'round_trip_eur' => 50],
            ['slug' => 'safaga', 'sort_order' => 6, 'region' => ['de' => 'Safaga', 'en' => 'Safaga', 'ar' => 'سفاجا'], 'drive_time' => ['de' => '50 – 60 Min.', 'en' => '50 – 60 min', 'ar' => '50 – 60 دقيقة'], 'one_way_eur' => 25, 'round_trip_eur' => 50],
            ['slug' => 'quseir', 'sort_order' => 7, 'region' => ['de' => 'El Quseir', 'en' => 'El Quseir', 'ar' => 'القصير'], 'drive_time' => ['de' => 'ca. 95 Min.', 'en' => 'Approx. 95 min', 'ar' => 'حوالي 95 دقيقة'], 'one_way_eur' => 50, 'round_trip_eur' => 100],
            ['slug' => 'marsa', 'sort_order' => 8, 'region' => ['de' => 'Marsa Alam', 'en' => 'Marsa Alam', 'ar' => 'مرسى علم'], 'drive_time' => ['de' => 'ca. 3 Std.', 'en' => 'Approx. 3 hrs', 'ar' => 'حوالي 3 ساعات'], 'one_way_eur' => 60, 'round_trip_eur' => 120],
        ];

        foreach ($transfers as $t) {
            TransferRoute::create($t);
        }

        // 8 Real Guest Reviews directly from wow-tour.de/gaestebuch/
        $reviews = [
            [
                'author' => 'Katrin Kambach',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Kairo Kleingruppe (3 Personen)', 'en' => 'Cairo Small Group (3 guests)', 'ar' => 'القاهرة بمجموعة صغيرة'],
                'quote' => [
                    'de' => 'Wir haben mit Wow Ausflüge einen unvergesslichen Tag in Kairo erlebt. Super ist, dass die Ausflüge in kleinen Gruppen durchgeführt werden (wir waren nur zu dritt). Ein Lob an das gesamte Team und unseren Reiseleiter Sherif, der perfekt Deutsch spricht.',
                    'en' => 'We experienced an unforgettable day in Cairo with Wow Tour. Travelling in small groups (just three of us) made all the difference. Big praise to the entire team and our guide Sherif, who speaks fluent German.',
                    'ar' => 'قضينا يوماً لا يُنسى في القاهرة مع Wow Tour. الرائع أن الرحلات تكون بمجموعات صغيرة (كنا 3 فقط). كل الشكر للفريق بالكامل وللمرشد شريف الذي يتحدث الألمانية بطلاقة.',
                ],
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'author' => 'Kerstin & Andrew Zarnekow',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Privater Ausflug nach Luxor', 'en' => 'Private Excursion to Luxor', 'ar' => 'رحلة الأقصر الخاصة'],
                'quote' => [
                    'de' => 'Wir waren mit unserem Guide Awad in Luxor und es war super. Awad ist sehr kompetent, aufmerksam und immer auf unsere Wünsche eingegangen. Auch die Fahrt vom Hotel nach Luxor und zurück war sehr gut organisiert.',
                    'en' => 'We visited Luxor with our guide Awad and it was wonderful. He was knowledgeable, attentive, and always adapted to our wishes. The private drive from our hotel and back was also perfectly organized.',
                    'ar' => 'زرنا الأقصر مع المرشد عوض وكانت الرحلة رائعة. كان محترفاً ومنتبهاً لكل رغباتنا، كما كان التوصيل من الفندق وإليه منظماً بدقة.',
                ],
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'author' => 'Steffi Basten',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Ausflüge & Privater Transfer', 'en' => 'Excursions & Private Transfer', 'ar' => 'رحلات وتوصيل خاص'],
                'quote' => [
                    'de' => 'Super nett und stressfrei! Nicht nur Ausflüge, sondern auch Transfers zu weiter entfernten Zielen — ein bisschen Luxus im Vergleich zum Linienbus — sind perfekt organisiert!',
                    'en' => 'Super friendly and stress-free! Not only the excursions, but also transfers to farther destinations are seamlessly organized.',
                    'ar' => 'تعامل لطيف للغاية وبدون أي توتر! ليس فقط الرحلات بل أيضاً التوصيلات للمناطق البعيدة منظمة بإتقان وراحة كبيرة.',
                ],
                'rating' => 5,
                'sort_order' => 3,
            ],
            [
                'author' => 'Melanie Weber',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Kairo mit dem Flugzeug', 'en' => 'Cairo by Flight', 'ar' => 'القاهرة بالطائرة'],
                'quote' => [
                    'de' => 'Wir haben Kairo mit dem Flugzeug gebucht. Es war alles perfekt organisiert — vom ersten Kontakt bis zur Rückkehr ins Hotel. Danke für diesen unvergesslichen Tag!',
                    'en' => 'We booked Cairo by flight. Everything was organized to perfection — from the first message until returning to our hotel. Thank you for an unforgettable day!',
                    'ar' => 'حجزنا رحلة القاهرة بالطائرة وكان كل شيء منظماً بإتقان من أول تواصل حتى العودة للفندق. شكراً على هذا اليوم الرائع!',
                ],
                'rating' => 5,
                'sort_order' => 4,
            ],
            [
                'author' => 'Manfred Reitz',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Kairo & Quad-Tour', 'en' => 'Cairo & Quad Tour', 'ar' => 'القاهرة ورحلة الكواد'],
                'quote' => [
                    'de' => 'Wir haben zwei Ausflüge gebucht: einmal den Tagesausflug nach Kairo und eine Quadtour. Beide Ausflüge waren top — super Organisation und sehr zuverlässiges Team.',
                    'en' => 'We booked two excursions: the Cairo day trip and a quad safari. Both trips were top-notch with great organization and a very reliable team.',
                    'ar' => 'حجزنا رحلتين: القاهرة ورحلة الكواد. الرحلتان كانتا في قمة الروعة مع تنظيم ممتاز وفريق موثوق للغاية.',
                ],
                'rating' => 5,
                'sort_order' => 5,
            ],
            [
                'author' => 'Claudia Jando',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Tagesausflug Kairo & Pyramiden', 'en' => 'Cairo & Pyramids Day Trip', 'ar' => 'القاهرة والأهرامات'],
                'quote' => [
                    'de' => 'Tagesausflug nach Kairo und zu den Pyramiden — individuell, privat und super organisiert! Absolut empfehlenswert für alle, die Ägypten in Ruhe genießen möchten.',
                    'en' => 'Day trip to Cairo and the Pyramids — individual, private, and wonderfully organized! Wholeheartedly recommended for anyone wanting to enjoy Egypt calmly.',
                    'ar' => 'رحلة يوم للقاهرة والأهرامات — خاصة ومنظمة بروعة! أنصح بها بشدة لكل من يريد الاستمتاع بمصر بهدوء.',
                ],
                'rating' => 5,
                'sort_order' => 6,
            ],
            [
                'author' => 'Ulrike Koch',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Luxor, Kairo & Quad-Nachmittagstour', 'en' => 'Luxor, Cairo & Afternoon Quad Tour', 'ar' => 'الأقصر والقاهرة وكواد العصر'],
                'quote' => [
                    'de' => 'Wir machten mit Wow Ausflüge die Luxor Tour, die Kairo Tour und die Quad Nachmittagstour. Wir waren begeistert — individuell, zuverlässig und absolut stressfrei.',
                    'en' => 'We did the Luxor tour, Cairo tour, and afternoon quad safari with Wow Tour. We were thrilled — individual, reliable, and completely stress-free.',
                    'ar' => 'حجزنا مع Wow Tour رحلة الأقصر ورحلة القاهرة ورحلة الكواد العصرية. كنا في قمة السعادة بالتنظيم الفردي الدقيق والراحة الكاملة.',
                ],
                'rating' => 5,
                'sort_order' => 7,
            ],
            [
                'author' => 'Steffi Eggers',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => '2 Ausflüge ab Hurghada', 'en' => '2 Excursions from Hurghada', 'ar' => 'رحلتان من الغردقة'],
                'quote' => [
                    'de' => 'Meine Eltern haben zwei Ausflüge über Wow Tour gemacht und waren einfach nur begeistert! Herzliche Betreuung und alles genau wie versprochen.',
                    'en' => 'My parents took two excursions with Wow Tour and were simply delighted! Warm care and everything exactly as promised.',
                    'ar' => 'والداي خاضا رحلتين مع Wow Tour وكانا في غاية الإعجاب! رعاية دافئة وكل شيء تم بالضبط كما وُعدنا.',
                ],
                'rating' => 5,
                'sort_order' => 8,
            ],
            [
                'author' => 'Klaus Klausner',
                'origin' => ['de' => 'Verifizierte Bewertung · Facebook', 'en' => 'Verified Review · Facebook', 'ar' => 'تقييم موثق · Facebook'],
                'platform' => 'Facebook',
                'tour_name' => ['de' => 'Private Jeep-Safari durch die Wüste', 'en' => 'Private Desert Jeep Safari', 'ar' => 'سفاري الجيب الخاصة في الصحراء'],
                'quote' => [
                    'de' => 'Super tolle Jeeptour heute gemacht. Wir waren sehr zufrieden und begeistert — herzlichen Dank an das gesamte Team!',
                    'en' => 'Had a wonderful Jeep tour today. We were very satisfied and thrilled — heartfelt thanks to the whole team!',
                    'ar' => 'رحلة جيب رائعة جداً في الصحراء اليوم. كنا سعداء ومنبهرين للغاية — شكراً جزيلاً للفريق بالكامل!',
                ],
                'rating' => 5,
                'sort_order' => 9,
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
                'question' => ['de' => 'Gibt es wirklich keine Verkaufsstopps oder Kaffeefahrten?', 'en' => 'Are there truly zero mandatory shopping stops?', 'ar' => 'هل فعلاً لا توجد أي وقفات تسوّق إجبارية؟'],
                'answer' => ['de' => 'Ja, das ist unser festes Versprechen. Wir fahren keine Parfümerien, Papyrus-Werkstätten oder Alabaster-Fabriken an — es sei denn, Sie wünschen es ausdrücklich selbst.', 'en' => 'Yes, that is our firm promise. We never take guests to perfume shops, papyrus workshops, or alabaster factories unless you explicitly ask.', 'ar' => 'نعم، هذا وعدنا الثابت. لا نتوقف في محلات العطور أو البردي أو الألاباستر إلا بناءً على طلب الضيف نفسه.'],
            ],
            [
                'slug' => 'faq-payment',
                'sort_order' => 2,
                'question' => ['de' => 'Wie funktioniert die Buchung und Bezahlung?', 'en' => 'How do booking and payment work?', 'ar' => 'كيف تتم عملية الحجز والدفع؟'],
                'answer' => ['de' => 'Sie senden uns unverbindlich Ihre Anfrage per Formular, WhatsApp (24/7) oder E-Mail. Unser Team bestätigt Festpreis und Abholzeit schriftlich. Die Bezahlung erfolgt bei Tagesausflügen und Transfers bequem in Bar bei Abholung (EUR, USD oder EGP).', 'en' => 'Send your inquiry via the form, WhatsApp (24/7), or email. Our team confirms your fixed price and pick-up time in writing. Pay comfortably in cash upon pick-up (EUR, USD, or EGP).', 'ar' => 'أرسل طلبك عبر النموذج أو واتساب (24/7) أو البريد، وسيؤكد فريقنا السعر الثابت وموعد التحرك كتابياً. يتم الدفع نقداً عند الاستلام (يورو أو دولار أو جنيه).'],
            ],
            [
                'slug' => 'faq-flights',
                'sort_order' => 3,
                'question' => ['de' => 'Was passiert bei Flugverspätungen beim Flughafentransfer?', 'en' => 'What happens if my flight is delayed?', 'ar' => 'ماذا يحدث في حال تأخر الرحلة الجوية؟'],
                'answer' => ['de' => 'Wir behalten Ihre Flugzeiten aktiv im Blick. Ihr Fahrer wartet pünktlich bei Ihrer tatsächlichen Ankunft mit einem gut lesbaren Namensschild direkt am Ausgang.', 'en' => 'We actively monitor your flight arrival times. Your driver meets you on time at the terminal exit with a clearly printed name sign.', 'ar' => 'نتابع مواعيد رحلتك الجوية باستمرار، وينتظرك السائق في صالة الوصول بلوحة اسم واضحة وقت وصولك الفعلي.'],
            ],
            [
                'slug' => 'faq-visa',
                'sort_order' => 4,
                'question' => ['de' => 'Wo bekomme ich am günstigsten das Ägypten-Visum am Flughafen?', 'en' => 'Where is the best place to buy the Egypt airport visa?', 'ar' => 'أين أشتري تأشيرة مصر في المطار بأفضل سعر؟'],
                'answer' => ['de' => 'Direkt am offiziellen Bankschalter vor der Passkontrolle kostet das Visum regulär 25 USD (zahlbar in USD oder Euro) — günstiger als bei vielen Veranstalter-Schaltern.', 'en' => 'Directly at the official bank counter before passport control, the standard tourist visa costs 25 USD (payable in USD or EUR).', 'ar' => 'مباشرة من شباك البنك الرسمي قبل الجوازات بسعرها الرسمي 25 دولار (يمكن الدفع بالدولار أو اليورو).'],
            ],
            [
                'slug' => 'faq-kids',
                'sort_order' => 5,
                'question' => ['de' => 'Sind die Ausflüge für Familien mit Kindern geeignet?', 'en' => 'Are the excursions suitable for families with children?', 'ar' => 'هل الرحلات مناسبة للعائلات والأطفال؟'],
                'answer' => ['de' => 'Sehr gerne — Familien und Stammgäste stehen bei uns im Mittelpunkt. Auf Wunsch stellen wir Kindersitze bereit, passen das Tempo individuell an und bieten faire Kinderermäßigungen.', 'en' => 'Yes — families and repeat guests are at the heart of what we do. On request we provide child seats, adapt the pace, and offer fair children’s rates.', 'ar' => 'بكل تأكيد — العائلات محور اهتمامنا. نوفر مقاعد أطفال عند الطلب ونكيّف إيقاع الرحلة لراحتكم مع أسعار مناسبة للأطفال.'],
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
                'title' => ['de' => 'Ägypten-Visum am Flughafen Hurghada — Tipps zur Einreise', 'en' => 'Egypt Airport Visa in Hurghada — Arrival Guide', 'ar' => 'دليل تأشيرة مصر في مطار الغردقة عند الوصول'],
                'summary' => ['de' => 'Alles Wichtige rund um das Touristenvisum am Flughafen Hurghada: offizieller Bankschalter, Kosten (25 USD), Gültigkeit und schneller Ablauf ohne Wartezeit.', 'en' => 'Everything you need to know about the tourist visa at Hurghada Airport: official bank counter, 25 USD fee, validity, and smooth arrival.', 'ar' => 'كل ما تحتاج معرفته عن التأشيرة السياحية في مطار الغردقة: شباك البنك الرسمي، الرسوم (25 دولار)، والمدة.'],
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
                    'ar' => [
                        ['heading' => 'شباك البنك الرسمي', 'body' => 'بعد الهبوط توجه مباشرة إلى شبابيك البنوك المصرية الرسمية قبل الجوازات لشراء طابع التأشيرة بالسعر الرسمي 25 دولار (صالحة لمدة 30 يوماً).'],
                        ['heading' => 'صلاحية جواز السفر', 'body' => 'يجب أن يكون جواز السفر سارياً لمدة 6 أشهر على الأقل من تاريخ الوصول.'],
                        ['heading' => 'استقبال مباشر من فريق Wow Tour', 'body' => 'بعد استلام الحقائب ينتظرك سائقنا بلوحة اسم مطبوعة ليوصلك مباشرة إلى فندقك.'],
                    ],
                ],
            ],
            [
                'slug' => 'hurghada-tipps',
                'type' => 'tip',
                'sort_order' => 2,
                'image' => '/assets/images/w/WowTour-08-hospitality-karkadeh.webp',
                'title' => ['de' => 'Hurghada Urlaubstipps — Gut vorbereitet ans Rote Meer', 'en' => 'Hurghada Travel Tips — Prepared for the Red Sea', 'ar' => 'نصائح السفر والعطلة في الغردقة والبحر الأحمر'],
                'summary' => ['de' => 'Praktische Empfehlungen für Familien und Ägypten-Reisende: beste Reisezeit, Kleidung für Tempel & Wüste, Währung, Trinkgeld und entspanntes Planen.', 'en' => 'Practical advice for families and Egypt travelers: best seasons, what to wear for temples & desert, currency, and stress-free planning.', 'ar' => 'نصائح عملية للعائلات والمسافرين: أفضل أوقات الزيارة، الملابس المناسبة للمعابد والصحراء، العملة والتخطيط الهادئ.'],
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
                    'ar' => [
                        ['heading' => 'أفضل وقت للزيارة والملابس', 'body' => 'من أكتوبر إلى مايو يكون الطقس مثالياً لرحلات القاهرة والأقصر. يُنصح بملابس قطنية مريحة، حذاء مشي جيد، وجاكيت خفيف للصباح الباكر.'],
                        ['heading' => 'العملة والدفع', 'body' => 'يمكنك الدفع بسهولة باليورو أو الدولار أو الجنيه المصري في جميع رحلاتنا وتوصيلاتنا.'],
                    ],
                ],
            ],
            [
                'slug' => 'senzo-mall',
                'type' => 'tip',
                'sort_order' => 3,
                'image' => '/assets/images/w/WowTour-09-khan-el-khalili.webp',
                'title' => ['de' => 'Senzo Mall Hurghada — Entspannt einkaufen mit Festpreisen', 'en' => 'Senzo Mall Hurghada — Relaxed Fixed-Price Shopping', 'ar' => 'سينزو مول الغردقة — تسوّق هادئ بأسعار ثابتة'],
                'summary' => ['de' => 'Das größte moderne Einkaufszentrum im Süden Hurghadas mit Supermarkt, Apotheken, Cafés und Festpreisen — ideal für Familien auf dem Weg zwischen Hurghada und Makadi Bay.', 'en' => 'Hurghada’s largest modern shopping center with supermarket, pharmacies, cafés, and fixed prices — conveniently located between Hurghada and Makadi Bay.', 'ar' => 'أكبر مركز تسوق حديث في جنوب الغردقة بأسعار ثابتة وسوبرماركت وصيدليات ومقاهي — موقع مثالي بين الغردقة ومكادي باي.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Einkaufen ohne Handeln', 'body' => 'In der klimatisierten Senzo Mall finden Sie internationale Marken, einen großen Spinneys-Supermarkt, Apotheken mit Festpreisen sowie Cafés und einen Spielbereich für Kinder.'],
                        ['heading' => 'Privater Transfer auf Wunsch', 'body' => 'Auf Wunsch organisieren wir gerne einen entspannten Hin- und Rücktransfer ab Ihrem Hotel in Hurghada, Sahl Hasheesh oder Makadi Bay.'],
                    ],
                    'en' => [
                        ['heading' => 'Fixed-Price Shopping', 'body' => 'Inside air-conditioned Senzo Mall you will find international stores, a large supermarket, fixed-price pharmacies, cafés, and family dining.'],
                    ],
                    'ar' => [
                        ['heading' => 'تسوّق مريح بأسعار ثابتة', 'body' => 'يوفر سينزو مول المكّيف متاجر عالمية، سوبرماركت كبير، صيدليات بأسعار ثابتة، ومطاعم ومقاهي عائلية بدون مساومة.'],
                    ],
                ],
            ],
            [
                'slug' => 'impressum',
                'type' => 'legal',
                'sort_order' => 4,
                'image' => null,
                'title' => ['de' => 'Impressum', 'en' => 'Legal Notice (Impressum)', 'ar' => 'البيانات القانونية (Impressum)'],
                'summary' => ['de' => 'Offizielle Unternehmensangaben von Wow Tour / WOW Ausflüge in Makadi Bay, Ägypten.', 'en' => 'Official company registration details of Wow Tour / WOW Ausflüge in Makadi Bay, Egypt.', 'ar' => 'البيانات الرسمية المسجلة لشركة Wow Tour في مكادي باي، البحر الأحمر، مصر.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Angaben gemäß § 5 TMG', 'body' => "WOW Ausflüge / Wow Tour\n16 Makadi Resort, Makadi Bay, Red Sea, Ägypten\nRegisternr.: 47425 · Steuernr.: 5/11039/555/3/2\nTelefon / WhatsApp (24/7): +20 102 238 8594 · +49 176 87338564 · +20 109 921 1918\nE-Mail: kontakt@wow-tour.de / kontakt@wow-ausfluege.de"],
                        ['heading' => 'Haftung für Inhalte & Links', 'body' => 'Wir bemühen uns, alle Informationen, Programme und Preise auf dieser Website stets aktuell und sorgfältig zu pflegen. Verbindlich für jede Buchung ist stets die individuelle schriftliche Bestätigung per WhatsApp oder E-Mail.'],
                    ],
                    'en' => [
                        ['heading' => 'Company Details', 'body' => "WOW Ausflüge / Wow Tour\n16 Makadi Resort, Makadi Bay, Red Sea, Egypt\nRegistration No.: 47425 · Tax No.: 5/11039/555/3/2\nWhatsApp (24/7): +20 102 238 8594 · +49 176 87338564\nEmail: kontakt@wow-tour.de"],
                    ],
                    'ar' => [
                        ['heading' => 'بيانات الشركة المسجلة', 'body' => "WOW Ausflüge / Wow Tour\n16 منتجع مكادي، مكادي باي، البحر الأحمر، مصر\nرقم السجل: 47425 · الرقم الضريبي: 5/11039/555/3/2\nواتساب (24/7): +20 102 238 8594 · البريد: kontakt@wow-tour.de"],
                    ],
                ],
            ],
            [
                'slug' => 'datenschutz',
                'type' => 'legal',
                'sort_order' => 5,
                'image' => null,
                'title' => ['de' => 'Datenschutz', 'en' => 'Privacy Policy', 'ar' => 'سياسة الخصوصية'],
                'summary' => ['de' => 'Informationen zur Verarbeitung Ihrer Anfrage- und Buchungsdaten bei Wow Tour.', 'en' => 'How Wow Tour handles your inquiry and booking details.', 'ar' => 'كيفية تعامل Wow Tour مع بيانات طلبات الحجز والاستفسارات.'],
                'sections' => [
                    'de' => [
                        ['heading' => 'Zweck der Datenverarbeitung', 'body' => 'Wenn Sie uns über das Anfrageformular, per WhatsApp oder per E-Mail kontaktieren, speichern wir Ihre Angaben (Name, Hotel, Wunschdatum, Personenanzahl) ausschließlich zur Bearbeitung Ihrer Anfrage und zur sicheren Durchführung Ihres Ausflugs oder Transfers.'],
                        ['heading' => 'Keine Weitergabe an Dritte', 'body' => 'Ihre Daten werden niemals zu Werbezwecken verkauft oder an unbeteiligte Dritte weitergegeben. Sie können jederzeit Auskunft über Ihre gespeicherten Daten oder deren Löschung per E-Mail an kontakt@wow-tour.de verlangen.'],
                    ],
                    'en' => [
                        ['heading' => 'Use of Your Data', 'body' => 'Details submitted through our inquiry form, WhatsApp, or email are used strictly to prepare your written quote and coordinate your excursion or airport transfer.'],
                        ['heading' => 'No Third-Party Sharing', 'body' => 'We never sell your data or share it with unrelated third parties. You may request deletion anytime via kontakt@wow-tour.de.'],
                    ],
                    'ar' => [
                        ['heading' => 'استخدام البيانات', 'body' => 'تُستخدم البيانات التي ترسلها عبر نموذج الطلب أو واتساب أو البريد حصرياً لإعداد عرض السعر وتنظيم رحلتك أو التوصيل الخاص بك.'],
                        ['heading' => 'سرية المعلومات', 'body' => 'لا نشارك بياناتك مع أي أطراف خارجية لأغراض تسويقية، ويمكنك طلب حذفها في أي وقت عبر kontakt@wow-tour.de.'],
                    ],
                ],
            ],
        ];

        foreach ($guides as $g) {
            Guide::create($g);
        }
    }
}
