<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\LegalVersion;
use App\Models\WorkingTimeRule;
use App\Models\DayType;
use App\Models\OvertimeRule;
use App\Models\PayElement;
use App\Models\ContributionRule;
use App\Models\TaxBracket;
use App\Models\FamilyAllowance;
use App\Models\TaxCalculationMethod;
use App\Models\RoundingRule;
use App\Models\SalaryScale;
use Illuminate\Database\Seeder;

class CongoBrazzavilleFiscalDataSeeder extends Seeder
{
    public function run(): void
    {
        $country = Country::where('code', 'CG')->firstOrFail();

        // Version légale 2025
        $legalVersion = LegalVersion::updateOrCreate(
            [
                'country_id' => $country->id,
                'year' => 2025,
            ],
            [
                'effective_from' => '2025-01-01',
                'effective_to' => null,
                'description' => 'Version légale Congo-Brazzaville 2025',
                'is_active' => true,
            ]
        );

        // Règles de temps de travail (Congo-Brazzaville: 40h/semaine)
        WorkingTimeRule::updateOrCreate(
            ['legal_version_id' => $legalVersion->id],
            [
                'weekly_hours' => 40.00,
                'monthly_hours' => 173.33,
                'working_days_per_week' => 5,
                'daily_start_time' => '08:00:00',
                'daily_end_time' => '17:00:00',
                'daily_break_minutes' => 60,
            ]
        );

        // Types de jours
        $dayTypes = [
            ['code' => 'WORKDAY', 'name' => 'Jour ouvrable', 'is_working_day' => true, 'is_paid' => true, 'sort_order' => 1],
            ['code' => 'WEEKEND', 'name' => 'Week-end', 'is_working_day' => false, 'is_paid' => false, 'sort_order' => 2],
            ['code' => 'HOLIDAY', 'name' => 'Jour férié', 'is_working_day' => false, 'is_paid' => true, 'sort_order' => 3],
            ['code' => 'NIGHT', 'name' => 'Nuit', 'is_working_day' => true, 'is_paid' => true, 'sort_order' => 4],
        ];

        $dayTypeIds = [];
        foreach ($dayTypes as $dayType) {
            $dt = DayType::updateOrCreate(
                ['legal_version_id' => $legalVersion->id, 'code' => $dayType['code']],
                array_merge($dayType, ['legal_version_id' => $legalVersion->id])
            );
            $dayTypeIds[$dayType['code']] = $dt->id;
        }

        // Règles d'heures supplémentaires (Congo-Brazzaville)
        $overtimeRules = [
            ['day_type_id' => $dayTypeIds['WORKDAY'], 'hours_from' => 0, 'hours_to' => 8, 'multiplier' => 1.25, 'sort_order' => 1, 'description' => 'Heures supplémentaires 25%'],
            ['day_type_id' => $dayTypeIds['WORKDAY'], 'hours_from' => 8, 'hours_to' => null, 'multiplier' => 1.50, 'sort_order' => 2, 'description' => 'Heures supplémentaires 50%'],
            ['day_type_id' => $dayTypeIds['WEEKEND'], 'hours_from' => 0, 'hours_to' => null, 'multiplier' => 1.50, 'sort_order' => 3, 'description' => 'Heures supplémentaires week-end 50%'],
            ['day_type_id' => $dayTypeIds['HOLIDAY'], 'hours_from' => 0, 'hours_to' => null, 'multiplier' => 2.00, 'sort_order' => 4, 'description' => 'Heures supplémentaires jour férié 100%'],
            ['day_type_id' => $dayTypeIds['NIGHT'], 'hours_from' => 22, 'hours_to' => 6, 'multiplier' => 1.20, 'sort_order' => 5, 'description' => 'Heures de nuit 20%'],
        ];

        foreach ($overtimeRules as $rule) {
            OvertimeRule::updateOrCreate(
                [
                    'legal_version_id' => $legalVersion->id,
                    'day_type_id' => $rule['day_type_id'],
                    'hours_from' => $rule['hours_from'],
                ],
                array_merge($rule, ['legal_version_id' => $legalVersion->id])
            );
        }

        // Éléments de paie
        $payElements = [
            ['code' => 'BASE_SALARY', 'name' => 'Salaire de base', 'type' => 'EARNINGS', 'category' => 'SALARY', 'is_taxable' => true, 'is_contributable' => true],
            ['code' => 'OVERTIME', 'name' => 'Heures supplémentaires', 'type' => 'EARNINGS', 'category' => 'SALARY', 'is_taxable' => true, 'is_contributable' => true],
            ['code' => 'BONUS', 'name' => 'Prime', 'type' => 'EARNINGS', 'category' => 'BONUS', 'is_taxable' => true, 'is_contributable' => true],
            ['code' => 'ALLOWANCE', 'name' => 'Indemnité', 'type' => 'EARNINGS', 'category' => 'ALLOWANCE', 'is_taxable' => false, 'is_contributable' => false],
            ['code' => 'CNSS', 'name' => 'CNSS (Caisse Nationale de Sécurité Sociale)', 'type' => 'DEDUCTIONS', 'category' => 'CONTRIBUTION', 'is_taxable' => false, 'is_contributable' => false],
        ];

        $payElementIds = [];
        foreach ($payElements as $element) {
            $pe = PayElement::updateOrCreate(
                ['legal_version_id' => $legalVersion->id, 'code' => $element['code']],
                array_merge($element, ['legal_version_id' => $legalVersion->id, 'is_active' => true, 'sort_order' => 0])
            );
            $payElementIds[$element['code']] = $pe->id;
        }

        // Cotisations sociales - CNSS (Congo-Brazzaville)
        ContributionRule::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'code' => 'CNSS_EMPLOYEE'],
            [
                'pay_element_id' => $payElementIds['CNSS'],
                'name' => 'CNSS Employé',
                'employee_rate' => 0.0400, // 4%
                'employer_rate' => 0.1200, // 12%
                'ceiling_amount' => 500000.00, // Plafond mensuel en XAF
                'floor_amount' => 0.00,
                'calculation_base' => 'GROSS_SALARY',
                'is_active' => true,
            ]
        );

        ContributionRule::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'code' => 'CNSS_EMPLOYER'],
            [
                'pay_element_id' => $payElementIds['CNSS'],
                'name' => 'CNSS Employeur',
                'employee_rate' => 0.0000,
                'employer_rate' => 0.1200, // 12%
                'ceiling_amount' => 500000.00,
                'floor_amount' => 0.00,
                'calculation_base' => 'GROSS_SALARY',
                'is_active' => true,
            ]
        );

        // Tranches d'impôt sur le revenu (Congo-Brazzaville - simplifié)
        $taxBrackets = [
            ['from_amount' => 0, 'to_amount' => 464000, 'rate' => 0.00, 'fixed_amount' => 0, 'sort_order' => 1],
            ['from_amount' => 464001, 'to_amount' => 1000000, 'rate' => 0.10, 'fixed_amount' => 0, 'sort_order' => 2],
            ['from_amount' => 1000001, 'to_amount' => 3000000, 'rate' => 0.20, 'fixed_amount' => 53600, 'sort_order' => 3],
            ['from_amount' => 3000001, 'to_amount' => 5000000, 'rate' => 0.30, 'fixed_amount' => 453600, 'sort_order' => 4],
            ['from_amount' => 5000001, 'to_amount' => null, 'rate' => 0.35, 'fixed_amount' => 1053600, 'sort_order' => 5],
        ];

        foreach ($taxBrackets as $bracket) {
            TaxBracket::updateOrCreate(
                [
                    'legal_version_id' => $legalVersion->id,
                    'from_amount' => $bracket['from_amount'],
                ],
                array_merge($bracket, ['legal_version_id' => $legalVersion->id])
            );
        }

        // Abattements familiaux (Congo-Brazzaville)
        FamilyAllowance::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'relationship' => 'SPOUSE'],
            [
                'max_count' => 1,
                'amount_per_person' => 232000.00, // En XAF
                'max_total_amount' => 232000.00,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        FamilyAllowance::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'relationship' => 'CHILD'],
            [
                'max_count' => 6,
                'amount_per_person' => 116000.00,
                'max_total_amount' => 696000.00,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        // Méthode de calcul d'impôt
        TaxCalculationMethod::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'method_type' => 'PROGRESSIVE'],
            [
                'description' => 'Calcul progressif par tranches',
                'parameters' => ['use_family_allowances' => true],
                'is_active' => true,
            ]
        );

        // Règles d'arrondi
        RoundingRule::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'element_type' => 'ALL'],
            [
                'rounding_method' => 'NEAREST',
                'rounding_precision' => 0.01,
                'rounding_step' => 1.00, // Arrondi à l'unité en XAF
                'is_active' => true,
            ]
        );

        // Échelle salariale (SMIG Congo-Brazzaville)
        SalaryScale::updateOrCreate(
            ['legal_version_id' => $legalVersion->id, 'code' => 'SMIG_CG'],
            [
                'name' => 'SMIG Congo-Brazzaville',
                'min_salary' => 0.00,
                'max_salary' => null,
                'smig' => 150000.00, // SMIG mensuel en XAF
                'description' => 'Salaire Minimum Interprofessionnel Garanti du Congo-Brazzaville',
                'is_active' => true,
            ]
        );
    }
}

