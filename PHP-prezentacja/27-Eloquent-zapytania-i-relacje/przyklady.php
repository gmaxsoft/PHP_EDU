<?php

declare(strict_types=1);

/**
 * Slajd – Eloquent: zapytania i relacje
 *
 * Opcjonalnie: php "PHP-prezentacja/Eloquent-zapytania-i-relacje/przyklady.php"
 */

// ------------------------------------------------------------
// Relacje i zapytania
// ------------------------------------------------------------
// hasMany / belongsTo / belongsToMany opisują powiązania tabel.
// with('posts') = eager loading: jedno (lub kilka) zapytań zamiast
// osobnego SELECT na każdy rekord (problem N+1).
//
// where + latest + get / paginate – budowa zapytań fluent.
// Lazy loading ($user->posts w pętli) „działa”, ale zabija wydajność.
// Zawsze mierz: Debugbar / telescope / log zapytań SQL.

/*
public function posts(): HasMany
{
    return $this->hasMany(Post::class); // Zadziała – 1:N
}

$users = User::with('posts')->paginate(20); // Zadziała – eager loading
$posts = Post::where('title', 'like', 'PHP%')->latest()->get(); // Zadziała

// foreach (User::all() as $u) { $u->posts; } // działa, ale N+1
*/

// with() ogranicza problem N+1
