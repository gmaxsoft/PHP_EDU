<?php

declare(strict_types=1);

/**
 * Slajd – Atrybuty PHP
 *
 * Opcjonalnie: php "PHP-prezentacja/07-Atrybuty-PHP/przyklady.php"
 */

// ------------------------------------------------------------
// Po co atrybuty? (PHP 8.0) Reflection API (refleksja)
// ------------------------------------------------------------
// Atrybut = etykieta przyklejona do kodu (klasa, metoda, pole…).
// Sama z siebie NIC nie robi – to tylko informacja.
// Ktoś musi ją odczytać (Reflection albo framework) i zareagować.
//
// Analogia: naklejka „szkło” na paczce.
// Naklejka nie chroni szkła – kurier czyta naklejkę i ostrożniej niesie.
//
// Wcześniej (przed 8.0) często pisano to w komentarzu PHPDoc:
//   /** @Route("/users") */

// Atrybuty #[...] są częścią języka: widać je w Reflection „z pudełka”.
// Nazwy atrybutów obowiązuje Konwencja nazewnictwa (PascalCase) - na przykład Audited
// Nazwa atrybutu nie może być słowem zarezerwowanym przez PHP (np. nie możesz stworzyć atrybutu #[class], #[function] czy #[match]).

// ------------------------------------------------------------
// 1. Znacznik z opcjonalnym opisem
// ------------------------------------------------------------
// TARGET_METHOD = wolno tylko na metodach. (metody to funkcje w klasie)
// Klasa atrybutu może mieć konstruktor i pola – to dane etykiety.
// #[Audited('…')] nad add() mówi: „audytuj tę metodę” + powód.

#[Attribute(Attribute::TARGET_METHOD)]
class Audited
{
    public function __construct(
        public string $reason = 'bez opisu',
        public bool $logArgs = false,
    ) {
    }
}

class Calculator
{
    #[Audited(reason: 'operacja dodawania', logArgs: true)]
    public function add(int $a, int $b): int
    {
        return $a + $b;
    }

    public function subtract(int $a, int $b): int
    {
        return $a - $b;
    }
}

$calc = new Calculator();
$calc->add(2, 3);        // Zadziała → 5 (ale #[Audited] samo nic nie loguje)
$calc->subtract(10, 4);  // Zadziała → 6

$addMethod = new ReflectionMethod(Calculator::class, 'add'); // ReflectionMethod = wbudowana klasa PHP
$subMethod = new ReflectionMethod(Calculator::class, 'subtract');

$addMethod->getAttributes(Audited::class); // Zadziała → tablica z 1 atrybutem
$subMethod->getAttributes(Audited::class); // Zadziała → pusta tablica []

$audited = $addMethod->getAttributes(Audited::class)[0]->newInstance(); // Zadziała
$audited->reason;  // Zadziała → "operacja dodawania"
$audited->logArgs; // Zadziała → true

// ------------------------------------------------------------
// 2. Atrybut z parametrami (najczęstszy przypadek)
// ------------------------------------------------------------
// Konstruktor atrybutu przyjmuje dane – tu: ścieżka i metoda HTTP.
// Przy odczycie newInstance() dostajesz obiekt z tymi wartościami.
// Tak działają m.in. atrybuty routingu w Symfony / podobne wzorce.

#[Attribute(Attribute::TARGET_METHOD)]
class Route
{
    public function __construct(
        public string $path,
        public string $method = 'GET',
    ) {
    }
}

class UserController
{
    #[Route('/users', method: 'GET')]
    public function index(): string
    {
        return 'lista użytkowników';
    }

    #[Route('/users', method: 'POST')]
    public function store(): string
    {
        return 'utworzono';
    }
}

$index = new ReflectionMethod(UserController::class, 'index');
$routeAttr = $index->getAttributes(Route::class)[0];
$route = $routeAttr->newInstance(); // Zadziała → obiekt Route

$route->path;   // Zadziała → "/users"
$route->method; // Zadziała → "GET"

// ------------------------------------------------------------
// 3. Połączenie: „jeśli jest Audited – zrób coś”
// ------------------------------------------------------------
// Tu widać sens atrybutów: kod pomocniczy sprawdza etykietę
// i dopiero wtedy wykonuje dodatkową akcję (log, cache, uprawnienia…).
// Frameworki robią to automatycznie; tu – ręcznie, dla jasności.

function callWithAudit(object $service, string $methodName, mixed ...$args): mixed
{
    $ref = new ReflectionMethod($service, $methodName);
    $attrs = $ref->getAttributes(Audited::class);

    if ($attrs !== []) {
        $audited = $attrs[0]->newInstance();
        // tu byłby zapis do logu, np.:
        // error_log("AUDIT [{$audited->reason}]: {$methodName}");
        // if ($audited->logArgs) { error_log(json_encode($args)); }
        $audited->reason; // Zadziała – odczyt danych z etykiety
    }

    return $service->{$methodName}(...$args); // Zadziała – wywołanie właściwej metody
}

callWithAudit(new Calculator(), 'add', 2, 3);       // Zadziała → 5, widzi #[Audited]
callWithAudit(new Calculator(), 'subtract', 10, 4); // Zadziała → 6, bez audytu

// ------------------------------------------------------------
// 4. Ograniczenie TARGET – zły cel
// ------------------------------------------------------------
// Audited wolno tylko na metodach. Na klasie → błąd przy odczycie atrybutu.

// #[Audited]
// class ZlaKlasa {}
// (new ReflectionClass(ZlaKlasa::class))->getAttributes(Audited::class);
// Nie zadziała – Error: Attribute "Audited" cannot target class

// ------------------------------------------------------------
//Co potrafi ReflectionMethod?
//Dzięki obiektowi tej klasy możesz w kodzie sprawdzić między innymi:
// • Atrybuty przypisane do metody (getAttributes()).
// • Parametry metody, ich nazwy, typy oraz wartości domyślne (getParameters()).
// • Typ zwracany przez metodę (getReturnType()).
// • Widoczność metody, np. czy jest public, private lub static (isPublic(), isPrivate(), isStatic()).
// • Komentarze DocBlock nad metodą (getDocComment()).
// • Wywołać metodę, nawet jeśli jest prywatna (setAccessible(true) oraz invoke()).
