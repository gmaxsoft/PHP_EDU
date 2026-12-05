<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Message;

/**
 * Kontroler strony głównej.
 *
 * Przyjmuje żądanie, sięga po model i przekazuje dane do widoku.
 */
final class HomeController
{
    public function index(): void
    {
        $message = new Message('Witaj w zalążku projektu MVC.');

        require dirname(__DIR__, 2) . '/src/Views/home.php';
    }
}
