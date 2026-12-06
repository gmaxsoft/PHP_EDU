<?php

declare(strict_types=1);

/**
 * Slajd – Service Container i DI
 *
 * Opcjonalnie: php "PHP-prezentacja/Service-Container-i-DI/przyklady.php"
 */

// ------------------------------------------------------------
// Service Container + Dependency Injection
// ------------------------------------------------------------
// Kontener wie, jak zbudować obiekty i ich zależności.
// bind(Interfejs, Implementacja) – mapowanie kontraktu.
// W konstruktorze kontrolera Laravel wstrzykuje Sender automatycznie.
//
// bind      – nowa instancja przy każdym resolve
// singleton – jedna współdzielona instancja w żądaniu/procesie
//
// Korzyść: podmiana MailSender → FakeSender w testach bez zmiany
// kontrolera. Rejestracja zwykle w AppServiceProvider::register().

/*
// AppServiceProvider::register()
$this->app->bind(Sender::class, MailSender::class); // Zadziała

class NotifyController
{
    public function __construct(
        private Sender $sender, // Zadziała – wstrzyknięcie
    ) {
    }
}
*/

// bind = nowa instancja; singleton = współdzielona
