<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('restrict');
            $table->string('reference', 100)->unique()->comment('Référence unique du calcul');
            $table->string('employee_reference', 100)->comment('Référence employé (venant de l\'app RH)');
            $table->string('period_type', 20)->comment('MONTHLY, WEEKLY, BIWEEKLY');
            $table->year('period_year');
            $table->tinyInteger('period_month')->nullable();
            $table->tinyInteger('period_week')->nullable();
            $table->date('period_start_date');
            $table->date('period_end_date');
            
            // Résultats du calcul
            $table->decimal('gross_salary', 12, 2)->default(0);
            $table->decimal('total_earnings', 12, 2)->default(0);
            $table->decimal('total_employee_contributions', 12, 2)->default(0);
            $table->decimal('taxable_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2)->default(0);
            $table->decimal('total_employer_contributions', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            
            // Audit
            $table->text('payload_hash')->comment('Hash du payload reçu de l\'app RH');
            $table->json('payload_snapshot')->nullable()->comment('Snapshot du payload pour recalcul');
            $table->string('calculated_by', 100)->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->index(['legal_version_id', 'period_year', 'period_month']);
            $table->index('employee_reference');
            $table->index('reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_calculations');
    }
};

