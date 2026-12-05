<?php

declare(strict_types=1);

/**
 * TEMAT: final
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * final przy klasie zabrania dziedziczenia. final przy metodzie zabrania
 * nadpisania tej metody w potomku. To świadome zamknięcie kontraktu:
 * autor mówi, że specjalizacja w tym miejscu zepsułaby znaczenie.
 *
 * JAK TO DZIAŁA:
 * Próba extends klasy final albo nadpisania metody final jest błędem
 * wykrywanym przy ładowaniu klasy. Dlatego w działającym przykładzie
 * taki kod zostaje w komentarzu. final nie czyni obiektu niemutowalnym
 * i nie zastępuje readonly ani private.
 *
 * KIEDY UŻYWAMY:
 * Przy obiektach wartości, usługach o zamkniętym przebiegu i metodach,
 * których nadpisanie złamałoby regułę (na przykład szablon algorytmu
 * ma zostać final, a krok w środku zostaje do uzupełnienia). Domyślnie
 * nowa klasa aplikacji może być final, dopóki rozszerzanie nie jest
 * zaprojektowanym API.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie zamykamy klasy, która jest jawnym punktem rozszerzenia: baza wtyczek,
 * klasa, której podręcznik każe dziedziczyć. Nie używamy final zamiast
 * testu: brak potomka w teście nie jest powodem, by zabronić dziedziczenia,
 * jeśli dziedziczenie jest sposobem podstawienia atrapy. Wtedy lepiej
 * zależeć od interfejsu.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Wiele klas aplikacji – akcje, obiekty wartości, pojedyncze usługi –
 * nie jest projektowanych pod extends. Modele bywają rozszerzane przez
 * framework i własny kod, więc final na modelu często przeszkadza.
 * Decyzja należy do roli klasy, nie do mody.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.final.php
 */

echo '=== TEMAT: final ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class OpenSku
{
    public function __construct(public string $value)
    {
    }

    public function normalized(): string
    {
        return strtoupper($this->value);
    }
}

class LooseSku extends OpenSku
{
    public function normalized(): string
    {
        return $this->value;
    }
}

echo 'ANTYPRZYKŁAD: potomek wyłączył regułę normalizacji: ' . (new LooseSku('abc'))->normalized() . PHP_EOL;
echo 'Kod oczekujący OpenSku może dostać obiekt, który tej reguły nie dotrzymuje.' . PHP_EOL;

/*
 * class Child extends ClosedSku {}
 * jest błędem, gdy ClosedSku jest final. Zostawiamy to poza uruchamianym kodem.
 */

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class ClosedSku
{
    public function __construct(private string $value)
    {
    }

    final public function normalized(): string
    {
        return strtoupper($this->value);
    }
}

echo 'POPRAWNY PRZYKŁAD: ' . (new ClosedSku('abc'))->normalized() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: potomek wyłączył regułę normalizacji: abc
Kod oczekujący OpenSku może dostać obiekt, który tej reguły nie dotrzymuje.
POPRAWNY PRZYKŁAD: ABC
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * final zamyka klasę albo metodę przed nadpisaniem. Pasuje do reguł,
 * które nie mają bezpiecznej specjalizacji. Punkt rozszerzenia zostawiamy
 * otwarty świadomie, zwykle za interfejsem, a nie przez przypadek.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.final.php
 */
