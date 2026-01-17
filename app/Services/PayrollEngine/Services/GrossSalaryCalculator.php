<?php

namespace App\Services\PayrollEngine\Services;

use App\Models\LegalVersion;

/**
 * Service de calcul du salaire brut
 */
class GrossSalaryCalculator
{
    public function calculate(LegalVersion $legalVersion, array $payload): float
    {
        // Salaire de base annuel ou mensuel
        $baseSalary = $payload['base_salary'] ?? 0;

        // Si salaire mensuel, convertir en annuel si nécessaire
        if (isset($payload['salary_period']) && $payload['salary_period'] === 'monthly') {
            $baseSalary = $baseSalary * 12;
        }

        // Retourner le salaire de base pour la période demandée
        $periodType = $payload['period_type'] ?? 'MONTHLY';

        return match ($periodType) {
            'MONTHLY' => $baseSalary / 12,
            'WEEKLY' => $baseSalary / 52,
            'BIWEEKLY' => $baseSalary / 26,
            default => $baseSalary,
        };
    }
}

