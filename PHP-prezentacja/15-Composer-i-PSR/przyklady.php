<?php

declare(strict_types=1);

/**
 * Slajd – Composer i PSR
 *
 * Opcjonalnie: php "PHP-prezentacja/Composer-i-PSR/przyklady.php"
 */

// ------------------------------------------------------------
// Composer – menedżer zależności PHP
// ------------------------------------------------------------
// composer.json  – deklaracja wymagań (wersje pakietów, autoload)
// composer.lock  – dokładne, zamrożone wersje (reprodukowalne buildy)
// vendor/        – pobrane biblioteki (zwykle w .gitignore)
//
// PSR-4 (PHP-FIG): mapowanie namespace → katalog.
// Prefiks "App\\" wskazuje na "app/":
// App\Services\MailService  →  app/Services/MailService.php
//
// Nazwa klasy, namespace i ścieżka muszą się zgadzać 1:1.
// Po zmianie mapowania: composer dump-autoload.

/*
{
  "autoload": {
    "psr-4": {
      "App\\": "app/"
    }
  }
}

// App\Services\MailService  →  app/Services/MailService.php
*/

// Zadziała: zgodność namespace, klasy i ścieżki pliku
// Nie zadziała: App\Services\MailService w pliku app/Services/Mailer.php
