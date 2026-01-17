<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pay_element_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->foreignId('pay_element_id')->constrained('pay_elements')->onDelete('cascade');
            $table->string('rule_type', 50)->comment('FIXED, PERCENTAGE, FORMULA');
            $table->decimal('fixed_amount', 12, 2)->nullable();
            $table->decimal('percentage', 6, 4)->nullable();
            $table->string('formula', 500)->nullable()->comment('Formule de calcul si rule_type = FORMULA');
            $table->decimal('min_amount', 12, 2)->nullable();
            $table->decimal('max_amount', 12, 2)->nullable();
            $table->json('conditions')->nullable()->comment('Conditions d\'application');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['legal_version_id', 'pay_element_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pay_element_rules');
    }
};

