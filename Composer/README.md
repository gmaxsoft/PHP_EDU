# Zalążek projektu MVC

Prosty szkielet aplikacji w PHP ze strukturą **MVC**, Composer 2 oraz zależnościami:

- `vlucas/phpdotenv` – konfiguracja z pliku `.env`
- `illuminate/database` – Capsule / Eloquent (MySQL)
- `eftec/bladeone` – szablony Blade poza Laravel

## Wymagania

- PHP >= 8.3
- Composer 2
- MySQL (lokalna baza testowa)

## Instalacja

```bash
cd Composer
composer install
copy .env.example .env
```

Uzupełnij w `.env` hasło i nazwę bazy:

```env
DB_DATABASE=composer_mvc
DB_USERNAME=root
DB_PASSWORD=twoje_haslo
```

Utwórz bazę w MySQL (jeśli jeszcze nie istnieje), np.:

```sql
CREATE DATABASE composer_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Struktura

```text
Composer/
├── .env / .env.example
├── bootstrap.php
├── composer.json
├── database/
│   ├── migrate.php
│   ├── migrations/
│   └── seeders/
├── public/
│   └── index.php
├── src/
│   ├── Controllers/
│   ├── Models/
│   └── Views/          # szablony *.blade.php
├── storage/cache/views/
└── vendor/
```

## Baza danych (fikcyjne tabele)

Po poprawnym `.env` i utworzeniu bazy MySQL:

```bash
php database/migrate.php
```

Tworzy i zasiewa:

| Tabela | Opis |
|--------|------|
| `customers` | 200 firm (KRS, NIP, adres) |
| `customers_regon` | dane REGON 1:1 do `customers` |
| `customers_pomoc` | pomoc de minimis (bez FK – może być niespójna) |

Zrzuty SQL (struktura / pełne dane):

- `database/sql/composer_mvc_schema.sql` – same `CREATE TABLE`
- `database/sql/composer_mvc_dump.sql` – struktura + INSERT

## Uruchomienie HTTP

```bash
php -S localhost:8080 -t public public/router.php
```

- `http://localhost:8080` – start
- `http://localhost:8080/customers` – lista firm (CRUD, Eloquent + DataTables)
- `http://localhost:8080/customers/create` – dodawanie
- `http://localhost:8080/customers/{id}/edit` – edycja
- `http://localhost:8080/eloquent` – sandbox przykładów ORM Eloquent

## Podgląd SQL: `symfony/var-dumper` + `->dd()` / `->ddRawSql()`

W samym Capsule / `illuminate/database` metody `->dd()` i `->ddRawSql()` **istnieją**, ale wołają globalne `dd()` / `dump()`.  
W tym projekcie ich domyślnie **nie ma** (to nie pełny Laravel) — trzeba dołożyć `var-dumper` i małe helpery.

### 1. Instalacja

Z katalogu `Composer`:

```bash
composer require symfony/var-dumper --dev
```

(`--dev` wystarczy do nauki; na produkcji nie jest potrzebny.)

### 2. Helpery `dump` / `dd` w `bootstrap.php`

Na końcu `bootstrap.php` (po `vendor/autoload.php`, przed `return [...]`) dodaj:

```php
use Symfony\Component\VarDumper\VarDumper;

if (!function_exists('dump')) {
    function dump(mixed ...$vars): mixed
    {
        foreach ($vars as $v) {
            VarDumper::dump($v);
        }

        if (array_key_exists(0, $vars) && count($vars) === 1) {
            return $vars[0];
        }

        return $vars;
    }
}

if (!function_exists('dd')) {
    function dd(mixed ...$vars): never
    {
        dump(...$vars);
        exit(1);
    }
}
```

Bez tego `Customer::query()->dd()` rzuci: *Call to undefined function dd()*.

### 3. Użycie w `EloquentExamplesController.php`

Plik: `src/Controllers/EloquentExamplesController.php`, metoda `index()`.

Zakomentuj aktywny blok z `->get()`, a zamiast niego np.:

```php
// Pokazuje SQL + bindingi i KOŃCZY skrypt (nie renderuje widoku Blade)
Customer::query()
    ->with('regon')   // with i tak odpali osobne zapytanie – dd() widać głównie SQL główny
    ->orderBy('name')
    ->limit(5)
    ->dd();
```

Albo SQL z wstawionymi wartościami (czytelniejszy):

```php
Customer::query()
    ->where('city', 'Warszawa')
    ->orderBy('name')
    ->limit(10)
    ->ddRawSql();
```

Albo bez przerywania strony – tylko dump, potem dalej Twój `$result`:

```php
$query = Customer::query()->whereKey(1);

$query->dump();        // SQL + bindings, skrypt jedzie dalej
$query->dumpRawSql();  // pełny SQL

$result = $query->first()?->toArray();
```

Dla przykładu `first()` / `find(1)` z sandboxa:

```php
Customer::query()->ddRawSql();           // select * from `customers`
Customer::query()->whereKey(1)->dd();  // select * ... where `id` = ?  + bindings [1]
```

**Uwaga:** `->dd()` / `->ddRawSql()` robią `exit` — na `/eloquent` zobaczysz dump w przeglądarce / w odpowiedzi HTTP, **bez** JSON z widoku. To OK do nauki SQL.

### 4. Alternatywa bez `var-dumper` (już działa)

Jeśli nie chcesz instalować paczki, w kontrolerze:

```php
$query = Customer::query()->orderBy('name')->limit(5);

$result = [
    'sql' => $query->toSql(),
    'bindings' => $query->getBindings(),
    'raw' => method_exists($query, 'toRawSql') ? $query->toRawSql() : null,
];
```

Wynik zobaczysz normalnie na `/eloquent` jako JSON.
