<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('gclid', 120)->nullable()->after('status');
            $table->string('utm_source', 100)->nullable()->after('gclid');
            $table->string('utm_medium', 100)->nullable()->after('utm_source');
            $table->string('utm_campaign', 150)->nullable()->after('utm_medium');
            $table->string('utm_term', 150)->nullable()->after('utm_campaign');
            $table->string('landing_page', 255)->nullable()->after('utm_term');
            $table->unsignedInteger('estimated_value_eur')->nullable()->after('landing_page');
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn([
                'gclid',
                'utm_source',
                'utm_medium',
                'utm_campaign',
                'utm_term',
                'landing_page',
                'estimated_value_eur',
            ]);
        });
    }
};
