<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\Connection;
use App\Models\Customer;
use PDO;

/**
 * Dostęp do tabel customers / regon / pomoc przez czyste PDO.
 */
final class CustomerRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Connection::get();
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
    }

    public function find(int $id): ?Customer
    {
        $stmt = $this->pdo->prepare('SELECT * FROM customers WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : Customer::fromArray($row);
    }

    public function krsExists(string $krs, ?int $ignoreId = null): bool
    {
        if ($ignoreId === null) {
            $stmt = $this->pdo->prepare('SELECT 1 FROM customers WHERE krs = :krs LIMIT 1');
            $stmt->execute(['krs' => $krs]);
        } else {
            $stmt = $this->pdo->prepare('SELECT 1 FROM customers WHERE krs = :krs AND id != :id LIMIT 1');
            $stmt->execute(['krs' => $krs, 'id' => $ignoreId]);
        }

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Dane server-side dla DataTables.
     *
     * @return array{recordsFiltered: int, rows: list<array<string, mixed>>}
     */
    public function datatable(string $search, string $orderColumn, string $orderDir, int $start, int $length, bool $orderByPomoc): array
    {
        $hasPomocSql = 'EXISTS (
            SELECT 1 FROM customers_pomoc p
            WHERE p.krs = c.krs
               OR (c.nip IS NOT NULL AND c.nip != \'\' AND p.nip = c.nip)
        )';

        $where = '';
        $params = [];

        if ($search !== '') {
            // Przy ATTR_EMULATE_PREPARES=false każde :param musi być unikalne
            $where = 'WHERE (
                c.name LIKE :q1 OR c.krs LIKE :q2 OR c.nip LIKE :q3
                OR c.city LIKE :q4 OR c.street LIKE :q5 OR c.postal_code LIKE :q6
            )';
            $like = '%' . $search . '%';
            $params = [
                'q1' => $like,
                'q2' => $like,
                'q3' => $like,
                'q4' => $like,
                'q5' => $like,
                'q6' => $like,
            ];
        }

        $countSql = "SELECT COUNT(*) FROM customers c {$where}";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $recordsFiltered = (int) $countStmt->fetchColumn();

        $orderSql = $orderByPomoc
            ? $hasPomocSql . ' ' . $orderDir
            : 'c.' . $orderColumn . ' ' . $orderDir;

        $sql = "
            SELECT
                c.id, c.name, c.krs, c.nip, c.city, c.street, c.postal_code,
                r.regon,
                ({$hasPomocSql}) AS has_pomoc
            FROM customers c
            LEFT JOIN customers_regon r ON r.customer_id = c.id
            {$where}
            ORDER BY {$orderSql}
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $length, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $start, PDO::PARAM_INT);
        $stmt->execute();

        $rows = [];
        while ($row = $stmt->fetch()) {
            $rows[] = [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'krs' => $row['krs'],
                'nip' => $row['nip'],
                'city' => $row['city'],
                'street' => $row['street'],
                'postal_code' => $row['postal_code'],
                'regon' => $row['regon'],
                'pomoc' => ((int) $row['has_pomoc'] === 1) ? 'Tak' : 'Nie',
            ];
        }

        return [
            'recordsFiltered' => $recordsFiltered,
            'rows' => $rows,
        ];
    }

    /** @return array<string, mixed>|null */
    public function findProfile(int $id): ?array
    {
        $sql = '
            SELECT
                c.id, c.name, c.krs, c.nip, c.street, c.postal_code, c.city,
                c.created_at, c.updated_at,
                r.regon, r.legal_form, r.pkd_code, r.pkd_description,
                r.start_date, r.voivodeship, r.county, r.commune, r.employee_count
            FROM customers c
            LEFT JOIN customers_regon r ON r.customer_id = c.id
            WHERE c.id = :id
            LIMIT 1
        ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findPomocForProfile(string $krs, ?string $nip): array
    {
        if ($nip !== null && $nip !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM customers_pomoc
                 WHERE krs = :krs OR nip = :nip
                 ORDER BY granted_at DESC',
            );
            $stmt->execute(['krs' => $krs, 'nip' => $nip]);
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM customers_pomoc
                 WHERE krs = :krs
                 ORDER BY granted_at DESC',
            );
            $stmt->execute(['krs' => $krs]);
        }

        return $stmt->fetchAll();
    }

    /** @param array{name: string, krs: string, nip: ?string, street: ?string, postal_code: ?string, city: ?string} $payload */
    public function create(array $payload): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO customers (name, krs, nip, street, postal_code, city, created_at, updated_at)
             VALUES (:name, :krs, :nip, :street, :postal_code, :city, NOW(), NOW())',
        );
        $stmt->execute($payload);

        return (int) $this->pdo->lastInsertId();
    }

    /** @param array{name: string, krs: string, nip: ?string, street: ?string, postal_code: ?string, city: ?string} $payload */
    public function update(int $id, array $payload): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE customers
             SET name = :name, krs = :krs, nip = :nip, street = :street,
                 postal_code = :postal_code, city = :city, updated_at = NOW()
             WHERE id = :id',
        );
        $stmt->execute([
            ...$payload,
            'id' => $id,
        ]);
    }

    /** @param list<int> $ids */
    public function deleteByIds(array $ids): int
    {
        if ($ids === []) {
            return 0;
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare("DELETE FROM customers WHERE id IN ({$placeholders})");
        $stmt->execute($ids);

        return $stmt->rowCount();
    }
}
