<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayElement extends Model
{
    protected $fillable = [
        'legal_version_id',
        'code',
        'name',
        'type',
        'category',
        'is_taxable',
        'is_contributable',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_taxable' => 'boolean',
            'is_contributable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function legalVersion(): BelongsTo
    {
        return $this->belongsTo(LegalVersion::class);
    }

    public function payElementRules(): HasMany
    {
        return $this->hasMany(PayElementRule::class);
    }
}

