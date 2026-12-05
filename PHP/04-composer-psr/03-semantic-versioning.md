# Semantic Versioning

SemVer (Semantic Versioning – wersjonowanie semantyczne) opisuje numer wersji w postaci `MAJOR.MINOR.PATCH`, na przykład `13.2.1`.

- `MAJOR` rośnie, gdy zmiana łamie dotychczasowy kontrakt: kod napisany pod poprzednią wersję może przestać działać.
- `MINOR` rośnie, gdy dochodzi możliwość zgodna wstecz: stary kod działa, nowy może skorzystać z dodatku.
- `PATCH` rośnie, gdy poprawka nie zmienia kontraktu: błąd znika, a sposób wywołania zostaje.

Wersja `0.x` bywa traktowana jako jeszcze niestabilny kontrakt. Wtedy nawet minor potrafi coś złamać, zależnie od deklaracji autora. Po `1.0.0` obietnica jest czytelniejsza.

## Zakresy w composer.json

Zapis w `require` nie musi wskazywać jednej wersji co do poprawki. Najczęstszy operator `^` (caret) przy `^13.2.1` dopuszcza aktualizacje, które według SemVer nie łamią kontraktu: od tej wersji w górę, ale poniżej `14.0.0`. Operator `~` (tylda) jest węższy: `~13.2.1` dopuszcza zmiany patch w ramach `13.2`, a nie całą linię `13`.

Dokładny zestaw i tak ląduje w `composer.lock`. Zakres mówi, co wolno wybrać przy `composer update`. Lock mówi, co wybrano.

## Co jest zmianą łamiącą

W PHP do kontraktu należy nie tylko typ. Nazwa parametru też, jeśli ktoś woła funkcję argumentem nazwanym. Publiczna metoda, kształt wyjątku, wartość zapisanego enumu i format zdarzenia, którego słucha inny pakiet, są częścią obietnicy. Zmiana nazwy parametru „dla czytelności” może być zmianą MAJOR, choć typy zostały takie same.

Dopisanie opcjonalnego parametru na końcu zwykle jest zgodne wstecz. Dopisanie parametru wymaganego albo zmiana typu zwracanego na węższy często nie jest.

## Związek z Laravel

Numer główny frameworka, na przykład 13, grupuje linię, w której zespół obiecuje określony poziom zgodności. Aplikacja przypina się zakresem, a lock zamraża konkretne poprawki na czas testu i wdrożenia. `composer update` w linii `^13.0` może przynieść nowe możliwości minor i poprawki patch. Nie powinien przeskoczyć na kolejną wersję główną, dopóki zakres w `composer.json` tego nie pozwoli. Wejście na nowy major jest osobną decyzją: czyta się notatkę o zmianach łamiących, poprawia kod, aktualizuje zakres i dopiero wtedy lock.

SemVer nie wykrywa sam, czy autor pakietu dobrze ocenił swoją zmianę. Jest umową. Testy aplikacji i przeczytanie dziennika zmian pozostają konieczne.

Dokumentacja wersjonowania: <https://semver.org/>

Dokumentacja ograniczeń Composera: <https://getcomposer.org/doc/articles/versions.md>
