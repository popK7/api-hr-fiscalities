<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tax_exemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->foreignId('tax_bracket_id')->nullable()->constrained('tax_brackets')->onDelete('set null');
            $table->string('code', 50);
            $table->string('name', 100);
            $table->decimal('exemption_amount', 12, 2)->comment('Montant d\'exonération');
            $table->enum('exemption_type', ['FIXED', 'PERCENTAGE', 'BRACKET_ADJUSTMENT'])->default('FIXED');
            $table->json('conditions')->nullable()->comment('Conditions d\'application (situation familiale, etc.)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index(['legal_version_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_exemptions');
    }
};

