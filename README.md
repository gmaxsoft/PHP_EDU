# Fundamenty nowoczesnego PHP

Materiał uzupełniający prezentację „Od PHP do Laravel 13 – Nowoczesne programowanie PHP i podstawy frameworka Laravel”.

To nie jest aplikacja Laravel i nie instaluje frameworka. Przykłady są w czystym PHP. Pokazują język, z którego framework jest zbudowany: typy, obiekty, kontrakty, wyjątki, przestrzenie nazw, Composera i złożenie małego procesu zamówienia. Komentarze i opisy są po polsku. Nazwy klas, metod i zmiennych są po angielsku.

Dokument da się czytać bez uruchamiania kodu. Uruchomienie pokazuje ten sam przebieg, który opisują komentarze „oczekiwany wynik”.

## Wymagania

- PHP w wersji co najmniej 8.3, z wierszem poleceń.
- Composer 2, żeby wygenerować `vendor/autoload.php`.
- Przykłady w `02-modern-php/php84` wymagają PHP 8.4.
- Przykłady w `02-modern-php/php85` wymagają PHP 8.5. Na starszym interpreterze są pomijane, a nie traktowane jako błąd składni.

Sprawdzenie interpretera:

```bash
php -v
composer --version
```

## Mapa kompetencji

Zanim powstanie kontroler, potrzebny jest język. Laravel woła zwykłe klasy. Kontener wstrzykuje zależności, ale nie wymyśla typów, wyjątków ani przestrzeni nazw.

Pełna mapa, tabela znaczenia (podstawowe, ważne, zaawansowane) i związki między kompetencjami: [01-mapa-kompetencji/README.md](01-mapa-kompetencji/README.md).

## Struktura

```text
PHP/
├── README.md
├── composer.json
├── .gitignore
├── 01-mapa-kompetencji/
├── 02-modern-php/
│   ├── php84/
│   └── php85/
├── 03-oop/
│   ├── 15-namespaces/
│   └── 22-solid/
├── 04-composer-psr/
├── 05-practical-project/
├── src/
│   ├── Attributes/
│   ├── Contracts/
│   ├── Enums/
│   ├── Exceptions/
│   ├── Models/
│   ├── Repositories/
│   ├── Services/
│   └── ValueObjects/
└── scripts/
```

Katalog `src/` jest biblioteką klas projektu praktycznego. Pliki lekcji w `02` i `03` są w większości samodzielne, żeby jedno zagadnienie dało się czytać w jednym pliku. Powtórzenie nazwy takiej jak `Money` jest zamierzone: lekcja nie wymaga skakania po całym `src/`, a projekt praktyczny składa gotowe klasy z przestrzeni `App\`.

## Oznaczenia

W plikach PHP:

- `ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ` – kod, którego nie warto kopiować.
- `POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE` – kształt, który lekcja zaleca.

Antyprzykład bywa:

- błędem wykonania złapanym w `try/catch` (`TypeError`, `UnhandledMatchError`, `Error`),
- błędem logicznym albo złamaniem reguły dziedziny,
- naruszeniem dobrej praktyki albo kontraktem zbyt słabym (`mixed` tam, gdzie wiadomo, że chodzi o `int`),
- problemem architektury (jedna klasa liczy, płaci i wysyła),
- kodem poprawnym technicznie, ale drogim w utrzymaniu (długa funkcja strzałkowa, hierarchie `extends` zamiast składania),
- problemem testowalności (globalny stan statyczny).

Błąd składniowy nie jest wstawiany jako kod do uruchomienia. Leży w komentarzu. Plik lekcji ma kończyć się kodem wyjścia zero.

Wyjątkiem jest `strict-callers/call-without-strict-types.php`: brak `declare(strict_types=1)` jest treścią porównania, nie wzorcem do nowego kodu.

`@executable false` oznacza plik biblioteki (sama klasa albo sama funkcja). Sprawdzanie składni go obejmuje. Masowe uruchamianie lekcji go pomija.

## Kolejność czytania

1. Mapa kompetencji.
2. Nowoczesne PHP od `01-strict-types.php` do `20-override-attribute.php`, łącznie z dwoma plikami w `strict-callers/`.
3. Programowanie obiektowe od klas do obiektów wartości. SOLID po wstrzykiwaniu zależności, bo zasada odwrócenia inaczej brzmi jak hasło.
4. Composer i PSR, potem `composer install`, potem przykłady autoloadera.
5. Projekt praktyczny: najpierw `bad-example.php`, potem `index.php`.
6. PHP 8.4, jeśli interpreter to umożliwia.
7. PHP 8.5 jako lektura do czasu instalacji tej wersji albo jako uruchomienie, gdy już jest.

## Instalacja i uruchamianie

W katalogu `PHP`:

```bash
composer install

php 02-modern-php/01-strict-types.php

php 03-oop/08-interfaces.php

php 05-practical-project/index.php

composer lint

composer examples
```

`composer lint` sprawdza składnię poleceniem `php -l` przez `PHP_BINARY`. `composer examples` uruchamia lekcje po kolei. Oba pomijają pliki o wyższej minimalnej wersji niż bieżący interpreter oraz katalog `vendor`. Uruchamiacz pomija też `src/`, `scripts/` i pliki oznaczone `@executable false`.

## Spis przykładów

### Mapa

| Materiał | Wersja |
|---|---|
| `01-mapa-kompetencji/README.md` | lektura |

### Nowoczesne PHP

| Plik | Wersja |
|---|---|
| `02-modern-php/01-strict-types.php` | PHP 8.3 |
| `02-modern-php/strict-callers/call-with-strict-types.php` | PHP 8.3 |
| `02-modern-php/strict-callers/call-without-strict-types.php` | PHP 8.3 |
| `02-modern-php/02-scalar-types.php` | PHP 8.3 |
| `02-modern-php/03-union-types.php` | PHP 8.0 |
| `02-modern-php/04-nullable-types.php` | PHP 8.0 |
| `02-modern-php/05-mixed-type.php` | PHP 8.0 |
| `02-modern-php/06-never-type.php` | PHP 8.1 |
| `02-modern-php/07-void-type.php` | PHP 7.1 |
| `02-modern-php/08-static-return-type.php` | PHP 8.0 |
| `02-modern-php/09-constructor-promotion.php` | PHP 8.0 |
| `02-modern-php/10-named-arguments.php` | PHP 8.0 |
| `02-modern-php/11-match-expression.php` | PHP 8.0 |
| `02-modern-php/12-attributes.php` | PHP 8.0 |
| `02-modern-php/13-readonly.php` | PHP 8.2 |
| `02-modern-php/14-nullsafe-operator.php` | PHP 8.0 |
| `02-modern-php/15-null-coalescing.php` | PHP 7.4 |
| `02-modern-php/16-intersection-types.php` | PHP 8.1 |
| `02-modern-php/17-arrow-functions.php` | PHP 7.4 |
| `02-modern-php/18-closures.php` | PHP 8.3 |
| `02-modern-php/19-typed-class-constants.php` | PHP 8.3 |
| `02-modern-php/20-override-attribute.php` | PHP 8.3 |
| `02-modern-php/php84/01-property-hooks.php` | PHP 8.4 |
| `02-modern-php/php84/02-asymmetric-visibility.php` | PHP 8.4 |
| `02-modern-php/php84/03-array-functions.php` | PHP 8.4 |
| `02-modern-php/php84/04-deprecated-attribute.php` | PHP 8.4 |
| `02-modern-php/php85/01-pipe-operator.php` | PHP 8.5 |
| `02-modern-php/php85/02-uri-extension.php` | PHP 8.5 |
| `02-modern-php/php85/03-clone-with.php` | PHP 8.5 |
| `02-modern-php/php85/04-no-discard.php` | PHP 8.5 |
| `02-modern-php/php85/05-array-first-last.php` | PHP 8.5 |

### Obiekty

| Plik | Wersja |
|---|---|
| `03-oop/01-classes-and-objects.php` | PHP 8.3 |
| `03-oop/02-constructors.php` | PHP 8.3 |
| `03-oop/03-encapsulation.php` | PHP 8.3 |
| `03-oop/04-visibility.php` | PHP 8.3 |
| `03-oop/05-inheritance.php` | PHP 8.3 |
| `03-oop/06-composition.php` | PHP 8.3 |
| `03-oop/07-polymorphism.php` | PHP 8.3 |
| `03-oop/08-interfaces.php` | PHP 8.3 |
| `03-oop/09-abstract-classes.php` | PHP 8.3 |
| `03-oop/10-interface-vs-abstract.php` | PHP 8.3 |
| `03-oop/11-traits.php` | PHP 8.3 |
| `03-oop/12-static-members.php` | PHP 8.3 |
| `03-oop/13-self-vs-static.php` | PHP 8.3 |
| `03-oop/14-final.php` | PHP 8.3 |
| `03-oop/15-namespaces/index.php` | PHP 8.3 |
| `03-oop/16-exceptions.php` | PHP 8.3 |
| `03-oop/17-custom-exceptions.php` | PHP 8.3 |
| `03-oop/18-enums.php` | PHP 8.1 |
| `03-oop/19-backed-enums.php` | PHP 8.1 |
| `03-oop/20-dependency-injection.php` | PHP 8.3 |
| `03-oop/21-dependency-inversion.php` | PHP 8.3 |
| `03-oop/22-solid/01-single-responsibility.php` | PHP 8.3 |
| `03-oop/22-solid/02-open-closed.php` | PHP 8.3 |
| `03-oop/22-solid/03-liskov-substitution.php` | PHP 8.3 |
| `03-oop/22-solid/04-interface-segregation.php` | PHP 8.3 |
| `03-oop/22-solid/05-dependency-inversion.php` | PHP 8.3 |
| `03-oop/23-value-objects.php` | PHP 8.3 |

### Composer i PSR

| Plik | Wersja |
|---|---|
| `04-composer-psr/01-composer-commands.md` | lektura |
| `04-composer-psr/02-composer-json.md` | lektura |
| `04-composer-psr/03-semantic-versioning.md` | lektura |
| `04-composer-psr/04-psr-1.php` | PHP 8.3 |
| `04-composer-psr/05-psr-12.php` | PHP 8.3 |
| `04-composer-psr/06-psr-4-autoloading.php` | PHP 8.3, po `composer install` |
| `04-composer-psr/07-manual-vs-composer-autoload.php` | PHP 8.3, po `composer install` |

### Projekt

| Plik | Wersja |
|---|---|
| `05-practical-project/bad-example.php` | PHP 8.3 |
| `05-practical-project/index.php` | PHP 8.3, po `composer install` |

Opis przebiegu i tego, czego Laravel stąd nie wymaga (osobne repozytorium i warstwa usług w każdej aplikacji): [05-practical-project/README.md](05-practical-project/README.md).

## Słownik

| Skrót lub pojęcie | Rozwinięcie |
|---|---|
| OOP | Object-Oriented Programming – programowanie obiektowe |
| DI | Dependency Injection – wstrzykiwanie zależności |
| DIP | Dependency Inversion Principle – zasada odwrócenia zależności |
| IoC | Inversion of Control – odwrócenie sterowania |
| DTO | Data Transfer Object – obiekt transferu danych |
| SOLID | pięć zasad: pojedyncza odpowiedzialność, otwarte-zamknięte, podstawienie Liskov, segregacja interfejsów, odwrócenie zależności |
| PSR | PHP Standards Recommendation – rekomendacja standardu PHP |
| PHP-FIG | PHP Framework Interoperability Group |
| PSR-1 | podstawowy standard kodu |
| PSR-4 | reguła autoloadera: przedrostek przestrzeni na katalog |
| PSR-12 | rozszerzony styl układu kodu |
| FQCN | Fully Qualified Class Name – pełna nazwa klasy |
| SemVer | Semantic Versioning – `MAJOR.MINOR.PATCH` |
| API | Application Programming Interface – interfejs programistyczny |
| HTTP | Hypertext Transfer Protocol |
| URI | Uniform Resource Identifier |
| URL | Uniform Resource Locator |
| RFC | Request for Comments – dokument opisujący standard, tu zwłaszcza RFC 3986 dla adresów |
| SKU | Stock Keeping Unit – identyfikator magazynowy |
| SMS | Short Message Service |
| CSV | Comma-Separated Values – wartości rozdzielane separatorem |
| PDF | Portable Document Format |

## Związek z Laravel 13

| Temat w tym materiale | Gdzie wraca we frameworku |
|---|---|
| Typy, `strict_types`, `match`, enum | Akcje, modele, statusy zapisywane jako wartość przypadku |
| Konstruktor i promocja właściwości | Kontener uzupełnia zależności |
| Interfejs i polimorfizm | Kontrakty poczty, kolejki, plików, własna bramka |
| Wyjątek | Handler zamieniający porażkę procesu na odpowiedź |
| Przestrzeń `App\` i PSR-4 | Ta sama zasada co `App\` → `app/` |
| Composer install z locka | Wdrożenie bez `update` na serwerze |
| Atrybut | Metadana czytana przez narzędzie; przykład `Route` nie jest routerem Laravela |
| Obiekt wartości kontra encja | Rzutowanie atrybutu kontra model z kluczem |
| `index.php` projektu | Rola zbliżona do miejsca, w którym aplikacja jest składana, zanim framework przejmie tę rolę do kontenera |

Szersze zdania są w nagłówku każdego pliku, w sekcji „powiązanie z Laravel”.

## Dokumentacja

- Język PHP: <https://www.php.net/manual/en/>
- Nowości 8.4: <https://www.php.net/releases/8.4/en.php>
- Nowości 8.5: <https://www.php.net/releases/8.5/en.php>
- Composer: <https://getcomposer.org/doc/>
- Wersje Composera: <https://getcomposer.org/doc/articles/versions.md>
- SemVer: <https://semver.org/>
- PSR-1: <https://www.php-fig.org/psr/psr-1/>
- PSR-4: <https://www.php-fig.org/psr/psr-4/>
- PSR-12: <https://www.php-fig.org/psr/psr-12/>
- Laravel 13, już po tym materiale: <https://laravel.com/docs/13.x>
