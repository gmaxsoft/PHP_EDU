<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPomoc;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD firm – lista DataTables + formularze Eloquent (Laravel 13).
 */
class CustomersController extends Controller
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

    /**
     * Wyświetla stronę listy firm.
     */
    public function index(): View
    {
        return view('customers.index', [
            'dataUrl' => route('customers.data'),
        ]);
    }

    /**
     * JSON dla DataTables (server-side) – search / sort / paginacja / pomoc Tak|Nie.
     */
    public function data(Request $request): JsonResponse
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 25);
        $length = $length > 0 ? min($length, 100) : 25;

        $search = trim((string) $request->input('search.value', ''));
        $orderColumnIndex = (int) $request->input('order.0.column', 2);
        $orderColumnData = (string) $request->input("columns.{$orderColumnIndex}.data", 'name');
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $orderColumn = in_array($orderColumnData, self::SORTABLE, true) ? $orderColumnData : 'name';

        $recordsTotal = Customer::query()->count();

        $hasPomocSql = 'EXISTS (
            SELECT 1 FROM customers_pomoc p
            WHERE p.krs = customers.krs
               OR (customers.nip IS NOT NULL AND customers.nip != \'\' AND p.nip = customers.nip)
        )';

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

        $rows = $filteredQuery->skip($start)->take($length)->get();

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

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Profil firmy – JOIN regon + pomoc po KRS/NIP.
     */
    public function show(int $customer): View|RedirectResponse
    {
        $profile = DB::table('customers as c')
            ->leftJoin('customers_regon as r', 'r.customer_id', '=', 'c.id')
            ->where('c.id', $customer)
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
            return redirect()
                ->route('customers.index')
                ->with('error', 'Nie znaleziono firmy.');
        }

        $pomoc = CustomerPomoc::query()
            ->where(function ($q) use ($profile): void {
                $q->where('krs', $profile->krs);
                if ($profile->nip !== null && $profile->nip !== '') {
                    $q->orWhere('nip', $profile->nip);
                }
            })
            ->orderByDesc('granted_at')
            ->get();

        return view('customers.profile', [
            'profile' => $profile,
            'pomoc' => $pomoc,
        ]);
    }

    /**
     * Formularz dodawania.
     */
    public function create(): View
    {
        return view('customers.form', [
            'title' => 'Dodaj firmę',
            'action' => route('customers.store'),
            'customer' => new Customer(),
            'errorsBag' => [],
        ]);
    }

    /**
     * Zapis nowej firmy.
     */
    public function store(Request $request): View|RedirectResponse
    {
        $payload = $this->validatedPayload($request, $errors);

        if ($errors !== []) {
            return view('customers.form', [
                'title' => 'Dodaj firmę',
                'action' => route('customers.store'),
                'customer' => new Customer($payload),
                'errorsBag' => $errors,
            ]);
        }

        try {
            Customer::query()->create($payload);

            return redirect()
                ->route('customers.index')
                ->with('success', 'Firma została dodana.');
        } catch (Throwable) {
            $errors['krs'] = 'Nie udało się zapisać (np. zajęty KRS).';

            return view('customers.form', [
                'title' => 'Dodaj firmę',
                'action' => route('customers.store'),
                'customer' => new Customer($payload),
                'errorsBag' => $errors,
            ]);
        }
    }

    /**
     * Formularz edycji.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.form', [
            'title' => 'Edytuj firmę #' . $customer->id,
            'action' => route('customers.update', $customer),
            'customer' => $customer,
            'errorsBag' => [],
        ]);
    }

    /**
     * Aktualizacja firmy.
     */
    public function update(Request $request, Customer $customer): View|RedirectResponse
    {
        $payload = $this->validatedPayload($request, $errors, $customer->id);

        if ($errors !== []) {
            $customer->fill($payload);

            return view('customers.form', [
                'title' => 'Edytuj firmę #' . $customer->id,
                'action' => route('customers.update', $customer),
                'customer' => $customer,
                'errorsBag' => $errors,
            ]);
        }

        try {
            $customer->update($payload);

            return redirect()
                ->route('customers.index')
                ->with('success', 'Zmiany zostały zapisane.');
        } catch (Throwable) {
            $errors['krs'] = 'Nie udało się zapisać (np. zajęty KRS).';
            $customer->fill($payload);

            return view('customers.form', [
                'title' => 'Edytuj firmę #' . $customer->id,
                'action' => route('customers.update', $customer),
                'customer' => $customer,
                'errorsBag' => $errors,
            ]);
        }
    }

    /**
     * Masowe usuwanie zaznaczonych firm.
     */
    public function destroyMany(Request $request): RedirectResponse
    {
        $ids = $request->input('ids', []);
        if (! is_array($ids)) {
            $ids = [];
        }

        $ids = array_values(array_unique(array_filter(array_map(
            static fn ($id): int => (int) $id,
            $ids,
        ), static fn (int $id): bool => $id > 0)));

        if ($ids === []) {
            return redirect()
                ->route('customers.index')
                ->with('error', 'Nie wybrano żadnej firmy do usunięcia.');
        }

        $deleted = Customer::query()->whereIn('id', $ids)->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', "Usunięto rekordów: {$deleted}.");
    }

    /**
     * Walidacja pól formularza.
     *
     * @param  array<string, string>  $errors
     * @return array{name: string, krs: string, nip: ?string, street: ?string, postal_code: ?string, city: ?string}
     */
    private function validatedPayload(Request $request, ?array &$errors, ?int $ignoreId = null): array
    {
        $errors = [];

        $name = trim((string) $request->input('name', ''));
        $krs = preg_replace('/\D+/', '', (string) $request->input('krs', '')) ?? '';
        $nip = preg_replace('/\D+/', '', (string) $request->input('nip', '')) ?? '';
        $street = trim((string) $request->input('street', ''));
        $postalCode = trim((string) $request->input('postal_code', ''));
        $city = trim((string) $request->input('city', ''));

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
}
