<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomersRegonSeeder extends Seeder
{
    public function run(): void
    {
        $legalForms = [
            'SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ',
            'SPÓŁKA AKCYJNA',
            'SPÓŁKA JAWNA',
            'SPÓŁKA KOMANDYTOWA',
            'SPÓŁKA PARTNERSKA',
        ];
        $pkds = [
            ['62.01.Z', 'Działalność związana z oprogramowaniem'],
            ['62.02.Z', 'Działalność związana z doradztwem w zakresie informatyki'],
            ['46.19.Z', 'Działalność agentów zajmujących się sprzedażą towarów różnego rodzaju'],
            ['41.20.Z', 'Roboty budowlane związane ze wznoszeniem budynków mieszkalnych i niemieszkalnych'],
            ['49.41.Z', 'Transport drogowy towarów'],
            ['70.22.Z', 'Pozostałe doradztwo w zakresie prowadzenia działalności gospodarczej i zarządzania'],
            ['86.21.Z', 'Praktyka lekarska ogólna'],
            ['01.11.Z', 'Uprawa zbóż, roślin strączkowych i roślin oleistych na nasiona'],
            ['35.11.Z', 'Wytwarzanie energii elektrycznej'],
            ['58.29.Z', 'Działalność wydawnicza w zakresie pozostałego oprogramowania'],
        ];
        $voivodeships = [
            'mazowieckie', 'małopolskie', 'dolnośląskie', 'wielkopolskie', 'pomorskie',
            'łódzkie', 'śląskie', 'lubelskie', 'podlaskie', 'zachodniopomorskie',
            'kujawsko-pomorskie', 'podkarpackie',
        ];

        $customers = DB::table('customers')->orderBy('id')->get(['id']);
        $now = now();
        $rows = [];
        $usedRegon = [];

        foreach ($customers as $customer) {
            do {
                $regon = str_pad((string) random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT);
            } while (isset($usedRegon[$regon]));
            $usedRegon[$regon] = true;

            $pkd = $pkds[array_rand($pkds)];

            $rows[] = [
                'customer_id' => $customer->id,
                'regon' => $regon,
                'legal_form' => $legalForms[array_rand($legalForms)],
                'pkd_code' => $pkd[0],
                'pkd_description' => $pkd[1],
                'start_date' => now()->subDays(random_int(0, 7000))->toDateString(),
                'voivodeship' => $voivodeships[array_rand($voivodeships)],
                'county' => 'powiat przykładowy',
                'commune' => 'gmina przykładowa',
                'employee_count' => random_int(1, 500),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('customers_regon')->insert($chunk);
        }
    }
}
