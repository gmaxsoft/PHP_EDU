# Zalążek projektu MVC

Prosty szkielet aplikacji w PHP ze strukturą **MVC** (Model–View–Controller – model, widok, kontroler), zainicjowany Composerem 2.

## Założenia

- Brak zewnętrznych zależności (`require` zawiera tylko `php`).
- Autoload PSR-4: przestrzeń `App\` → katalog `src/`.
- Punkt wejścia HTTP: `public/index.php`.

## Struktura

```text
Composer/
├── bootstrap.php
├── composer.json
├── public/
│   └── index.php
├── src/
│   ├── Controllers/
│   │   └── HomeController.php
│   ├── Models/
│   │   └── Message.php
│   └── Views/
│       └── home.php
└── README.md
```

## Uruchomienie

Z katalogu `Composer`:

```bash
php -S localhost:8080 -t public
```

Następnie otwórz `http://localhost:8080`.

Opcjonalnie, gdy zechcesz skorzystać z autoloadera Composera zamiast `bootstrap.php`:

```bash
composer dump-autoload
```

(nie instaluje pakietów – generuje tylko `vendor/autoload.php` na podstawie mapy PSR-4).
