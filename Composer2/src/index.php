<?php

// Ładuje autoloader Composera – dzięki temu działają use / new dla paczek z vendor/
// dirname(__DIR__) = katalog Composer2/ (rodzic src/), bo vendor leży obok composer.json
require_once dirname(__DIR__) . '/vendor/autoload.php';

// IOFactory – „fabryka” odczytu/zapisu plików Excel (xlsx, xls, ods, csv…)
use PhpOffice\PhpSpreadsheet\IOFactory;

// Tworzy loader .env wskazujący na katalog projektu (tam leży plik .env)
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));

// Wczytuje pary KEY=VALUE z .env do $_ENV / getenv()
$dotenv->load();

// Wymaga obecności i niepustych wartości – bez nich skrypt padnie od razu z jasnym błędem
$dotenv->required(['EXCEL_PATH', 'EXCEL_SHEET'])->notEmpty();

// Ścieżka do pliku .xlsx względem katalogu projektu (nie src/)
$excelPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(
    ['/', '\\'],
    DIRECTORY_SEPARATOR,
    $_ENV['EXCEL_PATH'],
);

// Nazwa arkusza z .env (w customers.xlsx eksportu MVC-Composer arkusz nazywa się „Firmy”)
$sheetName = $_ENV['EXCEL_SHEET'];

try {
    // Sprawdzenie, czy plik w ogóle istnieje na dysku
    if (!is_file($excelPath)) {
        throw new RuntimeException("Nie znaleziono pliku Excel: {$excelPath}");
    }

    // Wczytuje cały skoroszyt z dysku (automatycznie wykrywa format po rozszerzeniu)
    $spreadsheet = IOFactory::load($excelPath);

    // Wybiera konkretny arkusz po nazwie (alternatywa: getActiveSheet() / getSheet(0))
    $sheet = $spreadsheet->getSheetByName($sheetName);
    if ($sheet === null) {
        throw new RuntimeException("Brak arkusza o nazwie: {$sheetName}");
    }

    // Odczyt pojedynczych komórek po adresie A1 / B2 / C2 …
    // Wiersz 1 = nagłówki (ID, Nazwa, KRS…), wiersz 2 = pierwsza firma
    $headerId = $sheet->getCell('A1')->getValue();       // nagłówek kolumny ID
    $headerName = $sheet->getCell('B1')->getValue();     // nagłówek kolumny Nazwa
    $headerKrs = $sheet->getCell('C1')->getValue();      // nagłówek kolumny KRS

    $firstId = $sheet->getCell('A2')->getCalculatedValue();   // ID pierwszej firmy
    $firstName = $sheet->getCell('B2')->getCalculatedValue(); // Nazwa pierwszej firmy
    $firstKrs = $sheet->getCell('C2')->getCalculatedValue();  // KRS pierwszej firmy
    $firstCity = $sheet->getCell('G2')->getCalculatedValue(); // Miasto (kolumna G)

    // getValue() – surowa wartość z komórki
    // getCalculatedValue() – wynik formuły, jeśli komórka ma formułę (dla zwykłego tekstu = to samo)

    echo "Plik: {$excelPath}\n";
    echo "Arkusz: {$sheetName}\n\n";

    echo "Nagłówki (wiersz 1):\n";
    echo "  A1={$headerId}, B1={$headerName}, C1={$headerKrs}\n\n";

    echo "Pierwsza firma (wiersz 2):\n";
    echo "  A2 (ID)     = {$firstId}\n";
    echo "  B2 (Nazwa)  = {$firstName}\n";
    echo "  C2 (KRS)    = {$firstKrs}\n";
    echo "  G2 (Miasto) = {$firstCity}\n";

    // Przykład: kilka kolejnych nazw firm z kolumny B (wiersze 2–6)
    echo "\nNazwy firm B2:B6:\n";
    for ($row = 2; $row <= 6; $row++) {
        // Adres komórki budujemy stringiem, np. B2, B3…
        $name = $sheet->getCell('B' . $row)->getCalculatedValue();
        echo "  B{$row} = {$name}\n";
    }
} catch (Throwable $e) {
    // Wszelkie błędy: brak pliku, zły arkusz, problem z parsowaniem xlsx itd.
    echo 'Błąd: ' . $e->getMessage() . "\n";
    exit(1);
}
