<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_recalculation_queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_calculation_id')->constrained('payroll_calculations')->onDelete('cascade');
            $table->string('reason', 200)->comment('Raison du recalcul');
            $table->enum('status', ['PENDING', 'PROCESSING', 'COMPLETED', 'FAILED'])->default('PENDING');
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('payroll_calculation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_recalculation_queue');
    }
};

