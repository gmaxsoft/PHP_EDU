<?php

declare(strict_types=1);

/**
 * Slajd – Wyjątki: try, catch, finally
 *
 * Opcjonalnie: php "PHP-prezentacja/Wyjatki-try-catch-finally/przyklady.php"
 */

// ------------------------------------------------------------
// Wyjątki – kontrolowany przepływ błędów
// ------------------------------------------------------------
// throw przerywa normalny przebieg i szuka pasującego catch.
// Własne wyjątki (extends RuntimeException / Exception)
// opisują domenę: OrderException czytelniej niż ogólny Exception.
//
// try     – kod, który może rzucić
// catch   – obsługa konkretnego typu (kolejność od szczegółu do ogółu)
// finally – zawsze (sukces, wyjątek, nawet return w try/catch)
//           typowe użycie: zwolnienie zasobu, log „koniec próby”
//
// Pusty catch „połyka” błąd – zwykle szkodliwy w produkcji.
// Łap konkretny typ; ogólny \Throwable tylko na granicy systemu.

class OrderException extends RuntimeException
{
}

try {
    throw new OrderException('Brak towaru'); // Zadziała – zgłoszenie
} catch (OrderException $e) {
    $message = $e->getMessage(); // Zadziała – obsługa typu
} finally {
    // Zadziała zawsze – sprzątanie
}

try {
    throw new OrderException('Inny błąd');
} catch (InvalidArgumentException $e) {
    // Nie złapie OrderException
} catch (OrderException $e) {
    // Zadziała – właściwy catch
}

// catch (OrderException $e) { } // Nie rób pustego catch
