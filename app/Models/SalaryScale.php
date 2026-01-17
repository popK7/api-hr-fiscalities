<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryScale extends Model
{
    protected $fillable = [
        'legal_version_id',
        'code',
        'name',
        'min_salary',
        'max_salary',
        'smig',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_salary' => 'decimal:2',
            'max_salary' => 'decimal:2',
            'smig' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

