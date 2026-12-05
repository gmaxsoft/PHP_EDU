<?php

declare(strict_types=1);

/**
 * TEMAT: Dependency Inversion Principle – zasada odwrócenia zależności
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Moduł wysokiego poziomu nie powinien zależeć od modułu niskiego poziomu.
 * Oba powinny zależeć od abstrakcji. W kodzie zamówienia abstrakcją jest
 * interfejs zapisu, a szczegółem klasa zapisująca do pamięci albo do bazy.
 * Zasada jest kierunkiem zależności, nie techniką new i nie kontenerem.
 * Szersze porównanie pojęć jest w pliku 21-dependency-inversion.php.
 *
 * JAK TO DZIAŁA:
 * Wysokopoziomowa klasa przyjmuje interfejs. Niskopoziomowa klasa go
 * implementuje. Strzałka zależności w kodzie źródłowym wskazuje abstrakcję,
 * nie konkretny magazyn. Podmiana magazynu odbywa się w miejscu składania
 * obiektów.
 *
 * KIEDY UŻYWAMY:
 * Na granicy z bazą, pocztą, płatnością i innymi szczegółami, które wysoki
 * poziom tylko zleca. Wtedy reguła procesu nie importuje sterownika.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie wprowadzamy interfejsu między dwiema klasami, które zawsze zmieniają
 * się razem i nie mają drugiej realizacji. Odwracanie takiej pary dodaje
 * plik bez nowego kierunku zależności.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontener potrafi związać interfejs z konkretną klasą. To konfiguracja
 * zasady, nie sama zasada. Architektura aplikacji nie wymaga wzorca
 * repozytorium w każdym module: czasem abstrakcją jest kontrakt frameworka
 * albo wręcz konkretny model, jeśli nie ma drugiego szczegółu do odwrócenia.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */

echo '=== TEMAT: dependency inversion w SOLID ===' . PHP_EOL;

interface OrderStore
{
    public function put(string $id): string;
}

final class MemoryOrderStore implements OrderStore
{
    public function put(string $id): string
    {
        return 'pamięć:' . $id;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class HighLevelWithNew
{
    public function place(string $id): string
    {
        $store = new MemoryOrderStore();

        return $store->put($id);
    }
}

echo 'ANTYPRZYKŁAD: wysoki poziom sam wybiera szczegół przez new: '
    . (new HighLevelWithNew())->place('ORD-1') . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class PlaceOrder
{
    public function __construct(private OrderStore $orders)
    {
    }

    public function place(string $id): string
    {
        return $this->orders->put($id);
    }
}

echo 'POPRAWNY PRZYKŁAD: ' . (new PlaceOrder(new MemoryOrderStore()))->place('ORD-1') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: wysoki poziom sam wybiera szczegół przez new: pamięć:ORD-1
POPRAWNY PRZYKŁAD: pamięć:ORD-1
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Wysoki poziom zleca abstrakcji, szczegół ją realizuje. Wstrzyknięcie
 * konkretnej klasy to jeszcze nie ta zasada. Kontener może ją skonfigurować,
 * ale kierunek zależności widać już w typie konstruktora.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
