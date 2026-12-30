<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tourImages = [
            'privater-ausflug-kairo' => '/assets/images/w/WowTour-live-giza-welcome.webp',
            'tagesausflug-kairo-flugzeug' => '/assets/images/w/WowTour-live-sphinx-welcome.webp',
            'pyramiden-sakkara-dahschur-gizeh' => '/assets/images/w/WowTour-live-saqqara-pyramid.webp',
            'kairo-a-la-carte' => '/assets/images/w/WowTour-live-gem-museum.webp',
            'kairo-2-tage-privat' => '/assets/images/w/WowTour-live-giza-group.webp',
            '2-tagestour-kairo-alexandria' => '/assets/images/w/WowTour-live-giza-panorama.webp',
            'kairo-safari-fayoum-3-tage' => '/assets/images/w/WowTour-live-giza-family.webp',
            'kairo-2-tage-mit-flugzeug' => '/assets/images/w/WowTour-live-giza-wall.webp',
        ];

        foreach ($tourImages as $slug => $image) {
            DB::table('tours')->where('slug', $slug)->update(['image' => $image]);
        }

        DB::table('destinations')
            ->where('slug', 'kairo')
            ->update(['image' => '/assets/images/w/WowTour-live-giza-welcome.webp']);

        $guides = DB::table('guides')->whereIn('slug', ['impressum', 'datenschutz'])->get();
        foreach ($guides as $guide) {
            $sections = str_replace('https://wowtoureg.com', 'https://wowtour.eg', (string) $guide->sections);
            if ($sections !== (string) $guide->sections) {
                DB::table('guides')->where('id', $guide->id)->update(['sections' => $sections]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
