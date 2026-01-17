<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Holiday extends Model
{
    protected $fillable = [
        'legal_version_id',
        'day_type_id',
        'date',
        'name',
        'is_fixed',
        'is_paid',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_fixed' => 'boolean',
            'is_paid' => 'boolean',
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

