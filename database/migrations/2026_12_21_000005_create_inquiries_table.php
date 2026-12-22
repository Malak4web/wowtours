<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('language', 5)->default('de');
            $table->string('guest_name', 150);
            $table->string('region', 100)->nullable();
            $table->string('hotel', 200)->nullable();
            $table->string('item_requested', 255);
            $table->date('preferred_date')->nullable();
            $table->unsignedSmallInteger('guests_count')->default(2);
            $table->text('notes')->nullable();
            $table->string('channel', 20)->default('whatsapp'); // whatsapp, email
            $table->string('status', 30)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
