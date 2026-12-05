<?php

declare(strict_types=1);

/**
 * TEMAT: Widoczność – public, protected i private
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Widoczność określa, który kod może odwołać się do właściwości, metody
 * albo stałej. public widać wszędzie. protected widać w klasie i w klasach
 * pochodnych. private widać tylko w klasie, która element zadeklarowała,
 * już nie w klasie pochodnej.
 *
 * JAK TO DZIAŁA:
 * To ograniczenie miejsca w kodzie, a nie sprawdzenie wartości.
 * Metoda protected jest narzędziem dla świadomie projektowanej hierarchii.
 * Metoda private jest szczegółem implementacji: potomek nie może jej
 * wywołać ani nadpisać. Od PHP 8.4 asymetryczna widoczność potrafi
 * rozdzielić odczyt i zapis; ta lekcja zostaje przy trzech klasycznych
 * poziomach, bo one tłumaczą podstawę.
 *
 * KIEDY UŻYWAMY:
 * public dla kontraktu, z którego korzysta reszta programu. private dla
 * szczegółów, które wolno zmienić bez ostrzegania potomków. protected
 * tylko wtedy, gdy rozszerzanie klasy jest zaplanowanym sposobem użycia
 * i potomek naprawdę musi widzieć ten element.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie oznaczamy wszystkiego protected „na przyszłość”. Taki wybór zamienia
 * szczegół w obietnicę wobec klas, których jeszcze nie ma. Nie używamy
 * public dla stanu, którego dowolna zmiana łamie regułę – od tego jest
 * hermetyzacja, a widoczność jest tylko jej narzędziem.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Metody kontrolera obsługujące trasę są publiczne, bo woła je framework.
 * Pomocnicze kroki wewnątrz obiektu zostają private albo protected.
 * Szablony i serializacja sięgają po publiczny kontrakt, nie po pola prywatne.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.visibility.php
 */

echo '=== TEMAT: widoczność ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class WideReport
{
    public string $secretPath = '/tmp/raport.pdf';

    public function render(): string
    {
        return $this->secretPath;
    }
}

$wide = new WideReport();
$wide->secretPath = '';
echo 'ANTYPRZYKŁAD: publiczna ścieżka została wyczyszczona z zewnątrz.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

class Report
{
    public function __construct(private string $path)
    {
    }

    public function render(): string
    {
        return 'plik: ' . $this->path;
    }

    protected function path(): string
    {
        return $this->path;
    }
}

final class HtmlReport extends Report
{
    public function render(): string
    {
        return '<p>' . $this->path() . '</p>';
    }
}

echo 'Klasa pochodna korzysta z protected: ' . (new HtmlReport('/tmp/raport.pdf'))->render() . PHP_EOL;
echo 'Kontrakt publiczny nadal jest render(), a sama ścieżka nie jest polem do zapisu.' . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: publiczna ścieżka została wyczyszczona z zewnątrz.
Klasa pochodna korzysta z protected: <p>/tmp/raport.pdf</p>
Kontrakt publiczny nadal jest render(), a sama ścieżka nie jest polem do zapisu.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * public jest kontraktem. private jest szczegółem tej jednej klasy.
 * protected jest obietnicą wobec potomków i dlatego wymaga planu dziedziczenia.
 * Widoczność nie sprawdza poprawności wartości.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.visibility.php
 */
