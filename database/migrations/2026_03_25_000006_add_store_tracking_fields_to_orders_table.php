<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('store_location_id')
                ->nullable()
                ->after('id')
                ->constrained('store_locations')
                ->nullOnDelete();

            $table->foreignId('customer_address_id')
                ->nullable()
                ->after('customer_id')
                ->constrained('customer_addresses')
                ->nullOnDelete();

            $table->foreignId('created_by_user_id')
                ->nullable()
                ->after('store_location_id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('store_location_id');
            $table->dropConstrainedForeignId('customer_address_id');
            $table->dropConstrainedForeignId('created_by_user_id');
        });
    }
};
