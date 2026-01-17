<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollAuditLog extends Model
{
    protected $fillable = [
        'payroll_calculation_id',
        'action',
        'reference',
        'input_data',
        'output_data',
        'calculated_by',
        'action_at',
        'ip_address',
        'user_agent',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'input_data' => 'array',
            'output_data' => 'array',
            'action_at' => 'datetime',
        ];
    }

    public function payrollCalculation(): BelongsTo
    {
        return $this->belongsTo(PayrollCalculation::class);
    }
}

