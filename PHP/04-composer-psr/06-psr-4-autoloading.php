<?php

declare(strict_types=1);

/**
 * TEMAT: PSR-4 – automatyczne ładowanie klas
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * PSR-4 (PHP Standards Recommendation 4) wiąże przedrostek przestrzeni
 * nazw z katalogiem bazowym, a resztę pełnej nazwy klasy ze ścieżką pliku.
 * W tym projekcie przedrostek App\ wskazuje katalog src/. Klasa
 * App\Services\NotificationService jest więc plikiem
 * src/Services/NotificationService.php. Nazwa pliku powtarza nazwę klasy.
 *
 * JAK TO DZIAŁA:
 * Composer generuje vendor/autoload.php. Pierwsze użycie klasy spoza
 * wczytanych plików uruchamia autoloader, który zamienia przestrzeń na
 * ścieżkę i robi require. Program nie wypisuje długiej listy require_once.
 * Jeśli pliku nie ma albo przestrzeń nie zgadza się z katalogiem, klasa
 * po prostu nie istnieje i PHP zgłasza błąd. Autoloader nie zgaduje.
 *
 * KIEDY UŻYWAMY:
 * Gdy klas jest więcej niż kilka. Gdy kod ma współdziałać z frameworkiem
 * i bibliotekami, które oczekują właśnie tego układu.
 *
 * KIEDY NIE UŻYWAMY:
 * Jednorazowy skrypt o jednym pliku nie potrzebuje Composera. PSR-4
 * nie ładuje funkcji ani stałych spoza klas. Nie zastępuje też polecenia
 * composer install: sam plik composer.json niczego nie ładuje, dopóki
 * nie powstanie vendor/autoload.php.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Aplikacja Laravel mapuje App\ na katalog app/. Kontroler
 * App\Http\Controllers\OrderController leży w
 * app/Http/Controllers/OrderController.php. Ten projekt używa src/
 * zamiast app/, ale zasada przedrostka, przestrzeni i ścieżki jest ta sama.
 *
 * Dokumentacja:
 * https://www.php-fig.org/psr/psr-4/
 */

use App\Services\NotificationService;

echo '=== TEMAT: PSR-4 ===' . PHP_EOL;

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    echo 'Brak vendor/autoload.php. W katalogu PHP uruchom: composer install' . PHP_EOL;
    exit(1);
}

require_once $autoload;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

echo 'ANTYPRZYKŁAD: klasa App\\Services\\NotificationService w pliku src/Services/Mailer.php' . PHP_EOL;
echo 'nie zostanie znaleziona. Przedrostek, przestrzeń, nazwa klasy i ścieżka muszą się zgadzać.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$service = new NotificationService();
echo 'POPRAWNY PRZYKŁAD: ';
$service->send('Notification sent.');

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Po composer install skrypt wypisuje wyjaśnienie złej ścieżki,
 * a następnie „Notification sent.” z klasy załadowanej przez PSR-4.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * App\ wskazuje src/. Dalsza część nazwy klasy jest ścieżką względną,
 * a ostatni człon jest nazwą pliku. vendor/autoload.php powstaje przy
 * instalacji zależności, nie przez samo zapisanie composer.json.
 *
 * Dokumentacja:
 * https://www.php-fig.org/psr/psr-4/
 */
