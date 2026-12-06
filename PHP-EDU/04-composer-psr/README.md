# Composer i standardy PSR

Composer jest menedżerem zależności. Ściąga biblioteki, zapisuje dokładny zestaw w `composer.lock` i generuje autoloader. Packagist jest publicznym repozytorium, z którego Composer pobiera pakiety, gdy projekt je deklaruje. Ten materiał nie deklaruje Laravel ani innych bibliotek.

PSR (PHP Standards Recommendation – rekomendacja standardu PHP) wydaje PHP-FIG (PHP Framework Interoperability Group – grupa współdziałania frameworków). Standard nie dodaje funkcji do interpretera. Ustala kształt kodu i regułę znajdowania klasy, żeby biblioteka i framework mogły żyć w jednym projekcie.

| Materiał | Treść |
|---|---|
| `01-composer-commands.md` | Polecenia, wpływ na json i lock, sens na produkcji |
| `02-composer-json.md` | Plik tego projektu, pole po polu |
| `03-semantic-versioning.md` | SemVer, `^` i `~`, różnica wobec locka |
| `04-psr-1.php` | Kodowanie, nazwy, deklaracja bez ukrytego skutku |
| `05-psr-12.php` | Układ kodu |
| `06-psr-4-autoloading.php` | `App\Services\NotificationService` z `src/` |
| `07-manual-vs-composer-autoload.php` | `require_once` obok autoloadera |
| `manual/LegacyLogger.php` | Klasa ładowana wyłącznie ręcznie |

`composer install` i `composer update` nie są zamienne. Install odtwarza lock. Update szuka nowych wersji w ramach ograniczeń i lock przepisuje. Na serwerze wdrożenia typowe jest `composer install --no-dev --optimize-autoloader`.

Przed `06` i `07` oraz przed projektem praktycznym trzeba wygenerować `vendor/autoload.php`.
