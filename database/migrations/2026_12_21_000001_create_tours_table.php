<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 40)->index(); // culture, desert, sea, multiday
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('image');
            $table->json('image_alt');
            $table->json('badge');
            $table->json('title');
            $table->json('summary');
            $table->json('duration');
            $table->json('pickup');
            $table->json('group_type');
            $table->unsignedInteger('price_eur');
            $table->json('price_note');
            $table->json('inclusions');
            $table->json('itinerary');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
