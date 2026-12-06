<?php

declare(strict_types=1);

/**
 * Slajd – match expression
 *
 * Opcjonalnie: php "PHP-prezentacja/06-match-expression/przyklady.php"
 */

// ------------------------------------------------------------
// match (PHP 8.0) vs switch
// ------------------------------------------------------------
// match to wyrażenie: zwraca wartość (możesz przypisać do zmiennej).
// Porównuje ściśle (===), nie luźno jak klasyczny switch (==).
// Nie ma „przepadania” (fall-through) między gałęziami –
// każdy arm kończy się po dopasowaniu.
// Kilka wartości w jednej gałęzi: 200, 201 => ...


$status = 200;

$label = match ($status) {
    200, 201 => 'OK', // Zadziała
    404 => 'Nie znaleziono',
    500 => 'Błąd serwera',
    default => 'Inny status',
};

$label404 = match (404) {
    200, 201 => 'OK',
    404 => 'Nie znaleziono', // Zadziała
    500 => 'Błąd serwera',
    default => 'Inny status',
};


// Bez default i bez dopasowania → UnhandledMatchError.
// Dlatego przy otwartym zbiorze wartości zawsze dodawaj default
// albo świadomie łap wyjątek (np. w walidacji statusów).

try {
    match (999) {
        200 => 'OK',
        404 => 'Nie znaleziono',
        500 => 'Błąd serwera',
    };
} catch (UnhandledMatchError) {
    // Nie zadziała bez default – tu łapiemy błąd celowo
}


// ------------------------------------------------------------
// To samo wcześniej – switch (przed PHP 8.0 / bez match)
// ------------------------------------------------------------
// switch to instrukcja, nie wyrażenie – wynik zwykle przez przypisanie.
// Porównanie luźne (==): case '200' złapie też int 200.
// Trzeba pamiętać o break – bez niego „przepada” do kolejnych case.
// default jest opcjonalny; brak dopasowania ≠ wyjątek (w przeciwieństwie do match).

switch ($status) {
    case 200:
    case 201:
        $labelSwitch = 'OK'; // Zadziała
        break;
    case 404:
        $labelSwitch = 'Nie znaleziono';
        break;
    case 500:
        $labelSwitch = 'Błąd serwera';
        break;
    default:
        $labelSwitch = 'Inny status';
}