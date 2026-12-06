<?php

declare(strict_types=1);

/**
 * Slajd – OOP: klasy i obiekty
 *
 * Opcjonalnie: php "PHP-prezentacja/09-OOP-klasy-i-obiekty/przyklady.php"
 */

// ------------------------------------------------------------
// Klasa, obiekt, enkapsulacja (inaczej hermetyzacja)
// ------------------------------------------------------------
// Klasa = wzorzec (kontrakt + zachowanie).
// Obiekt = konkretna instancja utworzona przez new.
//
// Enkapsulacja: ukrywasz stan (private/protected) i udostępniasz
// kontrolowane metody. Dzięki temu nie da się „oszukać” salda
// przez bezpośrednie $account->balance = 999.
//
// public    – dostęp z zewnątrz
// protected – klasa + potomkowie
// private   – tylko ta klasa
//
// Walidacja w metodach (np. kwota > 0) chroni niespójny stan.
// Wyjątek InvalidArgumentException sygnalizuje błędne użycie API.

class Account
{
    private int $balance = 0;

    public function deposit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Kwota musi być dodatnia');
        }

        $this->balance += $amount;
    }

    public function balance(): int
    {
        return $this->balance;
    }
}

$account = new Account(); // Zadziała
$account->deposit(100);   // Zadziała
$account->balance();      // Zadziała → 100

// $account->balance = 999; // Nie zadziała – pole private
// $account->deposit(-1);   // Nie zadziała – InvalidArgumentException

// ------------------------------------------------------------
// public / protected / private – przykład z PDO
// ------------------------------------------------------------
// public    – wolno z zewnątrz (API klasy)
// protected – klasa + klasy dziedziczące (wspólna infrastruktura)
// private   – tylko ta klasa (szczegóły, których nie udostępniasz)
//
// Tu: SQLite w pamięci (:memory:) – bez zewnętrznego serwera DB.

class Database
{
    public string $label;          // public    – etykieta widoczna z zewnątrz
    protected string $dsn;         // protected – podklasa może z tego korzystać
    private ?PDO $pdo = null;      // private   – samo połączenie tylko tu

    public function __construct(string $dsn, string $label = 'app')
    {
        $this->dsn = $dsn;
        $this->label = $label;
    }

    public function pdo(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = $this->createConnection();
            $this->log('połączono: ' . $this->label);
        }

        return $this->pdo;
    }

    protected function createConnection(): PDO
    {
        $pdo = new PDO($this->dsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }

    private function log(string $message): void
    {
        // wewnętrzny helper – potomkowie i świat z zewnątrz nie wołają log()
    }
}

class AppDatabase extends Database
{
    public function setup(): void
    {
        // Zadziała – protected createConnection / public pdo()
        $this->pdo()->exec(
            'CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT NOT NULL)'
        );
    }

    public function addUser(string $name): void
    {
        $stmt = $this->pdo()->prepare('INSERT INTO users (name) VALUES (:name)');
        $stmt->execute(['name' => $name]); // Zadziała
    }

    public function countUsers(): int
    {
        return (int) $this->pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    // public function hack(): void
    // {
    //     $this->pdo;   // Nie zadziała – private w Database
    //     $this->log('x'); // Nie zadziała – private w Database
    // }
}

$db = new AppDatabase('sqlite::memory:', 'demo'); // Zadziała
$db->label;                                       // Zadziała → "demo" (public)
// $db->dsn;                                     // Nie zadziała – protected
// $db->pdo;                                     // Nie zadziała – private (pole); użyj pdo()

$db->setup();                // Zadziała
$db->addUser('Anna');        // Zadziała
$db->countUsers();           // Zadziała → 1
