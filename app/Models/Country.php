<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'code',
        'name',
        'currency_code',
        'currency_symbol',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function legalVersions(): HasMany
    {
        return $this->hasMany(LegalVersion::class);
    }

    public function activeLegalVersion(): ?LegalVersion
    {
        return $this->legalVersions()
            ->where('is_active', true)
            ->orderBy('year', 'desc')
            ->first();
    }
}

