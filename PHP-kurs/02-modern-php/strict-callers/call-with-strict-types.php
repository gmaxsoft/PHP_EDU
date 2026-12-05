<?php

declare(strict_types=1);

/**
 * TEMAT: Wywołanie funkcji typowanej w pliku ze strict_types
 *
 * Minimalna wersja: PHP 8.3
 *
 * Ten plik włącza tryb ścisły. Napis "10" nie zostanie zamieniony
 * na int, mimo że funkcja addIntegers() jest zdefiniowana w innym pliku.
 * TypeError to wyjątek typu Error, więc łapiemy go w try/catch
 * i program kończy się w kontrolowany sposób.
 */

require_once __DIR__ . '/typed-function.php';

echo '=== Wywołanie ze strict_types ===' . PHP_EOL;

try {
    $sum = addIntegers(2, 3);
    echo 'Poprawne argumenty int: ' . $sum . PHP_EOL;

    addIntegers('10', '20');
    echo 'Ten wiersz się nie wypisze, bo poprzednie wywołanie przerywa blok try.' . PHP_EOL;
} catch (TypeError $exception) {
    echo 'TypeError: napis numeryczny nie został po cichu zamieniony na int.' . PHP_EOL;
    echo 'Komunikat interpretera: ' . $exception->getMessage() . PHP_EOL;
}
