# Mapa kompetencji przed Laravel 13

Laravel jest frameworkiem napisanym w PHP. Nie zastępuje języka. Kontroler, model, reguła walidacji, zadanie w kolejce i obiekt kontenera są zwykłymi klasami. Kto nie odróżnia klasy od obiektu, typu od walidacji i interfejsu od konkretnej bramki płatności, będzie czytał framework jako zbiór magicznych helperów. Helper czasem skraca zapis. Nie tłumaczy, kto tworzy obiekt i kto odpowiada za regułę.

Poniższa mapa łączy kompetencje z miejscem, w którym wracają w aplikacji Laravel. Znaczenie „podstawowe” oznacza, że bez tego codzienna praca w frameworku jest zgadywaniem. „Ważne” oznacza narzędzie, które pojawia się w kodzie aplikacji i pakietów, choć da się przeżyć pierwszy tydzień bez biegłości. „Zaawansowane” oznacza mechanizm nowszy albo łatwy do nadużycia: warto go rozpoznać, nie trzeba od niego zaczynać.

## Dlaczego najpierw PHP

Framework woła nasz kod. To jest odwrócenie sterowania (Inversion of Control): nie piszemy pętli, która odbiera każde żądanie od zera, tylko metodę, którą framework uruchomi. Żeby taką metodę napisać, trzeba wiedzieć, czym jest klasa, konstruktor, typ, wyjątek i przestrzeń nazw. Inaczej błąd `TypeError` wygląda jak awaria Laravela, choć jest informacją, że do parametru `int` dotarł napis.

## Co framework bierze z języka

- Obiekty i metody: kontroler, model, middleware, powiadomienie.
- Typy i `strict_types`: granice usług i mniej cichych konwersji.
- Przestrzenie nazw i PSR-4: `App\` zamienia się na katalog `app/`.
- Composer: autoloader i zestaw bibliotek zapisany w locku.
- Interfejsy: kontrakty poczty, kolejki, plików. Kontener wiąże interfejs z klasą.
- Wstrzykiwanie przez konstruktor: kontener robi to automatycznie, ale sens jest ten sam co przy ręcznym `new`.
- Wyjątki: nieobsłużony wyjątek staje się odpowiedzią HTTP dopiero w warstwie, która go tłumaczy.
- Enumy: status zapisany w bazie i rzutowany z powrotem na przypadek.
- Domknięcia: trasy, kolekcje, część konfiguracji. W rosnącej aplikacji często zamieniają się w klasy.

## Słownik skrótów użytych w materiale

- OOP (Object-Oriented Programming) – programowanie obiektowe.
- DI (Dependency Injection) – wstrzykiwanie zależności. Technika: obiekt dostaje współpracownika z zewnątrz.
- DIP (Dependency Inversion Principle) – zasada odwrócenia zależności. Wysoki poziom i szczegół zależą od abstrakcji, nie od siebie nawzajem.
- IoC (Inversion of Control) – odwrócenie sterowania. To framework wywołuje kod aplikacji.
- DTO (Data Transfer Object) – obiekt przenoszący dane przez granicę, bez cyklu życia encji.
- PSR (PHP Standards Recommendation) – rekomendacja standardu publikowana przez PHP-FIG (PHP Framework Interoperability Group).
- FQCN (Fully Qualified Class Name) – pełna nazwa klasy wraz z przestrzenią.
- SemVer (Semantic Versioning) – wersjonowanie `MAJOR.MINOR.PATCH`.

DI, DIP, IoC i kontener nie są synonimami. Można wstrzyknąć konkretną klasę i nadal nie spełnić zasady odwrócenia. Można spełnić zasadę ręcznym `new` w jednym pliku, bez kontenera. Kontener Laravela jest narzędziem, które tworzy obiekty i potrafi wiązać interfejsy. Pętla żądania HTTP jest odwróceniem sterowania nawet wtedy, gdy w konstruktorze nie ma ani jednej zależności.

## Jak kompetencje się łączą

Typowanie opisuje kontrakt metody. Interfejs jest kontraktem wymiennej roli. Przestrzeń nazw nadaje klasie pełną nazwę, a PSR-4 zamienia tę nazwę na plik, więc Composer potrafi ją wczytać. Wstrzykiwanie podaje obiekt spełniający interfejs do konstruktora. Zasada odwrócenia mówi, żeby typem w konstruktorze był interfejs, gdy szczegół (baza, poczta, płatność) ma być wymienny. Kontener automatyzuje to złożenie. Wyjątek przerywa obietnicę, gdy kontraktu nie da się dotrzymać. Enum zamyka listę stanów, których napis „paid” nie pilnuje. Obiekt wartości zamyka regułę kwoty albo adresu, której nie pilnuje sam `string`.

Samodzielny skrypt bez tych warstw nie jest błędem. Błędem jest przenoszenie procesu zamówienia, płatności i powiadomienia do jednego worka, gdy powodów zmiany jest kilka. Tę różnicę pokazuje katalog `05-practical-project`.

## Tabela

| Kompetencja PHP | Zastosowanie w Laravel | Znaczenie |
|---|---|---|
| `strict_types` i typy skalarne | Sygnatury akcji, usług i modeli; mniej cichych konwersji na granicy metody | podstawowe |
| Typy unijne i dopuszczające null | Identyfikatory `string\|int`, relacja, której może nie być, `find()` kontra `findOrFail()` | podstawowe |
| `void`, `never`, `null`, `mixed` | Akcja bez wyniku, przerwanie żądania, brak rekordu, wartość jeszcze niezawężona z kontenera | ważne |
| Promocja właściwości konstruktora | Zapis wstrzykniętych zależności bez powtarzania pól | podstawowe |
| Argumenty nazwane | Czytelne wywołania z wieloma opcjami; nazwa parametru staje się częścią kontraktu | ważne |
| `match` i enumy | Etykiety statusów, rzutowanie wartości z bazy na przypadek | podstawowe |
| Atrybuty | Metadane czytane przez narzędzie; własny `Route` z tego kursu nie jest routerem frameworka | ważne |
| `readonly`, `?->`, `??` | DTO i obiekty wartości; odczyt opcjonalnej relacji; wartość domyślna bez zjadania zera | ważne |
| Funkcje strzałkowe i domknięcia | Kolekcje, krótkie filtry, trasy; dłuższa reguła wraca do klasy | podstawowe |
| Stałe typowane i `#[Override]` | Jawny kontrakt stałej i wykrycie nadpisania, które już nic nie nadpisuje | ważne |
| Haki właściwości i widoczność asymetryczna (PHP 8.4) | Lokalna reguła pola w klasie domenowej; nie zastępują mutatorów Eloquent wszędzie | zaawansowane |
| Potok `|>`, URI, `clone with` (PHP 8.5) | Przekształcenia wartości, adresy zewnętrzne, niemutowalne kopie – gdy interpreter jest 8.5 | zaawansowane |
| Klasy, hermetyzacja, widoczność | Modele i usługi, które nie pozwalają ustawić niemożliwej ceny z kontrolera | podstawowe |
| Dziedziczenie i kompozycja | Klasa bazowa frameworka kontra składanie usługi z bramki i repozytorium | podstawowe |
| Polimorfizm i interfejsy | Sterowniki poczty, kolejki, plików; własne kontrakty płatności | podstawowe |
| Klasy abstrakcyjne i traity | Wspólny szkielet rodziny klas; cechy frameworka używane ostrożnie w domenie | ważne |
| `static`, `self`, `final` | Fabryki zachowujące typ modelu; fasada to nie własny globalny stan | ważne |
| Przestrzenie nazw i autoloading | `App\Http\Controllers\...` jako ścieżka pliku | podstawowe |
| Wyjątki | Tłumaczenie porażki procesu na odpowiedź; pusty `catch` ukrywa awarię | podstawowe |
| Wstrzykiwanie zależności | Kontener uzupełnia konstruktor; sens widać też przy ręcznym złożeniu | podstawowe |
| Odwrócenie zależności i odwrócenie sterowania | Wiązanie interfejsu w kontenerze; framework woła kontroler | ważne |
| SOLID | Granice klas w aplikacji; nie wymóg osobnej warstwy na każdą zasadę | ważne |
| Obiekty wartości | Kwota, adres, SKU na granicy modelu; encja zostaje modelem z kluczem | ważne |
| Composer, SemVer, PSR-1, PSR-12, PSR-4 | Instalacja z locka, styl kodu, mapa `App\` na katalog | podstawowe |

Szczegóły każdej kompetencji są w przykładach z katalogów `02-modern-php`, `03-oop` i `04-composer-psr`. Projekt w `05-practical-project` składa je w jeden przebieg zamówienia, nadal bez frameworka i bez bazy.
