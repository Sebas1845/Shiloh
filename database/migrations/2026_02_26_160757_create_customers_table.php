<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('name', 140);
            $table->string('phone', 30)->nullable()->index();
            $table->string('email', 160)->unique();

            $table->string('document_type', 20)->nullable();
            $table->string('document_number', 50)->nullable()->index();

            $table->string('status', 30)->default('active')->index();
            // active | blocked

            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_verified_at')->nullable();

            $table->timestamp('registered_at')->nullable();
            $table->timestamp('last_login_at')->nullable();

            $table->string('customer_code', 50)->unique()->nullable();

            $table->string('password');
            $table->rememberToken();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};