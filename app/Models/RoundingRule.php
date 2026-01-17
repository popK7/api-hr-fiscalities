<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoundingRule extends Model
{
    protected $fillable = [
        'legal_version_id',
        'element_type',
        'rounding_method',
        'rounding_precision',
        'rounding_step',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rounding_precision' => 'decimal:2',
            'rounding_step' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

