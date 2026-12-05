<?php

declare(strict_types=1);

/**
 * TEMAT: PSR-1 – Basic Coding Standard
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * PHP-FIG (PHP Framework Interoperability Group – grupa dbająca
 * o współdziałanie frameworków PHP) publikuje PSR (PHP Standards
 * Recommendation – rekomendacje standardów PHP). PSR-1 jest podstawowym
 * standardem kodu: pliki używają wyłącznie tagu <?php albo <?=,
 * kod jest w UTF-8 bez znacznika BOM, nazwy klas są w StudlyCaps,
 * metody w camelCase, a stałe klasowe w wielkich literach z podkreśleniami.
 *
 * JAK TO DZIAŁA:
 * Najważniejsza reguła współdziałania: plik deklaruje symbole (klasy,
 * funkcje, stałe) albo wykonuje skutki uboczne, ale nie robi obu rzeczy
 * naraz. Skutek uboczny to echo, zmiana ustawień, wysłanie nagłówka.
 * Autoloader może wtedy bezpiecznie wczytać plik klasy i nie wywołać
 * przy okazji wysyłki poczty. Pliki lekcji w tym kursie są skryptami,
 * więc świadomie mają echo. Pliki w src/ są biblioteką i skutków nie mają.
 *
 * KIEDY UŻYWAMY:
 * W każdym kodzie, który ma być czytany przez ludzi i narzędzia poza
 * jednym autorem. Standard nie dotyczy algorytmu. Dotyczy kształtu,
 * po którym inna biblioteka i framework rozpoznają ten sam styl.
 *
 * KIEDY NIE UŻYWAMY JAKO WYMOWU:
 * Spełnienie PSR-1 nie oznacza, że model dziedziny jest dobry. Nazwa
 * klasy w StudlyCaps może nadal opisywać pięć odpowiedzialności.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Szkielet aplikacji, dodatki i sam framework są pisane tak, by dało się
 * je ładować autoloaderem bez niespodziewanych skutków. Kontroler jest
 * klasą. Wejście HTTP jest osobnym plikiem public/index.php, który już
 * skutki mieć może, bo jest korzeniem programu, a nie biblioteką.
 *
 * Dokumentacja:
 * https://www.php-fig.org/psr/psr-1/
 */

echo '=== TEMAT: PSR-1 ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

/*
 * Poniższy kształt łamie PSR-1 i część z tych rzeczy jest przy tym
 * poprawnym PHP. To nie jest błąd składni.
 *
 * <?php
 * class order_service {
 *     const defaultCurrency = 'pln';
 *     function Make_payment() {
 *         echo "płacę";
 *     }
 * }
 * echo "plik klasy od razu coś wypisuje";
 *
 * Nazwa klasy nie jest StudlyCaps, metoda nie jest camelCase,
 * stała nie jest zapisana WIELKIMI_LITERAMI, a plik miesza deklarację
 * ze skutkiem ubocznym. Drugi tag PHP w tym samym pliku też jest niezgodny
 * ze standardem.
 */

echo 'ANTYPRZYKŁAD zostaje w komentarzu: uruchomienie złej nazwy klasy nic by nie nauczyło,' . PHP_EOL;
echo 'a mieszanie deklaracji z echo widać najlepiej jako kontrakt, którego src/ dotrzymuje.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class OrderServiceExample
{
    public const string DEFAULT_CURRENCY = 'PLN';

    public function makePayment(int $amount): string
    {
        return $amount . ' ' . self::DEFAULT_CURRENCY;
    }
}

echo 'POPRAWNY PRZYKŁAD: ' . (new OrderServiceExample())->makePayment(1500) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Skrypt wypisuje, że antywzorzec został opisany, a poprawna klasa
 * zwraca „1500 PLN”. Sam plik lekcji jest skryptem, więc ma echo.
 * Plik klasy w src/ takiego echo nie zawiera.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * PSR-1 ustala kodowanie, tag PHP, nazwy i rozdział deklaracji od skutków.
 * Dzięki temu autoloader i człowiek rozpoznają plik klasy. Standard
 * nie zastępuje projektu odpowiedzialności.
 *
 * Dokumentacja:
 * https://www.php-fig.org/psr/psr-1/
 */
