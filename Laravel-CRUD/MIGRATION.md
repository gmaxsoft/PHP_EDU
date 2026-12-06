# Migracje w Laravel 13 – podstawy

Instrukcja do projektu **Laravel-CRUD**. Migracje to wersjonowanie schematu bazy:
plik PHP w `database/migrations/` opisuje zmiany (`up` / `down`), a Artisan je wykonuje.

W tym projekcie przykłady tabel firm:

| Migracja | Tabela |
|----------|--------|
| `2024_01_01_000001_create_customers_table.php` | `customers` |
| `2024_01_01_000002_create_customers_regon_table.php` | `customers_regon` |
| `2024_01_01_000003_create_customers_pomoc_table.php` | `customers_pomoc` |

---

## 1. Po co migracje?

- schemat bazy jest w git (nie tylko w głowie / w SQL dumpie),
- ten sam schemat na lokalnej maszynie, u kolegi i na serwerze,
- cofnięcie zmiany (`migrate:rollback`) zamiast ręcznego `DROP` / `ALTER`.


Laravel zapisuje wykonane migracje w tabeli `migrations`.

---

## 2. Najważniejsze komendy

```bash
# lista migracji i status (Ran / Pending)
php artisan migrate:status

# uruchom oczekujące migracje
php artisan migrate

# migracje + seedery (wypełnienie danymi)
php artisan migrate --seed

# cofnij ostatnią „paczkę” migracji
php artisan migrate:rollback

# cofnij N paczek
php artisan migrate:rollback --step=2

# DROP wszystkich tabel + migracje od zera (UWAGA: kasuje dane)
php artisan migrate:fresh

# j.w. + seed
php artisan migrate:fresh --seed

# tylko seed (bez migracji) – gdy tabele już są
php artisan db:seed
php artisan db:seed --class=CustomersSeeder
```

Na produkcji unikaj `migrate:fresh` – to kasuje dane.

---

## 3. Nowa tabela

### 3.1. Wygeneruj plik

```bash
php artisan make:migration create_products_table
```

Powstanie plik w `database/migrations/` z timestampem, np.:

`2026_12_06_193000_create_products_table.php`

### 3.2. Opisz kolumny w `up()` / `down()`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();                          // BIGINT UNSIGNED AUTO_INCREMENT PK
            $table->string('name');                // VARCHAR(255)
            $table->string('sku', 64)->unique();
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('customer_id')       // FK → customers.id
                ->constrained('customers')
                ->cascadeOnDelete();
            $table->timestamps();                  // created_at, updated_at
            // $table->softDeletes();              // deleted_at (opcjonalnie)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

Wzór z tego projektu (`customers`):

```php
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('name', 255);
    $table->string('krs', 10)->unique();
    $table->string('nip', 10)->nullable();
    $table->string('street', 255)->nullable();
    $table->string('postal_code', 10)->nullable();
    $table->string('city', 120)->nullable();
    $table->timestamps();
});
```

### 3.3. Uruchom

```bash
php artisan migrate
```

### 3.4. Model Eloquent (zwykle od razu)

```bash
php artisan make:model Product
# albo od razu z migracją + factory + seeder:
php artisan make:model Product -mfs
```

Flagi: `-m` migracja, `-f` factory, `-s` seeder, `-c` kontroler.

---

## 4. Aktualizacja istniejącej tabeli

**Nie edytuj** migracji, która już poszła na inne środowiska / jest w git history u zespołu.
Zamiast tego dodaj **nową** migrację `table`.

```bash
php artisan make:migration add_phone_to_customers_table --table=customers
```

```php
public function up(): void
{
    Schema::table('customers', function (Blueprint $table) {
        $table->string('phone', 32)->nullable()->after('city');
        // $table->index('city');
        // $table->renameColumn('street', 'address_line'); // wymaga doctrine/dbal w starszych wersjach
    });
}

public function down(): void
{
    Schema::table('customers', function (Blueprint $table) {
        $table->dropColumn('phone');
    });
}
```

Potem:

```bash
php artisan migrate
```

Typowe zmiany:

| Cel | Przykład |
|-----|----------|
| Nowa kolumna | `$table->string('phone')->nullable();` |
| Usunięcie kolumny | `$table->dropColumn('phone');` |
| Indeks | `$table->index('city');` / `$table->dropIndex(['city']);` |
| Unikalność | `$table->unique('email');` |
| FK | `$table->foreignId('x_id')->constrained();` |

---

## 5. Wypełnianie danymi (seedery)

Migracja = **struktura**. Seeder = **dane startowe / testowe**.

### 5.1. Nowy seeder

```bash
php artisan make:seeder ProductsSeeder
```

```php
<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->create([
            'name' => 'Demo',
            'sku' => 'DEMO-001',
            'price' => 19.99,
            'customer_id' => 1,
        ]);

        // albo hurtowo:
        // Product::query()->insert([...], [...]);
    }
}
```

### 5.2. Podpięcie w `DatabaseSeeder`

Plik: `database/seeders/DatabaseSeeder.php`

```php
public function run(): void
{
    $this->call([
        CustomersSeeder::class,
        CustomersRegonSeeder::class,
        CustomersPomocSeeder::class,
        // ProductsSeeder::class,
    ]);
}
```

### 5.3. Uruchomienie

```bash
php artisan db:seed
php artisan db:seed --class=ProductsSeeder
php artisan migrate:fresh --seed   # od zera: tabele + dane
```

W Laravel-CRUD seedery firm robią po ~200 / 200 / 120 rekordów „ręcznie” w pętli (bez factory).

---

## 6. Factory (opcjonalnie, wygodne do testów)

Factory = przepis na **losowy, poprawny** rekord modelu (Faker).
Dobrze łączy się z testami Feature/Unit i szybkim seedem.

### 6.1. Wygeneruj

```bash
php artisan make:factory ProductFactory --model=Product
```

Albo przy modelu: `php artisan make:model Product -f`

### 6.2. Definicja

`database/factories/ProductFactory.php`:

```php
<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => fake()->unique()->bothify('SKU-####'),
            'price' => fake()->randomFloat(2, 1, 999),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
            'customer_id' => 1, // albo Customer::factory()
        ];
    }
}
```

W modelu musi być trait:

```php
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
}
```

W Laravel 13 zwykle wystarczy `use HasFactory;` – factory rozwiąże się po konwencji nazw.

### 6.3. Użycie

```php
// jeden rekord
Product::factory()->create();

// 50 rekordów
Product::factory()->count(50)->create();

// z nadpisaniem pól
Product::factory()->create(['name' => 'Stała nazwa']);

// w seederze
Product::factory()->count(20)->create(['customer_id' => 1]);

// w teście PHPUnit
public function test_list_products(): void
{
    Product::factory()->count(3)->create();
    $this->get('/api/...')->assertOk();
}
```

W projekcie jest już `database/factories/UserFactory.php` (szablon Laravel).
Dla `Customer` możesz dodać analogicznie `CustomerFactory` zamiast ręcznej pętli w `CustomersSeeder`.

---

## 7. Relacje i kolejność migracji

Kolejność = timestamp w nazwie pliku.

1. najpierw tabela nadrzędna (`customers`),
2. potem zależna z FK (`customers_regon` → `customer_id`).

`customers_pomoc` w tym projekcie **nie ma FK** (cel edukacyjny: dopasowanie po KRS/NIP).

Przy `migrate:rollback` Laravel odpala `down()` w odwrotnej kolejności – dlatego `down()` musi być poprawne (`dropIfExists`, `dropColumn`, …).

---

## 8. Typowy workflow (lokalnie)

```text
1. php artisan make:migration ...
2. Uzupełnij up() / down()
3. php artisan make:model ...   (jeśli nowa tabela)
4. php artisan migrate
5. (opcjonalnie) factory + seeder
6. php artisan db:seed --class=...
7. Sprawdź w tinker / w UI / w sandboxie /eloquent
```

Szybki podgląd w tinker:

```bash
php artisan tinker
```

```php
\App\Models\Customer::count();
\App\Models\Customer::with('regon')->first();
Schema::getColumnListing('customers');
```

---

## 9. Częste problemy

| Objaw | Co zrobić |
|-------|-----------|
| `SQLSTATE[42S01] Base table already exists` | Tabela jest, a migracja nie jest w `migrations` – nie rób `fresh` na produkcji; lokalnie: `migrate:fresh --seed` albo ręcznie uzgodnij tabelę `migrations` |
| `SQLSTATE[42S22] Column already exists` | Kolumna dodana ręcznie / migracja odpalona 2× – sprawdź `migrate:status` |
| Zmieniłem starą migrację, a baza „stara” | Na lokalnym OK tylko przy `migrate:fresh`; w zespole zawsze **nowa** migracja `table` |
| Seed nie wstawia danych | Czy klasa jest w `DatabaseSeeder`? Czy odpalasz `db:seed` / `--seed`? |
| FK nie przechodzi | Zła kolejność migracji albo brak rekordu nadrzędnego przy seedzie |

---

## 10. Pliki w tym projekcie

```text
database/
├── migrations/          # schemat (up/down)
├── seeders/             # Customers*, DatabaseSeeder
├── factories/           # UserFactory (wzór pod własne factory)
└── sql/                 # dumpy SQL (schema + dane) – uzupełnienie, nie zastępstwo migracji
```

Więcej w oficjalnej dokumentacji Laravel 13:

- [Migrations](https://laravel.com/docs/13.x/migrations)
- [Seeding](https://laravel.com/docs/13.x/seeding)
- [Factories](https://laravel.com/docs/13.x/eloquent-factories)
