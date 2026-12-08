<?php

// Ładuje autoloader Composera – dzięki temu działają use / new dla paczek z vendor/
// dirname(__DIR__) = katalog Composer1/ (rodzic src/), bo vendor leży obok composer.json
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Klient HTTP Guzzle – wysyłanie requestów GET/POST itd.
use GuzzleHttp\Client;

// Wyjątek przy błędach 4xx od serwera (np. 400 Bad Request, 404 Not Found)
use GuzzleHttp\Exception\ClientException;

// Bazowy interfejs/wyjątek Guzzle – łapie też inne problemy HTTP/sieciowe Guzzle
use GuzzleHttp\Exception\GuzzleException;

// Tworzy loader .env wskazujący na katalog projektu (tam leży plik .env)
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

// Wczytuje pary KEY=VALUE z .env do $_ENV / getenv()
$dotenv->load();

// Wymaga obecności i niepustych wartości – bez nich skrypt padnie od razu z jasnym błędem
$dotenv->required(['KRS_BASE_URI', 'KRS_TIMEOUT'])->notEmpty();

// Numer KRS do odpytania API (10 cyfr; w dokumentacji OpenAPI to parametr {krs})
$krsNumber = (string) '0000001764';

// Buduje klienta HTTP ze wspólną konfiguracją dla wszystkich requestów
$client = new Client([
    // Bazowy adres API (z .env) – ścieżki względne doklejają się do tego URI
    'base_uri' => $_ENV['KRS_BASE_URI'],
    // Limit czasu oczekiwania na odpowiedź (sekundy)
    'timeout' => (float) $_ENV['KRS_TIMEOUT'] ?: 10.0,
    'headers' => [
        // Prosimy API o JSON w odpowiedzi
        'Accept' => 'application/json',
    ],
]);

try {
    // GET na zasób OdpisPelny/{numerKRS} – {krs} z docs to placeholder, tu wstawiamy $krsNumber
    $response = $client->request('GET', "OdpisPelny/{$krsNumber}", [
        'query' => [
            // P = rejestr przedsiębiorców; S = stowarzyszenia / fundacje itd.
            'rejestr' => 'P',
            // Format odpowiedzi wymagany przez API
            'format' => 'json',
        ],
    ]);

    // Ciało odpowiedzi (stream) → tekst JSON → tablica asocjacyjna PHP (true = assoc array)
    $data = json_decode($response->getBody(), true);

    // Nagłówek w konsoli – który KRS właśnie pobrano
    echo "Dane dla KRS {$krsNumber}:\n";

    // print_r – czytelne, ale „pionowe” i często nie mieści się w terminalu
    // print_r($data);

    // json_encode – kompaktowo, zwykle w jednej linii; UNICODE bez \uXXXX
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
} catch (ClientException $e) {
    // Błąd po stronie klienta HTTP (4xx) – np. zły numer KRS, zła ścieżka, 400
    echo 'Błąd klienta: ' . $e->getMessage();
} catch (GuzzleException $e) {
    // Inne błędy Guzzle (timeout, DNS, 5xx opakowane itd.)
    echo 'Błąd Guzzle: ' . $e->getMessage();
} catch (\Exception $e) {
    // Wszelkie pozostałe wyjątki PHP (np. niespodziewany błąd w json_decode / logice)
    echo 'Wystąpił błąd: ' . $e->getMessage();
}
