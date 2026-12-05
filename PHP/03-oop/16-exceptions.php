<?php

declare(strict_types=1);

/**
 * TEMAT: Wyjątki
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Wyjątek jest obiektem opisującym przerwanie zwykłego przebiegu.
 * Throwable jest wspólnym interfejsem. Exception oznacza sytuację, którą
 * aplikacja może świadomie obsłużyć. Error oznacza poważniejszy błąd
 * silnika albo naruszenie kontraktu języka, na przykład TypeError.
 * RuntimeException i InvalidArgumentException są gotowymi specjalizacjami
 * z biblioteki standardowej.
 *
 * JAK TO DZIAŁA:
 * throw zgłasza obiekt. Stos wywołań jest zwijany, dopóki jakiś try
 * nie złapie typu pasującego do catch. finally wykonuje się i wtedy,
 * gdy wyjątek złapano, i wtedy, gdy poleciał dalej. Niezłapany Throwable
 * kończy program. Złapanie Exception nie łapie Error. Kolejność catch
 * ma znaczenie: typ bardziej szczegółowy musi być wcześniejszy.
 *
 * KIEDY UŻYWAMY:
 * Gdy operacja nie może dotrzymać obietnicy: brak wymaganego produktu
 * w trakcie składania zamówienia, odrzucona płatność, zły argument.
 * Wyjątek niesie powód i zmusza wywołującego, żeby go nie przeoczył.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie sterujemy zwykłą pętlą przez throw i catch. Nie używamy wyjątku
 * jako wartości „nie znaleziono” w wyszukiwaniu, które z założenia
 * często nic nie znajduje – tam uczciwy bywa null albo pusty wynik.
 * Zwrócenie false z predykatu „czy jest na stanie” nie jest błędem projektu.
 * Zwrócenie false z operacji „pobierz płatność”, gdy powodów porażki
 * jest kilka, już gubi informację.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Wyjątki aplikacji zamieniają się na odpowiedzi HTTP w warstwie obsługi
 * wyjątków. Kontroler rzadko łapie wszystko. Łapie to, na co ma konkretną
 * reakcję, a resztę zostawia wyżej. Pusty catch w kontrolerze ukrywa awarię
 * tak samo jak w czystym PHP.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.exceptions.php
 */

echo '=== TEMAT: wyjątki ===' . PHP_EOL;

function loadRequired(string $id): string
{
    if ($id === '') {
        throw new InvalidArgumentException('Identyfikator jest wymagany.');
    }

    if ($id === 'missing') {
        throw new RuntimeException('Wymagany rekord nie istnieje.');
    }

    return 'rekord:' . $id;
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badLoad(string $id): string|false
{
    if ($id === '') {
        return false;
    }

    return 'rekord:' . $id;
}

echo 'ANTYPRZYKŁAD false zlewa pusty identyfikator z innymi możliwymi porażkami: '
    . var_export(badLoad(''), true) . PHP_EOL;

try {
    throw new RuntimeException('szczegóły połączenia: host=db.internal user=app');
} catch (RuntimeException $exception) {
    echo 'ANTYPRZYKŁAD: surowy komunikat techniczny nie powinien iść do użytkownika.' . PHP_EOL;
    echo 'Do dziennika trafiłby: ' . $exception->getMessage() . PHP_EOL;
}

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function isPositiveStock(int $stock): bool
{
    return $stock > 0;
}

echo 'Predykat może uczciwie zwrócić false: ' . (isPositiveStock(0) ? 'tak' : 'nie') . PHP_EOL;

try {
    $loaded = loadRequired('ORD-1');
    echo 'Załadowano ' . $loaded . PHP_EOL;
    loadRequired('missing');
} catch (InvalidArgumentException $exception) {
    echo 'Zły argument: ' . $exception->getMessage() . PHP_EOL;
} catch (RuntimeException) {
    echo 'Dla użytkownika: nie udało się wczytać danych zamówienia.' . PHP_EOL;
} finally {
    echo 'finally wykonuje się po sukcesie albo po złapanym wyjątku tej próby.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * false z predykatu stanu jest poprawne. false zamiast powodu nieudanego
 * wczytania zlewa różne sytuacje. Złapany RuntimeException daje użytkownikowi
 * komunikat ogólny, a szczegół zostaje w komunikacie przeznaczonym do dziennika.
 * finally wypisuje się na końcu pokazanej próby.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * throw przerywa obietnicę funkcji. catch reaguje na konkretny typ.
 * finally sprząta niezależnie od wyniku. Predykat może zwracać false.
 * Operacja, która ma się udać, a ma kilka powodów porażki, lepiej opisuje wyjątkiem
 * niż jedną wartością false. Użytkownik dostaje komunikat ogólny, dziennik – szczegół.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.exceptions.php
 */
