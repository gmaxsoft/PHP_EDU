<?php

declare(strict_types=1);

/**
 * Slajd – Narzędzia wspomagające
 *
 * Opcjonalnie: php "PHP-prezentacja/Narzedzia-wspomagajace/przyklady.php"
 */

// ------------------------------------------------------------
// Jakość kodu w codziennej pracy
// ------------------------------------------------------------
// Pint – formatter stylu (Laravel); --test sprawdza bez zapisu.
// PHPStan / Larastan – analiza statyczna (typy, martwy kod, błędy).
// php artisan test – suite testów.
// composer audit – znane podatności w vendor/.
//
// Ustal jeden formatter w zespole – konfliktujące reguły
// (Pint vs PHP-CS-Fixer vs IDE) generują szum w diffach.

/*
vendor/bin/pint
vendor/bin/pint --test
composer require --dev larastan/larastan
vendor/bin/phpstan analyse
php artisan test
composer audit
*/

// Unikaj konfliktujących reguł kilku formatterów naraz
