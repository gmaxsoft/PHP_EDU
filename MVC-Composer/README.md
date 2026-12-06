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
cd MVC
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
MVC/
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

## Podgląd SQL: `symfony/var-dumper` + `->dd()` / `->ddRawSql()`

W samym Capsule / `illuminate/database` metody `->dd()` i `->ddRawSql()` **istnieją**, ale wołają globalne `dd()` / `dump()`.  
W tym projekcie ich domyślnie **nie ma** (to nie pełny Laravel) — trzeba dołożyć `var-dumper` i małe helpery.

### 1. Instalacja

Z katalogu `MVC-Composer`:

```bash
composer require symfony/var-dumper --dev
```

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

### 3. Użycie (np. tymczasowo w `CustomersController`)

```php
Customer::query()
    ->where('city', 'Warszawa')
    ->orderBy('name')
    ->limit(10)
    ->ddRawSql();
```

Albo bez `var-dumper`:

```php
$query = Customer::query()->orderBy('name')->limit(5);

$result = [
    'sql' => $query->toSql(),
    'bindings' => $query->getBindings(),
    'raw' => method_exists($query, 'toRawSql') ? $query->toRawSql() : null,
];
```
