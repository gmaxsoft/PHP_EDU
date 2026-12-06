<?php

declare(strict_types=1);

/**
 * Slajd – Cache i logowanie
 *
 * Opcjonalnie: php "PHP-prezentacja/Cache-i-logowanie/przyklady.php"
 */

// ------------------------------------------------------------
// Cache
// ------------------------------------------------------------
// remember(klucz, TTL, callback) – pobierz z cache lub wylicz i zapisz.
// Skraca czas odpowiedzi przy kosztownych zapytaniach / aggregacjach.
// forget() unieważnia klucz po zmianie danych źródłowych.
// Wybór store (file, redis, memcached) w config/cache.php.
//
// ------------------------------------------------------------
// Logowanie
// ------------------------------------------------------------
// Log::info/warning/error – kanały (stack, single, slack…).
// Kontekst tablicowy ułatwia wyszukiwanie w ELK/CloudWatch.
// NIGDY nie loguj haseł, tokenów, pełnych numerów kart.

/*
$posts = Cache::remember('posts:latest', 60, function () {
    return Post::latest()->limit(10)->get(); // Zadziała – TTL 60 s
});

Cache::forget('posts:latest'); // Zadziała

Log::info('Report created', ['report_id' => $id]); // Zadziała

// Log::info('login', ['password' => $password]); // Nie – sekrety w logach
*/
