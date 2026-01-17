<?php

namespace App\Services\PayrollEngine\Services;

/**
 * Service de calcul du salaire net
 * Net = Brut - Cotisations salarié - Impôt
 */
class NetSalaryCalculator
{
    public function calculate(float $grossSalary, float $employeeContributions, float $taxAmount): float
    {
        return max(0, $grossSalary - $employeeContributions - $taxAmount);
    }
}

