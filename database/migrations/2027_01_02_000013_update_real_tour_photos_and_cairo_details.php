<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tourImages = [
            // Cairo (8)
            'privater-ausflug-kairo' => '/assets/images/w/WowTour-live-cairo-pyramids.webp',
            'tagesausflug-kairo-flugzeug' => '/assets/images/w/WowTour-live-sphinx-welcome.webp',
            'pyramiden-sakkara-dahschur-gizeh' => '/assets/images/w/WowTour-live-saqqara-1.webp',
            'kairo-a-la-carte' => '/assets/images/w/WowTour-live-egyptian-museum.webp',
            'kairo-2-tage-privat' => '/assets/images/w/WowTour-live-cairo-azhar-park.webp',
            '2-tagestour-kairo-alexandria' => '/assets/images/w/WowTour-live-alexandria-1.webp',
            'kairo-safari-fayoum-3-tage' => '/assets/images/w/WowTour-live-fayoum-safari.webp',
            'kairo-2-tage-mit-flugzeug' => '/assets/images/w/WowTour-live-cairo-citadel.webp',

            // Luxor, Dendera, Aswan & Monasteries (10)
            'privater-ausflug-luxor' => '/assets/images/w/WowTour-live-luxor-1.webp',
            'luxor-mit-heissluftballon' => '/assets/images/w/WowTour-live-luxor-hatshepsut.webp',
            'luxor-mal-anders-privat' => '/assets/images/w/WowTour-live-luxor-2.webp',
            'luxor-2-tage-privat' => '/assets/images/w/WowTour-live-nile-luxor.webp',
            'dendera-abydos-privat' => '/assets/images/w/WowTour-live-luxor-1.webp',
            'dendera-halber-tag' => '/assets/images/w/WowTour-live-luxor-2.webp',
            '3-tage-luxor-dendera-abydos' => '/assets/images/w/WowTour-live-luxor-hatshepsut.webp',
            'assuan-abu-simbel-luxor-3-tage' => '/assets/images/w/WowTour-live-aswan-abusimbel-luxor.webp',
            'assuan-1-tag-und-2-tage-abu-simbel' => '/assets/images/w/WowTour-live-nile-1.webp',
            'koptische-kloester' => '/assets/images/w/WowTour-live-zaafarana-monasteries.webp',

            // Desert & Safari (4)
            'quad-tour-vormittag-nachmittag' => '/assets/images/w/WowTour-live-quad-tour.webp',
            'quad-galaxie-ganztag' => '/assets/images/w/WowTour-live-safari-1.webp',
            'private-jeep-safari-reiten' => '/assets/images/w/WowTour-live-jeep-safari-1.webp',
            'reiten-wueste-und-meer' => '/assets/images/w/WowTour-live-safari-2.webp',

            // City (2)
            'hurghada-stadtrundfahrt-privat' => '/assets/images/w/WowTour-live-khan-moez-1.webp',
            'el-gouna-stadtrundfahrt-privat' => '/assets/images/w/WowTour-live-el-gouna.webp',

            // Multi-day Roundtrips (6)
            '3-tage-kairo-weisse-wueste' => '/assets/images/w/WowTour-live-bahariya-oasis-1.webp',
            '5-tage-luxor-oasen-weisse-wueste-kairo' => '/assets/images/w/WowTour-live-oasis-safari.webp',
            '7-tage-suedaegypten-rundreise' => '/assets/images/w/WowTour-live-aswan-abusimbel-luxor.webp',
            '7-tage-assuan-oasen-kairo' => '/assets/images/w/WowTour-live-oasis-2.webp',
            '11-tage-rundreise-aegypten' => '/assets/images/w/WowTour-live-cairo-nile.webp',
            'rundreise-7-tage-nordaegypten' => '/assets/images/w/WowTour-live-alexandria-2.webp',
        ];

        foreach ($tourImages as $slug => $image) {
            DB::table('tours')->where('slug', $slug)->update(['image' => $image]);
        }

        // Update Cairo day trip duration (~20h) and group_type (100% Private only — no small group)
        DB::table('tours')
            ->where('slug', 'privater-ausflug-kairo')
            ->update([
                'duration' => json_encode([
                    'de' => 'Tagestour (ca. 20 Std.)',
                    'en' => 'Full day (approx. 20 hrs)',
                    'fr' => 'Journée complète (env. 20 h)',
                ], JSON_UNESCAPED_UNICODE),
                'group_type' => json_encode([
                    'de' => '100 % Privat',
                    'en' => '100% Private',
                    'fr' => '100 % privé',
                ], JSON_UNESCAPED_UNICODE),
            ]);

        // Replace wrong guide photos (Airport Visa & Senzo Mall)
        DB::table('guides')
            ->where('slug', 'aegypten-visum-am-flughafen')
            ->update(['image' => '/assets/images/w/WowTour-guide-airport-visa.jpg']);

        DB::table('guides')
            ->where('slug', 'senzo-mall')
            ->update(['image' => '/assets/images/w/WowTour-guide-senzo-mall.jpg']);

        // Update El Gouna & Cairo destination images with real photos
        DB::table('destinations')
            ->where('slug', 'el-gouna')
            ->update(['image' => '/assets/images/w/WowTour-live-el-gouna.webp']);

        DB::table('destinations')
            ->where('slug', 'kairo')
            ->update(['image' => '/assets/images/w/WowTour-live-cairo-pyramids.webp']);
    }

    public function down(): void
    {
        //
    }
};
