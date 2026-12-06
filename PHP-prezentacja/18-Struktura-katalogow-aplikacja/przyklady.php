<?php

declare(strict_types=1);

/**
 * Slajd – Struktura katalogów: aplikacja
 *
 * Opcjonalnie: php "PHP-prezentacja/Struktura-katalogow-aplikacja/przyklady.php"
 */

// ------------------------------------------------------------
// app/ – kod domeny i HTTP
// ------------------------------------------------------------
// Http/Controllers – odbierają request, zwracają response
// Http/Middleware  – filtry przed/po kontrolerze
// Models           – Eloquent (mapowanie tabel)
// Providers        – rejestracja usług w kontenerze
// Jobs             – zadania asynchroniczne (kolejki)
// Services/        – opcjonalna konwencja zespołu (nie wymóg frameworka)
//
// Dobra praktyka: cienki kontroler, logika w serwisach/akcjach/jobach.

/*
app/
  Http/Controllers/
  Http/Middleware/
  Models/
  Providers/
  Jobs/
  Services/   # opcjonalna konwencja projektu
*/

// Zadziała jako konwencja: cienki Controller + Services/Jobs
// Nie jest wymogiem Laravela: katalog app/Services
