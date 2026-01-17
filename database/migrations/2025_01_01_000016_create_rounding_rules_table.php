<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rounding_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('element_type', 50)->comment('SALARY, CONTRIBUTION, TAX, ALL');
            $table->enum('rounding_method', ['NONE', 'UP', 'DOWN', 'NEAREST'])->default('NEAREST');
            $table->decimal('rounding_precision', 4, 2)->default(1)->comment('Précision (0.01 = centimes, 1 = unité)');
            $table->decimal('rounding_step', 6, 2)->default(1)->comment('Pas d\'arrondi (1, 5, 10, etc.)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['legal_version_id', 'element_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rounding_rules');
    }
};

