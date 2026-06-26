<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();

            $table->string('channel', 20)->default('email');
            // email | sms | whatsapp

            $table->string('destination', 191);
            $table->string('code_hash');

            $table->string('purpose', 30)->default('login');
            // register_email | login_email | verify_phone | reset_password

            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unsignedTinyInteger('max_attempts')->default(5);

            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();

            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 512)->nullable();

            $table->timestamps();

            $table->index(['destination', 'channel'], 'otp_codes_destination_channel_index');
            $table->index(['purpose', 'expires_at'], 'otp_codes_purpose_expires_at_index');
            $table->index('consumed_at', 'otp_codes_consumed_at_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};