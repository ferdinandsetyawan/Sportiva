<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1 = Monday .. 7 = Sunday (ISO-8601)
            $table->boolean('is_open')->default(true);
            $table->time('open_time');
            $table->time('close_time');
            $table->time('peak_start_time')->nullable();
            $table->time('peak_end_time')->nullable();
            $table->unsignedBigInteger('peak_price_per_hour')->nullable();
            $table->timestamps();

            $table->unique(['facility_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_schedules');
    }
};
