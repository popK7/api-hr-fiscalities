<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('code', 50);
            $table->string('name', 100);
            $table->decimal('min_salary', 12, 2)->nullable()->comment('Salaire minimum');
            $table->decimal('max_salary', 12, 2)->nullable()->comment('Salaire maximum');
            $table->decimal('smig', 12, 2)->nullable()->comment('Salaire minimum interprofessionnel garanti');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_scales');
    }
};

