<?php

declare(strict_types=1);

/**
 * Slajd – Eloquent ORM: modele
 *
 * Opcjonalnie: php "PHP-prezentacja/Eloquent-ORM-modele/przyklady.php"
 */

// ------------------------------------------------------------
// Eloquent – Active Record dla tabel
// ------------------------------------------------------------
// Model mapuje tabelę; create/update/delete operują na wierszu.
// $fillable = white-lista masowego przypisania (ochrona przed
// Mass Assignment: użytkownik nie „wepchnie” is_admin).
// casts() – automatyczna konwersja typów (datetime, bool, array…).
//
// fillable ≠ walidacja: nadal sprawdzaj dane (Form Request).
// Alternatywa: $guarded = [] z bardzo świadomą dyscypliną.

/*
class Post extends Model
{
    protected $fillable = ['title', 'body']; // Zadziała – white-lista

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }
}

$post = Post::create(['title' => 'PHP']); // Zadziała
$post->update(['title' => 'Laravel']);    // Zadziała
$post->delete();                          // Zadziała

// Post::create(['is_admin' => true]);    // Nie wejdzie bez fillable
*/

// fillable ≠ walidacja
