<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPomoc;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Plac zabaw Eloquent – odkomentuj jeden przykład, zakomentuj pozostałe.
 *
 * Wejdź na: /eloquent
 */
class EloquentExamplesController extends Controller
{
    /**
     * Uruchamia wybrany przykład Eloquent i pokazuje surowe dane (JSON).
     */
    public function index(): View
    {
        $title = 'Eloquent – przykład z JOIN (relacja + zapytanie)';
        $hint = 'Odkomentuj inny przykład poniżej w EloquentExamplesController::index() i zakomentuj aktywny.';

        // ============================================================
        // AKTYWNY PRZYKŁAD – JOIN przez relację Eloquent (with)
        // ============================================================
        
        /*
        $result = Customer::query()
            ->with('regon')
            ->orderBy('name')
            ->limit(5)
            ->get() // Odpowiednik "select * from `customers` order by `name` asc limit 5"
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
*/
        // --- ten sam JOIN, ale bez mapowania (pełny model → toArray) ---
        // $title = 'with(regon) – normalnie, bez ręcznego map';
        // $result = Customer::query()
        //     ->with('regon')
        //     ->orderBy('name')
        //     ->limit(5)
        //     ->get()
        //     ->toArray();

        // ============================================================
        // INNE PRZYKŁADY – odkomentuj JEDEN, zakomentuj aktywny powyżej
        // ============================================================

        // --- 0) dd() / ddRawSql() – TYLKO na query, NIE na get()/all() ---
        // ZŁE:  ->get()->all()->ddRawSql();   // all() zwraca array → błąd
        // DOBRE: wołasz ddRawSql() ZANIM odpalisz get()/first()
        //
        // $title = 'ddRawSql() – SQL z wartościami (kończy skrypt, bez widoku)';
        // Customer::query()
        //     ->where('city', 'Warszawa')
        //     ->orderBy('name')
        //     ->limit(10)
        //     ->ddRawSql();
        
        // $title = 'dd() – SQL + bindings (kończy skrypt)';
        /* Customer::query()
            ->with('regon')
            ->orderBy('name')
            ->limit(5)
            ->dd();
        */

        // dump bez exit (skrypt idzie dalej):
        // $query = Customer::query()->where('city', 'Warszawa')->limit(10);
        // $query->dumpRawSql();
        // $result = $query->get()->toArray();

        // --- 1) Wszystkie firmy ---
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

        // --- 4) wyszukiwanie LIKE ---
        // $title = 'wyszukiwanie LIKE';
        // $q = 'Tech';
        // $result = Customer::query()
        //     ->where('name', 'like', "%{$q}%")
        //     ->orWhere('krs', 'like', "%{$q}%")
        //     ->limit(10)
        //     ->get(['id', 'name', 'krs', 'city'])
        //     ->toArray();

        // --- 5) agregacje ---
        // $title = 'agregacje: count / exists';
        // $result = [
        //     'customers_count' => Customer::query()->count(),
        //     'warszawa_count' => Customer::query()->where('city', 'Warszawa')->count(),
        //     'exists_id_1' => Customer::query()->whereKey(1)->exists(),
        // ];

        // --- 6) leftJoin Query Builder ---
         $title = 'leftJoin Query Builder (customers + regon)';
         $result = DB::table('customers as c')
             ->leftJoin('customers_regon as r', 'r.customer_id', '=', 'c.id')
             ->select('c.id', 'c.name', 'c.krs', 'r.regon', 'r.legal_form')
             ->orderBy('c.name')
             ->limit(5)->ddRawSql()
             ->get()
             ->map(static fn ($row) => (array) $row)
             ->all();

        //"select `c`.`id`, `c`.`name`, `c`.`krs`, `r`.`regon`, `r`.`legal_form` from `customers` as `c` 
        // left join `customers_regon` as `r` on `r`.`customer_id` = `c`.`id`

        // --- 7) whereHas(regon) ---
        // $title = 'whereHas(regon)';
        // $result = Customer::query()
        //     ->whereHas('regon')
        //     ->with('regon')
        //     ->limit(5)
        //     ->get()
        //     ->toArray();

        // --- 8) whereDoesntHave(regon) ---
        // $title = 'whereDoesntHave(regon)';
        // $result = Customer::query()
        //     ->whereDoesntHave('regon')
        //     ->limit(5)
        //     ->get(['id', 'name', 'krs'])
        //     ->toArray();

        // --- 9) pomoc po KRS ---
        // $title = 'CustomerPomoc po KRS wybranej firmy';
        // $customer = Customer::query()->first();
        // $result = [
        //     'customer' => $customer?->only(['id', 'name', 'krs', 'nip']),
        //     'pomoc' => CustomerPomoc::query()
        //         ->where('krs', $customer?->krs)
        //         ->get()
        //         ->toArray(),
        // ];

        // --- 10) paginate ---
        // $title = 'paginate(10)';
        // $page = Customer::query()->orderBy('id')->paginate(10);
        // $result = [
        //     'total' => $page->total(),
        //     'current_page' => $page->currentPage(),
        //     'data' => $page->items(),
        // ];

        // --- 11) toSql() ---
        // $title = 'toSql() – sam tekst zapytania';
        // $result = [
        //     'sql' => Customer::query()->with('regon')->where('city', 'Kraków')->toSql(),
        //     'bindings' => Customer::query()->where('city', 'Kraków')->getBindings(),
        // ];

        return view('eloquent.index', [
            'title' => $title,
            'hint' => $hint,
            'resultJson' => json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        ]);
    }
}
