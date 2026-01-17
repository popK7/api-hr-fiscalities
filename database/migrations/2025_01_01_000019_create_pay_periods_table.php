<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pay_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_version_id')->constrained('legal_versions')->onDelete('cascade');
            $table->string('code', 50)->comment('MONTHLY, WEEKLY, BIWEEKLY, QUARTERLY');
            $table->string('name', 100);
            $table->integer('days_count')->comment('Nombre de jours dans la période');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['legal_version_id', 'code']);
            $table->index('legal_version_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pay_periods');
    }
};

