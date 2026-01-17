<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->foreignId('day_type_id')->nullable()->constrained('day_types')->onDelete('set null');
            $table->date('date');
            $table->string('name', 200);
            $table->boolean('is_fixed')->default(false)->comment('Férié fixe (même date chaque année)');
            $table->boolean('is_paid')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['legal_version_id', 'date']);
            $table->index(['legal_version_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};

