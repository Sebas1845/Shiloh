<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zone_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('delivery_zone_id')
                ->constrained('delivery_zones')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('day_of_week'); // 0 domingo, 6 sábado
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(
                ['delivery_zone_id', 'day_of_week', 'is_active'],
                'dzs_zone_day_active_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zone_schedules');
    }
};
