<?php

declare(strict_types=1);

/**
 * @executable false
 *
 * Minimalna wersja: PHP 8.3
 *
 * Klasa spoza mapy PSR-4 projektu. Ładuje ją wyłącznie require_once.
 * Świadomie nie leży w przestrzeni App\, bo tę przestrzeń Composer
 * wiąże z katalogiem src/.
 */

namespace ManualDemo;

final class LegacyLogger
{
    public function log(string $message): void
    {
        echo $message . PHP_EOL;
    }
}
