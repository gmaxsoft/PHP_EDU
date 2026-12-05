<?php

declare(strict_types=1);

/**
 * TEMAT: Ręczne require_once a autoloading Composera
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * require_once wczytuje wskazany plik i pilnuje, by nie wczytać go drugi raz.
 * Autoloading wczytuje plik dopiero przy pierwszym użyciu klasy, na podstawie
 * reguły nazwy, a nie na podstawie ręcznie utrzymywanej listy include.
 *
 * JAK TO DZIAŁA:
 * Przy dwóch klasach lista require jest krótka i czytelna. Przy dwudziestu
 * łatwo pominąć plik, załadować go za późno albo zależeć od kolejności.
 * Autoloader zdejmuje tę listę z programu. Nadal trzeba raz wczytać
 * vendor/autoload.php. To jedyny ręczny punkt wejścia.
 *
 * KIEDY UŻYWAMY REQUIRE:
 * Przy pliku uruchomieniowym, przy funkcji, której PSR-4 nie załaduje,
 * oraz w przykładzie, który celowo nie chce zależeć od Composera.
 * Lekcja o przestrzeniach nazw ma własny, mały autoloader właśnie po to,
 * by mechanizm było widać przed narzędziem.
 *
 * KIEDY UŻYWAMY COMPOSERA:
 * Gdy klasy żyją w przestrzeni App\ i w katalogu src/. Nowe klasy nie wymagają
 * wtedy dopisywania require, o ile nazwa i ścieżka trzymają się PSR-4.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * public/index.php ładuje autoloader Composera, a dalej framework nie prosi
 * o ręczne require modeli i kontrolerów. Własna lista include w aplikacji
 * Laravel jest zapachem, że klasa leży poza umówioną mapą.
 *
 * Dokumentacja:
 * https://getcomposer.org/doc/01-basic-usage.md#autoloading
 * https://www.php-fig.org/psr/psr-4/
 */

echo '=== TEMAT: require_once kontra Composer ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

require_once __DIR__ . '/manual/LegacyLogger.php';

$logger = new ManualDemo\LegacyLogger();
$logger->log('ANTYPRZYKŁAD skali: jedna klasa daje się jeszcze wpisać w require_once.');
echo 'Przy każdej kolejnej klasie ta lista staje się ręcznym autoloaderem, tylko gorszym.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    echo 'Brak vendor/autoload.php. W katalogu PHP uruchom: composer install' . PHP_EOL;
    exit(1);
}

require_once $autoload;

$service = new App\Services\NotificationService();
echo 'POPRAWNY PRZYKŁAD, klasa znaleziona bez require jej pliku: ';
$service->send('Notification sent.');

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Najpierw wypisuje się komunikat z klasy ładowanej ręcznie.
 * Potem komunikat z NotificationService, której pliku nikt tu nie wskazał:
 * zrobił to autoloader na podstawie przestrzeni App\ i katalogu src/.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * require_once jest jawne i lokalne. Autoloading jest regułą dla całej
 * przestrzeni. W aplikacji zostaje jeden require autoloadera. Resztę
 * klas Composer znajduje po nazwie.
 *
 * Dokumentacja:
 * https://getcomposer.org/doc/01-basic-usage.md#autoloading
 */
