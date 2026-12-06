<?php

declare(strict_types=1);

/**
 * Slajd – Eloquent: transakcje i wydajność
 *
 * Opcjonalnie: php "PHP-prezentacja/Eloquent-transakcje-i-wydajnosc/przyklady.php"
 */

// ------------------------------------------------------------
// Transakcje i duże zbiory
// ------------------------------------------------------------
// DB::transaction – wszystko albo nic: błąd → rollback całego bloku.
// Niezbędne przy spójnych operacjach (zamówienie + pozycje).
//
// chunkById / cursor – przetwarzanie dużych tabel bez Model::all()
// w pamięci (OOM / timeout).
// Unikaj ładowania całej tabeli „na raz” w produkcji.

/*
DB::transaction(function () use ($data, $items) {
    $order = Order::create($data);       // Zadziała w transakcji
    $order->items()->createMany($items); // wszystko albo nic
});

Post::chunkById(500, function ($posts) {
    foreach ($posts as $post) {
        // Zadziała przy dużych zbiorach
    }
});
*/

// Unikaj Model::all() na ogromnej tabeli
