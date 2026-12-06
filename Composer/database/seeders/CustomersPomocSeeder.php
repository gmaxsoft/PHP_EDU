<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Pomoc de minimis – 120 rekordów.
 * Część dopasowana po KRS/NIP do customers (do JOIN w profilu),
 * część celowo niespójna (bez FK).
 */
return static function (): void {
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

    $customers = Capsule::table('customers')->inRandomOrder()->limit(60)->get(['name', 'krs', 'nip']);
    $now = date('Y-m-d H:i:s');
    $rows = [];

    for ($i = 1; $i <= 120; $i++) {
        $granted = (new DateTimeImmutable('2019-01-01'))
            ->modify('+' . random_int(0, 2200) . ' days')
            ->format('Y-m-d');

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
            'granted_at' => $granted,
            'program_name' => $programs[array_rand($programs)],
            'decision_number' => sprintf('DM/%d/%04d', random_int(2019, 2025), $i),
            'granting_authority' => $authorities[array_rand($authorities)],
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    foreach (array_chunk($rows, 40) as $chunk) {
        Capsule::table('customers_pomoc')->insert($chunk);
    }
};
