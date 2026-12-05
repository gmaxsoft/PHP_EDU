# Plik composer.json tego projektu

`composer.json` jest deklaracją projektu czytaną przez Composera. W tym katalogu wygląda tak:

```json
{
    "name": "education/php-fundamentals",
    "description": "Praktyczne przykłady nowoczesnego PHP",
    "type": "project",
    "require": {
        "php": ">=8.3"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    },
    "scripts": {
        "examples": "php scripts/run-examples.php",
        "lint": "php scripts/check-syntax.php"
    }
}
```

## Pola

`name` to identyfikator w konwencji `dostawca/nazwa`. Ten projekt nie jest publikowany na Packagist. Nazwa i tak porządkuje plik tak, jak w prawdziwym pakiecie.

`description` jest krótkim opisem dla człowieka.

`type` równe `project` oznacza aplikację albo materiał uruchamiany samodzielnie, a nie bibliotekę do wpięcia w cudzy kod. Dla biblioteki typem byłoby `library`.

`require.php` równe `>=8.3` jest wymaganiem platformy. Composer może odmówić instalacji na starszym interpreterze. To nie instaluje PHP. Sprawdza tylko, czy to, co już jest w systemie, spełnia próg. Przykłady PHP 8.4 i 8.5 mają własne, wyższe progi w treści plików. Skrypty `lint` i `examples` pomijają plik, którego próg jest wyższy niż uruchomiony interpreter, bo inaczej składnia nowszego języka wyglądałaby jak błąd.

`autoload.psr-4` wiąże przestrzeń `App\` z katalogiem `src/`. Klasa `App\Services\NotificationService` leży w `src/Services/NotificationService.php`. Ukośnik w JSON jest podwójny, bo w zapisie JSON ukośnik odwrotny trzeba poprzedzić drugim ukośnikiem. Po `composer install` powstaje `vendor/autoload.php`.

`scripts` nadaje krótkie nazwy poleceniom:

```bash
composer lint
composer examples
```

To to samo co ręczne `php scripts/check-syntax.php` i `php scripts/run-examples.php`, uruchomione z katalogu projektu.

## Czego tu nie ma

Nie ma pakietów w `require` poza wersją PHP i nie ma `require-dev`. Materiał ma pokazywać język, a nie framework. Laravel nie jest zależnością tego katalogu.

Nie ma ręcznej listy `files` ani `classmap`. Jedna reguła PSR-4 wystarcza. Po dodaniu klasy w `src/` zgodnie z przestrzenią i nazwą pliku autoloader znajduje ją bez dopisywania ścieżki.

## Lock i vendor

`composer install` może utworzyć `composer.lock` oraz katalog `vendor/`. `vendor/` jest w `.gitignore`, bo da się go odtworzyć. Lock opisuje dokładny wynik wyliczenia. Przy braku obcych pakietów jest krótki, ale warto wiedzieć, po co istnieje, zanim projekt dostanie pierwszą prawdziwą bibliotekę.

Różnica między `install` a `update` jest opisana w `01-composer-commands.md`. Przy tym pliku: install odtwarza lock, update przelicza zakres `>=8.3` i może lock przepisać.
