<?php

use App\Support\TourCatalogDetails;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table): void {
            if (! Schema::hasColumn('tours', 'overview')) {
                $table->json('overview')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('tours', 'price_tiers')) {
                $table->json('price_tiers')->nullable()->after('price_note');
            }
            if (! Schema::hasColumn('tours', 'child_policy')) {
                $table->json('child_policy')->nullable()->after('price_tiers');
            }
            if (! Schema::hasColumn('tours', 'pickup_note')) {
                $table->json('pickup_note')->nullable()->after('child_policy');
            }
            if (! Schema::hasColumn('tours', 'exclusions')) {
                $table->json('exclusions')->nullable()->after('inclusions');
            }
            if (! Schema::hasColumn('tours', 'good_to_know')) {
                $table->json('good_to_know')->nullable()->after('itinerary');
            }
        });

        $details = TourCatalogDetails::all();
        foreach ($details as $slug => $data) {
            $update = [
                'price_eur' => $data['price_eur'],
                'price_tiers' => json_encode($data['price_tiers'], JSON_UNESCAPED_UNICODE),
                'child_policy' => json_encode($data['child_policy'], JSON_UNESCAPED_UNICODE),
                'pickup_note' => json_encode($data['pickup_note'], JSON_UNESCAPED_UNICODE),
                'exclusions' => json_encode($data['exclusions'], JSON_UNESCAPED_UNICODE),
                'good_to_know' => json_encode($data['good_to_know'], JSON_UNESCAPED_UNICODE),
            ];

            foreach (['overview', 'duration', 'pickup', 'inclusions', 'itinerary'] as $field) {
                if (isset($data[$field])) {
                    $update[$field] = json_encode($data[$field], JSON_UNESCAPED_UNICODE);
                }
            }

            DB::table('tours')->where('slug', $slug)->update($update);
        }
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table): void {
            $cols = array_filter(
                ['overview', 'price_tiers', 'child_policy', 'pickup_note', 'exclusions', 'good_to_know'],
                fn (string $col): bool => Schema::hasColumn('tours', $col)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
