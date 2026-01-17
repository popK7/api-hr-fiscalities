<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'code' => 'MA',
                'name' => 'Maroc',
                'currency_code' => 'MAD',
                'currency_symbol' => 'DH',
                'is_active' => true,
            ],
            [
                'code' => 'SN',
                'name' => 'Sénégal',
                'currency_code' => 'XOF',
                'currency_symbol' => 'FCFA',
                'is_active' => true,
            ],
            [
                'code' => 'CI',
                'name' => 'Côte d\'Ivoire',
                'currency_code' => 'XOF',
                'currency_symbol' => 'FCFA',
                'is_active' => true,
            ],
            [
                'code' => 'CD',
                'name' => 'RDC',
                'currency_code' => 'CDF',
                'currency_symbol' => 'FC',
                'is_active' => true,
            ],
            [
                'code' => 'CG',
                'name' => 'Congo-Brazzaville',
                'currency_code' => 'XAF',
                'currency_symbol' => 'FCFA',
                'is_active' => true,
            ],
        ];

        foreach ($countries as $country) {
            Country::updateOrCreate(
                ['code' => $country['code']],
                $country
            );
        }
    }
}

