<?php

declare(strict_types=1);

/**
 * TEMAT: Enumy czyste – pure enums
 *
 * Minimalna wersja: PHP 8.1
 *
 * DEFINICJA:
 * Enum jest zamkniętym zbiorem przypadków. Czysty enum (pure enum) nie ma
 * wartości skalarnej przypiętej do przypadku. Przypadek jest obiektem
 * tego enumu, jednym na cały proces: UserRole::Admin === UserRole::Admin.
 *
 * JAK TO DZIAŁA:
 * cases() zwraca listę wszystkich przypadków. Metoda enumu może użyć match,
 * żeby każdemu przypadkowi przypisać zachowanie. Pominięcie przypadku
 * w match bez default kończy się błędem, więc nowa rola nie przechodzi
 * niezauważona. Enum może być typem parametru. Nie da się utworzyć
 * „roli spoza listy” napisem.
 *
 * KIEDY UŻYWAMY:
 * Gdy zbiór jest znany w kodzie i nie pochodzi z edytowalnej tabeli słownikowej.
 * Role, stany procesu i typy kanału, które zmieniają się razem z wdrożeniem,
 * są dobrymi kandydatami.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy listę dopisuje administrator w bazie bez zmiany kodu. Enum wymaga
 * zmiany programu. Nie używamy go też jako worka na każdą stałą tekstową
 * aplikacji: pojedyncza stała bywa prostsza niż enum o jednym przypadku.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Rola użytkownika i status procesu w kodzie domenowym mogą być enumem.
 * Framework potrafi rzutować enum na atrybut modelu, gdy przypadek ma wartość
 * skalarną. Czysty enum zostaje w kodzie, który nie musi zapisywać napisu.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.enumerations.php
 */

echo '=== TEMAT: pure enums ===' . PHP_EOL;

enum UserRole
{
    case Admin;
    case Clerk;
    case Customer;

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'administrator',
            self::Clerk => 'obsługa',
            self::Customer => 'klient',
        };
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badGrant(string $role): string
{
    if ($role === 'admin') {
        return 'pełny dostęp';
    }

    return 'brak dostępu';
}

echo 'ANTYPRZYKŁAD magic string: ' . badGrant('Admin') . PHP_EOL;
echo 'Literówka i inna wielkość liter przechodzą jako zwykły brak dostępu, bez sygnału błędu.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function grant(UserRole $role): string
{
    return match ($role) {
        UserRole::Admin => 'pełny dostęp',
        UserRole::Clerk, UserRole::Customer => 'dostęp ograniczony',
    };
}

echo 'Liczba ról: ' . count(UserRole::cases()) . PHP_EOL;
echo 'Etykieta: ' . UserRole::Clerk->label() . PHP_EOL;
echo 'Uprawnienie: ' . grant(UserRole::Admin) . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD magic string: brak dostępu
Literówka i inna wielkość liter przechodzą jako zwykły brak dostępu, bez sygnału błędu.
Liczba ról: 3
Etykieta: obsługa
Uprawnienie: pełny dostęp
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Czysty enum zamyka listę przypadków w kodzie. Magic string przyjmuje
 * każdy napis. Metoda i match pilnują, żeby nowy przypadek dostał własne
 * zachowanie. Lista edytowana w bazie nie jest enumem.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.enumerations.php
 */
