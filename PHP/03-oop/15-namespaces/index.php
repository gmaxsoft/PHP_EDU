<?php

declare(strict_types=1);

/**
 * TEMAT: Przestrzenie nazw
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Przestrzeń nazw (namespace) grupuje klasy, funkcje i stałe pod wspólny
 * przedrostek. Dwie klasy Product mogą istnieć obok siebie, jeśli ich
 * pełne nazwy się różnią. FQCN (Fully Qualified Class Name – pełna,
 * kwalifikowana nazwa klasy) zaczyna się od przestrzeni i kończy krótką
 * nazwą, na przykład Examples\Shop\Catalog\Product.
 *
 * JAK TO DZIAŁA:
 * use importuje krótką nazwę do bieżącego pliku. as nadaje alias, gdy
 * dwie krótkie nazwy się zderzają. use function i use const importują
 * funkcję i stałą; bez tego PHP szukałby ich najpierw w bieżącej przestrzeni.
 * Przedrostek nazwy odpowiada ścieżce katalogów w automatycznym ładowaniu
 * PSR-4 (PHP Standards Recommendation 4). W tym przykładzie prosty
 * autoloader robi to samo ręcznie: Examples\ zamienia na katalog Examples/,
 * a ukośniki przestrzeni na ukośniki katalogów.
 *
 * KIEDY UŻYWAMY:
 * Gdy tylko projekt ma więcej niż jedną klasę o potocznej nazwie albo
 * korzysta z kodu z zewnątrz. W praktyce prawie zawsze. Przestrzeń
 * jest też granicą, po której autoloader znajduje plik.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie budujemy głębokiej przestrzeni „na zapas”, jeśli nie porządkuje
 * odpowiedzialności. Sama głębokość katalogów nie poprawia architektury.
 * W jednym pliku nie mieszamy wielu przestrzeni.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Aplikacja żyje zwykle w przestrzeni App\, framework w Illuminate\.
 * Kontroler, model i usługa spotykają się przez use, a kontener tworzy
 * obiekty po pełnej nazwie klasy. PSR-4 w composer.json wiąże App\
 * z katalogiem app/ albo, w tym projekcie, z katalogiem src/.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.namespaces.php
 */

use Examples\Shop\Billing\Invoice;
use Examples\Shop\Catalog\Product as CatalogProduct;
use Examples\Shop\Legacy\Product as LegacyProduct;
use function Examples\Shop\formatLabel;
use const Examples\Shop\DEFAULT_CURRENCY;

spl_autoload_register(static function (string $class): void {
    $prefix = 'Examples\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/Examples/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

// Autoloader klas nie ładuje funkcji ani stałych. Ten plik trzeba wskazać wprost.
require_once __DIR__ . '/Examples/Shop/functions.php';

echo '=== TEMAT: przestrzenie nazw ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

echo 'ANTYPRZYKŁAD: dwa pliki z klasą Product bez przestrzeni nazw nie mogą być załadowane razem.' . PHP_EOL;
echo 'PHP zgłosi wtedy błąd „Cannot declare class Product”. To konflikt nazw, nie drobiazg stylu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$catalogProduct = new CatalogProduct('KEY-MECH01', 'Klawiatura');
$legacyProduct = new LegacyProduct('OLD-1');
$invoice = new Invoice($catalogProduct, 29900);

echo 'Alias katalogu: ' . $catalogProduct->label() . PHP_EOL;
echo 'Alias starego modelu: ' . $legacyProduct->code . PHP_EOL;
echo 'FQCN faktury: ' . $invoice::class . PHP_EOL;
echo 'Import funkcji i stałej: ' . formatLabel($invoice->summary()) . ' ' . DEFAULT_CURRENCY . PHP_EOL;

$alsoCatalog = new \Examples\Shop\Catalog\Product('PAD-01', 'Podkładka');
echo 'Ta sama klasa zapisana pełną nazwą: ' . $alsoCatalog->label() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: dwa pliki z klasą Product bez przestrzeni nazw nie mogą być załadowane razem.
PHP zgłosi wtedy błąd „Cannot declare class Product”. To konflikt nazw, nie drobiazg stylu.
Alias katalogu: KEY-MECH01 Klawiatura
Alias starego modelu: OLD-1
FQCN faktury: Examples\Shop\Billing\Invoice
Import funkcji i stałej: KEY-MECH01 KLAWIATURA = 29900 PLN
Ta sama klasa zapisana pełną nazwą: PAD-01 Podkładka
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Przestrzeń nazw tworzy pełną nazwę i usuwa konflikt krótkich nazw.
 * use skraca zapis, as rozróżnia importy, a FQCN działa bez importu.
 * Ten sam przedrostek, którego używa autoloader, wraca w konfiguracji
 * PSR-4 Composera.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.namespaces.php
 */
