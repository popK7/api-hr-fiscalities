<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalculationLine extends Model
{
    protected $fillable = [
        'payroll_calculation_id',
        'pay_element_id',
        'line_code',
        'line_label',
        'line_type',
        'base_amount',
        'rate',
        'calculated_amount',
        'sort_order',
        'calculation_details',
    ];

    protected function casts(): array
    {
        return [
            'base_amount' => 'decimal:2',
            'rate' => 'decimal:4',
            'calculated_amount' => 'decimal:2',
            'calculation_details' => 'array',
        ];
    }

    public function payrollCalculation(): BelongsTo
    {
        return $this->belongsTo(PayrollCalculation::class);
    }

    public function payElement(): BelongsTo
    {
        return $this->belongsTo(PayElement::class);
    }
}

