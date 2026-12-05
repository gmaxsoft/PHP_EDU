<?php

declare(strict_types=1);

/**
 * TEMAT: Atrybut #[\Deprecated]
 *
 * Minimalna wersja: PHP 8.4
 *
 * DEFINICJA:
 * Atrybut #[\Deprecated] oznacza funkcję, metodę albo stałą klasową
 * jako przestarzałą. Wywołanie takiego elementu zgłasza E_USER_DEPRECATED,
 * czyli ostrzeżenie użytkownika o przestarzałym API, razem z komunikatem
 * i wersją, od której element jest przestarzały.
 *
 * JAK TO DZIAŁA:
 * Konstruktor przyjmuje komunikat i informację „od kiedy”. Sam atrybut
 * nie usuwa funkcji i nie zmienia jej wyniku. Daje sygnał przy użyciu.
 * W tym przykładzie przechwytujemy ostrzeżenie, żeby demonstracja była
 * powtarzalna i nie kończyła się nieobsłużonym komunikatem interpretera.
 * W prawdziwej aplikacji takie ostrzeżenie powinno trafić do dziennika,
 * a wywołanie – zostać zastąpione nowym API.
 *
 * KIEDY UŻYWAMY:
 * Gdy zostawiamy starą metodę na czas migracji i chcemy, żeby każde
 * jej użycie było widoczne. Komunikat powinien wskazywać następcę.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie oznaczamy metody jako przestarzałej bez następcy i bez powodu.
 * Nie używamy atrybutu zamiast usunięcia kodu, który nie ma już żadnych
 * wywołań. Ostrzeżenie nie jest mechanizmem uprawnień ani walidacji.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Kolejne wersje frameworka oznaczają przestarzałe metody w podobny,
 * widoczny sposób. Własne pakiety aplikacji mogą robić to samo atrybutem
 * języka, zamiast polegać wyłącznie na komentarzu @deprecated, którego
 * interpreter nie sprawdza.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/class.deprecated.php
 */

echo '=== TEMAT: #[Deprecated] ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

final class SilentLegacy
{
    /**
     * @deprecated od 2.0 użyj currentLabel()
     */
    public function oldLabel(): string
    {
        return 'stara etykieta';
    }
}

echo 'ANTYPRZYKŁAD: komentarz @deprecated nie zatrzymuje wywołania i nic nie ostrzega.' . PHP_EOL;
echo (new SilentLegacy())->oldLabel() . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

final class ReportLabels
{
    #[\Deprecated(
        message: 'użyj ReportLabels::currentLabel()',
        since: '2.0',
    )]
    public function oldLabel(): string
    {
        return $this->currentLabel();
    }

    public function currentLabel(): string
    {
        return 'bieżąca etykieta';
    }
}

set_error_handler(
    static function (int $severity, string $message): bool {
        if ($severity === E_USER_DEPRECATED) {
            echo 'Oczekiwane ostrzeżenie: ' . $message . PHP_EOL;

            return true;
        }

        return false;
    },
);

$labels = new ReportLabels();
echo 'Wynik starej metody, która deleguje do nowej: ' . $labels->oldLabel() . PHP_EOL;
echo 'Bezpośrednio: ' . $labels->currentLabel() . PHP_EOL;

restore_error_handler();

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Komentarz @deprecated niczego nie wypisuje przy wywołaniu.
 * Atrybut #[\Deprecated] powoduje złapane ostrzeżenie E_USER_DEPRECATED
 * z komunikatem o następniku, a metoda nadal zwraca bieżącą etykietę.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * #[\Deprecated] zamienia umowę „prosimy nie używać” w ostrzeżenie
 * widoczne w czasie działania. Nie kasuje metody. Następca powinien
 * być nazwany w komunikacie, a wywołania – przeniesione, zanim API zniknie.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/class.deprecated.php
 */
