<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_loyalty_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->string('loyalty_code', 50)->unique();
            $table->unsignedInteger('points_balance')->default(0);
            $table->unsignedInteger('completed_orders_count')->default(0);
            $table->decimal('completed_orders_amount', 12, 2)->default(0);
            $table->string('tier', 30)->default('base');
            $table->timestamp('last_reward_at')->nullable();

            $table->timestamps();

            $table->unique('customer_id', 'customer_loyalty_accounts_customer_id_unique');
            $table->index('tier', 'customer_loyalty_accounts_tier_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_loyalty_accounts');
    }
};