<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomersSeeder extends Seeder
{
    public function run(): void
    {
        $prefixes = [
            'Alpha', 'Beta', 'Gamma', 'Delta', 'Nova', 'Prime', 'Vertex', 'Orbit',
            'Nexus', 'Quantum', 'Polar', 'Astra', 'Lumen', 'Forge', 'Summit',
            'Cascade', 'Harbor', 'Pioneer', 'Echo', 'Helix',
        ];
        $cores = [
            'Tech', 'Soft', 'Data', 'Build', 'Trade', 'Logis', 'Med', 'Agro',
            'Energo', 'Finance', 'Media', 'Consult', 'Invest', 'Service', 'Group',
        ];
        $suffixes = ['Sp. z o.o.', 'S.A.', 'Sp.j.', 'Sp.k.', 'Sp. p.'];
        $cities = [
            ['Warszawa', '00-001'], ['Kraków', '30-001'], ['Wrocław', '50-001'],
            ['Poznań', '60-001'], ['Gdańsk', '80-001'], ['Łódź', '90-001'],
            ['Katowice', '40-001'], ['Lublin', '20-001'], ['Białystok', '15-001'],
            ['Szczecin', '70-001'], ['Bydgoszcz', '85-001'], ['Rzeszów', '35-001'],
        ];
        $streets = [
            'ul. Kwiatowa', 'ul. Polna', 'ul. Słoneczna', 'ul. Lipowa', 'ul. Długa',
            'ul. Krótka', 'ul. Leśna', 'ul. Ogrodowa', 'al. Niepodległości', 'ul. Przemysłowa',
        ];

        $now = now();
        $rows = [];
        $usedKrs = [];

        for ($i = 1; $i <= 200; $i++) {
            do {
                $krs = str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
            } while (isset($usedKrs[$krs]));
            $usedKrs[$krs] = true;

            $city = $cities[array_rand($cities)];

            $rows[] = [
                'name' => sprintf(
                    '%s %s %s',
                    $prefixes[array_rand($prefixes)],
                    $cores[array_rand($cores)],
                    $suffixes[array_rand($suffixes)],
                ),
                'krs' => $krs,
                'nip' => str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
                'street' => $streets[array_rand($streets)] . ' ' . random_int(1, 120),
                'postal_code' => $city[1],
                'city' => $city[0],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('customers')->insert($chunk);
        }
    }
}
