<?php

declare(strict_types=1);

/**
 * TEMAT: Atrybut #[\NoDiscard] i rzutowanie (void)
 *
 * Minimalna wersja: PHP 8.5
 *
 * DEFINICJA:
 * Atrybut #[\NoDiscard] oznacza, że wynik funkcji jest ważny i nie powinien
 * zostać zignorowany. Samo wywołanie takiej funkcji, bez użycia zwróconej
 * wartości, powoduje ostrzeżenie. Rzutowanie (void) mówi wprost: wynik
 * pomijam świadomie. Samo rzutowanie nie zmienia wartości w żaden inny sposób.
 *
 * JAK TO DZIAŁA:
 * Atrybut nie zmienia typu zwracanego i nie wymusza przypisania na poziomie
 * składni. Daje sygnał w czasie działania oraz dla narzędzi. To różni go
 * od typu void, który oznacza, że funkcji w ogóle nie wolno zwracać wartości.
 *
 * KIEDY UŻYWAMY:
 * Przy operacjach, których wynik niesie decyzję: zapis się udał albo nie,
 * liczba zmienionych wierszy, kod stanu. Zignorowanie takiej wartości
 * często oznacza, że błąd przejdzie dalej jako sukces.
 *
 * KIEDY NIE UŻYWAMY:
 * Na funkcjach void i na funkcjach wołanych wyłącznie dla skutku ubocznego,
 * którego wynik naprawdę jest nieistotny. Nie zastępuje walidacji ani wyjątku:
 * jeśli niepowodzenie ma przerwać przebieg, wynikiem powinien być wyjątek,
 * a nie kod, który ktoś może pominąć.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Metody zwracające liczbę zmienionych rekordów albo wynik reguły biznesowej
 * są dobrymi kandydatami, gdy pominięcie wyniku ukrywa niepowodzenie.
 * Metody wysyłające zdarzenie, które świadomie nic nie zwracają, pozostają void.
 *
 * Dokumentacja:
 * https://wiki.php.net/rfc/marking_return_value_as_important
 * https://www.php.net/releases/8.5/en.php
 */

echo '=== TEMAT: #[NoDiscard] ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badSave(string $orderId): string
{
    return 'odrzucono:' . $orderId;
}

badSave('ORD-1');
echo 'ANTYPRZYKŁAD: wynik "odrzucono:ORD-1" został zignorowany i program idzie dalej.' . PHP_EOL;
echo 'Bez atrybutu interpreter nie ma podstawy, by to zasygnalizować.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

#[\NoDiscard('Wynik opisuje skutek zapisu zamówienia.')]
function saveOrder(string $orderId): string
{
    return 'zapisano:' . $orderId;
}

$result = saveOrder('ORD-2');
echo 'POPRAWNY PRZYKŁAD, wynik użyty: ' . $result . PHP_EOL;

// Świadome pominięcie. Bez (void) to wywołanie wypisałoby ostrzeżenie.
(void) saveOrder('ORD-3');
echo 'Rzutowanie (void) dokumentuje świadome pominięcie wyniku ORD-3.' . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: wynik "odrzucono:ORD-1" został zignorowany i program idzie dalej.
Bez atrybutu interpreter nie ma podstawy, by to zasygnalizować.
POPRAWNY PRZYKŁAD, wynik użyty: zapisano:ORD-2
Rzutowanie (void) dokumentuje świadome pominięcie wyniku ORD-3.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * #[\NoDiscard] ostrzega, gdy ważny wynik zostanie pominięty.
 * (void) jest jawną zgodą na pominięcie. To nie jest typ void i nie zastępuje
 * wyjątku tam, gdzie niepowodzenie ma przerwać proces.
 *
 * Dokumentacja:
 * https://www.php.net/releases/8.5/en.php
 */
