# Nowości PHP 8.4

Pliki w tym katalogu używają składni i funkcji PHP 8.4. Na interpreterze 8.3 skrypt uruchamiający je pomija i nie podaje ich do `php -l`. Na PHP 8.4 można je uruchomić bezpośrednio.

Źródłem składni jest podręcznik PHP, nie skrót z pamięci:

- haki właściwości: <https://www.php.net/manual/en/language.oop5.property-hooks.php>
- widoczność asymetryczna: <https://www.php.net/manual/en/language.oop5.visibility.php>
- `array_find`: <https://www.php.net/manual/en/function.array-find.php>
- `#[\Deprecated]`: <https://www.php.net/manual/en/class.deprecated.php>
- ogłoszenie wydania: <https://www.php.net/releases/8.4/en.php>

| Plik | Temat |
|---|---|
| `01-property-hooks.php` | `get` i `set`, właściwość wirtualna i wspierająca |
| `02-asymmetric-visibility.php` | `public private(set)` – odczyt publiczny, zapis wewnątrz klasy |
| `03-array-functions.php` | `array_find()`, `array_find_key()`, `array_any()`, `array_all()` |
| `04-deprecated-attribute.php` | Ostrzeżenie `E_USER_DEPRECATED` zamiast samego komentarza `@deprecated` |

Haki nie zastępują przypadku użycia, który wysyła pocztę albo pobiera płatność. Widoczność asymetryczna nie sprawdza treści, tylko miejsce zapisu. Funkcje tablicowe nie zbierają wszystkich trafień – od tego zostaje `array_filter()`. Atrybut `Deprecated` nie usuwa metody.

Minimalna wersja każdego pliku: PHP 8.4.
