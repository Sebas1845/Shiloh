<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_addons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')
                ->constrained('order_items')
                ->cascadeOnDelete();

            $table->foreignId('product_addon_id')
                ->nullable()
                ->constrained('product_addons')
                ->nullOnDelete();

            // Snapshot del addon
            $table->string('addon_name', 120);

            // Precio y cantidad del addon
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);

            $table->timestamps();

            $table->index(['order_item_id', 'created_at'], 'order_item_addons_item_created_index');
            $table->index('product_addon_id', 'order_item_addons_product_addon_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_addons');
    }
};