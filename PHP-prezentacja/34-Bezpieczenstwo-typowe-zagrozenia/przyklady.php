<?php

declare(strict_types=1);

/**
 * Slajd – Bezpieczeństwo: typowe zagrożenia
 *
 * Opcjonalnie: php "PHP-prezentacja/Bezpieczenstwo-typowe-zagrozenia/przyklady.php"
 */

// ------------------------------------------------------------
// Typowe wektory ataku w aplikacjach web
// ------------------------------------------------------------
// SQL Injection – zawsze parametryzuj (? / binding Eloquent/Query Builder).
// XSS – escapuj wyjście ({{ }} w Blade); unikaj {!! !!} na danych usera.
// CSRF – token formularzy (@csrf) na mutujących żądaniach sesyjnych.
//
// Produkcja: APP_ENV=production, APP_DEBUG=false
// (debug ujawnia stack trace i sekrety konfiguracji).
// composer audit – znane CVE w zależnościach.

/*
DB::select('SELECT * FROM users WHERE email = ?', [$email]); // Zadziała bezpiecznie

// DB::select("SELECT * FROM users WHERE email = '$email'"); // Nie – SQL Injection

// XSS: {{ $value }} koduje; {!! $value !!} nie
// CSRF: @csrf
// APP_ENV=production
// APP_DEBUG=false
// composer audit
*/
