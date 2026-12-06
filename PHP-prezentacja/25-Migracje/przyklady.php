<?php

declare(strict_types=1);

/**
 * Slajd – Migracje
 *
 * Opcjonalnie: php "PHP-prezentacja/Migracje/przyklady.php"
 */

// ------------------------------------------------------------
// Migracje – wersjonowany schemat bazy
// ------------------------------------------------------------
// Pliki w database/migrations opisują up/down zmian schematu.
// foreignId()->constrained() tworzy FK (spójność referencyjna).
// nullable() pozwala na NULL w kolumnie.
// timestamps() dodaje created_at / updated_at.
//
// migrate         – stosuje oczekujące migracje
// migrate:status  – co jest zastosowane
// migrate:rollback – cofa ostatni batch (dane mogą zginąć!)
// Na produkcji planuj migracje jak deploy kodu – z backupem.

/*
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained(); // Zadziała – FK
    $table->string('title');
    $table->text('body')->nullable();            // Zadziała – null OK
    $table->timestamps();
});

// php artisan migrate
// php artisan migrate:status
// php artisan migrate:rollback
*/

// rollback nie zawsze odzyska utracone dane
