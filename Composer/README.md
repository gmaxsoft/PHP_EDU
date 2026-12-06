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

## Co możesz dodać dalej (zrób samodzielnie)

Poniżej propozycje ćwiczeń – **nie są zaimplementowane**. Każdy punkt: *po co* + *jak zacząć*.

### 1. Relacja Eloquent dla pomocy de minimis

**Po co:** dziś `customers_pomoc` łączysz po KRS/NIP „ręcznie”. Nauczysz się relacji bez klasycznego FK albo z własnym `hasMany`.

**Jak:**
1. W `Customer` dodaj metodę np. `pomoc()` – `hasMany(CustomerPomoc::class, 'krs', 'krs')` (albo osobną tabelę powiązań).
2. Na profilu zamień ręczne `CustomerPomoc::query()->where(...)` na `$customer->pomoc`.
3. Porównaj SQL w sandboxie `/eloquent` (`toSql()` / log zapytań).

### 2. Soft deletes

**Po co:** usuwanie bez kasowania wiersza (`deleted_at`).

**Jak:**
1. Migracja: `$table->softDeletes();` na `customers`.
2. W modelu: trait `Illuminate\Database\Eloquent\SoftDeletes`.
3. Sprawdź: `Customer::withTrashed()`, `onlyTrashed()`, `restore()`.

### 3. Form Request / osobna warstwa walidacji

**Po co:** odchudzić `CustomersController` (walidacja nie w kontrolerze).

**Jak:**
1. Utwórz `src/Validation/CustomerValidator.php` z metodą `validate(array $input): array`.
2. Przenieś logikę z `validatedPayload()`.
3. Kontroler tylko woła validator i reaguje na błędy.

### 4. Serwis / Repository

**Po co:** oddzielić HTTP od dostępu do bazy (łatwiejsze testy).

**Jak:**
1. `src/Repositories/CustomerRepository.php` – `paginate()`, `find()`, `create()`, `update()`, `deleteMany()`.
2. Kontroler dostaje repository w konstruktorze (na start: `new CustomerRepository()`).
3. Później: podmiana na interfejs + fake w PHPUnit.

### 5. Testy PHPUnit (już masz w `require-dev`)

**Po co:** regresja przy CRUD i Eloquent.

**Jak:**
1. `composer.json` → sekcja `autoload-dev` PSR-4 `Tests\\` → `tests/`.
2. `vendor/bin/phpunit --generate-configuration` (lub ręczny `phpunit.xml`).
3. Test modelu: tworzenie customera w SQLite `:memory:` albo osobnej bazie testowej.
4. Test kontrolera: wywołanie `store()` / `destroyMany()` i asercje na bazie.

### 6. Middleware / proste logowanie

**Po co:** chronić `/customers/create` i usuwanie.

**Jak:**
1. Tabela `users` + seeder jednego admina (hash: `password_hash`).
2. Sesja: `$_SESSION['user_id']` po `/login`.
3. W `public/index.php` przed trasami chronionymi: jeśli brak sesji → redirect `/login`.

### 7. CSRF token w formularzach

**Po co:** bezpieczeństwo POST (Dodaj / Edytuj / Usuń).

**Jak:**
1. Przy renderze formularza: `$_SESSION['csrf'] = bin2hex(random_bytes(32))`.
2. Hidden input `csrf_token`.
3. Przy POST: `hash_equals($_SESSION['csrf'], $_POST['csrf_token'] ?? '')` albo 403.

### 8. Eksport CSV / JSON listy firm

**Po co:** praktyczny endpoint + strumieniowanie danych Eloquent.

**Jak:**
1. Trasa `GET /customers/export.csv`.
2. `Customer::query()->orderBy('id')->cursor()` + `fputcsv`.
3. Nagłówki: `Content-Type: text/csv` oraz `Content-Disposition: attachment`.

### 9. Logowanie zapytań SQL (nauka Eloquent)

**Po co:** zobaczyć, co ORM faktycznie wysyła do MySQL (N+1, JOIN).

**Jak:**
1. Po `bootEloquent()` w `bootstrap.php`: `Capsule::connection()->enableQueryLog()`.
2. Na końcu akcji `/eloquent`: `Capsule::getQueryLog()` wypisz pod wynikiem.
3. Porównaj `with('regon')` vs pętla bez `with` (N+1).

### 10. Druga „domena” CRUD (np. programy pomocy)

**Po co:** powtórzyć wzorzec MVC na innej tabeli.

**Jak:**
1. Migracja `aid_programs` + model + `AidProgramsController`.
2. Trasy w `public/index.php` jak dla customers.
3. Na profilu firmy: lista pomocy + nazwa programu przez `belongsTo`.

### 11. Front bez jQuery (DataTables „vanilla” albo własna tabela)

**Po co:** mniej zależności CDN / pełna kontrola.

**Jak:**
1. Zostaw `/customers/data` (JSON).
2. Podmień DataTables na własny fetch + render `<tbody>` + przyciski prev/next.
3. Sortowanie: klik nagłówka → parametry sort w query do API.

### 12. Docker Compose (MySQL + PHP)

**Po co:** powtarzalne środowisko bez ręcznej instalacji MySQL.

**Jak:**
1. `docker-compose.yml`: usługi `app` (php) i `db` (mysql:8).
2. W `.env` host `db` zamiast `127.0.0.1`.
3. Volume na kod + `composer install` w kontenerze.

### 13. Prosty router klasowy

**Po co:** `public/index.php` rośnie przy każdej trasie.

**Jak:**
1. `src/Router.php` z `get($path, $handler)` / `post(...)`.
2. Plik `routes.php` rejestruje ścieżki.
3. `index.php` tylko: bootstrap → `$router->dispatch(...)`.

### 14. Flash + layout Blade

**Po co:** nie powielać HTML nagłówka na każdej stronie.

**Jak:**
1. `views/layouts/app.blade.php` ze wspólnym layoutem (sprawdź składnię `@section` / `@extends` w BladeOne).
2. Widoki customers/eloquent tylko wypełniają treść.
3. Przyciski „Strona główna / Eloquent / Firmy” w jednym miejscu.

---

**Kolejność sugerowana:** (9) log SQL → (1) relacja pomocy → (5) testy → (3)/(4) porządek kodu → (6)/(7) bezpieczeństwo → reszta według ciekawości.
