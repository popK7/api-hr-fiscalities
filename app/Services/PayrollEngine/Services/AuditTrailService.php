<?php

namespace App\Services\PayrollEngine\Services;

use App\Models\PayrollCalculation;
use App\Models\PayrollAuditLog;

/**
 * Service de traçabilité et audit des calculs
 */
class AuditTrailService
{
    public function logCalculation(PayrollCalculation $calculation, array $payload): void
    {
        PayrollAuditLog::create([
            'payroll_calculation_id' => $calculation->id,
            'action' => 'CALCULATE',
            'reference' => $calculation->reference,
            'input_data' => $payload,
            'output_data' => [
                'gross_salary' => $calculation->gross_salary,
                'net_salary' => $calculation->net_salary,
                'total_cost' => $calculation->total_cost,
            ],
            'calculated_by' => $payload['calculated_by'] ?? 'system',
            'action_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function logRecalculate(PayrollCalculation $calculation, string $reason): void
    {
        PayrollAuditLog::create([
            'payroll_calculation_id' => $calculation->id,
            'action' => 'RECALCULATE',
            'reference' => $calculation->reference,
            'calculated_by' => auth()->user()?->name ?? 'system',
            'action_at' => now(),
            'notes' => $reason,
        ]);
    }
}

