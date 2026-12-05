<?php

declare(strict_types=1);

/**
 * TEMAT: PSR-12 – Extended Coding Style
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * PSR-12 rozszerza PSR-1 o układ kodu: wcięcia czterema spacjami,
 * klamry klas i metod w nowej linii, spacja po słowach kluczowych
 * sterujących, jedna instrukcja na linię, ograniczenie długości linii
 * tak, by dało się ją czytać, oraz przewidywalny układ use, extends
 * i list argumentów. To nadal rekomendacja PHP-FIG
 * (PHP Framework Interoperability Group).
 *
 * JAK TO DZIAŁA:
 * Styl nie zmienia wyniku programu. Zmienia koszt czytania różnic w kodzie.
 * Gdy dwa zespoły formatują tak samo, recenzja dotyczy zachowania, a nie
 * miejsca klamry. Narzędzia potrafią ten układ wymusić, ale w tym projekcie
 * nie dodajemy do tego osobnej zależności: przykłady są napisane ręcznie
 * według tych reguł.
 *
 * KIEDY UŻYWAMY:
 * W kodzie wspólnym: aplikacja, biblioteka, zadanie zespołowe. Spójność
 * jest ważniejsza niż prywatna preferencja klamry w tej samej linii.
 *
 * KIEDY NIE UŻYWAMY JAKO CELU:
 * Nie formatujemy kodu, którego nie zmieniamy, tylko po to, by „przy okazji”
 * poprawić styl w obcym fragmencie. Taki diff zasłania właściwą zmianę.
 * PSR-12 nie rozstrzyga nazw dziedzinowych ani podziału na klasy.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Framework i jego szkielet są formatowane według PSR-12. Kod aplikacji
 * w app/ czyta się tym samym rytmem co kod frameworka, dlatego granica
 * między „nasze” i „cudze” nie przebiega po układzie klamer.
 *
 * Dokumentacja:
 * https://www.php-fig.org/psr/psr-12/
 */

echo '=== TEMAT: PSR-12 ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function bad_format($value){if($value>0){return $value;}else{return 0;}}

echo 'ANTYPRZYKŁAD działa i zwraca ' . bad_format(3) . ', ale jedna linia miesza warunek, klamry i powrót.' . PHP_EOL;
echo 'To kod poprawny technicznie i trudny w utrzymaniu, a nie błąd składni.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function positiveOrZero(int $value): int
{
    if ($value > 0) {
        return $value;
    }

    return 0;
}

echo 'POPRAWNY PRZYKŁAD: ' . positiveOrZero(3) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD działa i zwraca 3, ale jedna linia miesza warunek, klamry i powrót.
To kod poprawny technicznie i trudny w utrzymaniu, a nie błąd składni.
POPRAWNY PRZYKŁAD: 3
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * PSR-12 ustala układ, nie zachowanie. Spacje, klamry i jedna myśl na linię
 * sprawiają, że różnice w kodzie widać. Narzędzie do formatowania może to
 * pilnować, ale najpierw trzeba wiedzieć, co właściwie ujednolicamy.
 *
 * Dokumentacja:
 * https://www.php-fig.org/psr/psr-12/
 */
