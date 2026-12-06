<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Message;
use eftec\bladeone\BladeOne;

/**
 * Kontroler strony głównej.
 *
 * Przyjmuje żądanie, sięga po model i przekazuje dane do widoku Blade.
 */
final class HomeController
{
    public function __construct(
        private BladeOne $blade,
    ) {
    }

    public function index(): void
    {
        $message = new Message('Witaj w zalążku projektu MVC.');

        echo $this->blade->run('home', [
            'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
            'message' => $message,
        ]);
    }
}
