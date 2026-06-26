<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_registration_flows', function (Blueprint $table) {
            $table->id();

            $table->string('email', 160)->unique();
            $table->timestamp('email_verified_at')->nullable();

            $table->string('name', 140)->nullable();
            $table->string('document_type', 20)->nullable();
            $table->string('document_number', 50)->nullable()->index();

            $table->string('phone', 30)->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('phone_verification_channel', 20)->nullable();
            // sms | whatsapp | manual

            $table->json('address_data')->nullable();

            $table->string('password')->nullable();

            $table->string('status', 40)->default('pending_email_verification')->index();
            // pending_email_verification
            // pending_identity
            // pending_address
            // pending_phone_verification
            // pending_password
            // completed
            // expired

            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_registration_flows');
    }
};