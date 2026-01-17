<?php

namespace App\Services\PayrollEngine\Services;

use App\Models\LegalVersion;
use App\Models\OvertimeRule;

/**
 * Service de calcul des heures supplémentaires
 * Basé sur working_time_rules, overtime_rules et day_types
 */
class OvertimeCalculator
{
    public function calculate(LegalVersion $legalVersion, array $payload, float $baseSalary): float
    {
        $totalOvertime = 0.0;

        // Calculer le taux horaire
        $hourlyRate = $this->calculateHourlyRate($baseSalary, $payload);

        // Si breakdown fourni, calculer séparément chaque type
        if (isset($payload['overtime_breakdown']) && is_array($payload['overtime_breakdown'])) {
            // Heures à 25%
            if (isset($payload['overtime_breakdown']['25_percent']) && $payload['overtime_breakdown']['25_percent'] > 0) {
                $hours25 = $payload['overtime_breakdown']['25_percent'];
                $rule25 = $this->getOvertimeRuleByMultiplier($legalVersion, 1.25, $payload['overtime_day_type'] ?? 'WORKDAY');
                if ($rule25) {
                    $totalOvertime += $hours25 * $hourlyRate * 1.25;
                }
            }

            // Heures à 50%
            if (isset($payload['overtime_breakdown']['50_percent']) && $payload['overtime_breakdown']['50_percent'] > 0) {
                $hours50 = $payload['overtime_breakdown']['50_percent'];
                $rule50 = $this->getOvertimeRuleByMultiplier($legalVersion, 1.50, $payload['overtime_day_type'] ?? 'WORKDAY');
                if ($rule50) {
                    $totalOvertime += $hours50 * $hourlyRate * 1.50;
                }
            }

            // Heures de nuit
            if (isset($payload['night_hours']) && $payload['night_hours'] > 0) {
                $nightHours = $payload['night_hours'];
                $nightRule = $this->getOvertimeRuleByMultiplier($legalVersion, 1.25, 'NIGHT');
                if ($nightRule) {
                    $totalOvertime += $nightHours * $hourlyRate * ($nightRule->multiplier ?? 1.25);
                }
            }
        } else {
            // Calcul classique (total heures)
            if (isset($payload['overtime_hours']) && $payload['overtime_hours'] > 0) {
                $overtimeHours = $payload['overtime_hours'];
                $dayType = $payload['overtime_day_type'] ?? 'WORKDAY';

                // Récupérer la règle d'heures supplémentaires applicable
                $overtimeRule = $this->getApplicableOvertimeRule($legalVersion, $overtimeHours, $dayType);

                if ($overtimeRule) {
                    $multiplier = $overtimeRule->multiplier ?? 1.0;
                    $totalOvertime = $overtimeHours * $hourlyRate * $multiplier;
                }
            }
        }

        return $totalOvertime;
    }

    protected function getOvertimeRuleByMultiplier(LegalVersion $legalVersion, float $multiplier, string $dayType): ?OvertimeRule
    {
        $dayTypeModel = $legalVersion->dayTypes()
            ->where('code', $dayType)
            ->first();

        return $legalVersion->overtimeRules()
            ->where('day_type_id', $dayTypeModel?->id)
            ->where('multiplier', $multiplier)
            ->first();
    }

    protected function getApplicableOvertimeRule(LegalVersion $legalVersion, int $hours, string $dayType): ?OvertimeRule
    {
        $dayTypeModel = $legalVersion->dayTypes()
            ->where('code', $dayType)
            ->first();

        return $legalVersion->overtimeRules()
            ->where('day_type_id', $dayTypeModel?->id)
            ->where('hours_from', '<=', $hours)
            ->where(function ($query) use ($hours) {
                $query->whereNull('hours_to')
                    ->orWhere('hours_to', '>=', $hours);
            })
            ->orderBy('hours_from', 'desc')
            ->first();
    }

    protected function calculateHourlyRate(float $baseSalary, array $payload): float
    {
        $periodType = $payload['period_type'] ?? 'MONTHLY';

        // Heures mensuelles légales
        $workingTimeRule = $payload['working_time_rule'] ?? null;
        $monthlyHours = $workingTimeRule['monthly_hours'] ?? 173.33; // Valeur par défaut

        $monthlySalary = match ($periodType) {
            'MONTHLY' => $baseSalary,
            'WEEKLY' => $baseSalary * 4.33,
            'BIWEEKLY' => $baseSalary * 2,
            default => $baseSalary,
        };

        return $monthlySalary / $monthlyHours;
    }
}
