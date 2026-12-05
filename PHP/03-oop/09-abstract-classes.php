<?php

declare(strict_types=1);

/**
 * TEMAT: Klasy abstrakcyjne
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Klasa abstrakcyjna (abstract class) nie służy do tworzenia obiektu.
 * Może zawierać gotowe metody oraz metody abstrakcyjne, czyli takie,
 * które potomek musi napisać. Słowo abstract przy metodzie oznacza
 * „kontrakt wewnątrz tej hierarchii”, a nie osobny byt jak interfejs.
 *
 * JAK TO DZIAŁA:
 * Potomek extends klasy abstrakcyjnej dziedziczy wspólny algorytm
 * i uzupełnia brakujące kroki. Nie wolno zrobić new na klasie abstrakcyjnej.
 * Jedna klasa może dziedziczyć tylko po jednej klasie, więc abstrakcyjna
 * baza zajmuje jedyne miejsce w dziedziczeniu.
 *
 * KIEDY UŻYWAMY:
 * Gdy kilka klas naprawdę współdzieli ten sam szkielet algorytmu i różni
 * się wybranymi krokami. Generator raportu, który zawsze składa nagłówek,
 * treść i stopkę, a treść zależy od formatu, jest typowym przypadkiem.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy wspólna jest tylko nazwa metody, a nie kod. Wtedy wystarczy interfejs.
 * Gdy „wspólna baza” zaczyna mieć warunki if dla każdej podklasy – szkielet
 * przestał być wspólny. Nie używamy klasy abstrakcyjnej tylko po to,
 * by ominąć ograniczenie jednej klasy bazowej przez upychanie w niej wszystkiego.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Klasy bazowe powiadomień, zadań i eksportów często trzymają wspólny
 * przebieg, a aplikacja dopisuje krok. Własny kod, który nie dzieli
 * algorytmu, lepiej oprzeć na interfejsie i kompozycji.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.abstract.php
 */

echo '=== TEMAT: klasy abstrakcyjne ===' . PHP_EOL;

abstract class AbstractReportGenerator
{
    final public function generate(string $title): string
    {
        return $this->header($title) . $this->renderBody() . $this->footer();
    }

    abstract protected function renderBody(): string;

    private function header(string $title): string
    {
        return '[' . $title . '] ';
    }

    private function footer(): string
    {
        return ' [koniec]';
    }
}

final class PdfReportGenerator extends AbstractReportGenerator
{
    protected function renderBody(): string
    {
        return 'treść PDF';
    }
}

final class CsvReportGenerator extends AbstractReportGenerator
{
    protected function renderBody(): string
    {
        return 'kolumna;wartość';
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class CopiedPdf
{
    public function generate(string $title): string
    {
        return '[' . $title . '] treść PDF [koniec]';
    }
}

final class CopiedCsv
{
    public function generate(string $title): string
    {
        return '[' . $title . '] kolumna;wartość [koniec]';
    }
}

echo 'ANTYPRZYKŁAD powiela szkielet: ' . (new CopiedPdf())->generate('A') . PHP_EOL;
echo 'Zmiana stopki wymaga edycji każdej klasy. To problem utrzymania, nie błąd składni.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

echo 'POPRAWNY PRZYKŁAD PDF: ' . (new PdfReportGenerator())->generate('Sprzedaż') . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD CSV: ' . (new CsvReportGenerator())->generate('Sprzedaż') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD powiela szkielet: [A] treść PDF [koniec]
Zmiana stopki wymaga edycji każdej klasy. To problem utrzymania, nie błąd składni.
POPRAWNY PRZYKŁAD PDF: [Sprzedaż] treść PDF [koniec]
POPRAWNY PRZYKŁAD CSV: [Sprzedaż] kolumna;wartość [koniec]
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Klasa abstrakcyjna trzyma wspólny algorytm i zostawia potomkom
 * uzupełnienie kroków. Nie tworzy się jej obiektu. Gdy wspólnego kodu
 * nie ma, właściwym narzędziem jest interfejs, a nie abstrakcyjna baza.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.abstract.php
 */
