# MVC-Composer-PDO (PDO + Smarty)

Odpowiednik **MVC-Composer**, ale:

| | MVC-Composer | MVC-Composer-PDO |
|--|--------------|------------------|
| Baza | Capsule / Eloquent | **PDO** + `CustomerRepository` |
| Widoki | BladeOne | **Smarty** (`*.tpl`) |
| Zależności | `illuminate/database`, `eftec/bladeone` | `smarty/smarty` |

Reszta jak w oryginale: MVC, `.env`, CRUD firm, DataTables (JSON), profil z JOIN + pomoc po KRS/NIP.

## Wymagania

- PHP >= 8.3 (rozszerzenie `pdo_mysql`)
- Composer 2
- MySQL

## Instalacja

```bash
cd MVC-Composer-PDO
composer install
copy .env.example .env
```

Uzupełnij `.env`, potem utwórz bazę (jako `root`):

```sql
-- database/sql/create_database.sql
CREATE DATABASE IF NOT EXISTS composer_mvc_pdo
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON composer_mvc_pdo.* TO 'composer_mvc'@'localhost';
FLUSH PRIVILEGES;
```

Migracje + seed (PDO):

```bash
php database/migrate.php
```

| Tabela | Opis |
|--------|------|
| `customers` | 200 firm |
| `customers_regon` | REGON 1:1 |
| `customers_pomoc` | pomoc de minimis (bez FK) |

## Uruchomienie HTTP

```bash
php -S localhost:8082 -t public public/router.php
```

- `http://localhost:8082` – start
- `http://localhost:8082/customers` – lista (CRUD + DataTables)
- `http://localhost:8082/customers/create` – dodawanie
- `http://localhost:8082/customers/{id}` – profil
- `http://localhost:8082/customers/{id}/edit` – edycja
- `http://localhost:8082/reports` – raport: liczba firm w bazie (PDO)

## Struktura

```text
MVC-Composer-PDO/
├── bootstrap.php              # .env + PDO + Smarty
├── public/index.php           # router
├── src/
│   ├── Controllers/
│   ├── Database/Connection.php
│   ├── Models/                # DTO (Customer, Message)
│   ├── Repositories/          # SQL w PDO
│   └── Views/                 # szablony *.tpl (Smarty)
└── database/migrate.php
```

## Smarty (skrót)

```smarty
{$appName}
{if $flash}...{/if}
{foreach $pomoc as $row}...{/foreach}
{$customer->name}
```

Uwaga: w szablonach `.tpl` **nie wklejaj** dużych bloków JS z `{ ... }` / `` `${...}` `` — Smarty traktuje to jak swoje tagi. JS trzymaj w `public/assets/js/` (jak `customers-index.js`).

## Jak dodać nowy kontroler

Nową stronę / akcję dokładasz ręcznie w 3–4 krokach (wzoruj się na `HomeController` / `CustomersController`).

### 1. Klasa kontrolera (z odczytem z bazy)

Gotowy przykład w projekcie: `src/Controllers/ReportsController.php`.
Pobiera liczbę firm przez `CustomerRepository::countAll()` (`SELECT COUNT(*) FROM customers`):

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CustomerRepository;
use Smarty\Smarty;

final class ReportsController
{
    public function __construct(
        private Smarty $smarty,
        private CustomerRepository $customers = new CustomerRepository(),
    ) {
    }

    public function index(): void
    {
        $customersCount = $this->customers->countAll();

        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'title' => 'Raporty',
            'customersCount' => $customersCount,
        ]);
        $this->smarty->display('reports/index.tpl');
    }
}
```

Autoload PSR-4 (`App\` → `src/`) załatwia Composer — **nie** trzeba dopisywać nic do `composer.json`, o ile namespace to `App\Controllers`.

### 2. Widok Smarty

Plik: `src/Views/reports/index.tpl`

```smarty
<h1>{$title}</h1>
<p>Obecnie w bazie jest firm: <strong>{$customersCount}</strong>.</p>
```

Ścieżka w `display('reports/index.tpl')` jest względna do `src/Views/` (ustawione w `bootstrap.php`).

### 3. Podpięcie trasy w routerze

Plik: `public/index.php` (już podpięte dla `/reports`):

```php
use App\Controllers\ReportsController;

$reports = new ReportsController($app['smarty']);

if ($path === '/reports' && $method === 'GET') {
    $reports->index();
    return;
}
```

Kolejność ma znaczenie: bardziej szczegółowe ścieżki (np. `/reports/create`) trzymaj **nad** wzorcem `/reports/{id}`.

### 4. Repository + PDO

W przykładzie raportu używamy istniejącego `CustomerRepository`.
Dla nowej tabeli:

1. `src/Repositories/SomethingRepository.php` – SQL przez `App\Database\Connection::get()`
2. Wstrzyknij repozytorium do kontrolera
3. Unikaj surowego SQL bezpośrednio w kontrolerze, jeśli da się tego uniknąć

### 5. Sprawdzenie

```bash
php -S localhost:8082 -t public public/router.php
```

Wejdź na `http://localhost:8082/reports` — zobaczysz aktualną liczbę firm.

### Checklist

- [ ] `src/Controllers/NazwaController.php` + `namespace App\Controllers`
- [ ] `src/Views/.../*.tpl`
- [ ] `use` + `new` + `if ($path === ...)` w `public/index.php`
- [ ] metoda kończy się `display(...)` albo `echo json` + `return`
- [ ] przy danych z bazy: Repository + `assign(...)` do widoku
- [ ] przy POST: walidacja, ewentualnie flash w `$_SESSION`, `header('Location: ...'); exit;`
