<?php

declare(strict_types=1);

/**
 * Slajd – Enumy
 *
 * Opcjonalnie: php "PHP-prezentacja/Enumy/przyklady.php"
 */

// ------------------------------------------------------------
// enum (PHP 8.1) – zamknięty zbiór wartości
// ------------------------------------------------------------
// Zamiast magicznych stringów 'pending'/'paid' masz typ OrderStatus.
// Kompilator/runtime odrzuci nieistniejący case (Draft).
//
// Backed enum (: string / : int) ma ->value (surowa wartość)
// i metody from() / tryFrom():
// - from()  → ValueError, gdy brak dopasowania
// - tryFrom() → null, gdy brak dopasowania (bezpieczniejsze na wejściu)
//
// Pure enum (bez : string/: int) nie ma value – tylko nazwane case’y.
// Enumy mogą mieć metody i implementować interfejsy.
// Idealne do statusów, ról, typów zdarzeń w API i bazie.

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
}

$status = OrderStatus::Paid;      // Zadziała
$status->value;                   // Zadziała → "paid"

OrderStatus::tryFrom('paid');     // Zadziała → OrderStatus::Paid
OrderStatus::tryFrom('unknown');  // Zadziała → null

// OrderStatus::from('unknown');  // Nie zadziała (ValueError)
// OrderStatus::Draft;            // Nie zadziała – brak takiego case


// INNY PRZYKŁAD

enum StatusZamowienia {
    case Nowe;
    case Oplacone;
    case Wyslane;
    case Anulowane;
}

function zmienStatus(StatusZamowienia $status): void {
    // Masz 100% pewności, że $status to jedna z 4 powyższych opcji!
}

zmienStatus(StatusZamowienia::Oplacone); // Poprawne
// zmienStatus('Oplacone'); // BŁĄD! PHP oczekuje obiektu StatusZamowienia, a nie stringa


// INNY PRZYKŁAD - Enumy wspierane wartościami (Backed Enums)

enum RolaUzytkownika: string {
    case Admin = 'admin';
    case Redaktor = 'editor';
    case Klient = 'customer';
}

$rola = RolaUzytkownika::Admin;

echo $rola->name;  // Wypisze: Admin (nazwa case'a)
echo $rola->value; // Wypisze: admin (przypisana wartość)

// Zamiana tekstu z bazy danych z powrotem na bezpieczny obiekt Enum:
$rolaZBazy = RolaUzytkownika::from('editor');    // Zwróci RolaUzytkownika::Redaktor (lub rzuci błąd, jeśli nie istnieje)
$bezpieczna = RolaUzytkownika::tryFrom('gosc'); // Zwróci null zamiast rzucać błąd
