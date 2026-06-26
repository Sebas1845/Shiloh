<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->nullOnDelete();

            // Snapshot del producto al momento del pedido
            $table->string('product_name', 160);
            $table->string('variant_name', 120)->nullable();

            // Cantidad y precios
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('addons_total', 12, 2)->default(0);
            $table->decimal('line_subtotal', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);

            // Observaciones del producto
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'created_at'], 'order_items_order_created_index');
            $table->index('product_id', 'order_items_product_id_index');
            $table->index('product_variant_id', 'order_items_variant_id_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};