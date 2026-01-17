<?php

namespace App\Services\PayrollEngine\Services;

/**
 * Service de calcul du coût total employeur
 * Coût = Brut + Charges patronales
 */
class EmployerCostCalculator
{
    public function calculate(float $grossSalary, float $employerContributions): float
    {
        return $grossSalary + $employerContributions;
    }
}

