<?php

namespace App\Services\PayrollEngine\Services;

use App\Models\LegalVersion;
use App\Models\RoundingRule;

/**
 * Service d'arrondi des montants selon les règles légales
 */
class RoundingService
{
    public function round(LegalVersion $legalVersion, string $elementType, float $amount): float
    {
        $rule = RoundingRule::where('legal_version_id', $legalVersion->id)
            ->where(function ($query) use ($elementType) {
                $query->where('element_type', $elementType)
                    ->orWhere('element_type', 'ALL');
            })
            ->where('is_active', true)
            ->first();

        if (!$rule || $rule->rounding_method === 'NONE') {
            return $amount;
        }

        return match ($rule->rounding_method) {
            'UP' => ceil($amount / $rule->rounding_step) * $rule->rounding_step,
            'DOWN' => floor($amount / $rule->rounding_step) * $rule->rounding_step,
            'NEAREST' => round($amount / $rule->rounding_step) * $rule->rounding_step,
            default => $amount,
        };
    }
}

