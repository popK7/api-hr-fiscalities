<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmploymentType extends Model
{
    protected $fillable = [
        'legal_version_id',
        'code',
        'name',
        'has_social_security',
        'has_unemployment_insurance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'has_social_security' => 'boolean',
            'has_unemployment_insurance' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }
}

