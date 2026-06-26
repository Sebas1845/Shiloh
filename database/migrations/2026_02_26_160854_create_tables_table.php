<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tables', function (Blueprint $table) {
            $table->id();

            $table->string('name', 60); // "Mesa 1", "Terraza 2"
            $table->unsignedInteger('capacity')->default(2);

            // token para QR (para pedir desde la mesa)
            $table->uuid('qr_token')->unique();

            $table->boolean('is_active')->default(true);

            // estado operacional de la mesa (no confundir con el pedido)
            $table->enum('status', ['available', 'occupied', 'reserved', 'disabled'])
                ->default('available');

            $table->timestamps();

            $table->index(['is_active', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};