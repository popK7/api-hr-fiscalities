<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('working_time_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->decimal('weekly_hours', 5, 2)->comment('Heures légales hebdomadaires');
            $table->decimal('monthly_hours', 6, 2)->comment('Heures légales mensuelles');
            $table->integer('working_days_per_week')->default(5);
            $table->time('daily_start_time')->nullable();
            $table->time('daily_end_time')->nullable();
            $table->decimal('daily_break_minutes', 4, 0)->default(60);
            $table->timestamps();

            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('working_time_rules');
    }
};

