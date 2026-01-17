<?php

namespace App\Services\PayrollEngine;

use App\Models\LegalVersion;
use App\Models\PayrollCalculation;
use App\Services\PayrollEngine\Services\GrossSalaryCalculator;
use App\Services\PayrollEngine\Services\OvertimeCalculator;
use App\Services\PayrollEngine\Services\ContributionCalculator;
use App\Services\PayrollEngine\Services\TaxCalculator;
use App\Services\PayrollEngine\Services\NetSalaryCalculator;
use App\Services\PayrollEngine\Services\EmployerCostCalculator;
use App\Services\PayrollEngine\Services\RoundingService;
use App\Services\PayrollEngine\Services\AuditTrailService;
use Illuminate\Support\Str;

/**
 * Service principal de calcul de paie
 * Orchestre le pipeline de calcul complet : Brut → Net → Coût employeur
 */
class PayrollCalculator
{
    public function __construct(
        protected GrossSalaryCalculator $grossCalculator,
        protected OvertimeCalculator $overtimeCalculator,
        protected ContributionCalculator $contributionCalculator,
        protected TaxCalculator $taxCalculator,
        protected NetSalaryCalculator $netCalculator,
        protected EmployerCostCalculator $employerCostCalculator,
        protected RoundingService $roundingService,
        protected AuditTrailService $auditService
    ) {}

    /**
     * Calcule la paie complète selon le pipeline strict
     *
     * Pipeline:
     * 1. Salaire de base
     * 2. Heures supplémentaires
     * 3. Primes & avantages
     * 4. Brut total
     * 5. Cotisations sociales salarié
     * 6. Net imposable
     * 7. Impôt sur le revenu
     * 8. Net à payer
     * 9. Charges patronales
     * 10. Coût total employeur
     */
    public function calculate(array $payload): array
    {
        // 1. Récupérer la version légale active
        $legalVersion = $this->getLegalVersion($payload['country_code'], $payload['period_year']);

        // 2. Calculer le salaire brut
        $grossSalary = $this->grossCalculator->calculate($legalVersion, $payload);

        // 3. Calculer les heures supplémentaires
        $overtimeAmount = $this->overtimeCalculator->calculate($legalVersion, $payload, $grossSalary);

        // 4. Calculer les primes et avantages
        $bonusesAndAllowances = $this->calculateBonusesAndAllowances($payload);

        // 5. Brut total
        $totalGross = $grossSalary + $overtimeAmount + $bonusesAndAllowances;
        $totalGross = $this->roundingService->round($legalVersion, 'SALARY', $totalGross);

        // 6. Calculer les cotisations sociales salarié
        $employeeContributions = $this->contributionCalculator->calculateEmployeeContributions(
            $legalVersion,
            $totalGross,
            $payload
        );

        // 7. Net imposable (Brut - Cotisations salarié)
        $taxableAmount = $totalGross - $employeeContributions['total'];
        $taxableAmount = $this->roundingService->round($legalVersion, 'TAX', $taxableAmount);

        // 8. Calculer l'impôt sur le revenu
        $taxAmount = $this->taxCalculator->calculate($legalVersion, $taxableAmount, $payload);

        // 9. Calculer les retenues (avances, prêts, etc.)
        $deductions = $this->calculateDeductions($payload);

        // 10. Net à payer (Brut - Cotisations - Impôt - Retenues)
        $netSalary = $totalGross - $employeeContributions['total'] - $taxAmount - $deductions;
        $netSalary = $this->roundingService->round($legalVersion, 'SALARY', $netSalary);

        // 11. Calculer les charges patronales
        $employerContributions = $this->contributionCalculator->calculateEmployerContributions(
            $legalVersion,
            $totalGross,
            $payload
        );

        // 12. Coût total employeur (Brut + Charges patronales)
        $totalCost = $totalGross + $employerContributions['total'];
        $totalCost = $this->roundingService->round($legalVersion, 'SALARY', $totalCost);

        // 13. Enregistrer le calcul pour audit
        $calculation = $this->saveCalculation([
            'legal_version_id' => $legalVersion->id,
            'reference' => $this->generateReference($payload),
            'employee_reference' => $payload['employee_reference'],
            'period_type' => $payload['period_type'],
            'period_year' => $payload['period_year'],
            'period_month' => $payload['period_month'] ?? null,
            'period_start_date' => $payload['period_start_date'],
            'period_end_date' => $payload['period_end_date'],
            'gross_salary' => $totalGross,
            'total_earnings' => $totalGross,
            'total_employee_contributions' => $employeeContributions['total'],
            'taxable_amount' => $taxableAmount,
            'tax_amount' => $taxAmount,
            'deductions' => $deductions,
            'net_salary' => $netSalary,
            'total_employer_contributions' => $employerContributions['total'],
            'total_cost' => $totalCost,
            'payload_hash' => hash('sha256', json_encode($payload)),
            'payload_snapshot' => $payload,
            'calculated_by' => $payload['calculated_by'] ?? 'system',
            'calculated_at' => now(),
        ], [
            'gross_salary' => $grossSalary,
            'overtime' => $overtimeAmount,
            'bonuses_allowances' => $bonusesAndAllowances,
            'employee_contributions' => $employeeContributions['details'],
            'employer_contributions' => $employerContributions['details'],
        ]);

        // 13. Journaliser l'action
        $this->auditService->logCalculation($calculation, $payload);

        return [
            'calculation_id' => $calculation->id,
            'reference' => $calculation->reference,
            'gross_salary' => $totalGross,
            'overtime' => $overtimeAmount,
            'bonuses_allowances' => $bonusesAndAllowances,
            'total_earnings' => $totalGross,
            'employee_contributions' => $employeeContributions,
            'taxable_amount' => $taxableAmount,
            'tax_amount' => $taxAmount,
            'deductions' => $deductions,
            'net_salary' => $netSalary,
            'employer_contributions' => $employerContributions,
            'total_cost' => $totalCost,
            'legal_version' => [
                'country' => $legalVersion->country->name,
                'year' => $legalVersion->year,
            ],
        ];
    }

    protected function getLegalVersion(string $countryCode, int $year): LegalVersion
    {
        return LegalVersion::whereHas('country', function ($query) use ($countryCode) {
            $query->where('code', $countryCode);
        })
            ->where('year', $year)
            ->where('is_active', true)
            ->firstOrFail();
    }

    protected function calculateBonusesAndAllowances(array $payload): float
    {
        $total = 0.0;

        // Primes
        if (isset($payload['bonuses']) && is_array($payload['bonuses'])) {
            foreach ($payload['bonuses'] as $bonus) {
                $total += $bonus['amount'] ?? 0;
            }
        }

        // Avantages en nature
        if (isset($payload['allowances']) && is_array($payload['allowances'])) {
            foreach ($payload['allowances'] as $allowance) {
                $total += $allowance['amount'] ?? 0;
            }
        }

        return $total;
    }

    protected function calculateDeductions(array $payload): float
    {
        $total = 0.0;

        // Retenues (avances, prêts, etc.)
        if (isset($payload['deductions']) && is_array($payload['deductions'])) {
            foreach ($payload['deductions'] as $deduction) {
                $total += $deduction['amount'] ?? 0;
            }
        }

        return $total;
    }

    protected function saveCalculation(array $calculationData, array $details): PayrollCalculation
    {
        $calculation = PayrollCalculation::create($calculationData);

        // Enregistrer les lignes de calcul détaillées
        $sortOrder = 1;

        // Ligne: Salaire de base
        $calculation->calculationLines()->create([
            'line_code' => 'BASE_SALARY',
            'line_label' => 'Salaire de base',
            'line_type' => 'EARNING',
            'base_amount' => $details['gross_salary'],
            'calculated_amount' => $details['gross_salary'],
            'sort_order' => $sortOrder++,
        ]);

        // Ligne: Heures supplémentaires
        if ($details['overtime'] > 0) {
            $calculation->calculationLines()->create([
                'line_code' => 'OVERTIME',
                'line_label' => 'Heures supplémentaires',
                'line_type' => 'EARNING',
                'base_amount' => $details['overtime'],
                'calculated_amount' => $details['overtime'],
                'sort_order' => $sortOrder++,
            ]);
        }

        // Lignes: Cotisations salarié
        foreach ($details['employee_contributions'] as $contribution) {
            $calculation->calculationLines()->create([
                'pay_element_id' => $contribution['pay_element_id'] ?? null,
                'line_code' => $contribution['code'],
                'line_label' => $contribution['name'],
                'line_type' => 'CONTRIBUTION',
                'base_amount' => $contribution['base'],
                'rate' => $contribution['rate'],
                'calculated_amount' => $contribution['amount'],
                'calculation_details' => $contribution,
                'sort_order' => $sortOrder++,
            ]);
        }

        // Ligne: Impôt
        $calculation->calculationLines()->create([
            'line_code' => 'TAX',
            'line_label' => 'Impôt sur le revenu',
            'line_type' => 'TAX',
            'base_amount' => $calculationData['taxable_amount'],
            'calculated_amount' => $calculationData['tax_amount'],
            'sort_order' => $sortOrder++,
        ]);

        // Lignes: Charges patronales
        foreach ($details['employer_contributions'] as $contribution) {
            $calculation->calculationLines()->create([
                'pay_element_id' => $contribution['pay_element_id'] ?? null,
                'line_code' => $contribution['code'],
                'line_label' => $contribution['name'] . ' (Employeur)',
                'line_type' => 'EMPLOYER_COST',
                'base_amount' => $contribution['base'],
                'rate' => $contribution['rate'],
                'calculated_amount' => $contribution['amount'],
                'calculation_details' => $contribution,
                'sort_order' => $sortOrder++,
            ]);
        }

        return $calculation;
    }

    protected function generateReference(array $payload): string
    {
        return sprintf(
            'PAY-%s-%s-%s-%s',
            $payload['country_code'],
            $payload['period_year'],
            str_pad($payload['period_month'] ?? '00', 2, '0', STR_PAD_LEFT),
            strtoupper(Str::random(8))
        );
    }
}
