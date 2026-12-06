<?php

declare(strict_types=1);

/**
 * Slajd – Constructor property promotion
 *
 * Opcjonalnie: php "PHP-prezentacja/05-Constructor-property-promotion/przyklady.php"
 */

// ------------------------------------------------------------
// Constructor property promotion (PHP 8.0)
// ------------------------------------------------------------
// Skrót: zamiast osobnego pola + przypisania w konstruktorze
// deklarujesz właściwość w liście parametrów __construct.
// Widoczność (public/protected/private) przed parametrem
// tworzy jednocześnie pole obiektu.
//
// readonly (PHP 8.1): wartość ustawiasz raz (tu: w konstruktorze),
// potem nie wolno jej nadpisać. Przydatne do DTO (Data Transfer Object) / Value Object.
//
// Named arguments (PHP 8.0): możesz podawać argumenty po nazwie
// i w dowolnej kolejności – czytelniej przy wielu parametrach.

final class UserData
{
    public function __construct(
        public readonly int $id,
        public string $name,
    ) {
    }
}

$user = new UserData(
    name: 'Anna', // Zadziała – argument nazwany
    id: 1,        // Zadziała – kolejność nie musi być pozycyjna
);

// $user->id = 2; // Nie zadziała (Error: readonly)

$user->name = 'Ewa'; // Zadziała – name nie jest readonly

// ------------------------------------------------------------
// To samo przed PHP 8.0 (np. PHP 7.4) – bez promotion
// ------------------------------------------------------------
// Pole + parametr + przypisanie w ciele konstruktora osobno.
// Brak named arguments → kolejność argumentów musi być pozycyjna.
// Brak readonly (od PHP 8.1) → immutability id tylko konwencją
// (np. private + getter, bez settera).

final class UserDataOld
{
    public int $id;      // typed properties są od PHP 7.4
    public string $name; // ale promotion / readonly / named args – dopiero 8.x

    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}

$userOld = new UserDataOld(1, 'Anna'); // Zadziała – kolejność: id, name
