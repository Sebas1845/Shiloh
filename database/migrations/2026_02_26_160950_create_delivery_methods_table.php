<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_methods', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50)->unique(); // delivery, pickup, dine_in
            $table->string('name', 80);

            $table->boolean('enabled')->default(true)->index();
            $table->decimal('base_fee', 12, 2)->default(0);

            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_methods');
    }
};