<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('delivery_zone_id')
                ->nullable()
                ->constrained('delivery_zones')
                ->nullOnDelete();

            $table->string('label', 60)->default('Principal');

            $table->string('recipient_name', 140)->nullable();
            $table->string('phone', 30)->nullable();

            $table->string('city', 120);
            $table->string('state', 120)->nullable();
            $table->string('country_code', 2)->default('CO');

            $table->string('zone_type', 30)->nullable();
            $table->string('zone_name', 140)->nullable();
            $table->string('zone_slug', 160)->nullable();

            $table->string('address_line', 255);
            $table->string('formatted_address', 255)->nullable();
            $table->string('mapbox_place_id', 191)->nullable();

            $table->string('property_type', 30)->nullable();
            $table->string('block', 60)->nullable();
            $table->string('tower', 60)->nullable();
            $table->string('floor', 30)->nullable();
            $table->string('apartment', 30)->nullable();
            $table->string('reference', 255)->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('source', 20)->default('manual'); // manual,mapbox,gps
            $table->string('coverage_status', 20)->default('pending'); // pending,covered,uncovered
            $table->decimal('delivery_fee', 12, 2)->nullable();
            $table->unsignedInteger('estimated_time_min')->nullable();
            $table->unsignedInteger('estimated_time_max')->nullable();
            $table->decimal('distance_km', 8, 3)->nullable();

            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('validated_at')->nullable();

            $table->timestamps();

            $table->index(['customer_id', 'is_default']);
            $table->index(['city', 'state']);
            $table->index(['coverage_status', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};