<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CustomerRepository;
use Smarty\Smarty;

/**
 * Prosty raport – liczba firm z bazy (PDO przez CustomerRepository).
 */
final class ReportsController
{
    public function __construct(
        private Smarty $smarty,
        private CustomerRepository $customers = new CustomerRepository(),
    ) {
    }

    public function index(): void
    {
        $customersCount = $this->customers->countAll();

        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'title' => 'Raporty',
            'customersCount' => $customersCount,
        ]);
        $this->smarty->display('reports/index.tpl');
    }
}
