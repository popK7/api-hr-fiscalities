<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxExemption extends Model
{
    protected $fillable = [
        'legal_version_id',
        'tax_bracket_id',
        'code',
        'name',
        'exemption_amount',
        'exemption_type',
        'conditions',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'exemption_amount' => 'decimal:2',
            'conditions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function taxBracket(): BelongsTo
    {
        return $this->belongsTo(TaxBracket::class);
    }
}

