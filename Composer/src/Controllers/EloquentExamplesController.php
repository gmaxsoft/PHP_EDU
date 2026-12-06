<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Customer;
use App\Models\CustomerPomoc;
use eftec\bladeone\BladeOne;
use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Plac zabaw Eloquent – odkomentuj jeden przykład, zakomentuj pozostałe.
 *
 * Wejdź na: /eloquent
 */
final class EloquentExamplesController
{
    public function __construct(
        private BladeOne $blade,
    ) {
    }

    /**
     * Uruchamia wybrany przykład Eloquent i pokazuje surowe dane (JSON).
     *
     * Jak ćwiczyć:
     * 1) zostaw aktywny tylko JEDEN blok $result = ...
     * 2) odśwież /eloquent
     * 3) patrz na wynik poniżej
     */
    public function index(): void
    {
        $title = 'Eloquent – przykład z JOIN (relacja + zapytanie)';
        $hint = 'Odkomentuj inny przykład poniżej w EloquentExamplesController::index() i zakomentuj aktywny.';

        // ============================================================
        // AKTYWNY PRZYKŁAD – JOIN przez relację Eloquent (with)
        // customers + customers_regon (eager loading, bez N+1)
        // ============================================================
        $result = Customer::query()
            ->with('regon')
            ->orderBy('name')
            ->limit(5)
            ->get()
            ->map(static function (Customer $c): array {
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'krs' => $c->krs,
                    'regon' => $c->regon?->regon,
                    'pkd' => $c->regon?->pkd_code,
                    'voivodeship' => $c->regon?->voivodeship,
                ];
            })
            ->all();

        // ============================================================
        // INNE PRZYKŁADY – odkomentuj JEDEN, zakomentuj aktywny powyżej
        // ============================================================

        // --- 1) Wszystkie firmy (ostrożnie na dużych tabelach) ---
        // $title = 'all() – wszystkie rekordy';
        // $result = Customer::query()->get()->toArray();

        // --- 2) Pierwszy rekord / find po id ---
        // $title = 'first() / find($id)';
        // $result = Customer::query()->first()?->toArray();
        // $result = Customer::query()->find(1)?->toArray();

        // --- 3) where + orderBy + limit ---
        // $title = 'where + orderBy + limit';
        // $result = Customer::query()
        //     ->where('city', 'Warszawa')
        //     ->orderBy('name')
        //     ->limit(10)
        //     ->get()
        //     ->toArray();

        // --- 4) whereLike / orWhere (wyszukiwanie) ---
        // $title = 'wyszukiwanie LIKE';
        // $q = 'Tech';
        // $result = Customer::query()
        //     ->where('name', 'like', "%{$q}%")
        //     ->orWhere('krs', 'like', "%{$q}%")
        //     ->limit(10)
        //     ->get(['id', 'name', 'krs', 'city'])
        //     ->toArray();

        // --- 5) count / exists / max ---
        // $title = 'agregacje: count / exists';
        // $result = [
        //     'customers_count' => Customer::query()->count(),
        //     'warszawa_count' => Customer::query()->where('city', 'Warszawa')->count(),
        //     'exists_id_1' => Customer::query()->whereKey(1)->exists(),
        // ];

        // --- 6) JOIN „ręczny” Query Builder (Capsule) ---
        // $title = 'leftJoin Query Builder (customers + regon)';
        // $result = Capsule::table('customers as c')
        //     ->leftJoin('customers_regon as r', 'r.customer_id', '=', 'c.id')
        //     ->select('c.id', 'c.name', 'c.krs', 'r.regon', 'r.legal_form')
        //     ->orderBy('c.name')
        //     ->limit(5)
        //     ->get()
        //     ->map(static fn ($row) => (array) $row)
        //     ->all();

        // --- 7) whereHas – firmy, które MAJĄ regon ---
        // $title = 'whereHas(regon)';
        // $result = Customer::query()
        //     ->whereHas('regon')
        //     ->with('regon')
        //     ->limit(5)
        //     ->get()
        //     ->toArray();

        // --- 8) whereDoesntHave – firmy BEZ regonu ---
        // $title = 'whereDoesntHave(regon)';
        // $result = Customer::query()
        //     ->whereDoesntHave('regon')
        //     ->limit(5)
        //     ->get(['id', 'name', 'krs'])
        //     ->toArray();

        // --- 9) Pomoc dopasowana po KRS (bez relacji FK) ---
        // $title = 'CustomerPomoc po KRS wybranej firmy';
        // $customer = Customer::query()->first();
        // $result = [
        //     'customer' => $customer?->only(['id', 'name', 'krs', 'nip']),
        //     'pomoc' => CustomerPomoc::query()
        //         ->where('krs', $customer?->krs)
        //         ->get()
        //         ->toArray(),
        // ];

        // --- 10) paginate (strona 1, po 10) ---
        // $title = 'paginate(10)';
        // $page = Customer::query()->orderBy('id')->paginate(10);
        // $result = [
        //     'total' => $page->total(),
        //     'current_page' => $page->currentPage(),
        //     'per_page' => $page->perPage(),
        //     'data' => $page->items(),
        // ];

        // --- 11) create / update / delete (OSTROŻNIE – zmienia bazę) ---
        // $title = 'create + update + delete (demo)';
        // $demo = Customer::query()->create([
        //     'name' => 'Eloquent Demo Sp. z o.o.',
        //     'krs' => '9999999999',
        //     'nip' => null,
        //     'city' => 'Demo',
        // ]);
        // $demo->update(['city' => 'Demo Updated']);
        // $id = $demo->id;
        // $demo->delete();
        // $result = ['created_and_deleted_id' => $id];

        // --- 12) toSql() – podejrzyj SQL bez wykonania ---
        // $title = 'toSql() – sam tekst zapytania';
        // $result = [
        //     'sql' => Customer::query()->with('regon')->where('city', 'Kraków')->toSql(),
        //     'bindings' => Customer::query()->where('city', 'Kraków')->getBindings(),
        // ];

        echo $this->blade->run('eloquent.index', [
            'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
            'title' => $title,
            'hint' => $hint,
            'result' => $result,
            'resultJson' => json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        ]);
    }
}
