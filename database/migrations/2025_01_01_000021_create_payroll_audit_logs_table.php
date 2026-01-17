<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_calculation_id')->nullable()->constrained('payroll_calculations')->onDelete('set null');
            $table->string('action', 50)->comment('CALCULATE, RECALCULATE, VERIFY, REJECT');
            $table->string('reference', 100)->nullable();
            $table->json('input_data')->nullable()->comment('Données d\'entrée');
            $table->json('output_data')->nullable()->comment('Données de sortie');
            $table->string('calculated_by', 100)->nullable();
            $table->timestamp('action_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('payroll_calculation_id');
            $table->index(['action', 'action_at']);
            $table->index('reference');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_audit_logs');
    }
};

