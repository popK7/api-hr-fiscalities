<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('code', 50)->comment('EXEMPTION_CODE');
            $table->string('name', 100);
            $table->enum('type', ['TAX', 'CONTRIBUTION', 'BOTH'])->default('TAX');
            $table->decimal('amount', 12, 2)->nullable()->comment('Montant d\'exemption fixe');
            $table->decimal('percentage', 5, 4)->nullable()->comment('Pourcentage d\'exemption');
            $table->decimal('max_amount', 12, 2)->nullable()->comment('Montant maximum d\'exemption');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index(['legal_version_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exemptions');
    }
};

