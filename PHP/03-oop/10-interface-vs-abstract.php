<?php

declare(strict_types=1);

/**
 * TEMAT: Interfejs a klasa abstrakcyjna
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Interfejs mówi, co obiekt potrafi, i nie dostarcza stanu ani algorytmu.
 * Klasa abstrakcyjna mówi, czym obiekt jest w hierarchii, i może dostarczyć
 * gotowy kod oraz stan. Oba mechanizmy bywają nazywane kontraktem, ale
 * nie są wymienne: interfejs można łączyć z innymi interfejsami, a klasa
 * ma tylko jedną klasę bazową.
 *
 * JAK TO DZIAŁA:
 * Wybór zaczyna się od pytania, czy dzielimy zdolność, czy szkielet.
 * Bramka płatności jest zdolnością: różne klasy nie mają wspólnego kodu
 * pobrania, więc wystarczy interfejs. Generator raportu dzieli szkielet
 * „nagłówek, treść, stopka”, więc abstrakcyjna klasa oszczędza powtórzeń.
 * Czasem używa się obu: interfejs dla świata zewnętrznego i abstrakcyjna
 * klasa jako jedna z możliwych baz realizacji.
 *
 * KIEDY UŻYWAMY INTERFEJSU:
 * Gdy realizacji może być wiele, nie są ze sobą spokrewnione i kod
 * wywołujący ma zależeć od zdolności, a nie od rodziny klas.
 *
 * KIEDY UŻYWAMY KLASY ABSTRAKCYJNEJ:
 * Gdy bez wspólnej metody bazowej potomkowie skopiują ten sam algorytm.
 *
 * KIEDY NIE MIESZAMY TYCH RÓL:
 * Nie wkładamy wspólnego kodu do interfejsu przez coraz grubsze domyślne
 * metody tylko po to, by uniknąć nazwy „abstract”. Nie robimy klasy
 * abstrakcyjnej, która nie ma ani jednego gotowego fragmentu kodu.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontrakty (katalog Contracts) są interfejsami. Część komponentów
 * frameworka ma dodatkowo klasę abstrakcyjną z gotowym przebiegiem.
 * W aplikacji warto osobno zapytać: czy to zdolność do podmiany,
 * czy wspólny algorytm rodziny klas.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 * https://www.php.net/manual/en/language.oop5.abstract.php
 */

echo '=== TEMAT: interfejs kontra klasa abstrakcyjna ===' . PHP_EOL;

interface Exporter
{
    public function export(string $body): string;
}

abstract class FramedExporter implements Exporter
{
    final public function export(string $body): string
    {
        return $this->open() . $body . $this->close();
    }

    abstract protected function open(): string;

    abstract protected function close(): string;
}

final class BracketExporter extends FramedExporter
{
    protected function open(): string
    {
        return '(';
    }

    protected function close(): string
    {
        return ')';
    }
}

final class RawExporter implements Exporter
{
    public function export(string $body): string
    {
        return $body;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

echo 'ANTYPRZYKŁAD myślowy: jeden wielki interfejs z metodami open, close i export' . PHP_EOL;
echo 'zmusiłby RawExporter do pustych metod, których ten format nie ma. To błąd projektu kontraktu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function publish(Exporter $exporter): string
{
    return $exporter->export('raport');
}

echo 'Wspólny szkielet w klasie abstrakcyjnej: ' . publish(new BracketExporter()) . PHP_EOL;
echo 'Inna realizacja samego interfejsu, bez tej hierarchii: ' . publish(new RawExporter()) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD myślowy: jeden wielki interfejs z metodami open, close i export
zmusiłby RawExporter do pustych metod, których ten format nie ma. To błąd projektu kontraktu.
Wspólny szkielet w klasie abstrakcyjnej: (raport)
Inna realizacja samego interfejsu, bez tej hierarchii: raport
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Interfejs opisuje zdolność i można go łączyć z innymi. Klasa abstrakcyjna
 * dostarcza wspólny algorytm jednej rodziny. Świat zewnętrzny może zależeć
 * od interfejsu nawet wtedy, gdy część realizacji dziedziczy po wspólnej bazie.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
