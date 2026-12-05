<?php

declare(strict_types=1);

/**
 * TEMAT: Value Objects – obiekty wartości
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Obiekt wartości opisuje wielkość przez swoje dane, a nie przez tożsamość.
 * Dwa adresy e-mail o tym samym tekście są tym samym adresem. Encja,
 * na przykład zamówienie, ma tożsamość: dwa zamówienia o tej samej treści
 * nadal są różnymi zamówieniami, jeśli mają różne identyfikatory.
 * DTO (Data Transfer Object – obiekt transferu danych) przenosi dane przez
 * granicę i zwykle nie broni reguł ani nie definiuje równości dziedzinowej.
 * Zwykła wartość skalarna, na przykład goły string, nie ma gdzie zamknąć formatu.
 *
 * JAK TO DZIAŁA:
 * Obiekt wartości jest niemutowalny. Reguła jest w konstruktorze, więc dalej
 * w programie nie sprawdzamy jej drugi raz. Równość porównuje składniki.
 * Operacja zwraca nowy obiekt. Pieniądze trzymamy jako int w najmniejszej
 * jednostce waluty oraz kod waluty. float odpada, bo ułamki dziesiętne
 * nie mają dokładnej reprezentacji binarnej.
 *
 * KIEDY UŻYWAMY:
 * Gdy ta sama reguła formatu albo jednostki wraca w wielu miejscach:
 * e-mail, kwota, SKU (Stock Keeping Unit – jednostka magazynowa).
 * Gdy pomylenie dwóch napisów, na przykład identyfikatora i adresu,
 * ma być widoczne w typie.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie robimy obiektu wartości z każdej liczby. Ilość sztuk na pozycji
 * często zostaje int, jeśli nie ma własnej jednostki i reguł poza „dodatnia”,
 * a tę pilnuje zamówienie. Nie używamy obiektu wartości tam, gdzie potrzebna
 * jest tożsamość i cykl życia encji.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Rzutowania modeli i pola formularzy mogą tworzyć obiekty wartości na
 * granicy zapisu. Encją pozostaje model z kluczem. DTO odpowiedzi API
 * może być readonly i nie musi mieć równości dziedzinowej. Obiekty
 * z katalogu src/ValueObjects są wersją użytą w projekcie praktycznym.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */

echo '=== TEMAT: value objects ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badPay(string $email, float $amount): string
{
    return $email . ' ' . $amount;
}

echo 'ANTYPRZYKŁAD: ' . badPay('nie-email', 0.1 + 0.2) . PHP_EOL;
echo 'String i float nie bronią formatu ani groszy. To słaby model, nie błąd składni.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final readonly class EmailAddress
{
    public string $value;

    public function __construct(string $value)
    {
        $normalized = trim($value);
        if (filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Niepoprawny adres e-mail.');
        }

        $this->value = $normalized;
    }

    public function equals(self $other): bool
    {
        return strcasecmp($this->value, $other->value) === 0;
    }
}

final readonly class Money
{
    public function __construct(public int $amount, public string $currency)
    {
        if ($this->amount < 0 || preg_match('/^[A-Z]{3}$/', $this->currency) !== 1) {
            throw new InvalidArgumentException('Kwota albo waluta jest niepoprawna.');
        }
    }

    public function add(self $other): self
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException('Różne waluty.');
        }

        return new self($this->amount + $other->amount, $this->currency);
    }

    public function equals(self $other): bool
    {
        return $this->amount === $other->amount && $this->currency === $other->currency;
    }
}

final readonly class ProductSku
{
    public function __construct(public string $value)
    {
        if (preg_match('/^[A-Z0-9]+(?:-[A-Z0-9]+)*$/', $this->value) !== 1) {
            throw new InvalidArgumentException('Niepoprawne SKU.');
        }
    }
}

final readonly class PriceDto
{
    public function __construct(public int $amount, public string $currency)
    {
    }
}

$first = new EmailAddress(' Anna@Example.com ');
$second = new EmailAddress('anna@example.com');
$price = (new Money(1000, 'PLN'))->add(new Money(250, 'PLN'));
$sku = new ProductSku('KEY-MECH01');

echo 'Adresy są równe jako wartości: ' . ($first->equals($second) ? 'tak' : 'nie') . PHP_EOL;
echo 'Kwota: ' . $price->amount . ' ' . $price->currency . PHP_EOL;
echo 'SKU: ' . $sku->value . PHP_EOL;
echo 'DTO przenosi dane bez reguły równości: ' . (new PriceDto(1000, 'PLN'))->amount . PHP_EOL;

try {
    new Money(100, 'PLN')->add(new Money(100, 'EUR'));
} catch (InvalidArgumentException) {
    echo 'Obiekt wartości nie dodaje różnych walut po cichu.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Dwa adresy o tej samej treści są równe mimo różnicy wielkości liter i spacji.
 * Suma groszy wynosi 1250 PLN. Dodanie euro jest odrzucone.
 * DTO tylko przenosi liczby i nie jest w tym przykładzie pilnowane tak jak Money.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Obiekt wartości nie ma tożsamości, jest niemutowalny i zamyka regułę.
 * Encja ma identyfikator i cykl życia. DTO przenosi dane. Skalar nie ma
 * gdzie schować formatu. Pieniądze zapisujemy jako int najmniejszej jednostki
 * oraz kod waluty, nie jako float.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.basic.php
 */
