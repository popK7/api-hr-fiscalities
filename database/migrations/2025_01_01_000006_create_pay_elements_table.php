<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pay_elements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('code', 50)->comment('BASE_SALARY, BONUS, ALLOWANCE, etc.');
            $table->string('name', 100);
            $table->enum('type', ['EARNINGS', 'DEDUCTIONS'])->comment('Type d\'élément');
            $table->enum('category', ['SALARY', 'BONUS', 'ALLOWANCE', 'CONTRIBUTION', 'TAX', 'INSURANCE', 'OTHER']);
            $table->boolean('is_taxable')->default(false);
            $table->boolean('is_contributable')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index(['legal_version_id', 'type']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pay_elements');
    }
};

