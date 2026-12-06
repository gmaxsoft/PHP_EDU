<?php

declare(strict_types=1);

/**
 * TEMAT: Attributes – atrybuty jako metadane
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * Atrybut jest metadaną dopiętą do klasy, metody, właściwości, parametru
 * albo innej konstrukcji języka. Metadana opisuje kod, ale sama go nie
 * uruchamia. Składnia #[Attribute] oznacza klasę, której obiekty wolno
 * zapisywać jako atrybuty. Reflection API odczytuje je dopiero wtedy,
 * gdy jakiś mechanizm o to poprosi.
 *
 * JAK TO DZIAŁA:
 * Attribute::TARGET_CLASS ogranicza atrybut do klas.
 * Attribute::TARGET_METHOD ogranicza go do metod.
 * Attribute::IS_REPEATABLE pozwala powtórzyć ten sam atrybut na jednym celu.
 * newInstance() tworzy obiekt atrybutu z argumentów zapisanych przy kodzie.
 * Dopóki nikt nie wywoła refleksji, atrybut jest tylko informacją w pliku.
 *
 * Przykładowy atrybut Route w tym projekcie nie jest routerem Laravel.
 * Laravel ma własny mechanizm tras. Podobnie PHPUnit
 * (biblioteka testów) i swagger-php (opisy API w standardzie OpenAPI)
 * mają własne atrybuty i własne czytniki. Wzorzec jest ten sam:
 * metadana plus komponent, który ją interpretuje.
 *
 * KIEDY UŻYWAMY:
 * Gdy informacja o kodzie ma być dostępna dla narzędzia: trasa, walidacja,
 * znacznik testu, opis pola w dokumentacji API. Atrybut zastępuje wtedy
 * komentarz docblock, który łatwo rozjechać z rzeczywistością.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy decyzja jest zwykłą logiką programu. Nie chowamy reguł biznesowych
 * w metadanych, których nie widać w ciele metody. Nie oczekujemy, że sam
 * zapis #[Route] zacznie nasłuchiwać żądań HTTP.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Framework odczytuje własne atrybuty i atrybuty pakietów podczas
 * uruchamiania aplikacji albo refleksji kontrolera. Nasz Route jest
 * wyłącznie modelem dydaktycznym tego samego pomysłu.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.attributes.php
 */

require_once dirname(__DIR__) . '/src/Attributes/Route.php';

use App\Attributes\Route;

echo '=== TEMAT: attributes ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

#[Attribute(Attribute::TARGET_CLASS)]
final readonly class RequiresAuth
{
    public function __construct(public bool $required = true)
    {
    }
}

/**
 * Sam atrybut nie sprawdza tożsamości użytkownika.
 * Gdyby ktoś uznał, że #[RequiresAuth] „już zabezpiecza” metodę,
 * zostałby z metadaną bez egzekutora. To błąd zrozumienia mechanizmu,
 * a nie błąd składni.
 */
#[RequiresAuth]
final class OrderController
{
    #[Route('/orders', 'GET')]
    #[Route('/orders/list', 'GET')]
    public function index(): string
    {
        return 'lista zamówień';
    }

    #[Route('/orders', 'POST')]
    public function store(): string
    {
        return 'utworzono';
    }
}

echo 'ANTYPRZYKŁAD interpretacji: wywołanie index() nie czyta atrybutów.' . PHP_EOL;
echo 'Wynik metody: ' . (new OrderController())->index() . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function describeController(string $className): void
{
    $reflection = new ReflectionClass($className);
    $authAttributes = $reflection->getAttributes(RequiresAuth::class);
    $auth = $authAttributes === [] ? null : $authAttributes[0]->newInstance();

    echo 'Klasa ' . $className
        . ' wymaga uwierzytelnienia: ' . (($auth?->required ?? false) ? 'tak' : 'nie') . PHP_EOL;

    foreach ($reflection->getMethods() as $method) {
        foreach ($method->getAttributes(Route::class) as $attribute) {
            $route = $attribute->newInstance();
            echo $route->method . ' ' . $route->path . ' -> ' . $method->getName() . PHP_EOL;
        }
    }
}

echo 'POPRAWNY PRZYKŁAD: osobny czytnik interpretuje metadane.' . PHP_EOL;
describeController(OrderController::class);

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD interpretacji: wywołanie index() nie czyta atrybutów.
Wynik metody: lista zamówień
POPRAWNY PRZYKŁAD: osobny czytnik interpretuje metadane.
Klasa OrderController wymaga uwierzytelnienia: tak
GET /orders -> index
GET /orders/list -> index
POST /orders -> store
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Atrybut opisuje kod. Reflection API zamienia ten opis na obiekt.
 * Dopiero nasz czytnik, PHPUnit, swagger-php albo framework może
 * podjąć na tej podstawie działanie. Sam znacznik niczego nie wykonuje.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.attributes.overview.php
 */
