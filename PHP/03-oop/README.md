# Programowanie obiektowe

OOP (Object-Oriented Programming – programowanie obiektowe) składa program z obiektów, które mają stan i zachowanie. Klasa jest opisem. Obiekt jest wystąpieniem tego opisu. Relacja „jest rodzajem” to dziedziczenie. Relacja „ma” to kompozycja. W kodzie procesu zamówienia kompozycja i interfejsy wracają częściej niż głębokie `extends`.

| Plik | Temat |
|---|---|
| `01-classes-and-objects.php` | Klasa, obiekt, instancja, `$this`, `new` |
| `02-constructors.php` | Konstruktor ustanawia poprawny stan |
| `03-encapsulation.php` | Reguła przy obiekcie, nie publiczne pole |
| `04-visibility.php` | `public`, `protected`, `private` |
| `05-inheritance.php` | `extends`, `parent`, relacja IS-A |
| `06-composition.php` | Relacja HAS-A zamiast hierarchii dostaw |
| `07-polymorphism.php` | E-mail, SMS i push przez jeden kontrakt |
| `08-interfaces.php` | `PaymentGatewayInterface`, Stripe i PayPal jako symulacje |
| `09-abstract-classes.php` | `AbstractReportGenerator`, PDF i CSV |
| `10-interface-vs-abstract.php` | Zdolność kontra wspólny algorytm |
| `11-traits.php` | Cecha, `insteadof`, `as` |
| `12-static-members.php` | Stan statyczny a czysta metoda statyczna |
| `13-self-vs-static.php` | `self`, `static`, `parent`, późne wiązanie |
| `14-final.php` | Zamknięcie klasy i metody |
| `15-namespaces/index.php` | Osobne pliki, `use`, alias, FQCN, mały autoloader |
| `16-exceptions.php` | `Throwable`, `Exception`, `Error`, `try`/`catch`/`finally` |
| `17-custom-exceptions.php` | Wyjątki ceny, produktu, stanu i płatności |
| `18-enums.php` | Czysty enum `UserRole` |
| `19-backed-enums.php` | `OrderStatus` i `PaymentStatus` z wartością |
| `20-dependency-injection.php` | Konstruktor, metoda, atrapa |
| `21-dependency-inversion.php` | DI, DIP, IoC i kontener jako różne pojęcia |
| `22-solid/` | Pięć zasad, każda w osobnym pliku |
| `23-value-objects.php` | `EmailAddress`, `Money`, `ProductSku` |

Zasady SOLID (pięć zasad projektowania obiektowego: pojedyncza odpowiedzialność, otwarte-zamknięte, podstawienie Liskov, segregacja interfejsów, odwrócenie zależności):

| Plik | Zasada |
|---|---|
| `22-solid/01-single-responsibility.php` | Single Responsibility Principle – pojedyncza odpowiedzialność |
| `22-solid/02-open-closed.php` | Open/Closed Principle – otwarte na rozszerzenie, zamknięte na zmianę wariantu |
| `22-solid/03-liskov-substitution.php` | Liskov Substitution Principle – podstawienie bez niespodzianki |
| `22-solid/04-interface-segregation.php` | Interface Segregation Principle – małe role |
| `22-solid/05-dependency-inversion.php` | Dependency Inversion Principle – zależność od abstrakcji |

Bramki płatności w lekcjach niczego nie pobierają z sieci. Wyjątki z tej lekcji mają odpowiedniki w `src/Exceptions`, używane przez projekt praktyczny.

Dokumentacja: <https://www.php.net/manual/en/language.oop5.php>
