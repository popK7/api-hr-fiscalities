<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkingTimeRule extends Model
{
    protected $fillable = [
        'legal_version_id',
        'weekly_hours',
        'monthly_hours',
        'working_days_per_week',
        'daily_start_time',
        'daily_end_time',
        'daily_break_minutes',
    ];

    protected function casts(): array
    {
        return [
            'weekly_hours' => 'decimal:2',
            'monthly_hours' => 'decimal:2',
            'daily_start_time' => 'datetime:H:i:s',
            'daily_end_time' => 'datetime:H:i:s',
            'daily_break_minutes' => 'decimal:0',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

