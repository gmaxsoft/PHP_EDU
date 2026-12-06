# Laravel-CRUD (Laravel 13)

Odpowiednik katalogu `MVC` – ten sam CRUD firm (DataTables + Eloquent),
profil z JOIN oraz sandbox przykładów Eloquent, ale już na pełnym **Laravel 13**.

## Wymagania

- PHP >= 8.3
- Composer 2
- MySQL

## Instalacja

```bash
cd Laravel-CRUD
composer install
copy .env.example .env
php artisan key:generate
```

Uzupełnij w `.env` bazę MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crud
DB_USERNAME=composer_mvc
DB_PASSWORD=YPNNVb2p.p

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Utwórz bazę (jako `root` w MySQL), jeśli jeszcze nie istnieje:

```bash
# plik: database/sql/create_database.sql
```

```sql
CREATE DATABASE IF NOT EXISTS laravel_crud
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON laravel_crud.* TO 'composer_mvc'@'localhost';
FLUSH PRIVILEGES;
```

Migracje + seed:

```bash
php artisan migrate --seed
```

Szczegóły (nowa tabela, `ALTER`, seedery, factory): [MIGRATION.md](./MIGRATION.md).

Tworzy i zasiewa:

| Tabela | Opis |
|--------|------|
| `customers` | 200 firm (KRS, NIP, adres) |
| `customers_regon` | dane REGON 1:1 do `customers` |
| `customers_pomoc` | pomoc de minimis (bez FK – może być niespójna) |

Zrzuty SQL (po seedzie):

- `database/sql/laravel_crud_schema.sql` – same `CREATE TABLE`
- `database/sql/laravel_crud_dump.sql` – struktura + INSERT

## Uruchomienie HTTP

```bash
php artisan serve --port=8081
```

- `http://127.0.0.1:8081` – start
- `http://127.0.0.1:8081/customers` – lista firm (CRUD, Eloquent + DataTables)
- `http://127.0.0.1:8081/customers/create` – dodawanie
- `http://127.0.0.1:8081/customers/{id}/edit` – edycja
- `http://127.0.0.1:8081/customers/{id}` – profil (JOIN + pomoc)
- `http://127.0.0.1:8081/eloquent` – sandbox przykładów ORM Eloquent

## Co jest jak w MVC, a co inaczej

| Temat | MVC | Laravel-CRUD |
|-------|----------|--------------|
| Routing | ręczny `public/index.php` | `routes/web.php` + `Route::resource` |
| Widoki | BladeOne | Blade (Laravel) |
| Eloquent | Capsule (`illuminate/database`) | pełny Laravel ORM |
| Config | `.env` + `bootstrap.php` | `.env` + `config/*` |
| Sesja / flash | `$_SESSION` | `session()->flash()` / `->with()` |
| CSRF | brak | `@csrf` w formularzach |
| `dd()` / `ddRawSql()` | wymaga `symfony/var-dumper` + helperów | działa od razu |

## Sandbox Eloquent

Plik: `app/Http/Controllers/EloquentExamplesController.php`

Odkomentuj jeden przykład, zakomentuj aktywny, odśwież `/eloquent`.

Instrukcje zapytań + SQL (`ddRawSql`): [Eloquent.md](./Eloquent.md).  
Instrukcja szablonów Blade: [BLADE.md](./BLADE.md).  
Migracje / seed / factory: [MIGRATION.md](./MIGRATION.md).  
Service Container / DI: [SERVICE-CONTAINER.md](./SERVICE-CONTAINER.md).

Podgląd SQL (w Laravel bez dodatkowej instalacji):

```php
Customer::query()
    ->where('city', 'Warszawa')
    ->orderBy('name')
    ->limit(10)
    ->ddRawSql();
```

albo:

```php
Customer::query()->with('regon')->orderBy('name')->limit(5)->dd();
```

## Struktura (istotne katalogi)

```text
Laravel-CRUD/
├── app/
│   ├── Http/Controllers/   # Home, Customers, EloquentExamples
│   └── Models/             # Customer, CustomerRegon, CustomerPomoc
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── sql/
├── MIGRATION.md                # podstawy migracji Laravel 13
├── Eloquent.md                 # zapytania Eloquent + SQL (ddRawSql)
├── BLADE.md                    # składnia i dyrektywy Blade
├── SERVICE-CONTAINER.md        # Service Container i DI
├── public/css/app.css
├── resources/views/
├── routes/web.php
└── .env
```

## Co dodać dalej (ćwiczenia)

- Form Request (`StoreCustomerRequest`) zamiast ręcznej walidacji
- Policy / Gate dla usuwania firm
- Relacja `hasMany` / dopięcie pomocy przez Eloquent (dziś dopasowanie po KRS/NIP)
- Soft deletes na `customers`
- Testy Feature PHPUnit dla CRUD i endpointu JSON DataTables
- API Resource (`CustomerResource`) obok widoków Blade
