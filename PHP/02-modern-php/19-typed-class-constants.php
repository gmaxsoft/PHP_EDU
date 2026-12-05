<?php

declare(strict_types=1);

/**
 * TEMAT: Typed class constants – typowane stałe klasowe
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Typowana stała klasowa ma zadeklarowany typ wartości, tak jak właściwość
 * albo parametr. Zapis public const string DEFAULT_CURRENCY = 'PLN'
 * mówi, że stała jest napisem, i pozwala to sprawdzić narzędziom oraz
 * interpreterowi.
 *
 * JAK TO DZIAŁA:
 * Wartość stałej musi pasować do zadeklarowanego typu. Podklasa, która
 * nadpisuje stałą, nie może zawęzić ani zmienić tego typu w sposób
 * niezgodny z klasą bazową. Dzięki temu stała przestaje być „jakąś
 * wartością w klasie”, a staje się elementem kontraktu.
 *
 * KIEDY UŻYWAMY:
 * Przy stałych publicznych używanych poza klasą: kody walut, nazwy ról,
 * limity, które naprawdę są niezmienne. Typ pomaga przy nadpisywaniu
 * stałej w klasie potomnej i przy czytaniu kodu.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie zamieniamy enum na zestaw stałych tylko dlatego, że stałe mogą
 * mieć typ. Enum daje zamknięty zbiór przypadków i metodę. Stała
 * pozostaje dobra dla pojedynczej, nazwanej wartości, a nie dla statusu,
 * który ma kilka legalnych wariantów.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Stałe w klasach powiadomień, nazwach kolejek i kluczach uprawnień
 * zyskują typ. Zestawy statusów w modelach domenowych nadal lepiej
 * wyrażać enumem, którego framework potrafi serializować.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.constants.php
 */

echo '=== TEMAT: typed class constants ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/**
 * Stała bez typu przyjmuje w praktyce cokolwiek autor wpisze.
 * Poniższa wartość jest poprawnym PHP, ale miesza napis z miejscem,
 * w którym reszta kodu oczekuje kodu waluty. Błąd wyjdzie dopiero
 * przy użyciu, często daleko od deklaracji.
 */
final class UntypedCurrency
{
    public const DEFAULT_CURRENCY = 985;
}

echo 'ANTYPRZYKŁAD: stała bez typu trzyma ' . get_debug_type(UntypedCurrency::DEFAULT_CURRENCY) . '.' . PHP_EOL;

/*
 * Niezgodne nadpisanie typu stałej jest błędem fatalnym, dlatego
 * zostaje w komentarzu, a nie w uruchamianym kodzie:
 *
 * class Child extends ParentCurrency
 * {
 *     public const int DEFAULT_CURRENCY = 985;
 * }
 */

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

class ParentCurrency
{
    public const string DEFAULT_CURRENCY = 'PLN';
    public const int MINOR_UNITS = 100;
}

final class PolandCurrency extends ParentCurrency
{
    public const string DEFAULT_CURRENCY = 'PLN';
}

echo 'POPRAWNY PRZYKŁAD: ' . PolandCurrency::DEFAULT_CURRENCY
    . ', jednostek w złotym: ' . PolandCurrency::MINOR_UNITS . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: stała bez typu trzyma int.
POPRAWNY PRZYKŁAD: PLN, jednostek w złotym: 100
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Typ stałej klasowej jest częścią kontraktu i obowiązuje także przy
 * nadpisywaniu. Pojedyncze wartości dobrze żyją jako stałe. Zamknięty
 * zestaw wariantów lepiej wyraża enum.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.constants.php
 */
