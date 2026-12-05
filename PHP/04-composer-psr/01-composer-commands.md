# Composer – polecenia

Composer jest menedżerem zależności dla PHP. Pobiera biblioteki, wylicza zestaw wersji, który da się razem zainstalować, i generuje autoloader. Pakiety opisane publicznie szuka zwykle w Packagist – domyślnym repozytorium pakietów PHP.

Ten projekt nie wymaga bibliotek spoza samego PHP. Polecenia poniżej są opisane tak, by było wiadomo, co zmienią, zanim uruchomi się je w aplikacji z prawdziwymi zależnościami.

`composer.json` jest deklaracją: nazwa projektu, wymagane wersje, autoloading, skrypty. `composer.lock` jest dokładnym wynikiem wyliczenia: konkretne wersje i sumy kontrolne. Katalog `vendor/` zawiera pobrany kod i wygenerowany `vendor/autoload.php`. Katalogu `vendor/` nie edytuje się ręcznie. W aplikacji, która ma zależności, plik `composer.lock` zapisuje się w repozytorium. W bibliotece publikowanej dla innych często zostawia się tylko `composer.json`, bo wersje wybiera projekt nadrzędny.

Zależność produkcyjna (`require`) jest potrzebna do działania programu. Zależność deweloperska (`require-dev`) służy do testów i narzędzi na maszynie autora. Na serwer, który tylko obsługuje ruch, zależności deweloperskie zwykle się nie instaluje.

## install i update

`composer install` czyta `composer.lock`, jeśli ten plik istnieje, i odtwarza zapisany tam zestaw. Dzięki temu współpracownik i serwer dostają te same wersje. Jeśli locka nie ma, install wylicza go z `composer.json` i zapisuje.

`composer update` ignoruje dotychczasowy lock jako źródło prawdy i szuka najnowszych wersji mieszczących się w ograniczeniach z `composer.json`. Potem przepisuje lock. To jest moment, w którym pakiety naprawdę zmieniają wersję. Update na produkcji, bez przeglądu różnicy, potrafi wciągnąć nieprzetestowaną aktualizację.

Krótko: install odtwarza znany stan. Update szuka nowego stanu w ramach ograniczeń.

## Polecenia

### `composer --version`

Pokazuje wersję Composera. Nie zmienia `composer.json` ani `composer.lock`. Nie instaluje pakietów. Używamy jej, gdy sprawdzamy, czy narzędzie w ogóle jest dostępne. Na produkcji nie jest potrzebna jako krok wdrożenia.

### `composer init`

Pyta o nazwę, opis i wymagania, a następnie tworzy `composer.json`. Może utworzyć ten plik, jeśli go nie było. Locka nie tworzy, dopóki nie dojdzie do wyliczenia zależności. W tym projekcie plik już jest, więc init nie jest potrzebny. Na produkcji nie inicjuje się projektu od zera.

### `composer install`

Instaluje zestaw z locka albo, przy braku locka, wylicza go z `composer.json` i wtedy lock powstaje. Pobiera pakiety do `vendor/` i generuje autoloader. Nie poluzowuje wersji, jeśli lock już opisuje zestaw. To właściwe polecenie na produkcji i w świeżym klonie repozytorium. W tym projekcie tworzy `vendor/autoload.php` dla przestrzeni `App\`.

### `composer update`

Przelicza zależności według zakresów z `composer.json` i zapisuje nowy `composer.lock`. Może podnieść wersje pakietów. Nie jest poleceniem „napraw mi serwer”. Na produkcji zamiast niego uruchamia się install na locku, który przeszedł test. W tym projekcie nie ma pakietów do podniesienia; update co najwyżej odświeży lock platformy PHP.

### `composer require vendor/package`

Dodaje pakiet do `require` w `composer.json`, wylicza zgodny zestaw i aktualizuje lock oraz `vendor/`. Używamy, gdy aplikacja naprawdę potrzebuje biblioteki w środowisku produkcyjnym. Na produkcji nie dokłada się zależności ad hoc: najpierw zmiana w repozytorium, test, potem install z locka.

### `composer require --dev vendor/package`

Działa jak require, ale zapisuje pakiet w `require-dev`. Testy, analiza statyczna i formatowanie należą tutaj. Pakiet nie powinien być potrzebny do obsługi żądania użytkownika. Na produkcji, przy `install --no-dev`, nie zostanie zainstalowany.

### `composer remove vendor/package`

Usuwa pakiet z `composer.json` (z `require` albo `require-dev`), przelicza lock i aktualizuje `vendor/`. Używamy, gdy kod już z biblioteki nie korzysta. Na produkcji sam remove się nie uruchamia; wdraża się commit, w którym pakiet już zniknął, poleceniem install.

### `composer dump-autoload`

Przebudowuje pliki autoloadera na podstawie `composer.json`, bez pobierania pakietów i bez zmiany locka. Używamy po dodaniu klasy w mapie PSR-4, jeśli autoloader był optymalizowany mapą klas, albo gdy mapa się pogubiła. Zwykła nowa klasa zgodna z PSR-4 często nie wymaga tego polecenia, bo reguła przedrostka znajduje plik po nazwie. Na produkcji bywa częścią wdrożenia tylko wtedy, gdy nie robimy pełnego install.

### `composer dump-autoload -o`

To samo z optymalizacją: Composer buduje mapę klas do plików (classmap) i autoloader mniej szuka na dysku. Flaga `-o` oznacza `--optimize`. Nie zmienia `composer.json` ani locka. Ma sens na produkcji i w obrazie wdrożenia. W codziennej pracy optymalizacja bywa mniej wygodna, bo nowa klasa spoza mapy wymaga przebudowy. W tym małym projekcie zysk jest pomijalny; warto znać flagę, bo Laravel używa jej przy wdrożeniu.

### `composer show`

Wypisuje zainstalowane pakiety albo szczegóły jednego pakietu. Nie zmienia plików projektu. Służy do sprawdzenia, co naprawdę jest w `vendor/`. Na produkcji może pomóc w diagnostyce, ale nie jest krokiem wdrożenia.

### `composer outdated`

Porównuje zainstalowane wersje z nowszymi, które mieszczą się w ograniczeniach albo są dostępne w ogóle. Nie zapisuje locka, dopóki nie poprosimy o aktualizację. Używamy przed świadomym `update`, żeby zobaczyć skalę zmian. Na produkcji nie aktualizuje się pakietów tym poleceniem.

### `composer validate`

Sprawdza składnię i sens `composer.json`. Nie instaluje pakietów i nie zmienia locka. Warto uruchamiać po ręcznej edycji pliku. Może być częścią kontroli w ciągłej integracji. Na produkcji niczego nie naprawia.

### `composer diagnose`

Sprawdza środowisko: dostęp do Packagist, wersję Composera, typowe problemy konfiguracji. Nie modyfikuje plików projektu. Używamy, gdy install kończy się błędem sieci albo konfiguracji. Na serwerze produkcyjnym bywa pomocne przy awarii wdrożenia, ale nie zastępuje install.

### `composer audit`

Sprawdza zainstalowane pakiety pod kątem znanych podatności. Nie zmienia `composer.json` ani locka. Używamy regularnie w rozwoju i w ciągłej integracji. Na produkcji może być kontrolą, nie jest sposobem instalacji poprawki. Poprawkę wnosi świadoma zmiana wersji i nowy lock.

### `composer check-platform-reqs`

Sprawdza, czy wersja PHP i wymagane rozszerzenia na tej maszynie spełniają wymagania pakietów. Nie zmienia plików projektu. Używamy przed wdrożeniem i gdy program „działa u mnie”. W tym projekcie wymaganiem platformy jest PHP co najmniej 8.3. Na produkcji jest to tanie sprawdzenie przed install, a nie zamiennik install.

### `composer install --no-dev --optimize-autoloader`

Odtwarza lock bez pakietów z `require-dev` i buduje zoptymalizowany autoloader. Nie poluzowuje wersji. To typowe polecenie na produkcji: ten sam lock co w teście, bez narzędzi deweloperskich, z mapą klas. Nie używamy go jako jedynego środowiska codziennej pracy, jeśli testy potrzebują pakietów dev. Ten projekt nie ma pakietów dev, więc różnica sprowadza się do optymalizacji autoloadera.

## Czego nie robić

Nie edytuje się katalogu `vendor/` i nie commituje się go, gdy zależności da się odtworzyć z locka. Nie uruchamia się `update` na serwerze zamiast `install`. Nie commituje się sekretów w `composer.json`. Packagist jest publiczny: prywatny pakiet wymaga własnego repozytorium, a nie wrzucenia klucza do pliku, który trafia do historii.
