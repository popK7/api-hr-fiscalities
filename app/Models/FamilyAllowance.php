<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyAllowance extends Model
{
    protected $fillable = [
        'legal_version_id',
        'relationship',
        'max_count',
        'amount_per_person',
        'max_total_amount',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount_per_person' => 'decimal:2',
            'max_total_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

