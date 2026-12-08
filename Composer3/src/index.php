<?php

// Ładuje autoloader Composera – dzięki temu działają use / new dla paczek z vendor/
// dirname(__DIR__) = katalog Composer3/ (rodzic src/), bo vendor leży obok composer.json
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Główna klasa mPDF – renderuje HTML/CSS do pliku PDF
use Mpdf\Mpdf;

// Tworzy loader .env wskazujący na katalog projektu (tam leży plik .env)
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

// Wczytuje pary KEY=VALUE z .env do $_ENV / getenv()
$dotenv->load();

// Wymaga obecności i niepustych wartości – bez nich skrypt padnie od razu z jasnym błędem
$dotenv->required(['PDF_OUTPUT', 'PDF_TITLE'])->notEmpty();

// Tytuł dokumentu PDF (metadane + nagłówek w HTML)
$pdfTitle = $_ENV['PDF_TITLE'];

// Ścieżka wyjściowa względem katalogu projektu (nie src/)
$outputPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(
    ['/', '\\'],
    DIRECTORY_SEPARATOR,
    $_ENV['PDF_OUTPUT'],
);

// Katalog na plik PDF – utwórz, jeśli nie istnieje
$outputDir = dirname($outputPath);
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0775, true);
}

// Przykładowe dane „firm” (w prawdziwym projekcie: Eloquent / API / Excel)
$firmy = [
    ['krs' => '0000001764', 'nazwa' => 'Przykładowa Spółka A Sp. z o.o.', 'miasto' => 'Warszawa'],
    ['krs' => '0000123456', 'nazwa' => 'Przykładowa Spółka B S.A.', 'miasto' => 'Kraków'],
    ['krs' => '0000654321', 'nazwa' => 'Przykładowa Spółka C Sp.j.', 'miasto' => 'Wrocław'],
];

try {
    // Tworzy silnik mPDF (format A4, domyślne marginesy)
    // tempDir – katalog cache/tmp mPDF (musi być zapisywalny)
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'tempDir' => dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'mpdf-temp',
    ]);

    // Metadane dokumentu (właściwości PDF w czytniku)
    $mpdf->SetTitle($pdfTitle);
    $mpdf->SetAuthor('Composer3 / mPDF');

    // HTML + prosty CSS – mPDF obsługuje subset CSS (nie wszystko jak przeglądarka)
    $html = '
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12pt; color: #1c2430; }
        h1 { font-size: 18pt; margin-bottom: 4pt; }
        .meta { color: #5b6777; font-size: 10pt; margin-bottom: 16pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d7dee8; padding: 8pt; text-align: left; }
        th { background: #eef2f6; }
        tr:nth-child(even) td { background: #f7fafc; }
    </style>
</head>
<body>
    <h1>' . htmlspecialchars($pdfTitle, ENT_QUOTES, 'UTF-8') . '</h1>
    <p class="meta">Wygenerowano: ' . date('Y-m-d H:i:s') . '</p>
    <table>
        <thead>
            <tr>
                <th>Lp.</th>
                <th>KRS</th>
                <th>Nazwa</th>
                <th>Miasto</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($firmy as $i => $firma) {
        $lp = $i + 1;
        $html .= '
            <tr>
                <td>' . $lp . '</td>
                <td>' . htmlspecialchars($firma['krs'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($firma['nazwa'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($firma['miasto'], ENT_QUOTES, 'UTF-8') . '</td>
            </tr>';
    }

    $html .= '
        </tbody>
    </table>
</body>
</html>';

    // Parsuje HTML i buduje strony PDF w pamięci
    $mpdf->WriteHTML($html);

    // Zapisuje gotowy PDF na dysk (F = file; I = inline w przeglądarce; D = download)
    $mpdf->Output($outputPath, \Mpdf\Output\Destination::FILE);

    echo "PDF zapisany: {$outputPath}\n";
} catch (Throwable $e) {
    // Błędy mPDF / IO / konfiguracji
    echo 'Błąd: ' . $e->getMessage() . "\n";
    exit(1);
}
