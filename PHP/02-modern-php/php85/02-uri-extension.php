<?php

declare(strict_types=1);

/**
 * TEMAT: Rozszerzenie URI
 *
 * Minimalna wersja: PHP 8.5
 *
 * DEFINICJA:
 * Rozszerzenie URI (Uniform Resource Identifier – ujednolicony identyfikator
 * zasobu) jest w PHP 8.5 dostępne zawsze. Klasa Uri\Rfc3986\Uri analizuje
 * i składa adresy zgodnie z dokumentem RFC 3986. Osobna klasa Uri\WhatWg\Url
 * obsługuje standard adresów WHATWG (Web Hypertext Application Technology
 * Working Group – grupa standaryzująca technologie aplikacji hipertekstowych),
 * bliższy temu, jak adresy interpretują przeglądarki.
 *
 * JAK TO DZIAŁA:
 * Konstruktor Uri\Rfc3986\Uri przyjmuje napis i zwraca obiekt tylko do odczytu.
 * Metody getHost(), getPath() i getScheme() oddają składniki po normalizacji.
 * Metody withPath() i withQuery() nie zmieniają istniejącego obiektu:
 * zwracają nowy. parse() zwraca null, gdy napisu nie da się przyjąć,
 * zamiast zgłaszać wyjątek. Konstruktor w takiej sytuacji zgłasza
 * Uri\InvalidUriException.
 *
 * To nie jest zamiennik całej walidacji biznesowej. Poprawny składniowo
 * adres może wskazywać host, do którego aplikacja nie powinna wysyłać danych.
 *
 * KIEDY UŻYWAMY:
 * Gdy program składa, porównuje albo przepisuje adres i błędy parse_url()
 * (niespójne traktowanie brzegowych napisów, tablica bez gwarancji kluczy)
 * zaczynają mieć znaczenie.
 *
 * KIEDY NIE UŻYWAMY:
 * Gdy potrzebny jest wyłącznie host z już zaufanego, stałego adresu
 * i prosty odczyt wystarcza. Nie używamy rozszerzenia jako filtra
 * bezpieczeństwa przeciwko żądaniom do wewnętrznej sieci – do tego
 * służy osobna polityka dozwolonych hostów i schematów.
 *
 * POWIĄZANIE Z LARAVEL 13:
 * Generator adresów frameworka składa trasy aplikacji. Rozszerzenie URI
 * przydaje się na granicy z adresami zewnętrznymi: przekierowania,
 * adresy powrotne płatności, pozwolenia na hosty. Polityka „które hosty
 * są nasze” nadal należy do aplikacji, nie do parsera.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/book.uri.php
 * https://www.php.net/manual/en/class.uri-rfc3986-uri.php
 */

use Uri\InvalidUriException;
use Uri\Rfc3986\Uri;

echo '=== TEMAT: rozszerzenie URI ===' . PHP_EOL;

// =============================================
// ANTYPRZYKŁAD – TAK NIE NALEŻY ROBIĆ
// =============================================

$parts = parse_url('https://php.net/releases/8.5/en.php');
$host = is_array($parts) ? ($parts['host'] ?? '') : '';
echo 'ANTYPRZYKŁAD parse_url() bywa wystarczający dla prostego adresu: ' . $host . PHP_EOL;
echo 'Słabnie, gdy trzeba bezpiecznie składać składniki i odróżnić błąd parsowania od braku klucza.' . PHP_EOL;

// =============================================
// POPRAWNY PRZYKŁAD – ZALECANE ROZWIĄZANIE
// =============================================

$uri = new Uri('https://php.net/releases/8.5/en.php');
echo 'Schemat: ' . (string) $uri->getScheme() . PHP_EOL;
echo 'Host: ' . (string) $uri->getHost() . PHP_EOL;
echo 'Ścieżka: ' . $uri->getPath() . PHP_EOL;

$withQuery = $uri->withQuery('lang=pl');
echo 'Obiekt źródłowy bez zapytania: ' . $uri->toString() . PHP_EOL;
echo 'Nowy obiekt z zapytaniem: ' . $withQuery->toString() . PHP_EOL;

$rejected = Uri::parse('http://[');
echo 'parse() dla niepoprawnego napisu zwraca null: ' . var_export($rejected, true) . PHP_EOL;

try {
    new Uri('http://[');
    echo 'Konstruktor nie powinien przyjąć tego napisu.' . PHP_EOL;
} catch (InvalidUriException) {
    echo 'Konstruktor zgłasza InvalidUriException zamiast zwracać null.' . PHP_EOL;
}

// =============================================
// OCZEKIWANY WYNIK
// =============================================

/*
 * Host odczytany z oficjalnego przykładu to php.net.
 * withQuery() zwraca nowy obiekt, a źródłowy adres pozostaje bez zapytania.
 * parse() zwraca null, konstruktor zgłasza Uri\InvalidUriException.
 */

// =============================================
// PODSUMOWANIE
// =============================================

/*
 * Uri\Rfc3986\Uri rozkłada i składa adres zgodnie z RFC 3986.
 * Obiekt jest niemutowalny. parse() sygnalizuje niepowodzenie przez null,
 * konstruktor przez InvalidUriException. Parser nie zastępuje listy
 * dozwolonych hostów.
 *
 * Dokumentacja:
 * https://www.php.net/manual/en/class.uri-rfc3986-uri.php
 */
