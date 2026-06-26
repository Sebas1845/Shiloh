<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            $table->string('group', 60)->default('general')->index();
            $table->string('key', 120)->unique();

            // string | text | integer | decimal | boolean | json
            $table->string('type', 30)->default('string')->index();

            $table->longText('value')->nullable();

            $table->string('label', 160)->nullable();
            $table->text('description')->nullable();

            $table->boolean('is_public')->default(false)->index();
            $table->boolean('is_editable')->default(true)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};