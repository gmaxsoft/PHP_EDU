<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Message;
use Smarty\Smarty;

/**
 * Kontroler strony głównej – widok Smarty.
 */
final class HomeController
{
    public function __construct(
        private Smarty $smarty,
    ) {
    }

    public function index(): void
    {
        $message = new Message('Witaj w zalążku projektu MVC (PDO + Smarty).');

        $this->smarty->assign('appName', $_ENV['APP_NAME'] ?? 'MVC PDO');
        $this->smarty->assign('message', $message);
        $this->smarty->display('home.tpl');
    }
}
