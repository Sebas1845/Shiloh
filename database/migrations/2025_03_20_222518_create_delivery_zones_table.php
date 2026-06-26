<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_location_id')
                ->constrained('store_locations')
                ->cascadeOnDelete();

            $table->string('name', 120);
            $table->string('slug', 140)->unique();

            $table->string('city', 120);
            $table->string('state', 120)->nullable();
            $table->string('country_code', 2)->default('CO');

            $table->boolean('is_active')->default(true);
            $table->boolean('has_coverage')->default(true);

            $table->decimal('base_fee', 12, 2)->default(0);
            $table->decimal('free_delivery_min_total', 12, 2)->nullable();
            $table->decimal('max_distance_km', 8, 2)->nullable();

            $table->unsignedInteger('estimated_time_min')->nullable();
            $table->unsignedInteger('estimated_time_max')->nullable();

            $table->unsignedInteger('sort_order')->default(1);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['city', 'state', 'is_active']);
            $table->index(['store_location_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};