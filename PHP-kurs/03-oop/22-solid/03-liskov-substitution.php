<?php

declare(strict_types=1);

/**
 * TEMAT: Liskov Substitution Principle – zasada podstawienia Liskov
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Tam, gdzie oczekiwany jest typ bazowy, musi dać się podstawić obiekt
 * typu pochodnego bez zmiany poprawności programu. Potomek nie zaostrza
 * obietnicy rodzica: nie odrzuca argumentów, które rodzic przyjmował,
 * i nie osłabia wyniku, na którym wywołujący polega.
 *
 * JAK TO DZIAŁA:
 * Jeśli prostokąt pozwala niezależnie ustawić szerokość i wysokość,
 * kwadrat dziedziczący po nim i ustawiający obie krawędzie naraz łamie
 * wywołującego, który zmienił tylko szerokość i oczekuje stałej wysokości.
 * Typ się zgadza, a zachowanie już nie. To błąd kontraktu behawioralnego.
 *
 * KIEDY UŻYWAMY:
 * Przy każdym extends i implements. Zasada jest sprawdzianem, czy relacja
 * IS-A jest prawdziwa w zachowaniu, a nie tylko w nazwie.
 *
 * KIEDY NIE UŻYWAMY DZIEDZICZENIA:
 * Gdy potomek musiałby rzucać wyjątek na część legalnych wywołań rodzica
 * albo ignorować część jego stanu. Wtedy to nie jest podtyp. Osobne typy
 * albo kompozycja są uczciwsze.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Własny model podstawiony tam, gdzie framework oczekuje modelu, musi
 * zachować znaczenie metod takich jak zapis czy odczyt klucza. Atrapa
 * w teście też jest podtypem: jeśli kontrakt obiecuje wysłanie, atrapa
 * może nic nie wysłać na zewnątrz, ale nie może udawać sukcesu w sposób,
 * który test bierze za prawdziwą wysyłkę, gdy właśnie to sprawdza.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.inheritance.php
 */

echo '=== TEMAT: liskov substitution ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class Rectangle
{
    public function __construct(protected int $width, protected int $height)
    {
    }

    public function setWidth(int $width): void
    {
        $this->width = $width;
    }

    public function area(): int
    {
        return $this->width * $this->height;
    }
}

class Square extends Rectangle
{
    public function setWidth(int $width): void
    {
        $this->width = $width;
        $this->height = $width;
    }
}

function widen(Rectangle $shape): int
{
    $shape->setWidth(5);

    return $shape->area();
}

echo 'Prostokąt 2x4 po szerokości 5 ma pole ' . widen(new Rectangle(2, 4)) . '.' . PHP_EOL;
echo 'ANTYPRZYKŁAD: kwadrat podstawiony jako prostokąt ma pole ' . widen(new Square(2, 4)) . '.' . PHP_EOL;
echo 'Wywołujący nie może ufać, że wysokość została na miejscu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class Box
{
    public function __construct(public int $width, public int $height)
    {
    }

    public function withWidth(int $width): self
    {
        return new self($width, $this->height);
    }

    public function area(): int
    {
        return $this->width * $this->height;
    }
}

$box = new Box(2, 4);
echo 'POPRAWNY PRZYKŁAD: nowa szerokość nie zmienia poprzedniego obiektu, pole '
    . $box->withWidth(5)->area() . ', pierwotne ' . $box->area() . PHP_EOL;
echo 'Kwadrat, jeśli jest potrzebny, jest osobnym pojęciem, a nie cichą zmianą prostokąta.' . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
Prostokąt 2x4 po szerokości 5 ma pole 20.
ANTYPRZYKŁAD: kwadrat podstawiony jako prostokąt ma pole 25.
Wywołujący nie może ufać, że wysokość została na miejscu.
POPRAWNY PRZYKŁAD: nowa szerokość nie zmienia poprzedniego obiektu, pole 20, pierwotne 8
Kwadrat, jeśli jest potrzebny, jest osobnym pojęciem, a nie cichą zmianą prostokąta.
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Podtyp ma dać się podstawić bez niespodzianki w zachowaniu. Wspólna nazwa
 * metody nie wystarcza. Jeśli specjalizacja musi złamać obietnicę, to nie jest
 * podtyp i nie powinna dziedziczyć.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.inheritance.php
 */
