<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contribution_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->foreignId('pay_element_id')->nullable()->constrained('pay_elements')->onDelete('set null');
            $table->string('code', 50)->comment('CNSS, IPRES, CSS, CNPS, INSS, etc.');
            $table->string('name', 100);
            $table->decimal('employee_rate', 6, 4)->default(0)->comment('Taux employé (0.0550 = 5.5%)');
            $table->decimal('employer_rate', 6, 4)->default(0)->comment('Taux employeur');
            $table->decimal('ceiling_amount', 12, 2)->nullable()->comment('Plafond de cotisation');
            $table->decimal('floor_amount', 12, 2)->default(0)->comment('Plancher de cotisation');
            $table->enum('calculation_base', ['GROSS_SALARY', 'NET_SALARY', 'TAXABLE_AMOUNT'])->default('GROSS_SALARY');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index(['legal_version_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_rules');
    }
};

