<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PayrollFiscalDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CountrySeeder::class,
            MoroccoFiscalDataSeeder::class,
            SenegalFiscalDataSeeder::class,
            IvoryCoastFiscalDataSeeder::class,
            DRCFiscalDataSeeder::class,
            CongoBrazzavilleFiscalDataSeeder::class,
        ]);
    }
}

