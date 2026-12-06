<?php

declare(strict_types=1);

/**
 * TEMAT: Asymmetric visibility – asymetryczna widoczność właściwości
 *
 * Minimalna wersja: PHP 8.4
 *
 * DEFINICJA:
 * Asymetryczna widoczność rozdziela prawo odczytu i prawo zapisu.
 * Zapis public private(set) string $iban oznacza: czytać może każdy,
 * zapisywać tylko sama klasa. public protected(set) pozwala zapisywać
 * klasie i jej potomkom, a czytać kodowi z zewnątrz.
 *
 * JAK TO DZIAŁA:
 * Widoczność odczytu nie może być węższa niż widoczność zapisu:
 * nie ma sensu prywatnego odczytu przy publicznym zapisie.
 * Zapis spoza dozwolonego zakresu kończy się Error. Konstruktor
 * i metody klasy korzystają z szerszego prawa zapisu, więc obiekt
 * nadal może zmieniać własny stan w kontrolowany sposób.
 *
 * KIEDY UŻYWAMY:
 * Gdy wartość ma być częścią publicznego odczytu, ale nie publicznego
 * API do dowolnej podmiany. To częsty zamiennik gettera, który istnieje
 * tylko po to, by nie wystawiać settera.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy sam zapis wymaga walidacji albo wyliczenia. Widoczność nie sprawdza
 * treści, tylko miejsce, z którego przyszło przypisanie. Regułę treści
 * daje walidacja, hak set albo metoda. Nie wystawiamy zapisu protected,
 * jeśli klasa jest final i potomków nie będzie.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Identyfikator modelu bywa publicznie czytany, a zmieniany tylko przez
 * warstwę trwałości. We własnych obiektach wartości i DTO ten modyfikator
 * wyraża to bez pary metod getIban()/setIban().
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.visibility.php#language.oop5.visibility-members-aviz
 */

echo '=== TEMAT: asymmetric visibility ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class OpenAccount
{
    public function __construct(public string $iban)
    {
    }
}

$open = new OpenAccount('PL001');
$open->iban = '';
echo 'ANTYPRZYKŁAD: zewnętrzny kod wyczyścił IBAN. Widoczność public na zapis na to pozwala.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class Account
{
    public function __construct(
        public private(set) string $iban,
        public private(set) int $balance = 0,
    ) {
        if ($this->iban === '') {
            throw new InvalidArgumentException('IBAN nie może być pusty.');
        }
    }

    public function deposit(int $amount): void
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Wpłata musi być dodatnia.');
        }

        $this->balance += $amount;
    }
}

$account = new Account('PL61109010140000071219812874');
$account->deposit(1500);
echo 'Odczyt z zewnątrz jest legalny. IBAN: ' . $account->iban . ', saldo: ' . $account->balance . PHP_EOL;

try {
    $account->iban = 'PL000';
} catch (Error) {
    echo 'Zapis IBAN spoza klasy został odrzucony.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: zewnętrzny kod wyczyścił IBAN. Widoczność public na zapis na to pozwala.
Odczyt z zewnątrz jest legalny. IBAN: PL61109010140000071219812874, saldo: 1500
Zapis IBAN spoza klasy został odrzucony.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * private(set) i protected(set) ograniczają zapis, nie odczyt.
 * Nie sprawdzają poprawności wartości. Do reguł treści dokładamy
 * walidację w konstruktorze albo metodzie, która jako jedyna zapisuje pole.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.visibility.php#language.oop5.visibility-members-aviz
 */
