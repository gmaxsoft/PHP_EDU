<?php

// 1. Klasa bazowa
class Pojazd {
    // Zwraca "self" -> zawsze oczekuje instancji klasy Pojazd (lub potomnej w runtime, ale dla typowania to Pojazd)
    public static function utworzPrzezSelf(): self {
        return new self(); // Zawsze utworzy nowy Pojazd!
    }

    // Zwraca "static" -> tworzy i zwraca dokładnie tę klasę, na której wywołano metodę
    public static function utworzPrzezStatic(): static {
        return new static(); // Utworzy klasę, na której wywołano metodę!
    }

    // Przykład z metodą niestatyczną (Fluent Interface)
    public function ustawKolorSelf(): self {
        return $this;
    }

    public function ustawKolorStatic(): static {
        return $this;
    }
}

// 2. Klasa dziedzicząca
class Samochod extends Pojazd {
    public function otworzBagaznik(): string {
        return "Bagażnik otwarty!";
    }
}

echo "--- TEST 1: Metody wytwórcze (new self vs new static) ---\n";

$auto1 = Samochod::utworzPrzezSelf();
$auto2 = Samochod::utworzPrzezStatic();

echo "utworzPrzezSelf() zwróciło klasę:   " . get_class($auto1) . "\n"; // Wypisze: Pojazd
echo "utworzPrzezStatic() zwróciło klasę: " . get_class($auto2) . "\n"; // Wypisze: Samochod


echo "\n--- TEST 2: Wywołanie metody z klasy potomnej ---\n";

// To zadziała bez problemu, bo $auto2 to faktycznie Samochod:
echo $auto2->otworzBagaznik() . "\n";

// Poniższa linia rzuci BŁĄD KRYTYCZNY (Call to undefined method Pojazd::otworzBagaznik),
// ponieważ $auto1 jest obiektem klasy bazowej Pojazd, a nie Samochod!
// Odkomentuj poniższą linię, aby zobaczyć błąd:
//echo $auto1->otworzBagaznik() . "\n";


echo "\n--- TEST 3: Wymuszenie błędu typu (TypeError) ---\n";

class ZepsutyPojazd extends Pojazd {
    // Nadpisujemy metodę, ale celowo zwracamy obiekt klasy bazowej zamiast ZepsutyPojazd
    public static function utworzPrzezStatic(): static {
        return new Pojazd(); // BŁĄD! Typ ": static" wymaga zwrotu ZepsutyPojazd!
    }
}

try {
    $zepsute = ZepsutyPojazd::utworzPrzezStatic();
} catch (TypeError $e) {
    echo "Złapano oczekiwany błąd TypeError:\n" . $e->getMessage() . "\n";
}
