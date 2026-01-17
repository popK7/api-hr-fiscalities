<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->foreignId('day_type_id')->nullable()->constrained('day_types')->onDelete('set null');
            $table->integer('hours_from')->comment('À partir de X heures');
            $table->integer('hours_to')->nullable()->comment('Jusqu\'à X heures (null = illimité)');
            $table->decimal('multiplier', 5, 4)->comment('Multiplicateur (1.25 = 25%, 2.0 = 100%)');
            $table->integer('sort_order')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['legal_version_id', 'hours_from']);
            $table->index('day_type_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_rules');
    }
};

