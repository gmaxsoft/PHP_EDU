<?php

declare(strict_types=1);

/**
 * Slajd – Interfejsy i klasy abstrakcyjne
 *
 * Opcjonalnie: php "PHP-prezentacja/11-Interfejsy-i-klasy-abstrakcyjne/przyklady.php"
 */

// Interfejs definiuje CO klasa musi umieć zrobić (jakie musi mieć metody publiczne i z jakimi parametrami), ale nie określa, JAK ma to zrobić (nie zawiera ciała metod) 
// oraz umożliwiać polimorfizm, czyli zamienne traktowanie różnych obiektów w kodzie bez konieczności wiedzenia, jak dokładnie działają w środku..

// ------------------------------------------------------------
// Reguła kciuka
// ------------------------------------------------------------
// interface      → tylko kontrakt (CO trzeba umieć); klasa może mieć wiele interfejsów
// abstract class → wspólny kod + szablon; new Abstract… jest zabronione
// zwykła klasa   → pełna implementacja; możesz zrobić new …

// ============================================================
// A) Interfejs + zwykła klasa
// ============================================================
// Interfejs z kilkoma metodami = pełniejszy kontrakt.
// Zwykła klasa musi zaimplementować WSZYSTKIE metody interfejsu.
// Brak którejkolwiek → Fatal error.

interface CalculatorInterface
{
    public function add(float $a, float $b): float;

    public function subtract(float $a, float $b): float;

    public function multiply(float $a, float $b): float;

    public function divide(float $a, float $b): float;

    public function name(): string;
}

final class BasicCalculator implements CalculatorInterface
{
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function divide(float $a, float $b): float
    {
        if ($b == 0.0) {
            throw new InvalidArgumentException('Nie dziel przez zero');
        }

        return $a / $b;
    }

    public function name(): string
    {
        return 'BasicCalculator';
    }
}

// Funkcja zależy od INTERFEJSU, nie od konkretnej klasy:
function describe(CalculatorInterface $calc): string
{
    return $calc->name() . ': 2+3=' . $calc->add(2, 3);
}

$calc = new BasicCalculator(); // Zadziała
$calc->add(2, 3);              // Zadziała → 5.0
$calc->subtract(10, 4);        // Zadziała → 6.0
$calc->multiply(3, 3);         // Zadziała → 9.0
$calc->divide(8, 2);           // Zadziała → 4.0
// $calc->divide(8, 0);       // Nie zadziała – InvalidArgumentException
describe($calc);               // Zadziała → "BasicCalculator: 2+3=5"

// ============================================================
// A2) Interfejs + zwykłe klasy – polimorfizm (figury)
// ============================================================
// Wspólny typ Figura: różne klasy, to samo wywołanie obliczPole().
// Funkcja zsumujPola nie musi wiedzieć, czy to Kwadrat, Koło, czy coś innego.

interface Figura
{
    public function obliczPole(): float;
}

class Kwadrat implements Figura
{
    public function __construct(private float $bok)
    {
    }

    public function obliczPole(): float
    {
        return $this->bok * $this->bok;
    }
}

class Kolo implements Figura
{
    public function __construct(private float $promien)
    {
    }

    public function obliczPole(): float
    {
        return pi() * ($this->promien ** 2);
    }
}

/** POLIMORFIZM W AKCJI:
 Ta funkcja nie wie i nie musi wiedzieć, czy otrzyma Kwadrat, Koło, czy Trójkąt.
 Wie tylko, że każdy element na liście to "Figura" i ma metodę obliczPole(). 
**/

function zsumujPola(array $figury): float
{
    $suma = 0.0;
    foreach ($figury as $figura) {
        $suma += $figura->obliczPole(); // Zadziała – to samo wywołanie, różne wzory
    }

    return $suma;
}

$ksztalty = [
    new Kwadrat(4), // Pole: 16
    new Kolo(2),    // Pole: ~12.57
];

$sumaPol = zsumujPola($ksztalty); // Zadziała → ~28.57
round($sumaPol, 2);               // Zadziała → 28.57

// ============================================================
// B) Interfejs + klasa abstrakcyjna + klasa konkretna
// ============================================================
// Osobny układ: interfejs = kontrakt wysyłki,
// abstract = wspólny kod (normalize),
// zwykła klasa = konkretny kanał (mail / sms).

interface Sender
{
    public function send(string $text): void;
}

abstract class BaseSender implements Sender
{
    protected function normalize(string $text): string
    {
        return trim($text);
    }

    // abstract – potomek MUSI dopisać własne ciało
    abstract protected function deliver(string $normalized): void;

    public function send(string $text): void
    {
        $normalized = $this->normalize($text);
        $this->deliver($normalized); // Zadziała – wywołanie implementacji w potomku
    }
}

final class MailSender extends BaseSender
{
    /** @var list<string> */
    public array $outbox = [];

    protected function deliver(string $normalized): void
    {
        $this->outbox[] = 'MAIL: ' . $normalized; // Zadziała – „wysyłka”
    }
}

final class SmsSender extends BaseSender
{
    /** @var list<string> */
    public array $outbox = [];

    protected function deliver(string $normalized): void
    {
        $this->outbox[] = 'SMS: ' . $normalized; // Zadziała
    }
}

// new BaseSender(); // Nie zadziała – klasy abstrakcyjnej nie tworzymy

$mail = new MailSender();
$mail->send('  cześć  '); // Zadziała → outbox: ["MAIL: cześć"]

$sms = new SmsSender();
$sms->send('  hej  ');    // Zadziała → outbox: ["SMS: hej"]

// Polimorfizm: ten sam typ Sender, różne implementacje
function notify(Sender $sender, string $text): void
{
    $sender->send($text); // Zadziała
}

notify($mail, 'faktura'); // Zadziała
notify($sms, 'kod OTP');  // Zadziała
