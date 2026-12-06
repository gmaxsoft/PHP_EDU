<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomersPomocSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            'Pomoc de minimis – COVID-19',
            'Pomoc de minimis – wsparcie MŚP',
            'Pomoc de minimis – innowacje',
            'Pomoc de minimis – szkolenia',
            'Pomoc de minimis – cyfryzacja',
        ];
        $authorities = [
            'PARP', 'BGK', 'Urząd Marszałkowski', 'Ministerstwo Rozwoju', 'ZUS',
        ];
        $orphanNames = [
            'Fikcyjna Hurtownia ABC', 'Zakład Usługowy Orion', 'Firma Budowlana Atlas',
            'Studio IT Neon', 'Transport Rapid', 'Agro Nova',
        ];

        $customers = DB::table('customers')->inRandomOrder()->limit(60)->get(['name', 'krs', 'nip']);
        $now = now();
        $rows = [];

        for ($i = 1; $i <= 120; $i++) {
            $linked = $i <= 60 && $customers->isNotEmpty();
            $customer = $linked ? $customers[($i - 1) % $customers->count()] : null;

            $rows[] = [
                'beneficiary_name' => $linked
                    ? $customer->name
                    : $orphanNames[array_rand($orphanNames)] . ' #' . $i,
                'krs' => $linked
                    ? $customer->krs
                    : str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
                'nip' => $linked
                    ? $customer->nip
                    : str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
                'amount' => round(random_int(50000, 20000000) / 100, 2),
                'currency' => 'PLN',
                'granted_at' => now()->subDays(random_int(0, 2200))->toDateString(),
                'program_name' => $programs[array_rand($programs)],
                'decision_number' => sprintf('DM/%d/%04d', random_int(2019, 2025), $i),
                'granting_authority' => $authorities[array_rand($authorities)],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 40) as $chunk) {
            DB::table('customers_pomoc')->insert($chunk);
        }
    }
}
