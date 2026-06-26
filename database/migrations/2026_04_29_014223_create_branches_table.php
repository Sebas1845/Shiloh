<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();

            // Información básica
            $table->string('name');
            $table->string('address')->nullable();

            // Ubicación (Mapbox)
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            // Estado de la sede
            $table->boolean('is_active')->default(true);

            // DOMICILIOS

            // Si la sede acepta domicilios
            $table->boolean('delivery_enabled')->default(true);

            // Radio gratis (km)
            $table->decimal('delivery_free_radius_km', 8, 2)->default(0);

            // Radio máximo permitido (km)
            $table->decimal('delivery_max_radius_km', 8, 2)->default(0);

            // Costo por km adicional
            $table->decimal('delivery_extra_km_price', 12, 2)->default(0);

            // Opcional: costo base de domicilio
            $table->decimal('delivery_base_price', 12, 2)->default(0);

            // Horarios (opcional simple por ahora)
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};