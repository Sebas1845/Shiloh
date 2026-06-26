<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            $table->string('name', 160);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();

            // Precio base del producto
            $table->decimal('base_price', 12, 2)->default(0);

            // Banderas de negocio
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('track_stock')->default(false);

            // Inventario
            $table->integer('stock')->default(0);

            // Orden visual
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->timestamps();

            $table->index(['category_id', 'is_active'], 'products_category_active_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};