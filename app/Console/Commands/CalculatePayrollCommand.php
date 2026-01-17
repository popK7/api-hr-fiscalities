<?php

namespace App\Console\Commands;

use App\Services\PayrollEngine\PayrollCalculator;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CalculatePayrollCommand extends Command
{
    protected $signature = 'payroll:calculate
                            {--country=MA : Code pays (MA, SN, CI, CD, CG)}
                            {--base-salary= : Salaire de base mensuel}
                            {--status= : Statut (cadre, non-cadre)}
                            {--contract=CDI : Type de contrat (CDI, CDD, etc.)}
                            {--normal-hours= : Heures normales par mois}
                            {--overtime-25=0 : Heures supplémentaires à 25%}
                            {--overtime-50=0 : Heures supplémentaires à 50%}
                            {--night-hours=0 : Heures de nuit}
                            {--holidays=0 : Jours de congés pris}
                            {--transport=0 : Avantage transport (montant)}
                            {--bonus=0 : Prime/rendement (montant)}
                            {--advance=0 : Avance sur salaire}
                            {--year= : Année fiscale (défaut: année en cours)}
                            {--month= : Mois (défaut: mois en cours)}';

    protected $description = 'Calcule la paie d\'un employé avec tous les éléments (salaire, heures sup, cotisations, impôts)';

    public function __construct(
        protected PayrollCalculator $payrollCalculator
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('=== Calcul de Paie Multi-Pays Afrique ===');
        $this->newLine();

        // Paramètres obligatoires
        $baseSalary = $this->option('base-salary');
        if (!$baseSalary) {
            $baseSalary = $this->ask('Salaire de base mensuel (ex: 8000)');
        }

        $country = $this->option('country');
        $normalHours = $this->option('normal-hours') ?? 160;
        $year = $this->option('year') ?? date('Y');
        $month = $this->option('month') ?? date('m');

        // Calculer les dates de période
        $periodStartDate = Carbon::create($year, $month, 1)->format('Y-m-d');
        $periodEndDate = Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');

        // Construire le payload
        $payload = [
            'country_code' => $country,
            'period_type' => 'MONTHLY',
            'period_year' => (int) $year,
            'period_month' => (int) $month,
            'period_start_date' => $periodStartDate,
            'period_end_date' => $periodEndDate,
            'employee_reference' => 'EMP-CMD-' . time(),
            'base_salary' => (float) $baseSalary,
            'salary_period' => 'monthly',
            'working_hours' => (float) $normalHours,
            'overtime_hours' => ((float) $this->option('overtime-25')) + ((float) $this->option('overtime-50')),
            'overtime_breakdown' => [
                '25_percent' => (float) $this->option('overtime-25'),
                '50_percent' => (float) $this->option('overtime-50'),
            ],
            'night_hours' => (float) $this->option('night-hours'),
            'overtime_day_type' => 'WORKDAY',
            'bonuses' => [],
            'allowances' => [],
            'deductions' => [],
            'family_members' => [],
            'calculated_by' => 'command-line',
        ];

        // Ajouter les primes
        $bonusAmount = (float) $this->option('bonus');
        if ($bonusAmount > 0) {
            $payload['bonuses'][] = [
                'amount' => $bonusAmount,
                'type' => 'PERFORMANCE',
                'frequency' => 'one-time',
            ];
        }

        // Ajouter les avantages
        $transportAmount = (float) $this->option('transport');
        if ($transportAmount > 0) {
            $payload['allowances'][] = [
                'amount' => $transportAmount,
                'type' => 'TRANSPORT',
                'frequency' => 'monthly',
            ];
        }

        // Ajouter les retenues
        $advanceAmount = (float) $this->option('advance');
        if ($advanceAmount > 0) {
            $payload['deductions'][] = [
                'amount' => $advanceAmount,
                'type' => 'ADVANCE',
                'frequency' => 'one-time',
            ];
        }

        // Afficher les paramètres d'entrée
        $this->info('📋 Paramètres d\'entrée:');
        $this->table(
            ['Paramètre', 'Valeur'],
            [
                ['Pays', $country],
                ['Salaire de base mensuel', number_format($baseSalary, 2, ',', ' ') . ' ' . $this->getCurrencySymbol($country)],
                ['Heures normales', $normalHours . ' h'],
                ['Heures sup à 25%', $this->option('overtime-25') . ' h'],
                ['Heures sup à 50%', $this->option('overtime-50') . ' h'],
                ['Heures de nuit', $this->option('night-hours') . ' h'],
                ['Jours de congés', $this->option('holidays')],
                ['Avantage transport', number_format($transportAmount, 2, ',', ' ') . ' ' . $this->getCurrencySymbol($country)],
                ['Prime rendement', number_format($bonusAmount, 2, ',', ' ') . ' ' . $this->getCurrencySymbol($country)],
                ['Avance sur salaire', number_format($advanceAmount, 2, ',', ' ') . ' ' . $this->getCurrencySymbol($country)],
                ['Période', Carbon::create($year, $month, 1)->locale('fr')->monthName . ' ' . $year],
            ]
        );

        $this->newLine();
        $this->info('🔄 Calcul en cours...');
        $this->newLine();

        try {
            // Calculer la paie
            $result = $this->payrollCalculator->calculate($payload);

            // Afficher les résultats
            $this->displayResults($result, $country);

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors du calcul: ' . $e->getMessage());
            if ($this->option('verbose')) {
                $this->error($e->getTraceAsString());
            }
            return Command::FAILURE;
        }
    }

    protected function displayResults(array $result, string $country): void
    {
        $currency = $this->getCurrencySymbol($country);

        $this->info('✅ Résultats du calcul:');
        $this->newLine();

        // Résumé principal
        $this->info('💰 Rémunération:');
        $this->table(
            ['Élément', 'Montant'],
            [
                ['Salaire de base mensuel', number_format($result['gross_salary'] - $result['overtime'] - $result['bonuses_allowances'], 2, ',', ' ') . ' ' . $currency],
                ['Heures supplémentaires', number_format($result['overtime'], 2, ',', ' ') . ' ' . $currency],
                ['Primes & Avantages', number_format($result['bonuses_allowances'], 2, ',', ' ') . $currency],
                ['<fg=yellow>Total Brut</>', '<fg=yellow>' . number_format($result['total_earnings'], 2, ',', ' ') . ' ' . $currency . '</>'],
            ]
        );

        $this->newLine();
        $this->info('📉 Déductions:');

        // Détails des cotisations salarié
        $contributionRows = [
            ['<fg=cyan>Total Cotisations Salarié</>', '<fg=cyan>' . number_format($result['employee_contributions']['total'], 2, ',', ' ') . ' ' . $currency . '</>'],
        ];

        foreach ($result['employee_contributions']['details'] as $contrib) {
            $contributionRows[] = [
                '  └─ ' . $contrib['name'],
                number_format($contrib['amount'], 2, ',', ' ') . ' ' . $currency . ' (' . ($contrib['rate'] * 100) . '%)',
            ];
        }

        $contributionRows[] = ['Impôt sur le revenu', number_format($result['tax_amount'], 2, ',', ' ') . ' ' . $currency];

        // Ajouter les retenues si présentes
        $deductionsTotal = $result['deductions'] ?? 0;
        if ($deductionsTotal > 0) {
            $contributionRows[] = ['Retenues (avances, etc.)', '-' . number_format($deductionsTotal, 2, ',', ' ') . ' ' . $currency];
        }

        $contributionRows[] = ['<fg=red>Total Déductions</>', '<fg=red>' . number_format($result['employee_contributions']['total'] + $result['tax_amount'] + $deductionsTotal, 2, ',', ' ') . ' ' . $currency . '</>'];

        $this->table(['Élément', 'Montant'], $contributionRows);

        $this->newLine();
        $this->info('💵 Salaire Net:');
        $this->table(
            ['Élément', 'Montant'],
            [
                ['Brut Total', number_format($result['total_earnings'], 2, ',', ' ') . ' ' . $currency],
                ['Cotisations Salarié', '-' . number_format($result['employee_contributions']['total'], 2, ',', ' ') . ' ' . $currency],
                ['Impôt sur le revenu', '-' . number_format($result['tax_amount'], 2, ',', ' ') . ' ' . $currency],
                ...(($deductionsTotal = $result['deductions'] ?? 0) > 0 ? [['Retenues', '-' . number_format($deductionsTotal, 2, ',', ' ') . ' ' . $currency]] : []),
                ['<fg=green>Salaire Net à Payer</>', '<fg=green;options=bold>' . number_format($result['net_salary'], 2, ',', ' ') . ' ' . $currency . '</>'],
            ]
        );

        $this->newLine();
        $this->info('🏢 Coût Employeur:');
        $this->table(
            ['Élément', 'Montant'],
            [
                ['Brut Total', number_format($result['total_earnings'], 2, ',', ' ') . ' ' . $currency],
                ['Charges Patronales', '+' . number_format($result['employer_contributions']['total'], 2, ',', ' ') . ' ' . $currency],
                ['<fg=magenta>Coût Total Employeur (CTC)</>', '<fg=magenta;options=bold>' . number_format($result['total_cost'], 2, ',', ' ') . ' ' . $currency . '</>'],
            ]
        );

        // Détails des charges patronales
        if (!empty($result['employer_contributions']['details'])) {
            $this->newLine();
            $this->info('📊 Détail Charges Patronales:');
            $employerRows = [];
            foreach ($result['employer_contributions']['details'] as $contrib) {
                $employerRows[] = [
                    $contrib['name'],
                    number_format($contrib['amount'], 2, ',', ' ') . ' ' . $currency . ' (' . ($contrib['rate'] * 100) . '%)',
                ];
            }
            $this->table(['Cotisation', 'Montant'], $employerRows);
        }

        $this->newLine();
        $this->info('📋 Informations:');
        $this->table(
            ['Information', 'Valeur'],
            [
                ['Référence calcul', $result['reference']],
                ['Pays', $result['legal_version']['country']],
                ['Année légale', $result['legal_version']['year']],
                ['Taux de déduction', number_format((($result['employee_contributions']['total'] + $result['tax_amount']) / $result['total_earnings']) * 100, 2, ',', ' ') . '%'],
                ['Taux de cotisations employeur', number_format(($result['employer_contributions']['total'] / $result['total_earnings']) * 100, 2, ',', ' ') . '%'],
            ]
        );
    }

    protected function getCurrencySymbol(string $countryCode): string
    {
        return match ($countryCode) {
            'MA' => 'MAD',
            'SN', 'CI' => 'XOF',
            'CD' => 'CDF',
            'CG' => 'XAF',
            default => 'EUR',
        };
    }
}
