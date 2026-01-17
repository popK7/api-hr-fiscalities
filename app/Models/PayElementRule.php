<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayElementRule extends Model
{
    protected $fillable = [
        'legal_version_id',
        'pay_element_id',
        'rule_type',
        'fixed_amount',
        'percentage',
        'formula',
        'min_amount',
        'max_amount',
        'conditions',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fixed_amount' => 'decimal:2',
            'percentage' => 'decimal:4',
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'conditions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function payElement(): BelongsTo
    {
        return $this->belongsTo(PayElement::class);
    }
}

