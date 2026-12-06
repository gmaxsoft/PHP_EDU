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
├── public/
│   └── index.php
├── src/
│   ├── Controllers/
│   ├── Models/
│   └── Views/          # szablony *.blade.php
├── storage/cache/views/
└── vendor/
```

## Uruchomienie

```bash
php -S localhost:8080 -t public
```

Otwórz `http://localhost:8080`.

Połączenie Capsule jest gotowe w `bootstrap.php` – modele Eloquent możesz dodać w `src/Models` gdy baza będzie skonfigurowana.
