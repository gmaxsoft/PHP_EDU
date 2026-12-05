<?php

declare(strict_types=1);

/**
 * @executable false
 *
 * Minimalna wersja: PHP 8.3
 */

namespace Examples\Shop;

/**
 * Funkcje i stałe też należą do przestrzeni nazw.
 * Importuje się je osobno: use function oraz use const.
 */
function formatLabel(string $label): string
{
    return strtoupper($label);
}

const DEFAULT_CURRENCY = 'PLN';
