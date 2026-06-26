<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loyalty_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_loyalty_account_id')
                ->constrained('customer_loyalty_accounts')
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('order_id')
                ->nullable()
                ->constrained('orders')
                ->nullOnDelete();

            $table->string('type', 20);
            // earn | redeem | bonus | adjustment | expire

            $table->integer('points');
            $table->integer('balance_before')->default(0);
            $table->integer('balance_after')->default(0);

            $table->string('description', 255)->nullable();
            $table->json('meta')->nullable();

            $table->timestamps();

            $table->index('type', 'loyalty_transactions_type_index');
            $table->index('order_id', 'loyalty_transactions_order_id_index');
            $table->index(['customer_id', 'created_at'], 'loyalty_transactions_customer_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_transactions');
    }
};