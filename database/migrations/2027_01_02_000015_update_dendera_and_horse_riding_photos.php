<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            'dendera-abydos-privat' => '/assets/images/w/WowTour-live-dendera-abydos.webp',
            'dendera-halber-tag' => '/assets/images/w/WowTour-live-dendera-abydos.webp',
            '3-tage-luxor-dendera-abydos' => '/assets/images/w/WowTour-live-dendera-abydos.webp',
            'reiten-wueste-und-meer' => '/assets/images/w/WowTour-live-horse-riding.webp',
        ];

        foreach ($updates as $slug => $image) {
            DB::table('tours')->where('slug', $slug)->update(['image' => $image]);
        }
    }

    public function down(): void
    {
        //
    }
};
