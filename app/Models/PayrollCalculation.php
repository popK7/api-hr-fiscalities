<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollCalculation extends Model
{
    protected $fillable = [
        'legal_version_id',
        'reference',
        'employee_reference',
        'period_type',
        'period_year',
        'period_month',
        'period_week',
        'period_start_date',
        'period_end_date',
        'gross_salary',
        'total_earnings',
        'total_employee_contributions',
        'taxable_amount',
        'tax_amount',
        'net_salary',
        'total_employer_contributions',
        'total_cost',
        'payload_hash',
        'payload_snapshot',
        'calculated_by',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'period_start_date' => 'date',
            'period_end_date' => 'date',
            'gross_salary' => 'decimal:2',
            'total_earnings' => 'decimal:2',
            'total_employee_contributions' => 'decimal:2',
            'taxable_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'total_employer_contributions' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'payload_snapshot' => 'array',
            'calculated_at' => 'datetime',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function calculationLines(): HasMany
    {
        return $this->hasMany(CalculationLine::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(PayrollAuditLog::class);
    }
}

