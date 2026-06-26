<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('status', 30);
            $table->string('changed_by_type', 30)->nullable(); // user, customer, system
            $table->unsignedBigInteger('changed_by_id')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'created_at'], 'order_status_histories_order_created_index');
            $table->index('status', 'order_status_histories_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};