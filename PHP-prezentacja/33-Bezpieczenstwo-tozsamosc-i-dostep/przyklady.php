<?php

declare(strict_types=1);

/**
 * Slajd – Bezpieczeństwo: tożsamość i dostęp
 *
 * Opcjonalnie: php "PHP-prezentacja/Bezpieczenstwo-tozsamosc-i-dostep/przyklady.php"
 */

// ------------------------------------------------------------
// Authentication vs Authorization
// ------------------------------------------------------------
// Authentication – kim jesteś (login, sesja, token, Sanctum…).
// Authorization  – co wolno (Gate, Policy, middleware ról).
//
// Gate::authorize / $this->authorize – 403 przy braku uprawnień.
// Policy wiąże regułę z modelem (update Post tylko właściciel).
// Hash::make – bcrypt/argon; nigdy nie przechowuj hasła jawnego.
// Weryfikacja: Hash::check($plain, $hash).

/*
Gate::authorize('update', $post); // Zadziała albo 403

public function update(User $user, Post $post): bool
{
    return $user->id === $post->user_id; // Zadziała – reguła
}

$hash = Hash::make($password); // Zadziała – hash, nie tekst jawny
*/

// Authentication = kim jesteś; Authorization = co wolno
