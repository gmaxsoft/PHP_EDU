<?php

/**
 * TEMAT: Wywołanie tej samej funkcji w pliku BEZ strict_types
 *
 * Minimalna wersja: PHP 8.3
 *
 * Brak declare(strict_types=1) jest tu celowy. To plik porównawczy,
 * a nie wzorzec do kopiowania w nowym kodzie.
 *
 * W trybie koercyjnym (słabym) wywołanie addIntegers('10', '20')
 * zamieni napisy na int, bo wyglądają jak liczby. Funkcja zdefiniowana
 * w pliku ze strict_types i tak przyjmie już przekonwertowane argumenty.
 * Tryb sprawdza się w miejscu wywołania.
 */

require_once __DIR__ . '/typed-function.php';

echo '=== Wywołanie bez strict_types ===' . PHP_EOL;

$sum = addIntegers('10', '20');
echo 'Napis "10" i "20" został przyjęty i zsumowany do: ' . $sum . PHP_EOL;
echo 'Typ wyniku pozostaje int, bo tak deklaruje funkcja: ' . gettype($sum) . PHP_EOL;

try {
    addIntegers('dziesięć', 1);
    echo 'Ten wiersz się nie wypisze.' . PHP_EOL;
} catch (TypeError $exception) {
    echo 'Nawet tryb słaby odrzuca napis, którego nie da się uczciwie uznać za int.' . PHP_EOL;
}
