<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_store_location', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_location_id')->constrained()->cascadeOnDelete();

            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->decimal('price_override', 12, 2)->nullable();
            $table->integer('stock')->nullable();
            $table->unsignedInteger('preparation_time_min')->nullable();

            $table->timestamps();

            $table->unique(['product_id', 'store_location_id']);
            $table->index(['store_location_id', 'is_available']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_store_location');
    }
};
