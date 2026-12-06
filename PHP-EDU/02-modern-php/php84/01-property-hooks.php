<?php

declare(strict_types=1);

/**
 * TEMAT: Property hooks – haki właściwości
 *
 * Minimalna wersja: PHP 8.4
 *
 * DEFINICJA:
 * Hak właściwości przechwytuje odczyt (get) albo zapis (set) konkretnej
 * właściwości. Właściwość wirtualna nie trzyma własnej wartości: jej get
 * wylicza wynik z innych danych. Właściwość z wartością wspierającą
 * (backed) trzyma dane, a hak może je po drodze sprawdzić albo przekształcić.
 *
 * JAK TO DZIAŁA:
 * Krótki zapis set => wyrażenie zapisuje wynik wyrażenia do wartości
 * wspierającej. Blok set { } musi sam wykonać przypisanie, jeśli właściwość
 * ma tę wartość trzymać. Odczyt właściwości wirtualnej, która nie ma set,
 * jest tylko do odczytu: przypisanie kończy się Error.
 * Haki nie współgrają z readonly. Gdy potrzebne jest tylko ograniczenie,
 * kto może zapisywać, właściwszym narzędziem bywa asymetryczna widoczność.
 *
 * KIEDY UŻYWAMY:
 * Gdy formatowanie albo wyliczenie jest nierozerwalnie cechą danej
 * właściwości i ma być widoczne dla narzędzi jako właściwość, a nie jako
 * para metod get/set, o których łatwo zapomnieć.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy reguła dotyczy całego obiektu, a nie jednego pola. Gdy zapis ma
 * skutki uboczne w innych usługach (płatność, poczta, baza) – to jest
 * przypadek użycia, a nie hak właściwości. Nie używamy haków do ukrycia
 * ciężkiej pracy pod niewinnie wyglądającym przypisaniem.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Atrybuty modeli Eloquent mają własne akcesory i mutatory. Haki PHP
 * rozwiązują podobny problem na poziomie języka, bez frameworka.
 * W klasach domenowych spoza Eloquent hak bywa czytelniejszy niż
 * ręczny getter, jeśli wyliczenie jest czysto lokalne.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.property-hooks.php
 */

echo '=== TEMAT: property hooks ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class OpenPerson
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {
    }
}

$open = new OpenPerson('anna', '');
echo 'ANTYPRZYKŁAD: puste nazwisko zostało zapisane, bo publiczne pole nie ma reguły.' . PHP_EOL;
echo 'Imię bez przekształcenia: ' . $open->firstName . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class Person
{
    public string $fullName {
        get => $this->firstName . ' ' . $this->lastName;
    }

    public string $firstName {
        set => ucfirst(strtolower($value));
    }

    public string $lastName {
        set {
            if (strlen($value) < 2) {
                throw new InvalidArgumentException('Nazwisko musi mieć co najmniej dwa znaki.');
            }

            $this->lastName = $value;
        }
    }

    public function __construct(string $firstName, string $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }
}

$person = new Person('anna', 'Nowak');
echo 'POPRAWNY PRZYKŁAD: ' . $person->firstName . ' / ' . $person->fullName . PHP_EOL;

try {
    $person->fullName = 'Inne Nazwisko';
} catch (Error) {
    echo 'Właściwość wirtualna fullName jest tylko do odczytu.' . PHP_EOL;
}

try {
    $person->lastName = 'A';
} catch (InvalidArgumentException $exception) {
    echo 'Reguła zapisu: ' . $exception->getMessage() . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: puste nazwisko zostało zapisane, bo publiczne pole nie ma reguły.
Imię bez przekształcenia: anna
POPRAWNY PRZYKŁAD: Anna / Anna Nowak
Właściwość wirtualna fullName jest tylko do odczytu.
Reguła zapisu: Nazwisko musi mieć co najmniej dwa znaki.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Hak get wylicza albo odczytuje, hak set przepuszcza zapis przez regułę.
 * Właściwość bez wartości wspierającej nie przyjmuje przypisania.
 * Skutki wychodzące poza obiekt nie powinny chować się w haku.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.property-hooks.php
 */
