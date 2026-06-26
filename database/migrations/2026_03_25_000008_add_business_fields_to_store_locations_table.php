<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_locations', function (Blueprint $table) {
            $table->string('email', 160)->nullable()->after('phone');
            $table->string('manager_name', 140)->nullable()->after('email');
            $table->string('manager_phone', 30)->nullable()->after('manager_name');
            $table->text('description')->nullable()->after('manager_phone');
            $table->time('opens_at')->nullable()->after('description');
            $table->time('closes_at')->nullable()->after('opens_at');
        });
    }

    public function down(): void
    {
        Schema::table('store_locations', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'manager_name',
                'manager_phone',
                'description',
                'opens_at',
                'closes_at',
            ]);
        });
    }
};
