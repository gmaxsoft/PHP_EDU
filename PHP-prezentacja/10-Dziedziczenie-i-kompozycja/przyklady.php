<?php

declare(strict_types=1);

/**
 * Slajd – Dziedziczenie i kompozycja
 *
 * Opcjonalnie: php "PHP-prezentacja/Dziedziczenie-i-kompozycja/przyklady.php"
 */

// ------------------------------------------------------------
// Dziedziczenie = IS-A („jest rodzajem”)
// ------------------------------------------------------------
// Podklasa extends bazę: dostaje (lub nadpisuje) zachowanie.
// Dog IS-A Animal – sensowna hierarchia typów.
//
// Zalety: współdzielenie kodu, polimorfizm.
// Ryzyka: sztywne hierarchie, „fragile base class”,
// trudniejsze testowanie przy głębokim drzewie.
// W PHP dziedziczenie jest pojedyncze (jedna klasa bazowa).

class Animal
{
    public function sound(): string
    {
        return '...';
    }
}

class Dog extends Animal
{
    public function sound(): string
    {
        return 'hau';
    }
}

(new Dog())->sound(); // Zadziała → "hau"

//Stary zapis 
//$dog = new Dog();
//$dog->sound();

// ------------------------------------------------------------
// Kompozycja = HAS-A („ma / używa”)
// ------------------------------------------------------------
// Obiekt trzyma zależność (tu: LoggerInterface) zamiast dziedziczyć
// po loggerze. Łatwiej podmienić implementację w testach i na prod.
//
// Preferuj kompozycję, gdy łączysz zachowania z różnych domen
// (serwis raportów ≠ logger). Dziedziczenie zostaw na prawdziwe IS-A.
// Wstrzyknięcie przez konstruktor = Dependency Injection w miniaturze.

interface LoggerInterface
{
    public function info(string $message): void;
}

final class ArrayLogger implements LoggerInterface
{
    public function info(string $message): void
    {
    }
}

final class ReportService
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function run(): void
    {
        $this->logger->info('Start'); // Zadziała
    }
}

(new ReportService(new ArrayLogger()))->run(); // Zadziała
