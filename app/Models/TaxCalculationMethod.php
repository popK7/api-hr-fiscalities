<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxCalculationMethod extends Model
{
    protected $fillable = [
        'legal_version_id',
        'method_type',
        'description',
        'parameters',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'parameters' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

