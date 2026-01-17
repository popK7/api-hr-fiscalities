<?php

namespace App\Services\PayrollEngine\Services;

use App\Models\LegalVersion;
use App\Models\ContributionRule;

/**
 * Service de calcul des cotisations sociales
 */
class ContributionCalculator
{
    public function calculateEmployeeContributions(LegalVersion $legalVersion, float $grossSalary, array $payload): array
    {
        $contributions = [];
        $total = 0.0;

        $rules = $legalVersion->contributionRules()
            ->where('is_active', true)
            ->where('employee_rate', '>', 0)
            ->get();

        foreach ($rules as $rule) {
            $base = $this->getCalculationBase($rule, $grossSalary, $payload);
            $amount = $this->calculateContributionAmount($rule, $base);

            $contributions[] = [
                'code' => $rule->code,
                'name' => $rule->name,
                'pay_element_id' => $rule->pay_element_id,
                'base' => $base,
                'rate' => $rule->employee_rate,
                'amount' => $amount,
            ];

            $total += $amount;
        }

        return [
            'total' => $total,
            'details' => $contributions,
        ];
    }

    public function calculateEmployerContributions(LegalVersion $legalVersion, float $grossSalary, array $payload): array
    {
        $contributions = [];
        $total = 0.0;

        $rules = $legalVersion->contributionRules()
            ->where('is_active', true)
            ->where('employer_rate', '>', 0)
            ->get();

        foreach ($rules as $rule) {
            $base = $this->getCalculationBase($rule, $grossSalary, $payload);
            $amount = $this->calculateEmployerContributionAmount($rule, $base);

            $contributions[] = [
                'code' => $rule->code,
                'name' => $rule->name,
                'pay_element_id' => $rule->pay_element_id,
                'base' => $base,
                'rate' => $rule->employer_rate,
                'amount' => $amount,
            ];

            $total += $amount;
        }

        return [
            'total' => $total,
            'details' => $contributions,
        ];
    }

    protected function getCalculationBase(ContributionRule $rule, float $grossSalary, array $payload): float
    {
        return match ($rule->calculation_base) {
            'GROSS_SALARY' => $grossSalary,
            'NET_SALARY' => $payload['net_salary'] ?? $grossSalary,
            'TAXABLE_AMOUNT' => $payload['taxable_amount'] ?? $grossSalary,
            default => $grossSalary,
        };
    }

    protected function calculateContributionAmount(ContributionRule $rule, float $base): float
    {
        // Appliquer le plancher
        if ($base < $rule->floor_amount) {
            return 0.0;
        }

        // Appliquer le plafond
        $baseAmount = min($base, $rule->ceiling_amount ?? PHP_FLOAT_MAX);

        // Calculer le montant
        $amount = $baseAmount * $rule->employee_rate;

        return max(0, $amount);
    }

    protected function calculateEmployerContributionAmount(ContributionRule $rule, float $base): float
    {
        // Appliquer le plancher
        if ($base < $rule->floor_amount) {
            return 0.0;
        }

        // Appliquer le plafond
        $baseAmount = min($base, $rule->ceiling_amount ?? PHP_FLOAT_MAX);

        // Calculer le montant
        $amount = $baseAmount * $rule->employer_rate;

        return max(0, $amount);
    }
}

