<?php

declare(strict_types=1);

/**
 * TEMAT: Nullsafe operator – operator bezpieczny względem null (?->)
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * Operator ?-> wywołuje metodę albo czyta właściwość tylko wtedy,
 * gdy wartość po lewej nie jest null. Jeśli jest null, całe wyrażenie
 * ma wartość null i dalsze ?-> w tym samym łańcuchu też nie są wykonywane.
 *
 * JAK TO DZIAŁA:
 * Zwykłe -> na null w PHP 8 wypisuje ostrzeżenie i daje null dalej w wyrażeniu.
 * W praktyce łatwo dostać potem TypeError, gdy funkcja obiecała string.
 * ?-> zamienia ten jeden przypadek w kontrolowany null. Nie ukrywa innych
 * błędów: zła nazwa metody, błąd wewnątrz
 * metody i niezgodny typ nadal wychodzą na wierzch. Operator nie nadaje
 * się do przypisania. Nie zastępuje też decyzji, co zrobić z brakiem
 * wartości – tylko skraca odczyt.
 *
 * KIEDY UŻYWAMY:
 * Przy odczycie łańcucha, w którym brak pośredniego elementu jest
 * legalny: opcjonalny adres klienta, opcjonalna relacja, pole,
 * którego w odpowiedzi zewnętrznej może nie być.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy null oznacza błąd i chcemy go zobaczyć od razu. Gdy po odczycie
 * i tak potrzebujemy wartości obowiązkowej – wtedy lepszy jest jawny
 * warunek albo wyjątek. Nie stosujemy ?-> jako uniwersalnego tłumika
 * błędów na każdym wywołaniu.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Odczyt opcjonalnej relacji modelu, na przykład adresu dostawy,
 * często używa ?->. Przy relacji wymaganej przez proces biznesowy
 * czytelniejszy jest wyjątek niż cichy null na końcu łańcucha.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php#language.oop5.basic.nullsafe
 */

echo '=== TEMAT: nullsafe operator ===' . PHP_EOL;

final class City
{
    public function __construct(public readonly string $name)
    {
    }
}

final class Address
{
    public function __construct(public readonly City $city)
    {
    }
}

final class Customer
{
    public function __construct(public readonly ?Address $shipping = null)
    {
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badCityName(Customer $customer): ?string
{
    return $customer->shipping->city->name;
}

set_error_handler(
    static function (int $severity, string $message): bool {
        if ($severity === E_WARNING) {
            echo 'ANTYPRZYKŁAD, ostrzeżenie: ' . $message . PHP_EOL;

            return true;
        }

        return false;
    },
);

$unsafe = badCityName(new Customer());
restore_error_handler();
echo 'Po ostrzeżeniach zostaje ' . var_export($unsafe, true) . ', już bez kontroli nad tym, który człon łańcucha zniknął.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function cityName(Customer $customer): string
{
    return $customer->shipping?->city->name ?? 'brak adresu';
}

$withAddress = new Customer(new Address(new City('Kraków')));
$withoutAddress = new Customer();

echo 'POPRAWNY PRZYKŁAD z adresem: ' . cityName($withAddress) . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD bez adresu: ' . cityName($withoutAddress) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD, ostrzeżenie: Attempt to read property "city" on null
ANTYPRZYKŁAD, ostrzeżenie: Attempt to read property "name" on null
Po ostrzeżeniach zostaje NULL, już bez kontroli nad tym, który człon łańcucha zniknął.
POPRAWNY PRZYKŁAD z adresem: Kraków
POPRAWNY PRZYKŁAD bez adresu: brak adresu
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * ?-> skraca odczyt łańcucha, który legalnie może urwać się na null.
 * Nie ukrywa błędów metod ani nie nadaje wartości domyślnej – od tego
 * jest osobno operator ??. Brak, który jest błędem procesu, lepiej
 * zgłosić niż zamienić na null.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php#language.oop5.basic.nullsafe
 */
