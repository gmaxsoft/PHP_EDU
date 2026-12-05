<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Prosta usługa używana w lekcji o automatycznym ładowaniu klas PSR-4.
 *
 * PSR-4 (PHP Standards Recommendation 4 – rekomendacja standardu
 * automatycznego ładowania klas) wiąże przestrzeń nazw App\Services
 * z katalogiem src/Services, a nazwę klasy z nazwą pliku.
 */
final class NotificationService
{
    public function send(string $message): void
    {
        echo $message . PHP_EOL;
    }
}
