<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('day_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('code', 50)->comment('WORKDAY, WEEKEND, HOLIDAY, NIGHT');
            $table->string('name', 100);
            $table->boolean('is_working_day')->default(true);
            $table->boolean('is_paid')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day_types');
    }
};

