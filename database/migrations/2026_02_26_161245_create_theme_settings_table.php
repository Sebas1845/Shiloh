<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();

            // Imágenes: lo ideal es usar Spatie Media en un model ThemeSetting
            $table->string('brand_name', 120)->default('Shiloh');
            $table->string('slogan', 180)->nullable();

            // Colores (hex)
            $table->string('primary_color', 20)->default('#f97316');
            $table->string('secondary_color', 20)->default('#111827');
            $table->string('background_color', 20)->default('#ffffff');

            // Degradado (controlado)
            $table->boolean('gradient_enabled')->default(false);
            $table->string('gradient_from', 20)->nullable(); // "#000000"
            $table->string('gradient_to', 20)->nullable();   // "#ff0000"
            $table->string('gradient_direction', 20)->default('to right'); // to right|to bottom|...

            // “Figuras” predefinidas
            $table->enum('shape_style', ['none', 'waves', 'dots', 'blobs'])->default('none');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};