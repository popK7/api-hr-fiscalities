<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegalVersion extends Model
{
    protected $fillable = [
        'country_id',
        'year',
        'effective_from',
        'effective_to',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function workingTimeRules(): HasMany
    {
        return $this->hasMany(WorkingTimeRule::class);
    }

    public function overtimeRules(): HasMany
    {
        return $this->hasMany(OvertimeRule::class);
    }

    public function dayTypes(): HasMany
    {
        return $this->hasMany(DayType::class);
    }

    public function payElements(): HasMany
    {
        return $this->hasMany(PayElement::class);
    }

    public function contributionRules(): HasMany
    {
        return $this->hasMany(ContributionRule::class);
    }

    public function taxBrackets(): HasMany
    {
        return $this->hasMany(TaxBracket::class);
    }

    public function exemptions(): HasMany
    {
        return $this->hasMany(Exemption::class);
    }

    public function familyAllowances(): HasMany
    {
        return $this->hasMany(FamilyAllowance::class);
    }

    public function holidays(): HasMany
    {
        return $this->hasMany(Holiday::class);
    }
}

