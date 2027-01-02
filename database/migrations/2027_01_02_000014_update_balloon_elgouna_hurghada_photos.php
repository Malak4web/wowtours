<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updates = [
            'luxor-mit-heissluftballon' => '/assets/images/w/WowTour-live-luxor-balloons.webp',
            'el-gouna-bbq-bootstour' => '/assets/images/w/WowTour-live-el-gouna-boat.webp',
            'hurghada-stadtrundfahrt-privat' => '/assets/images/w/WowTour-live-hurghada-mosque.webp',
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
