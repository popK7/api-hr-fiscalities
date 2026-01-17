<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculation_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_calculation_id')->constrained('payroll_calculations')->onDelete('cascade');
            $table->foreignId('pay_element_id')->nullable()->constrained('pay_elements')->onDelete('set null');
            $table->string('line_code', 50)->comment('Code de la ligne (BASE_SALARY, CNSS_EMPLOYEE, etc.)');
            $table->string('line_label', 200);
            $table->enum('line_type', ['EARNING', 'CONTRIBUTION', 'TAX', 'DEDUCTION', 'EMPLOYER_COST']);
            $table->decimal('base_amount', 12, 2)->default(0)->comment('Montant de base');
            $table->decimal('rate', 6, 4)->nullable()->comment('Taux appliqué');
            $table->decimal('calculated_amount', 12, 2)->default(0)->comment('Montant calculé');
            $table->integer('sort_order')->default(0);
            $table->json('calculation_details')->nullable()->comment('Détails du calcul (pour audit)');
            $table->timestamps();

            $table->index('payroll_calculation_id');
            $table->index(['payroll_calculation_id', 'line_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculation_lines');
    }
};

