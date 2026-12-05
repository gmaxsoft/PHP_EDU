<?php

declare(strict_types=1);

/**
 * TEMAT: self, static i parent
 *
 * Minimalna wersja: PHP 8.3
 *
 * DEFINICJA:
 * self wskazuje klasę, w której napisano kod. static wskazuje klasę,
 * na której wywołanie się zaczęło (późne wiązanie statyczne, Late Static
 * Binding). parent wskazuje klasę bazową względem miejsca zapisu.
 *
 * JAK TO DZIAŁA:
 * new self() zawsze tworzy klasę autora metody, nawet gdy metodę wywołano
 * na potomku. new static() tworzy klasę wywołania. parent::method()
 * uruchamia wersję rodzica i nie jest tym samym co super-wywołanie
 * „tej samej klasy”. Wczesne wiązanie self jest przewidywalne i często
 * właściwe. Późne wiązanie jest właściwe, gdy hierarchia ma zachować typ
 * potomka, na przykład w metodzie wytwórczej.
 *
 * KIEDY UŻYWAMY:
 * self, gdy metoda świadomie zostaje przy klasie, która ją napisała.
 * static, gdy potomkowie mają dostać własny obiekt albo własną stałą.
 * parent, gdy nadpisanie chce dołożyć coś do zachowania bazy, a nie zastąpić je całkowicie.
 *
 * KIEDY NIE UŻYWAMY:
 * Nie używamy static „na zapas” w klasie final, która nie ma potomków.
 * Nie sięgamy po parent, gdy nadpisanie miało właśnie odciąć zachowanie bazy.
 * Mylenie self ze static jest błędem logicznym: program działa, ale zwraca
 * obiekt nie tej klasy, której oczekuje wywołujący.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Metody wytwórcze modeli i budowniczych zapytań używają static, żeby
 * własny model aplikacji nie został po drodze zamieniony w klasę bazową
 * frameworka. Własne hierarchie powinny robić ten wybór świadomie.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.late-static-bindings.php
 */

echo '=== TEMAT: self, static i parent ===' . PHP_EOL;

class BaseNotice
{
    public static function makeWithSelf(string $text): self
    {
        return new self($text);
    }

    public static function makeWithStatic(string $text): static
    {
        return new static($text);
    }

    public function __construct(public readonly string $text)
    {
    }

    public function label(): string
    {
        return 'baza: ' . $this->text;
    }
}

class ChildNotice extends BaseNotice
{
    public function label(): string
    {
        return 'potomek + ' . parent::label();
    }
}

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$lost = ChildNotice::makeWithSelf('FV');
echo 'ANTYPRZYKŁAD self tworzy: ' . $lost::class . PHP_EOL;
echo 'Wywołanie poszło na potomku, a obiekt jest klasy bazowej. To zwykle niezgodne z intencją fabryki.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$kept = ChildNotice::makeWithStatic('FV');
echo 'POPRAWNY PRZYKŁAD static tworzy: ' . $kept::class . PHP_EOL;
echo 'parent:: w nadpisanej metodzie: ' . $kept->label() . PHP_EOL;

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
ANTYPRZYKŁAD self tworzy: BaseNotice
Wywołanie poszło na potomku, a obiekt jest klasy bazowej. To zwykle niezgodne z intencją fabryki.
POPRAWNY PRZYKŁAD static tworzy: ChildNotice
parent:: w nadpisanej metodzie: potomek + baza: FV
*/

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * self wiąże wcześnie, static późno, parent sięga do bazy. Fabryka
 * przeznaczone dla potomków zwraca static. Sięganie po rodzica ma sens,
 * gdy naprawdę dokładamy coś do jego zachowania.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/language.oop5.late-static-bindings.php
 */
