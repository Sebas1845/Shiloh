<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_location_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_location_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_manager')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->unique(['store_location_id', 'user_id']);
            $table->index(['user_id', 'is_active']);
            $table->index(['store_location_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_location_user');
    }
};
