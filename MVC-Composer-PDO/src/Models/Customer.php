<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model / DTO firmy – odpowiednik wiersza tabeli `customers`.
 *
 * W tym projekcie NIE używamy Eloquent (Laravel). Zamiast Active Record
 * mamy cienki obiekt danych (Data Transfer Object):
 *  - nie łączy się sam z bazą,
 *  - nie ma metod save() / find(),
 *  - tylko trzyma pola i konwertuje tablica ↔ obiekt.
 *
 * Skąd biorą się dane?
 *  - CustomerRepository czyta PDO (FETCH_ASSOC) → Customer::fromArray()
 *  - kontroler przekazuje obiekt do Smarty (formularz, profil)
 *  - przy zapisie: Customer::toPayload() → tablica dla INSERT/UPDATE
 *
 * `final` = klasy nie wolno dziedziczyć (świadomy wybór: prosty DTO, bez hierarchii).
 */
final class Customer
{
    /**
     * Konstruktor z promoted properties (PHP 8+).
     * Parametry `public ...` stają się automatycznie polami klasy – bez ręcznego
     * `$this->name = $name` w ciele konstruktora.
     *
     * Typy odpowiadają kolumnom MySQL (? nullable = kolumna może być NULL).
     * `id` jest null przy nowej firmie (przed INSERT); po zapisie dostaje wartość z DB.
     * `created_at` / `updated_at` ustawiane są w bazie (DEFAULT / ON UPDATE),
     * więc przy tworzeniu z formularza zwykle zostają null.
     */
    public function __construct(
        public ?int $id = null,
        public string $name = '',
        public string $krs = '',
        public ?string $nip = null,
        public ?string $street = null,
        public ?string $postal_code = null,
        public ?string $city = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {
    }

    /**
     * Fabryka: wiersz z PDO (tablica asocjacyjna) → obiekt Customer.
     *
     * PDO zwraca stringi nawet dla INT/DATETIME, stąd jawne rzutowania:
     *  - (int) dla id,
     *  - (string) dla pól tekstowych,
     *  - isset(...) ? ... : null – żeby NULL z bazy zostało null, a nie "".
     *
     * Named arguments (`id:`, `name:`) wiążą wartości po nazwie, nie po kolejności.
     *
     * @param array<string, mixed> $row jeden wiersz z `SELECT * FROM customers ...`
     */
    public static function fromArray(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            name: (string) ($row['name'] ?? ''),
            krs: (string) ($row['krs'] ?? ''),
            nip: isset($row['nip']) ? (string) $row['nip'] : null,
            street: isset($row['street']) ? (string) $row['street'] : null,
            postal_code: isset($row['postal_code']) ? (string) $row['postal_code'] : null,
            city: isset($row['city']) ? (string) $row['city'] : null,
            created_at: isset($row['created_at']) ? (string) $row['created_at'] : null,
            updated_at: isset($row['updated_at']) ? (string) $row['updated_at'] : null,
        );
    }

    /**
     * Obiekt → tablica gotowa do INSERT/UPDATE w repozytorium.
     *
     * Celowo bez `id`, `created_at`, `updated_at`:
     *  - id nadaje baza (AUTO_INCREMENT) albo jest w WHERE przy update,
     *  - znaczniki czasu obsługuje MySQL, nie PHP.
     *
     * @return array{name: string, krs: string, nip: ?string, street: ?string, postal_code: ?string, city: ?string}
     */
    public function toPayload(): array
    {
        return [
            'name' => $this->name,
            'krs' => $this->krs,
            'nip' => $this->nip,
            'street' => $this->street,
            'postal_code' => $this->postal_code,
            'city' => $this->city,
        ];
    }
}
