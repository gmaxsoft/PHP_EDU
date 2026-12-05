<?php

declare(strict_types=1);

/**
 * TEMAT: Klasy i obiekty
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Klasa jest opisem: wymienia stan (właściwości) i zachowanie (metody).
 * Obiekt jest konkretnym bytem utworzonym na podstawie tej klasy.
 * Instancja to inna nazwa takiego obiektu. Operator new tworzy instancję
 * i wywołuje konstruktor. Wewnątrz metody $this wskazuje obiekt, na którym
 * metodę wywołano.
 *
 * JAK TO DZIAŁA:
 * Jedna klasa może mieć wiele obiektów. Zmiana stanu jednego nie zmienia
 * drugiego, dopóki same nie współdzielą referencji. Klasa nie zajmuje
 * miejsca „w magazynie”; obiekt już tak. Metoda bez obiektu, czyli statyczna,
 * nie ma $this i jest omówiona w osobnej lekcji.
 *
 * KIEDY UŻYWAMY:
 * Gdy dane i reguły, które je zmieniają, tworzą razem pojęcie z dziedziny:
 * produkt, zamówienie, adres. Klasa nazywa to pojęcie, obiekt jest jego
 * wystąpieniem w konkretnym przebiegu programu.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie tworzymy klasy dla każdej funkcji. Skrypt, który raz przekształca
 * plik, może zostać procedurą. Klasa bez stanu i bez reguły, będąca tylko
 * workiem luźno związanych funkcji, zwykle utrudnia czytanie.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kontroler, model, żądanie formularza, zadanie w kolejce i powiadomienie
 * są klasami. Framework tworzy ich obiekty i woła metody. Bez rozróżnienia
 * klasy i obiektu trudno zrozumieć, czemu dwa żądania HTTP dostają dwa
 * obiekty kontrolera albo współdzielą jedną usługę.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */

echo '=== TEMAT: klasy i obiekty ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$productName = 'Klawiatura';
$productStock = 5;

function badDecrease(int &$stock, int $quantity): void
{
    $stock -= $quantity;
}

badDecrease($productStock, 2);
echo 'ANTYPRZYKŁAD: nazwa i stan żyją osobno, więc łatwo zmienić stan nie tego produktu: ' . $productStock . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class CatalogProduct
{
    public function __construct(
        public readonly string $name,
        private int $stock,
    ) {
    }

    public function stock(): int
    {
        return $this->stock;
    }

    public function decrease(int $quantity): void
    {
        $this->stock -= $quantity;
    }
}

$keyboard = new CatalogProduct('Klawiatura', 5);
$mouse = new CatalogProduct('Mysz', 5);
$keyboard->decrease(2);

echo 'Obiekt klawiatury, stan: ' . $keyboard->stock() . PHP_EOL;
echo 'Osobna instancja myszy, stan: ' . $mouse->stock() . PHP_EOL;
echo 'Klasa jest wspólna: ' . $keyboard::class . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD: nazwa i stan żyją osobno, więc łatwo zmienić stan nie tego produktu: 3
Obiekt klawiatury, stan: 3
Osobna instancja myszy, stan: 5
Klasa jest wspólna: CatalogProduct
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Klasa opisuje, obiekt istnieje. new tworzy instancję, $this wskazuje
 * bieżący obiekt. Dwa obiekty tej samej klasy mają osobny stan.
 * OOP (Object-Oriented Programming – programowanie obiektowe) zaczyna się
 * od tego rozróżnienia, a nie od dziedziczenia.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */
