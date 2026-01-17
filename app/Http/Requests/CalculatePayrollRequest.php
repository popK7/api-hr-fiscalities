<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculatePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Gérer l'autorisation selon votre système
    }

    public function rules(): array
    {
        return [
            // Pays et période
            'country_code' => 'required|string|size:2|in:MA,SN,CI,CD,CG',
            'period_type' => 'required|string|in:MONTHLY,WEEKLY,BIWEEKLY',
            'period_year' => 'required|integer|min:2020|max:2100',
            'period_month' => 'required_if:period_type,MONTHLY|integer|min:1|max:12',
            'period_week' => 'required_if:period_type,WEEKLY|integer|min:1|max:52',
            'period_start_date' => 'required|date',
            'period_end_date' => 'required|date|after_or_equal:period_start_date',

            // Employé
            'employee_reference' => 'required|string|max:100',
            'base_salary' => 'required|numeric|min:0',
            'salary_period' => 'sometimes|string|in:monthly,annual',

            // Temps de travail
            'working_hours' => 'sometimes|numeric|min:0',
            'overtime_hours' => 'sometimes|numeric|min:0',
            'overtime_day_type' => 'sometimes|string|in:WORKDAY,WEEKEND,HOLIDAY,NIGHT',

            // Primes et avantages
            'bonuses' => 'sometimes|array',
            'bonuses.*.amount' => 'required_with:bonuses|numeric|min:0',
            'allowances' => 'sometimes|array',
            'allowances.*.amount' => 'required_with:allowances|numeric|min:0',

            // Situation familiale
            'family_members' => 'sometimes|array',
            'family_members.*.relationship' => 'required_with:family_members|string|in:SPOUSE,CHILD,DEPENDENT',

            // Audit
            'calculated_by' => 'sometimes|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'country_code.required' => 'Le code pays est requis',
            'country_code.in' => 'Pays non supporté. Pays disponibles: MA, SN, CI, CD, CG',
            'period_type.required' => 'Le type de période est requis',
            'base_salary.required' => 'Le salaire de base est requis',
            'employee_reference.required' => 'La référence employé est requise',
        ];
    }
}

