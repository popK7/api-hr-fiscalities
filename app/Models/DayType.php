<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DayType extends Model
{
    protected $fillable = [
        'legal_version_id',
        'code',
        'name',
        'is_working_day',
        'is_paid',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_working_day' => 'boolean',
            'is_paid' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function overtimeRules(): HasMany
    {
        return $this->hasMany(OvertimeRule::class);
    }
}

