<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContributionRule extends Model
{
    protected $fillable = [
        'legal_version_id',
        'pay_element_id',
        'code',
        'name',
        'employee_rate',
        'employer_rate',
        'ceiling_amount',
        'floor_amount',
        'calculation_base',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'employee_rate' => 'decimal:4',
            'employer_rate' => 'decimal:4',
            'ceiling_amount' => 'decimal:2',
            'floor_amount' => 'decimal:2',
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

    public function contributionCeilings(): HasMany
    {
        return $this->hasMany(ContributionCeiling::class);
    }
}

