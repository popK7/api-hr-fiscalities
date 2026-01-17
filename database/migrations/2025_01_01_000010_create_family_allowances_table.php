<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_allowances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('relationship', 50)->comment('SPOUSE, CHILD, DEPENDENT');
            $table->integer('max_count')->nullable()->comment('Nombre maximum (null = illimité)');
            $table->decimal('amount_per_person', 12, 2)->comment('Montant par personne');
            $table->decimal('max_total_amount', 12, 2)->nullable()->comment('Montant total maximum');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['legal_version_id', 'relationship']);
            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_allowances');
    }
};

