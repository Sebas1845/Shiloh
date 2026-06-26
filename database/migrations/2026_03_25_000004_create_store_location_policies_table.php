<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_location_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_location_id')->constrained()->cascadeOnDelete();

            $table->boolean('allow_delivery')->default(true);
            $table->boolean('allow_pickup')->default(true);
            $table->boolean('allow_dine_in')->default(true);

            $table->decimal('base_delivery_fee', 12, 2)->default(0);
            $table->decimal('free_delivery_min_total', 12, 2)->nullable();
            $table->decimal('min_order_amount', 12, 2)->nullable();
            $table->decimal('max_distance_km', 8, 2)->nullable();

            $table->unsignedInteger('estimated_delivery_time_min')->nullable();
            $table->unsignedInteger('estimated_delivery_time_max')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('store_location_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_location_policies');
    }
};
