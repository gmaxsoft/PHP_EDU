<?php

declare(strict_types=1);

/**
 * TEMAT: Konstruktory
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Konstruktor to metoda __construct wywoływana przy new. Jego zadaniem
 * jest zostawić obiekt w stanie, który spełnia reguły klasy. Jeśli nie
 * potrafi, ma przerwać tworzenie wyjątkiem, a nie oddać obiekt „do poprawy”.
 *
 * JAK TO DZIAŁA:
 * Argumenty konstruktora są danymi początkowymi. Promocja właściwości
 * zapisuje je na obiekcie przed ciałem konstruktora. W ciele zostaje
 * walidacja i ewentualne wyliczenie stanu, którego nie da się wprost
 * przypisać z jednego parametru. Nie ma obowiązku definiowania konstruktora:
 * PHP utworzy pusty, jeśli klasa go nie potrzebuje.
 *
 * KIEDY UŻYWAMY:
 * Gdy obiekt bez części danych nie ma sensu: zamówienie bez identyfikatora,
 * kwota bez waluty. Gdy od razu chcemy odrzucić niepoprawną kombinację.
 *
 * KIEDY NIE UŻYWAMY:
 * Konstruktor nie wysyła poczty, nie woła bramki płatności i nie czyta
 * z bazy „przy okazji”. To są skutki procesu, a nie warunki istnienia
 * obiektu. Nie upychamy tu też opcjonalnej konfiguracji o dziesięciu
 * parametrach – wtedy lepiej podać jeden obiekt ustawień.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontener wywołuje konstruktor, wstrzykując zależności. Jeśli konstruktor
 * sam zaczyna obsługiwać żądanie, trudno taki obiekt utworzyć w teście
 * i trudno podmienić zależność. Framework zakłada, że po new obiekt jest
 * gotowy, ale jeszcze nie wykonał przypadku użycia.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.decon.php
 */

echo '=== TEMAT: konstruktory ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class LateOrder
{
    public string $id = '';

    public int $quantity = 0;
}

$late = new LateOrder();
echo 'ANTYPRZYKŁAD: obiekt istnieje z pustym identyfikatorem "' . $late->id . '".' . PHP_EOL;
echo 'Reguła „zamówienie musi mieć identyfikator” nie została sprawdzona przy narodzinach obiektu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class OrderDraft
{
    public function __construct(
        public readonly string $id,
        public readonly int $quantity,
    ) {
        if ($this->id === '') {
            throw new InvalidArgumentException('Identyfikator zamówienia nie może być pusty.');
        }

        if ($this->quantity < 1) {
            throw new InvalidArgumentException('Szkic zamówienia wymaga dodatniej ilości.');
        }
    }
}

$draft = new OrderDraft('ORD-1001', 2);
echo 'POPRAWNY PRZYKŁAD: ' . $draft->id . ', ilość ' . $draft->quantity . PHP_EOL;

try {
    new OrderDraft('', 2);
} catch (InvalidArgumentException $exception) {
    echo 'Niepoprawne dane przerywają new: ' . $exception->getMessage() . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: obiekt istnieje z pustym identyfikatorem "".
Reguła „zamówienie musi mieć identyfikator” nie została sprawdzona przy narodzinach obiektu.
POPRAWNY PRZYKŁAD: ORD-1001, ilość 2
Niepoprawne dane przerywają new: Identyfikator zamówienia nie może być pusty.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Konstruktor ustanawia poprawny stan albo nie kończy tworzenia obiektu.
 * Skutki uboczne procesu – wysyłka, płatność, zapis – należą do metod
 * przypadku użycia, wołanych już na gotowym obiekcie.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.decon.php
 */
