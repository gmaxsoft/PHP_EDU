# Nowości PHP 8.5

PHP 8.5 ukazało się 20 listopada 2025. Pliki poniżej używają składni, której PHP 8.3 i PHP 8.4 nie sparsują. Skrypty `lint` i `examples` czytają nagłówek `Minimalna wersja: PHP 8.5` i pomijają te pliki, dopóki interpreter nie jest co najmniej w tej wersji. Nie uruchamiaj ich poleceniem `php` z linii 8.4: błąd składni będzie dotyczył interpretera, nie przykładu.

Potwierdzone w dokumentacji i użyte w kodzie:

| Plik | Temat | Dokumentacja |
|---|---|---|
| `01-pipe-operator.php` | Operator `|>` | <https://www.php.net/manual/en/language.operators.functional.php> |
| `02-uri-extension.php` | `Uri\Rfc3986\Uri` | <https://www.php.net/manual/en/class.uri-rfc3986-uri.php> |
| `03-clone-with.php` | `clone($obiekt, ['pole' => $wartość])` | <https://www.php.net/manual/en/language.oop5.cloning.php> |
| `04-no-discard.php` | `#[\NoDiscard]` i rzutowanie `(void)` | <https://www.php.net/releases/8.5/en.php> |
| `05-array-first-last.php` | `array_first()`, `array_last()` | <https://www.php.net/manual/en/function.array-first.php> |

Ogłoszenie wydania: <https://www.php.net/releases/8.5/en.php>

Inne zmiany potwierdzone w nocie aktualizacji PHP 8.5, a nieosobno rozpisane na pliki, bo łatwo pomylić je z mechanizmem z późniejszej wersji albo z API biblioteki:

- domknięcia i first-class callables w wyrażeniach stałych,
- promocja właściwości `final` w konstruktorze,
- `#[\Override]` także na właściwościach,
- asymetryczna widoczność właściwości statycznych,
- atrybuty na niektórych stałych oraz `#[\Deprecated]` na stałych,
- trwałe uchwyty współdzielenia cURL (Client URL – biblioteka przesyłania adresów).

Częściowe stosowanie argumentów ze znakiem `?` przy operatorze potoku jest opisane w podręczniku jako możliwość od PHP 8.6. Przykład potoku w tym katalogu używa wyłącznie jednoargumentowych wywołań i funkcji strzałkowych w nawiasach, zgodnie z PHP 8.5.

Rozszerzenie URI nie jest filtrem bezpieczeństwa. Parser stwierdza, czy napis jest adresem. Lista dozwolonych hostów należy do aplikacji. Klasa `Uri\WhatWg\Url` obsługuje drugi standard, bliższy przeglądarkom; przykład trzyma się `Uri\Rfc3986\Uri`, którego metody są wprost w podręczniku.
