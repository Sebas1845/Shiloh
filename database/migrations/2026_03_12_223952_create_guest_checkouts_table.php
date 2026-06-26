<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_checkouts', function (Blueprint $table) {
            $table->id();

            $table->string('name', 140);
            $table->string('phone', 30);
            $table->string('email', 160)->nullable();

            $table->string('document_type', 20)->nullable();
            $table->string('document_number', 50)->nullable();

            $table->timestamp('verified_at')->nullable();
            $table->string('verification_channel', 20)->nullable(); // email, sms, whatsapp

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('phone', 'guest_checkouts_phone_index');
            $table->index('email', 'guest_checkouts_email_index');
            $table->index('document_number', 'guest_checkouts_document_number_index');
            $table->index('verified_at', 'guest_checkouts_verified_at_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_checkouts');
    }
};