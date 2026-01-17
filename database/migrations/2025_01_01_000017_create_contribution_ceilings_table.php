<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contribution_ceilings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->foreignId('contribution_rule_id')->constrained('contribution_rules')->onDelete('cascade');
            $table->year('year');
            $table->decimal('monthly_ceiling', 12, 2)->comment('Plafond mensuel');
            $table->decimal('annual_ceiling', 12, 2)->comment('Plafond annuel');
            $table->timestamps();

            $table->unique(['contribution_rule_id', 'year']);
            $table->index(['legal_version_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_ceilings');
    }
};

