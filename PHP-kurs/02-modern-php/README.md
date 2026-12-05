# Nowoczesne PHP 8.x

Ten katalog pokazuje mechanizmy języka, z których korzysta kod pisany pod PHP 8.3, oraz – w podkatalogach – rzeczy dostępne dopiero w PHP 8.4 i PHP 8.5.

Każdy plik lekcji ma definicję, powód użycia, antyprzykład i przykład, który da się uruchomić. Antyprzykład nie zawsze jest błędem składni. Często jest kodem, który działa i źle modeluje problem. Błędy składniowe są w komentarzach, żeby plik mógł dojść do końca. `TypeError` i inne błędy przechwytywalne są w `try/catch`.

Wersja w nagłówku pliku (`Minimalna wersja`) jest wersją, od której istnieje pokazany mechanizm. Projekt jako całość wymaga PHP 8.3. Skrypty `composer lint` i `composer examples` pomijają plik, gdy interpreter jest starszy niż ta wersja. Dzięki temu PHP 8.3 nie parsuje składni PHP 8.5.

## Pliki

| Plik | Minimalna wersja | Temat |
|---|---|---|
| `01-strict-types.php` | PHP 8.3 (mechanizm od 7.0) | Tryb ścisły; liczy się plik wywołania |
| `strict-callers/call-with-strict-types.php` | PHP 8.3 | Ta sama funkcja wołana ściśle |
| `strict-callers/call-without-strict-types.php` | PHP 8.3 | Ta sama funkcja wołana z koercją |
| `02-scalar-types.php` | PHP 8.3 | `string`, `int`, `float`, `bool`, `array`, `object`, `callable`, `iterable` |
| `03-union-types.php` | PHP 8.0 | Typy unijne |
| `04-nullable-types.php` | PHP 8.0 | `null` jako brak wartości |
| `05-mixed-type.php` | PHP 8.0 | Dlaczego `mixed` osłabia kontrakt |
| `06-never-type.php` | PHP 8.1 | Funkcja, która nie wraca |
| `07-void-type.php` | PHP 7.1 | Funkcja bez wartości wyniku |
| `08-static-return-type.php` | PHP 8.0 | Typ zwracany `static` |
| `09-constructor-promotion.php` | PHP 8.0 | Promocja właściwości |
| `10-named-arguments.php` | PHP 8.0 | Argumenty nazwane |
| `11-match-expression.php` | PHP 8.0 | `match` obok `switch` |
| `12-attributes.php` | PHP 8.0 | Atrybuty i refleksja; `Route` nie jest routerem |
| `13-readonly.php` | PHP 8.2 | Właściwości i klasy tylko do odczytu |
| `14-nullsafe-operator.php` | PHP 8.0 | Operator `?->` |
| `15-null-coalescing.php` | PHP 7.4 | `??` oraz `??=` |
| `16-intersection-types.php` | PHP 8.1 | Typy iloczynowe |
| `17-arrow-functions.php` | PHP 7.4 | Funkcje strzałkowe |
| `18-closures.php` | PHP 8.3 | Domknięcia |
| `19-typed-class-constants.php` | PHP 8.3 | Typowane stałe klasowe |
| `20-override-attribute.php` | PHP 8.3 | `#[\Override]` |

`void` wraca i nic nie oddaje. `never` nie wraca. `null` jest wartością „brak”. `mixed` wraca z wartością, której typ nie jest kontraktem. Te cztery zapisy są rozdzielone na osobne pliki, bo często się je myli.

Porównanie trybu ścisłego i koercji jest rozbite na dwa pliki wywołujące jedną funkcję z `strict-callers/typed-function.php`. Dyrektywa w pliku definiującym funkcję nie decyduje o koercji. Decyduje plik, w którym jest wywołanie.

## Podkatalogi wersji

- [php84/README.md](php84/README.md) – haki właściwości, widoczność asymetryczna, funkcje tablicowe, `#[\Deprecated]`.
- [php85/README.md](php85/README.md) – potok `|>`, rozszerzenie URI, `clone with`, `#[\NoDiscard]`, `array_first()` i `array_last()`.

Dokumentacja języka: <https://www.php.net/manual/en/langref.php>
