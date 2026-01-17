<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContributionCeiling extends Model
{
    protected $fillable = [
        'legal_version_id',
        'contribution_rule_id',
        'year',
        'monthly_ceiling',
        'annual_ceiling',
    ];

    protected function casts(): array
    {
        return [
            'monthly_ceiling' => 'decimal:2',
            'annual_ceiling' => 'decimal:2',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function contributionRule(): BelongsTo
    {
        return $this->belongsTo(ContributionRule::class);
    }
}

