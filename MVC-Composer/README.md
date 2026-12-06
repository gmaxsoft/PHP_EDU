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
