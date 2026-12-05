<?php

declare(strict_types=1);

/**
 * TEMAT: Polimorfizm
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * Polimorfizm oznacza, że różny kod wołamy przez ten sam kontrakt.
 * Wywołujący używa interfejsu albo klasy bazowej i nie sprawdza,
 * która konkretna klasa przyszła. Zachowanie wybiera obiekt.
 *
 * JAK TO DZIAŁA:
 * Metoda send() na NotificationChannel znaczy co innego w poczcie,
 * w wiadomości SMS (Short Message Service – krótka wiadomość tekstowa)
 * i w powiadomieniu push. Kod procesu zamówienia woła send() i nie
 * zawiera instrukcji if dla każdego kanału. Nowa klasa kanału nie wymaga
 * edycji tego procesu, o ile spełnia interfejs.
 *
 * KIEDY UŻYWAMY:
 * Gdy wariantów zachowania jest kilka i przybywa ich niezależnie od
 * procesu, który z nich korzysta: kanały powiadomień, bramki płatności,
 * formaty eksportu.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy wariant jest jeden i drugi jest tylko wyobrażony. Interfejs
 * z jedną implementacją na zawsze bywa zbędną warstwą. Polimorfizm
 * nie zastępuje też danych: status „opłacone” jest wartością, nie klasą,
 * dopóki z tym statusem nie wiąże się wymienne zachowanie.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Sterowniki poczty, kolejek i pamięci podręcznej są polimorficzne.
 * Aplikacja prosi o kontrakt, a konfiguracja wskazuje implementację.
 * Własne kanały powiadomień dokładają klasę, bez przepisywania kodu,
 * który powiadomienie wysyła.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */

echo '=== TEMAT: polimorfizm ===' . PHP_EOL;

interface NotificationChannel
{
    public function send(string $message): string;
}

final class EmailNotificationChannel implements NotificationChannel
{
    public function send(string $message): string
    {
        return 'e-mail: ' . $message;
    }
}

final class SmsNotificationChannel implements NotificationChannel
{
    public function send(string $message): string
    {
        return 'sms: ' . $message;
    }
}

final class PushNotificationChannel implements NotificationChannel
{
    public function send(string $message): string
    {
        return 'push: ' . $message;
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

function badNotify(string $channel, string $message): string
{
    if ($channel === 'email') {
        return 'e-mail: ' . $message;
    }

    if ($channel === 'sms') {
        return 'sms: ' . $message;
    }

    return 'nieznany kanał';
}

echo 'ANTYPRZYKŁAD wymaga edycji funkcji przy każdym nowym kanale: ' . badNotify('sms', 'opłacone') . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

function notify(NotificationChannel $channel, string $message): string
{
    return $channel->send($message);
}

echo 'POPRAWNY PRZYKŁAD e-mail: ' . notify(new EmailNotificationChannel(), 'opłacone') . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD sms: ' . notify(new SmsNotificationChannel(), 'opłacone') . PHP_EOL;
echo 'POPRAWNY PRZYKŁAD push: ' . notify(new PushNotificationChannel(), 'opłacone') . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD wymaga edycji funkcji przy każdym nowym kanale: sms: opłacone
POPRAWNY PRZYKŁAD e-mail: e-mail: opłacone
POPRAWNY PRZYKŁAD sms: sms: opłacone
POPRAWNY PRZYKŁAD push: push: opłacone
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Polimorfizm przenosi różnice zachowania do klas spełniających jeden
 * kontrakt. Proces woła metodę i nie rozgałęzia się po nazwach kanałów.
 * Warto go wprowadzać, gdy wariantów naprawdę przybywa.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.interfaces.php
 */
