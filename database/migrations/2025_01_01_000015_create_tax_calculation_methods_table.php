<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_calculation_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('method_type', 50)->comment('PROGRESSIVE, FLAT, SLIDING_SCALE');
            $table->string('description', 500)->nullable();
            $table->json('parameters')->nullable()->comment('Paramètres spécifiques à la méthode');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['legal_version_id', 'method_type']);
            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_calculation_methods');
    }
};

