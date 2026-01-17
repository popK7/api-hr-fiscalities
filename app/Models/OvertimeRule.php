<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OvertimeRule extends Model
{
    protected $fillable = [
        'legal_version_id',
        'day_type_id',
        'hours_from',
        'hours_to',
        'multiplier',
        'sort_order',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'multiplier' => 'decimal:4',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function dayType(): BelongsTo
    {
        return $this->belongsTo(DayType::class);
    }
}

