<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_locations', function (Blueprint $table) {
            $table->boolean('delivery_enabled')
                ->default(false)
                ->after('is_active');

            $table->decimal('delivery_free_radius_km', 8, 2)
                ->default(0)
                ->after('delivery_enabled');

            $table->decimal('delivery_max_radius_km', 8, 2)
                ->default(0)
                ->after('delivery_free_radius_km');

            $table->decimal('delivery_extra_km_price', 12, 2)
                ->default(0)
                ->after('delivery_max_radius_km');

            $table->decimal('delivery_base_price', 12, 2)
                ->default(0)
                ->after('delivery_extra_km_price');
        });
    }

    public function down(): void
    {
        Schema::table('store_locations', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_enabled',
                'delivery_free_radius_km',
                'delivery_max_radius_km',
                'delivery_extra_km_price',
                'delivery_base_price',
            ]);
        });
    }
};