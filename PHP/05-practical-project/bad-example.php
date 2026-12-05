<?php

declare(strict_types=1);

/**
 * TEMAT: Antyprzykład procesu zamówienia
 *
 * Minimalna wersja: PHP 8.3
 *
 * ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
 *
 * Poniższy kod jest technicznie poprawny: uruchamia się, liczy kwotę
 * i wypisuje wynik. Problemem nie jest sam styl proceduralny.
 * Procedura wystarcza do krótkiego skryptu o jednym przebiegu.
 *
 * Ten przypadek jest już procesem biznesowym: cena, stan, płatność,
 * status i powiadomienie. Wtedy jeden worek zmiennych i funkcji
 * zaczyna ukrywać reguły, powielać je i uniemożliwia podmianę
 * płatności albo magazynu bez edycji tej samej funkcji.
 *
 * KATEGORIE PROBLEMÓW:
 * - nadmierna liczba odpowiedzialności (architektura),
 * - magic strings, czyli znaczące napisy rozrzucone po kodzie,
 * - brak modelu, który broni niepoprawnego stanu,
 * - silne powiązanie z jednym sposobem płatności i wypisywania,
 * - trudny test, bo wynik powstaje przez echo i globalną tablicę.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Framework nie naprawi modelu, którego reguły żyją w jednym skrypcie.
 * Kontroler, który sam liczy ceny, woła operatora płatności i składa SQL
 * (Structured Query Language – język zapytań), powiela ten sam problem
 * wewnątrz klasy.
 */

echo '=== ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ ===' . PHP_EOL;

/**
 * Globalny worek zastępuje repozytorium i katalog.
 * Każdy fragment programu może go zmienić w dowolnej chwili.
 *
 * @var array<string, mixed>
 */
$storage = [
    'products' => [],
    'orders' => [],
];

/**
 * Jedna funkcja waliduje, liczy, „płaci”, zapisuje i drukuje.
 * Parametry bez typów przyjmują dowolną wartość, a funkcja
 * dopiero w środku zgaduje, co dostała.
 *
 * @param mixed $productName
 * @param mixed $priceZl
 * @param mixed $quantity
 * @param mixed $email
 * @param mixed $failPayment
 */
function badCheckout($productName, $priceZl, $quantity, $email, $failPayment): void
{
    global $storage;

    $storage['products'][$productName] = [
        'price' => $priceZl,
        'stock' => 5,
        'sku' => 'cokolwiek',
    ];

    $total = $priceZl * $quantity;
    $status = 'awaiting_payment';

    if ($failPayment) {
        $status = 'failed';
        echo '[mail] ' . $email . ' platnosc nie wyszla' . PHP_EOL;
    } else {
        $status = 'paid';
        $storage['products'][$productName]['stock'] -= $quantity;
        echo '[mail] ' . $email . ' zaplacone ' . $total . PHP_EOL;
    }

    $storage['orders'][] = [
        'email' => $email,
        'status' => $status,
        'total' => $total,
    ];

    echo 'status=' . $status . ' total=' . $total . PHP_EOL;
}

badCheckout('Klawiatura', 299.99, 2, 'anna@example.com', false);
badCheckout('Klawiatura', -10, 100, 'to-nie-jest-email', false);

echo PHP_EOL . 'Co właśnie poszło źle, mimo że program się nie wywrócił:' . PHP_EOL;
echo '- cena -10 i ilość 100 zostały przyjęte, bo nic nie broni stanu;' . PHP_EOL;
echo '- 299.99 jest typu float, więc grosze potrafią „pływać” przy dalszych działaniach;' . PHP_EOL;
echo '- napisy paid i failed nie mają wspólnego katalogu dozwolonych wartości;' . PHP_EOL;
echo '- drugi przebieg nadpisuje produkt w globalnej tablicy;' . PHP_EOL;
echo '- nie da się podstawić innej płatności bez edycji badCheckout();' . PHP_EOL;
echo '- wynik testu trzeba czytać z wypisanego tekstu, a nie z obiektu.' . PHP_EOL;
echo 'Kod proceduralny nie jest błędem. Błędem jest tu niedopasowanie' . PHP_EOL;
echo 'tej formy do złożoności reguł zamówienia.' . PHP_EOL;
