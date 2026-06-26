<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();

            $table->string('name', 140);
            $table->string('code', 60)->nullable()->unique();
            $table->text('description')->nullable();

            $table->enum('type', ['percent', 'fixed']);
            $table->decimal('value', 12, 2)->default(0);

            $table->decimal('min_order_total', 12, 2)->default(0);
            $table->decimal('max_discount', 12, 2)->nullable();

            $table->boolean('is_active')->default(true)->index();

            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};