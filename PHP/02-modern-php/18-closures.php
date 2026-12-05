<?php

declare(strict_types=1);

/**
 * TEMAT: Closures – domknięcia
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Domknięcie (closure) to funkcja anonimowa, która może zachować
 * zmienne z miejsca utworzenia. W PHP robi to jawnie słowem use.
 * Obiekt Closure można przekazać, wywołać później i – w przeciwieństwie
 * do funkcji strzałkowej – może mieć wiele instrukcji.
 *
 * JAK TO DZIAŁA:
 * use ($rate) zapamiętuje wartość z chwili utworzenia domknięcia.
 * use (&$counter) zapamiętuje referencję, więc wywołania zmieniają
 * zmienną zewnętrzną. To narzędzie celowe i łatwe do przeoczenia,
 * dlatego referencji używamy rzadko. Metoda obiektu bywa domknięciem
 * przez Closure::fromCallable() albo zapis $object->method(...)
 * (first-class callable – wywoływalna referencja do funkcji).
 *
 * KIEDY UŻYWAMY:
 * Gdy operacja jest lokalna, ma kilka kroków i nie zasługuje na własną
 * klasę, ale jest za długa na fn. Gdy świadomie chcemy prywatny,
 * zapamiętany stan przekształcenia.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy domknięcie z use (&$variable) staje się ukrytym kanałem komunikacji
 * między odległymi fragmentami programu. Gdy ta sama reguła jest potrzebna
 * w kilku miejscach – wtedy nazwana funkcja albo metoda jest łatwiejsza
 * do znalezienia i przetestowania.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Trasy, kolekcje i kolejki przyjmują domknięcia. W aplikacji, która rośnie,
 * takie domknięcie często przenosi się do klasy kontrolera, akcji albo
 * zadania (job), bo tam ma nazwę, zależności i test.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/functions.anonymous.php
 */

echo '=== TEMAT: closures ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$counter = 0;
$hidden = static function (int $step) use (&$counter): void {
    $counter += $step;
};

$hidden(2);
$hidden(3);
echo 'ANTYPRZYKŁAD: domknięcie po cichu zmieniło zmienną zewnętrzną na ' . $counter . '.' . PHP_EOL;
echo 'Referencja jest poprawna technicznie, ale utrudnia śledzenie stanu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function discountFor(int $percent): Closure
{
    return static function (int $amount) use ($percent): int {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Procent rabatu musi być między 0 a 100.');
        }

        return intdiv($amount * (100 - $percent), 100);
    };
}

$tenPercent = discountFor(10);
echo 'POPRAWNY PRZYKŁAD: 1000 gr po 10% rabatu = ' . $tenPercent(1000) . ' gr' . PHP_EOL;

final class Labeler
{
    public function upper(string $value): string
    {
        return strtoupper($value);
    }
}

$labeler = new Labeler();
$asCallable = $labeler->upper(...);
echo 'First-class callable: ' . $asCallable('pln') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: domknięcie po cichu zmieniło zmienną zewnętrzną na 5.
Referencja jest poprawna technicznie, ale utrudnia śledzenie stanu.
POPRAWNY PRZYKŁAD: 1000 gr po 10% rabatu = 900 gr
First-class callable: PLN
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Domknięcie ma ciało z instrukcjami i jawnie wymienia zmienne use.
 * Przechwycenie przez wartość jest przewidywalne. Przechwycenie przez
 * referencję zostawiamy sytuacjom, w których wspólny stan jest celowy
 * i krótkotrwały. Regułę używaną wielokrotnie lepiej nazwać.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/functions.anonymous.php
 */
