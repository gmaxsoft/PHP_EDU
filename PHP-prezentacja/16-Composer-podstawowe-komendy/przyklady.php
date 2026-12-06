<?php

declare(strict_types=1);

/**
 * Slajd – Composer: podstawowe komendy
 *
 * Opcjonalnie: php "PHP-prezentacja/Composer-podstawowe-komendy/przyklady.php"
 */

// ------------------------------------------------------------
// Najważniejsze komendy Composer
// ------------------------------------------------------------
// install  – instaluje wg composer.lock (preferowane w CI/prod)
// update   – odświeża wersje wg composer.json (zmienia lock!)
// require / require --dev – dodaje pakiet (prod vs narzędzia)
// remove   – usuwa zależność
// dump-autoload – odświeża mapę klas (po zmianie PSR-4)
// show / audit / validate – diagnostyka i bezpieczeństwo
//
// Produkcja: composer install --no-dev --optimize-autoloader
// Nie uruchamiaj „na żywca” composer update na serwerze produkcyjnym (bo może zmienić wersje pakietów i coś zepsuć)
// bez przeglądu changelogów i testów.

/*
composer install
composer update
composer require monolog/monolog
composer require --dev phpstan/phpstan
composer remove vendor/package
composer dump-autoload
composer show
composer audit
composer validate
composer install --no-dev --optimize-autoloader
*/

// Zadziała na produkcji: composer install --no-dev --optimize-autoloader
// Nie rób na produkcji „na żywca”: composer update
