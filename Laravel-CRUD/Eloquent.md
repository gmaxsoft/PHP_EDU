# Eloquent w Laravel 13 – zapytania

Instrukcja do projektu **Laravel-CRUD**. Przykłady odpowiadają sandboxowi:

`app/Http/Controllers/EloquentExamplesController.php` → strona `/eloquent`

Modele: `Customer`, `CustomerRegon`, `CustomerPomoc`.

---

## 1. Zasada: builder vs wynik

```php
// Builder – tu działają toSql() / dd() / ddRawSql()
$query = Customer::query()->where('city', 'Warszawa');

// Wykonanie – tu masz już Collection / Model / array
$rows = $query->get();          // Collection modeli
$row  = $query->first();        // Model|null
$arr  = $query->get()->toArray();
```

**Źle:** `->get()->ddRawSql()` (po `get()` nie ma już buildera).  
**Dobrze:** `->ddRawSql()` **przed** `get()` / `first()` / `count()`.

### Podgląd SQL

```php
// SQL z wstawionymi wartościami + exit (bez widoku Blade)
Customer::query()->where('city', 'Warszawa')->limit(10)->ddRawSql();

// SQL + bindings + exit
Customer::query()->where('city', 'Warszawa')->limit(10)->dd();

// bez exit – skrypt leci dalej
$query = Customer::query()->where('city', 'Warszawa')->limit(10);
$query->dumpRawSql();
$result = $query->get()->toArray();

// tylko string (bez dumpera)
$sql = Customer::query()->where('city', 'Warszawa')->toSql();
$bindings = Customer::query()->where('city', 'Warszawa')->getBindings();
```

W sandboxie: zakomentuj aktywny `$result = ...`, odkomentuj wybrany przykład, odśwież `/eloquent`.

---

## 2. `with('regon')` – eager load (aktywny przykład)

Eloquent **nie robi JOINa** w jednym SQL. `with()` = drugie zapytanie (eager loading).

```php
$result = Customer::query()
    ->with('regon')
    ->orderBy('name')
    ->limit(5)
    ->get();
```

### `->ddRawSql()` (główne zapytanie)

```sql
select * from `customers` order by `name` asc limit 5
```

### Drugie zapytanie (relacja `hasOne` regon)

Po `get()` Laravel dociąga REGON dla zebranych `id`:

```sql
select * from `customers_regon`
where `customers_regon`.`customer_id` in (/* id z pierwszego selecta */)
```

W kontrolerze wynik jest dodatkowo mapowany do krótkiego JSON (`id`, `name`, `krs`, `regon`, …) — to już PHP, nie SQL.

### Ten sam przykład bez `map`

```php
$result = Customer::query()
    ->with('regon')
    ->orderBy('name')
    ->limit(5)
    ->get()
    ->toArray();
```

SQL jak wyżej (dwa zapytania).

---

## 3. Wszystkie rekordy – `get()` / `all()`

```php
$result = Customer::query()->get()->toArray();
// skrót: Customer::all()->toArray();
```

### `->ddRawSql()`

```php
Customer::query()->ddRawSql();
```

```sql
select * from `customers`
```

---

## 4. `first()` i `find($id)`

```php
$result = Customer::query()->first()?->toArray();
$result = Customer::query()->find(1)?->toArray();
```

### `->ddRawSql()`

```php
Customer::query()->ddRawSql();           // jak first – bez WHERE
Customer::query()->whereKey(1)->ddRawSql(); // odpowiednik find(1)
```

```sql
select * from `customers` limit 1

select * from `customers` where `customers`.`id` = 1 limit 1
```

(`find(1)` wewnątrz buduje `whereKey(1)` + `first()`.)

---

## 5. `where` + `orderBy` + `limit`

```php
$result = Customer::query()
    ->where('city', 'Warszawa')
    ->orderBy('name')
    ->limit(10)
    ->get()
    ->toArray();
```

### `->ddRawSql()`

```php
Customer::query()
    ->where('city', 'Warszawa')
    ->orderBy('name')
    ->limit(10)
    ->ddRawSql();
```

```sql
select * from `customers`
where `city` = 'Warszawa'
order by `name` asc
limit 10
```

---

## 6. Wyszukiwanie `LIKE`

```php
$q = 'Tech';
$result = Customer::query()
    ->where('name', 'like', "%{$q}%")
    ->orWhere('krs', 'like', "%{$q}%")
    ->limit(10)
    ->get(['id', 'name', 'krs', 'city'])
    ->toArray();
```

### `->ddRawSql()`

```php
Customer::query()
    ->where('name', 'like', '%Tech%')
    ->orWhere('krs', 'like', '%Tech%')
    ->limit(10)
    ->ddRawSql(); // bez listy kolumn → select *
```

Z wyborem kolumn:

```php
Customer::query()
    ->select(['id', 'name', 'krs', 'city'])
    ->where('name', 'like', '%Tech%')
    ->orWhere('krs', 'like', '%Tech%')
    ->limit(10)
    ->ddRawSql();
```

```sql
select `id`, `name`, `krs`, `city` from `customers`
where `name` like '%Tech%' or `krs` like '%Tech%'
limit 10
```

Uwaga: `orWhere` bez grupowania może „rozjechać” warunki przy kolejnych `where`. Bezpieczniej:

```php
->where(function ($q) use ($term) {
    $q->where('name', 'like', "%{$term}%")
      ->orWhere('krs', 'like', "%{$term}%");
})
```

---

## 7. Agregacje – `count()` / `exists()`

```php
$result = [
    'customers_count' => Customer::query()->count(),
    'warszawa_count' => Customer::query()->where('city', 'Warszawa')->count(),
    'exists_id_1' => Customer::query()->whereKey(1)->exists(),
];
```

### `->ddRawSql()`

```php
Customer::query()->ddRawSql(); // to NIE pokaże count – tylko select *
Customer::query()->toRawSql(); // nadal select *

// count buduje inne SQL – podejrzyj tak:
Customer::query()->where('city', 'Warszawa')->toSql();
// + ręcznie: SELECT COUNT(*) ...
```

Realne SQL:

```sql
select count(*) as aggregate from `customers`

select count(*) as aggregate from `customers` where `city` = 'Warszawa'

select exists(
  select * from `customers` where `customers`.`id` = 1
) as `exists`
```

(`exists()` w Eloquent generuje wariant z `exists (select …)` — dokładna forma zależy od wersji/gramatyki MySQL.)

---

## 8. `leftJoin` – Query Builder (`DB::table`)

Tu jest prawdziwy JOIN w jednym SQL (nie `with`).

```php
$result = DB::table('customers as c')
    ->leftJoin('customers_regon as r', 'r.customer_id', '=', 'c.id')
    ->select('c.id', 'c.name', 'c.krs', 'r.regon', 'r.legal_form')
    ->orderBy('c.name')
    ->limit(5)
    ->get()
    ->map(static fn ($row) => (array) $row)
    ->all();
```

### `->ddRawSql()`

```php
DB::table('customers as c')
    ->leftJoin('customers_regon as r', 'r.customer_id', '=', 'c.id')
    ->select('c.id', 'c.name', 'c.krs', 'r.regon', 'r.legal_form')
    ->orderBy('c.name')
    ->limit(5)
    ->ddRawSql();
```

```sql
select `c`.`id`, `c`.`name`, `c`.`krs`, `r`.`regon`, `r`.`legal_form`
from `customers` as `c`
left join `customers_regon` as `r` on `r`.`customer_id` = `c`.`id`
order by `c`.`name` asc
limit 5
```

---

## 9. `whereHas('regon')` – firmy **z** REGON

```php
$result = Customer::query()
    ->whereHas('regon')
    ->with('regon')
    ->limit(5)
    ->get()
    ->toArray();
```

### `->ddRawSql()` (główne)

```php
Customer::query()
    ->whereHas('regon')
    ->limit(5)
    ->ddRawSql();
```

```sql
select * from `customers`
where exists (
  select * from `customers_regon`
  where `customers`.`id` = `customers_regon`.`customer_id`
)
limit 5
```

Dodatkowo `with('regon')` odpala osobne `select * from customers_regon where customer_id in (...)`.

---

## 10. `whereDoesntHave('regon')` – firmy **bez** REGON

```php
$result = Customer::query()
    ->whereDoesntHave('regon')
    ->limit(5)
    ->get(['id', 'name', 'krs'])
    ->toArray();
```

### `->ddRawSql()`

```php
Customer::query()
    ->whereDoesntHave('regon')
    ->limit(5)
    ->ddRawSql();
```

```sql
select * from `customers`
where not exists (
  select * from `customers_regon`
  where `customers`.`id` = `customers_regon`.`customer_id`
)
limit 5
```

---

## 11. Pomoc po KRS (`CustomerPomoc`)

Tabela `customers_pomoc` **nie ma FK** – łączymy po polu `krs` (lub `nip`).

```php
$customer = Customer::query()->first();
$result = [
    'customer' => $customer?->only(['id', 'name', 'krs', 'nip']),
    'pomoc' => CustomerPomoc::query()
        ->where('krs', $customer?->krs)
        ->get()
        ->toArray(),
];
```

### `->ddRawSql()`

```php
Customer::query()->ddRawSql();
// select * from `customers`

CustomerPomoc::query()
    ->where('krs', '1234567890') // przykładowy KRS
    ->ddRawSql();
```

```sql
select * from `customers` limit 1

select * from `customers_pomoc` where `krs` = '1234567890'
```

---

## 12. `paginate(10)`

```php
$page = Customer::query()->orderBy('id')->paginate(10);
$result = [
    'total' => $page->total(),
    'current_page' => $page->currentPage(),
    'data' => $page->items(),
];
```

To zwykle **dwa** zapytania: `count` + `select` z `limit`/`offset`.

### Przybliżony SQL (`->ddRawSql()` na builderze przed paginate)

```php
Customer::query()->orderBy('id')->ddRawSql();
```

```sql
select * from `customers` order by `id` asc
```

Po `paginate(10)` na stronie 1:

```sql
select count(*) as aggregate from `customers`

select * from `customers` order by `id` asc limit 10 offset 0
```

Strona 2 → `offset 10`, itd.

---

## 13. `toSql()` + bindings (bez dumpa)

```php
$result = [
    'sql' => Customer::query()->with('regon')->where('city', 'Kraków')->toSql(),
    'bindings' => Customer::query()->where('city', 'Kraków')->getBindings(),
];
```

`toSql()` **ignoruje** `with()` w tekście głównego SQL (relacja i tak idzie osobno).

```sql
-- toSql():
select * from `customers` where `city` = ?

-- bindings:
['Kraków']

-- toRawSql() / ddRawSql():
select * from `customers` where `city` = 'Kraków'
```

---

## 14. Szybka ściąga

| Eloquent | Typowy SQL |
|----------|------------|
| `Customer::query()->get()` | `select * from customers` |
| `->first()` | `… limit 1` |
| `->find(1)` / `->whereKey(1)->first()` | `… where id = 1 limit 1` |
| `->where('city', 'X')` | `where city = 'X'` |
| `->orderBy('name')` | `order by name asc` |
| `->limit(5)` | `limit 5` |
| `->with('regon')` | 2. zapytanie `where customer_id in (…)` |
| `->whereHas('regon')` | `where exists (select …)` |
| `->whereDoesntHave('regon')` | `where not exists (…)` |
| `DB::table()->leftJoin(…)` | prawdziwy `LEFT JOIN` |
| `->count()` | `select count(*) as aggregate …` |
| `->paginate(10)` | `count(*)` + `limit/offset` |

---

## 15. Ćwiczenia

1. Na `/eloquent` włącz przykład z `ddRawSql()` i porównaj z tabelą powyżej.
2. Zamień `with('regon')` na `leftJoin` i porównaj liczbę zapytań (Debugbar / `DB::listen` / `ddRawSql`).
3. Dopisz `where('city', 'Kraków')->whereHas('regon')` i sprawdź SQL.
4. W profilu firmy (`CustomersController@show`) znajdź ręczny `DB::table()->leftJoin` i przepisz na `Customer::with('regon')->find($id)`.

Oficjalna dokumentacja: [Eloquent](https://laravel.com/docs/13.x/eloquent), [Query Builder](https://laravel.com/docs/13.x/queries).
