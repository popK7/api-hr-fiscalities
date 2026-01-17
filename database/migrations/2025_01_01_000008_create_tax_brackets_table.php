<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_brackets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->decimal('from_amount', 12, 2)->comment('Montant minimum de la tranche');
            $table->decimal('to_amount', 12, 2)->nullable()->comment('Montant maximum (null = illimité)');
            $table->decimal('rate', 5, 4)->comment('Taux d\'imposition (0.3000 = 30%)');
            $table->decimal('fixed_amount', 12, 2)->default(0)->comment('Montant fixe à déduire');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['legal_version_id', 'from_amount']);
            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_brackets');
    }
};

