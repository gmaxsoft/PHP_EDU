<?php

declare(strict_types=1);

/**
 * Plik biblioteczny używany przez dwa wywołania tej samej funkcji.
 *
 * Minimalna wersja: PHP 8.3
 *
 * @executable false
 *
 * Deklaracja strict_types w pliku, który DEFINIUJE funkcję, nie decyduje
 * o tym, czy argumenty wywołania będą koercjonowane. Decyduje plik,
 * w którym znajduje się WYWOŁANIE. Dlatego ta sama funkcja raz przyjmie
 * liczbę w napisie, a raz zgłosi TypeError – zależnie od pliku wołającego.
 */

function addIntegers(int $left, int $right): int
{
    return $left + $right;
}
