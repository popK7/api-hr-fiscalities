<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxBracket extends Model
{
    protected $fillable = [
        'legal_version_id',
        'from_amount',
        'to_amount',
        'rate',
        'fixed_amount',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'from_amount' => 'decimal:2',
            'to_amount' => 'decimal:2',
            'rate' => 'decimal:4',
            'fixed_amount' => 'decimal:2',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function appliesTo(float $amount): bool
    {
        if ($amount < $this->from_amount) {
            return false;
        }

        if ($this->to_amount !== null && $amount > $this->to_amount) {
            return false;
        }

        return true;
    }
}

