# Projekt praktyczny: zamówienie

Mały proces w terminalu: produkt, pozycja, kwota w groszach, symulowana płatność, status, zapis w pamięci i komunikat zamiast prawdziwej poczty. Nie ma bazy, frameworka ani połączenia z operatorem płatności.

## Wariant A – `bad-example.php`

Kod się uruchamia i wypisuje wynik. Jest proceduralnym workiem: globalna tablica, brak typów parametrów, cena w `float`, napisy statusów, jedna funkcja liczy, „płaci” i drukuje. Procedura nie jest tu potępiona jako styl. Jest niedopasowana do reguł, które powinny przeżyć więcej niż jeden przebieg i dać się sprawdzić bez czytania wypisanego tekstu.

## Wariant B – `index.php`

Korzeń kompozycji tworzy katalog, repozytorium, bramkę i powiadomienie, a potem oddaje je do `OrderService`. Usługa zależy od interfejsów z `src/Contracts`. Przebieg:

1. Tworzy produkt z SKU i ceną `Money`.
2. Składa zamówienie dla adresu `EmailAddress`.
3. Dodaje pozycję.
4. Liczy wartość jako sumę groszy.
5. Symuluje płatność (`FakePaymentGateway`).
6. Ustawia status zamówienia i płatności enumem.
7. Zapisuje zamówienie w `InMemoryOrderRepository`.
8. Wypisuje powiadomienie (`EmailNotification`).
9. Osobno pokazuje brak produktu, brak stanu i odrzuconą płatność.

Stan magazynowy schodzi dopiero po przyjęciu płatności. Odrzucenie karty zostawia towar. Szczegół wyjątku płatności nie jest wypisywany jako komunikat dla klienta; klient dostaje zdanie ogólne z powiadomienia.

## Klasy

Implementacje są w `src/`: kontrakty, modele `Product`, `Order`, `OrderItem`, usługi, repozytoria pamięciowe, wyjątki, enumy, atrybut `Route` (użyty w lekcji o atrybutach, nie w tym przebiegu) oraz obiekty wartości.

Dodatkowy kontrakt `ProductCatalogInterface` nie był w najkrótszej liście, bo bez niego wyjątek `ProductNotFoundException` nie miałby uczciwego miejsca. Katalog jest wymianą szczegółu na tym samym poziomie co repozytorium zamówień.

## Jak to wraca w Laravel

| Element tego projektu | Odpowiednik, który często widać w Laravel |
|---|---|
| `Order`, `Product` | Modele Eloquent albo klasy domenowe obok nich. Encja ma klucz. Obiekt wartości może być rzutowaniem atrybutu. |
| `index.php` jako korzeń `new` | Kontener usług i dostawcy (service providers). Kontroler nie składa całego grafu ręcznie. |
| `OrderService` | Akcja albo metoda aplikacji. Osobna warstwa „Services” nie jest wymagana w każdej aplikacji. Mała akcja w jednej klasie bywa czytelniejsza. |
| Repozytorium pamięciowe | Często sam model i zapytanie. Wzorzec Repository nie jest obowiązkiem Laravela. Ma sens, gdy naprawdę wymieniamy magazyn albo chcemy odciąć domenę od Eloquent. |
| Wyjątki domenowe | Handler wyjątków tłumaczący je na odpowiedź HTTP albo przekierowanie. |
| `EmailNotification` | Powiadomienia (notifications), czasem kolejkowane jako zadanie (job). |
| Walidacja w konstruktorach | Form Request na granicy HTTP. Reguła obiektu wartości zostaje w obiekcie, bo Form Request nie pilnuje później utworzonej kwoty. |
| Zmiana statusu | Zdarzenie (event) bywa ogłaszane po zapisie. Tu status zmienia metoda zamówienia, bez szyny zdarzeń. |

Framework nie wymusi dobrego modelu. Kontroler, który sam liczy grosze, woła operatora i składa zapytanie, powtarza problem z `bad-example.php` wewnątrz klasy.

Uruchomienie, z katalogu `PHP`:

```bash
composer install
php 05-practical-project/index.php
php 05-practical-project/bad-example.php
```
