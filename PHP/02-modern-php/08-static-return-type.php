<?php

declare(strict_types=1);

/**
 * TEMAT: static jako typ zwracany – późne wiązanie statyczne
 *
 * Minimalna wersja: PHP 8.0
 *
 * DEFINICJA:
 * static w miejscu typu zwracanego oznacza „klasę, na której metodę
 * rzeczywiście wywołano”, a nie klasę, w której metodę napisano.
 * To część mechanizmu Late Static Binding, czyli późnego wiązania
 * statycznego: decyzja o klasie zapada w czasie wywołania.
 *
 * JAK TO DZIAŁA:
 * self oznacza klasę, w której zapisano metodę. parent oznacza klasę
 * bazową. static oznacza klasę wywołania. new static() tworzy obiekt
 * tej ostatniej. Dzięki typowi zwracanemu static narzędzia wiedzą,
 * że Invoice::titled() zwraca Invoice, a nie ogólną klasę bazową.
 *
 * KIEDY UŻYWAMY:
 * W metodach wytwórczych i metodach „with”, które zwracają obiekt
 * tej samej klasy, na której je wywołano. W klasach przeznaczonych
 * do rozszerzania, gdy wynik ma zachować typ podklasy.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy metoda zawsze zwraca dokładnie jedną, znaną klasę – wtedy
 * nazwana klasa jest uczciwszym kontraktem niż static. Nie używamy
 * static po to, by ukryć hierarchię, której i tak nie chcemy rozszerzać.
 * Klasa final zwykle nie potrzebuje tego mechanizmu.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Budowniczy zapytań i fluent API modeli zwracają static albo $this,
 * żeby po wywołaniu na własnej podklasie modelu wynik nadal był tą
 * podklasą. Własne metody wytwórcze w modelach aplikacji powtarzają
 * ten sam schemat.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.static
 */

echo '=== TEMAT: static return type ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

class DocumentWithSelf
{
    public function __construct(public readonly string $title)
    {
    }

    /**
     * self jest związane z DocumentWithSelf na etapie pisania metody.
     * Wywołanie na podklasie i tak zwróci obiekt klasy bazowej.
     * To nie jest błąd składni. To zbyt wąskie wiązanie względem intencji
     * „stwórz dokument takiego typu, jak klasa wywołania”.
     */
    public static function titled(string $title): self
    {
        return new self($title);
    }
}

class InvoiceWithSelf extends DocumentWithSelf
{
}

$lostSubclass = InvoiceWithSelf::titled('FV/1');
echo 'ANTYPRZYKŁAD self zwraca: ' . $lostSubclass::class . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

class Document
{
    public function __construct(public readonly string $title)
    {
    }

    public static function titled(string $title): static
    {
        return new static($title);
    }
}

class Invoice extends Document
{
}

$invoice = Invoice::titled('FV/2');
$document = Document::titled('Notatka');

echo 'POPRAWNY PRZYKŁAD Invoice::titled zwraca: ' . $invoice::class . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD Document::titled zwraca: ' . $document::class . PHP_EOL;
echo 'Tytuł faktury: ' . $invoice->title . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD self zwraca: DocumentWithSelf
POPRAWNY PRZYKŁAD Invoice::titled zwraca: Invoice
POPRAWNY PRZYKŁAD Document::titled zwraca: Document
Tytuł faktury: FV/2
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Typ zwracany static zachowuje klasę wywołania. self zatrzymuje klasę,
 * w której metodę napisano. Stosujemy static w metodach wytwórczych
 * hierarchii, którą świadomie otwieramy na rozszerzanie.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.late-static-bindings.php
 */
