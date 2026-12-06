<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Customer;
use App\Models\CustomerPomoc;
use eftec\bladeone\BladeOne;
use Illuminate\Database\Capsule\Manager as Capsule;
use Throwable;

/**
 * Kontroler firm (CRUD).
 *
 * Obsługuje listę DataTables, formularze Blade oraz zapis przez Eloquent.
 */
final class CustomersController
{
    /**
     * Kolumny, po których wolno sortować listę w DataTables.
     *
     * @var list<string>
     */
    private const SORTABLE = [
        'id',
        'name',
        'krs',
        'nip',
        'city',
        'street',
        'postal_code',
    ];

    /**
     * Przyjmuje silnik Blade i uruchamia sesję PHP (komunikaty flash).
     */
    public function __construct(
        private BladeOne $blade,
    ) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    /**
     * Wyświetla stronę listy firm (customers.index).
     *
     * Przekazuje nazwę aplikacji, adres JSON dla DataTables oraz komunikat flash.
     */
    public function index(): void
    {
        echo $this->blade->run('customers.index', [
            'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
            'dataUrl' => '/customers/data',
            'flash' => $this->pullFlash(),
        ]);
    }

    /**
     * Zwraca JSON dla DataTables (server-side).
     *
     * Obsługuje: paginację (start/length), wyszukiwanie, sortowanie,
     * dołączenie REGON oraz flagę pomocy (Tak/Nie) przez EXISTS po KRS/NIP.
     */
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

        $recordsTotal = Customer::query()->count();

        // Czy firma ma rekord pomocy (dopasowanie po KRS lub NIP – bez FK).
        $hasPomocSql = 'EXISTS (
            SELECT 1 FROM customers_pomoc p
            WHERE p.krs = customers.krs
               OR (customers.nip IS NOT NULL AND customers.nip != \'\' AND p.nip = customers.nip)
        )';

        /**
         * Domknięcie: dokłada warunek LIKE do zapytania, gdy użytkownik czegoś szuka.
         */
        $applySearch = static function ($query) use ($search): void {
            if ($search === '') {
                return;
            }

            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like): void {
                $q->where('name', 'like', $like)
                    ->orWhere('krs', 'like', $like)
                    ->orWhere('nip', 'like', $like)
                    ->orWhere('city', 'like', $like)
                    ->orWhere('street', 'like', $like)
                    ->orWhere('postal_code', 'like', $like);
            });
        };

        $countQuery = Customer::query();
        $applySearch($countQuery);
        $recordsFiltered = $countQuery->count();

        $filteredQuery = Customer::query()
            ->with('regon')
            ->select('customers.*')
            ->selectRaw($hasPomocSql . ' as has_pomoc');
        $applySearch($filteredQuery);

        if ($orderColumnData === 'pomoc') {
            $filteredQuery->orderByRaw($hasPomocSql . ' ' . $orderDir);
        } else {
            $filteredQuery->orderBy($orderColumn, $orderDir);
        }

        $rows = $filteredQuery
            ->skip($start)
            ->take($length)
            ->get();

        /**
         * Mapowanie modeli Eloquent na wiersze JSON czytelne dla DataTables.
         */
        $data = $rows->map(static function (Customer $customer): array {
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'krs' => $customer->krs,
                'nip' => $customer->nip,
                'city' => $customer->city,
                'street' => $customer->street,
                'postal_code' => $customer->postal_code,
                'regon' => $customer->regon?->regon,
                'pomoc' => ((int) ($customer->has_pomoc ?? 0) === 1) ? 'Tak' : 'Nie',
            ];
        })->all();

        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Pokazuje profil jednej firmy.
     *
     * Łączy customers z customers_regon (LEFT JOIN) oraz dopasowuje
     * customers_pomoc po KRS/NIP (tabela pomocy nie ma klucza obcego).
     */
    public function show(int $id): void
    {
        // JOIN customers + customers_regon (1:1 po customer_id)
        $profile = Capsule::table('customers as c')
            ->leftJoin('customers_regon as r', 'r.customer_id', '=', 'c.id')
            ->where('c.id', $id)
            ->select([
                'c.id',
                'c.name',
                'c.krs',
                'c.nip',
                'c.street',
                'c.postal_code',
                'c.city',
                'c.created_at',
                'c.updated_at',
                'r.regon',
                'r.legal_form',
                'r.pkd_code',
                'r.pkd_description',
                'r.start_date',
                'r.voivodeship',
                'r.county',
                'r.commune',
                'r.employee_count',
            ])
            ->first();

        if ($profile === null) {
            $this->flash('error', 'Nie znaleziono firmy.');
            $this->redirect('/customers');
        }

        // Dopasowanie pomocy po KRS lub NIP (brak FK w customers_pomoc)
        $pomocQuery = CustomerPomoc::query()
            ->where(function ($q) use ($profile): void {
                $q->where('krs', $profile->krs);

                if ($profile->nip !== null && $profile->nip !== '') {
                    $q->orWhere('nip', $profile->nip);
                }
            })
            ->orderByDesc('granted_at');

        $pomoc = $pomocQuery->get();

        echo $this->blade->run('customers.profile', [
            'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
            'profile' => $profile,
            'pomoc' => $pomoc,
        ]);
    }

    /**
     * Pokazuje pusty formularz dodawania firmy (GET /customers/create).
     */
    public function create(): void
    {
        echo $this->blade->run('customers.form', [
            'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
            'title' => 'Dodaj firmę',
            'action' => '/customers',
            'customer' => new Customer([
                'name' => '',
                'krs' => '',
                'nip' => '',
                'street' => '',
                'postal_code' => '',
                'city' => '',
            ]),
            'errors' => [],
            'flash' => $this->pullFlash(),
        ]);
    }

    /**
     * Zapisuje nową firmę (POST /customers).
     *
     * Waliduje dane; przy błędzie wraca do formularza, przy sukcesie
     * tworzy rekord Eloquent i przekierowuje na listę.
     */
    public function store(): void
    {
        $payload = $this->validatedPayload($errors);

        if ($errors !== []) {
            echo $this->blade->run('customers.form', [
                'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
                'title' => 'Dodaj firmę',
                'action' => '/customers',
                'customer' => new Customer($payload),
                'errors' => $errors,
                'flash' => null,
            ]);

            return;
        }

        try {
            Customer::query()->create($payload);
            $this->flash('success', 'Firma została dodana.');
            $this->redirect('/customers');
        } catch (Throwable $e) {
            $errors['krs'] = 'Nie udało się zapisać (np. zajęty KRS).';
            echo $this->blade->run('customers.form', [
                'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
                'title' => 'Dodaj firmę',
                'action' => '/customers',
                'customer' => new Customer($payload),
                'errors' => $errors,
                'flash' => null,
            ]);
        }
    }

    /**
     * Pokazuje formularz edycji istniejącej firmy (GET /customers/{id}/edit).
     */
    public function edit(int $id): void
    {
        $customer = Customer::query()->find($id);

        if ($customer === null) {
            $this->flash('error', 'Nie znaleziono firmy.');
            $this->redirect('/customers');
        }

        echo $this->blade->run('customers.form', [
            'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
            'title' => 'Edytuj firmę #' . $customer->id,
            'action' => '/customers/' . $customer->id,
            'customer' => $customer,
            'errors' => [],
            'flash' => $this->pullFlash(),
        ]);
    }

    /**
     * Aktualizuje firmę (POST /customers/{id}).
     *
     * Waliduje dane (z ignorowaniem własnego KRS przy unikalności),
     * zapisuje przez Eloquent i wraca na listę.
     */
    public function update(int $id): void
    {
        $customer = Customer::query()->find($id);

        if ($customer === null) {
            $this->flash('error', 'Nie znaleziono firmy.');
            $this->redirect('/customers');
        }

        $payload = $this->validatedPayload($errors, $customer->id);

        if ($errors !== []) {
            $customer->fill($payload);
            echo $this->blade->run('customers.form', [
                'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
                'title' => 'Edytuj firmę #' . $customer->id,
                'action' => '/customers/' . $customer->id,
                'customer' => $customer,
                'errors' => $errors,
                'flash' => null,
            ]);

            return;
        }

        try {
            $customer->update($payload);
            $this->flash('success', 'Zmiany zostały zapisane.');
            $this->redirect('/customers');
        } catch (Throwable $e) {
            $errors['krs'] = 'Nie udało się zapisać (np. zajęty KRS).';
            $customer->fill($payload);
            echo $this->blade->run('customers.form', [
                'appName' => $_ENV['APP_NAME'] ?? 'MVC Composer',
                'title' => 'Edytuj firmę #' . $customer->id,
                'action' => '/customers/' . $customer->id,
                'customer' => $customer,
                'errors' => $errors,
                'flash' => null,
            ]);
        }
    }

    /**
     * Usuwa zaznaczone firmy (POST /customers/delete).
     *
     * Oczekuje tablicy ids[] z formularza (checkboxy na liście).
     */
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

        $deleted = Customer::query()->whereIn('id', $ids)->delete();
        $this->flash('success', "Usunięto rekordów: {$deleted}.");
        $this->redirect('/customers');
    }

    /**
     * Waliduje i czyści dane z formularza POST.
     *
     * Sprawdza nazwę, format KRS/NIP oraz unikalność KRS w bazie.
     * $ignoreId – przy edycji pomija bieżący rekord przy teście unikalności.
     *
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
        } else {
            $exists = Customer::query()
                ->where('krs', $krs)
                ->when($ignoreId !== null, static fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($exists) {
                $errors['krs'] = 'Taki KRS już istnieje.';
            }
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

    /**
     * Zapisuje jednorazowy komunikat do sesji (sukces / błąd).
     */
    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * Pobiera komunikat flash z sesji i od razu go usuwa (jednorazowy).
     *
     * @return array{type: string, message: string}|null
     */
    private function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return is_array($flash) ? $flash : null;
    }

    /**
     * Przekierowuje przeglądarkę pod wskazany adres i kończy skrypt.
     */
    private function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }
}
