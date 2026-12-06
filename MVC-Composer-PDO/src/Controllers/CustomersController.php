<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Customer;
use App\Repositories\CustomerRepository;
use Smarty\Smarty;
use Throwable;

/**
 * CRUD firm – lista DataTables + formularze Smarty + PDO.
 */
final class CustomersController
{
    /** @var list<string> */
    private const SORTABLE = [
        'id',
        'name',
        'krs',
        'nip',
        'city',
        'street',
        'postal_code',
    ];

    public function __construct(
        private Smarty $smarty,
        private CustomerRepository $customers = new CustomerRepository(),
    ) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public function index(): void
    {
        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'dataUrl' => '/customers/data',
            'flash' => $this->pullFlash(),
        ]);
        $this->smarty->display('customers/index.tpl');
    }

    public function data(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $draw = (int) ($_GET['draw'] ?? 1);
        $start = max(0, (int) ($_GET['start'] ?? 0));
        $length = (int) ($_GET['length'] ?? 25);
        $length = $length > 0 ? min($length, 100) : 25;

        $search = trim((string) ($_GET['search']['value'] ?? ''));
        $orderColumnData = (string) ($_GET['columns'][(int) ($_GET['order'][0]['column'] ?? 2)]['data'] ?? 'name');
        $orderDir = strtolower((string) ($_GET['order'][0]['dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderColumn = in_array($orderColumnData, self::SORTABLE, true) ? $orderColumnData : 'name';
        $orderByPomoc = $orderColumnData === 'pomoc';

        $recordsTotal = $this->customers->countAll();
        $page = $this->customers->datatable($search, $orderColumn, $orderDir, $start, $length, $orderByPomoc);

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $page['recordsFiltered'],
            'data' => $page['rows'],
        ], JSON_UNESCAPED_UNICODE);
    }

    public function show(int $id): void
    {
        $profile = $this->customers->findProfile($id);

        if ($profile === null) {
            $this->flash('error', 'Nie znaleziono firmy.');
            $this->redirect('/customers');
        }

        $pomoc = $this->customers->findPomocForProfile(
            (string) $profile['krs'],
            $profile['nip'] !== null ? (string) $profile['nip'] : null,
        );

        foreach ($pomoc as &$row) {
            $row['amount_fmt'] = number_format((float) $row['amount'], 2, ',', ' ');
            $row['granted_at_fmt'] = substr((string) $row['granted_at'], 0, 10);
        }
        unset($row);

        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'profile' => $profile,
            'pomoc' => $pomoc,
            'hasPomoc' => $pomoc !== [],
        ]);
        $this->smarty->display('customers/profile.tpl');
    }

    public function create(): void
    {
        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'title' => 'Dodaj firmę',
            'action' => '/customers',
            'customer' => new Customer(),
            'errors' => [],
            'flash' => $this->pullFlash(),
        ]);
        $this->smarty->display('customers/form.tpl');
    }

    public function store(): void
    {
        $payload = $this->validatedPayload($errors);

        if ($errors !== []) {
            $this->renderForm('Dodaj firmę', '/customers', Customer::fromArray($payload), $errors);

            return;
        }

        try {
            $this->customers->create($payload);
            $this->flash('success', 'Firma została dodana.');
            $this->redirect('/customers');
        } catch (Throwable) {
            $errors['krs'] = 'Nie udało się zapisać (np. zajęty KRS).';
            $this->renderForm('Dodaj firmę', '/customers', Customer::fromArray($payload), $errors);
        }
    }

    public function edit(int $id): void
    {
        $customer = $this->customers->find($id);

        if ($customer === null) {
            $this->flash('error', 'Nie znaleziono firmy.');
            $this->redirect('/customers');
        }

        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'title' => 'Edytuj firmę #' . $customer->id,
            'action' => '/customers/' . $customer->id,
            'customer' => $customer,
            'errors' => [],
            'flash' => $this->pullFlash(),
        ]);
        $this->smarty->display('customers/form.tpl');
    }

    public function update(int $id): void
    {
        $customer = $this->customers->find($id);

        if ($customer === null) {
            $this->flash('error', 'Nie znaleziono firmy.');
            $this->redirect('/customers');
        }

        $payload = $this->validatedPayload($errors, $customer->id);

        if ($errors !== []) {
            $this->renderForm(
                'Edytuj firmę #' . $customer->id,
                '/customers/' . $customer->id,
                Customer::fromArray(['id' => $customer->id] + $payload),
                $errors,
            );

            return;
        }

        try {
            $this->customers->update($id, $payload);
            $this->flash('success', 'Zmiany zostały zapisane.');
            $this->redirect('/customers');
        } catch (Throwable) {
            $errors['krs'] = 'Nie udało się zapisać (np. zajęty KRS).';
            $this->renderForm(
                'Edytuj firmę #' . $customer->id,
                '/customers/' . $customer->id,
                Customer::fromArray(['id' => $customer->id] + $payload),
                $errors,
            );
        }
    }

    public function destroyMany(): void
    {
        $ids = $_POST['ids'] ?? [];
        if (!is_array($ids)) {
            $ids = [];
        }

        $ids = array_values(array_unique(array_filter(array_map(
            static fn ($id): int => (int) $id,
            $ids,
        ), static fn (int $id): bool => $id > 0)));

        if ($ids === []) {
            $this->flash('error', 'Nie wybrano żadnej firmy do usunięcia.');
            $this->redirect('/customers');
        }

        $deleted = $this->customers->deleteByIds($ids);
        $this->flash('success', "Usunięto rekordów: {$deleted}.");
        $this->redirect('/customers');
    }

    /**
     * @param array<string, string>|null $errors
     * @return array{name: string, krs: string, nip: ?string, street: ?string, postal_code: ?string, city: ?string}
     */
    private function validatedPayload(?array &$errors, ?int $ignoreId = null): array
    {
        $errors = [];

        $name = trim((string) ($_POST['name'] ?? ''));
        $krs = preg_replace('/\D+/', '', (string) ($_POST['krs'] ?? '')) ?? '';
        $nip = preg_replace('/\D+/', '', (string) ($_POST['nip'] ?? '')) ?? '';
        $street = trim((string) ($_POST['street'] ?? ''));
        $postalCode = trim((string) ($_POST['postal_code'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));

        if ($name === '') {
            $errors['name'] = 'Nazwa jest wymagana.';
        }

        if (strlen($krs) !== 10) {
            $errors['krs'] = 'KRS musi mieć 10 cyfr.';
        } elseif ($this->customers->krsExists($krs, $ignoreId)) {
            $errors['krs'] = 'Taki KRS już istnieje.';
        }

        if ($nip !== '' && strlen($nip) !== 10) {
            $errors['nip'] = 'NIP musi mieć 10 cyfr (lub pozostać pusty).';
        }

        return [
            'name' => $name,
            'krs' => $krs,
            'nip' => $nip !== '' ? $nip : null,
            'street' => $street !== '' ? $street : null,
            'postal_code' => $postalCode !== '' ? $postalCode : null,
            'city' => $city !== '' ? $city : null,
        ];
    }

    /** @param array<string, string> $errors */
    private function renderForm(string $title, string $action, Customer $customer, array $errors): void
    {
        $this->smarty->assign([
            'appName' => $_ENV['APP_NAME'] ?? 'MVC PDO',
            'title' => $title,
            'action' => $action,
            'customer' => $customer,
            'errors' => $errors,
            'flash' => null,
        ]);
        $this->smarty->display('customers/form.tpl');
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** @return array{type: string, message: string}|null */
    private function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return is_array($flash) ? $flash : null;
    }

    private function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }
}
