<?php

namespace App\Services\PayrollEngine\Services;

use App\Models\LegalVersion;
use App\Models\TaxBracket;
use App\Models\FamilyAllowance;

/**
 * Service de calcul de l'impôt sur le revenu
 * Basé sur tax_brackets et family_allowances
 */
class TaxCalculator
{
    public function calculate(LegalVersion $legalVersion, float $taxableAmount, array $payload): float
    {
        if ($taxableAmount <= 0) {
            return 0.0;
        }

        // Appliquer les abattements familiaux
        $familyAllowance = $this->calculateFamilyAllowance($legalVersion, $payload);
        $taxableAmountAfterAllowance = max(0, $taxableAmount - $familyAllowance);

        // Récupérer les tranches d'impôt
        $brackets = $legalVersion->taxBrackets()
            ->orderBy('from_amount', 'asc')
            ->get();

        // Calcul progressif par tranches
        $totalTax = 0.0;
        $remainingAmount = $taxableAmountAfterAllowance;

        foreach ($brackets as $bracket) {
            if ($remainingAmount <= 0) {
                break;
            }

            if (!$bracket->appliesTo($taxableAmountAfterAllowance)) {
                continue;
            }

            $bracketMax = $bracket->to_amount ?? PHP_FLOAT_MAX;
            $bracketMin = $bracket->from_amount;

            // Montant dans cette tranche
            $amountInBracket = min($remainingAmount, $bracketMax - $bracketMin + 1);

            if ($amountInBracket <= 0) {
                continue;
            }

            // Calculer l'impôt pour cette tranche
            $bracketTax = ($amountInBracket * $bracket->rate) + $bracket->fixed_amount;
            $totalTax += $bracketTax;

            $remainingAmount -= $amountInBracket;
        }

        return max(0, $totalTax);
    }

    protected function calculateFamilyAllowance(LegalVersion $legalVersion, array $payload): float
    {
        $totalAllowance = 0.0;
        $familyMembers = $payload['family_members'] ?? [];

        $allowances = $legalVersion->familyAllowances()
            ->where('is_active', true)
            ->get();

        foreach ($allowances as $allowance) {
            $count = $this->countFamilyMembers($familyMembers, $allowance->relationship);
            $count = min($count, $allowance->max_count ?? $count);

            $allowanceAmount = $count * $allowance->amount_per_person;

            if ($allowance->max_total_amount) {
                $allowanceAmount = min($allowanceAmount, $allowance->max_total_amount);
            }

            $totalAllowance += $allowanceAmount;
        }

        return $totalAllowance;
    }

    protected function countFamilyMembers(array $familyMembers, string $relationship): int
    {
        return count(array_filter($familyMembers, function ($member) use ($relationship) {
            return ($member['relationship'] ?? '') === $relationship;
        }));
    }
}

