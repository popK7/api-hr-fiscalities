<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayPeriod extends Model
{
    protected $fillable = [
        'legal_version_id',
        'code',
        'name',
        'days_count',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

