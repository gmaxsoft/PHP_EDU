<?php

declare(strict_types=1);

/**
 * TEMAT: Uruchamianie przykładów edukacyjnych
 *
 * Minimalna wersja: PHP 8.3
 *
 * Skrypt uruchamia pliki lekcji tym samym interpreterem (PHP_BINARY).
 * Przed uruchomieniem porównuje „Minimalna wersja” zapisaną w pliku
 * z wersją bieżącego interpretera. Przykład nowszy niż interpreter
 * jest pomijany, a nie zgłaszany jako błąd.
 *
 * Pomijane są również: katalog vendor, katalog src (biblioteka klas),
 * ten katalog scripts oraz pliki oznaczone w komentarzu jako
 * „@executable false”.
 */

$root = dirname(__DIR__);
$phpBinary = PHP_BINARY;
$currentVersion = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

$files = collectExampleFiles($root);
$ran = 0;
$skipped = [];
$failed = [];

echo 'Interpreter: ' . PHP_VERSION . PHP_EOL;
echo 'Katalog projektu: ' . $root . PHP_EOL . PHP_EOL;

foreach ($files as $path) {
    $contents = file_get_contents($path);
    if ($contents === false) {
        $failed[] = [$path, 'Nie udało się odczytać pliku.'];
        continue;
    }

    $required = requiredPhpVersion($path, $contents);
    $relative = relativePath($root, $path);

    if (version_compare($currentVersion, $required, '<')) {
        $skipped[] = [$relative, $required];
        echo 'POMINIĘTO (wymaga PHP ' . $required . '): ' . $relative . PHP_EOL . PHP_EOL;
        continue;
    }

    echo str_repeat('=', 72) . PHP_EOL;
    echo 'URUCHOMIENIE: ' . $relative . PHP_EOL;
    echo str_repeat('=', 72) . PHP_EOL;

    $result = runPhp([$phpBinary, $path]);
    echo $result['output'] . PHP_EOL . PHP_EOL;
    $ran++;

    if ($result['exitCode'] !== 0) {
        $failed[] = [$relative, 'Kod zakończenia: ' . $result['exitCode']];
    }
}

echo str_repeat('-', 72) . PHP_EOL;
echo 'Uruchomione przykłady: ' . $ran . PHP_EOL;
echo 'Pominięte ze względu na wersję: ' . count($skipped) . PHP_EOL;

foreach ($skipped as [$relative, $required]) {
    echo '  PHP ' . $required . ' wymagane przez ' . $relative . PHP_EOL;
}

if ($failed === []) {
    echo 'Wszystkie uruchomione przykłady zakończyły się poprawnie.' . PHP_EOL;
    exit(0);
}

echo 'Przykłady zakończone błędem: ' . count($failed) . PHP_EOL;
foreach ($failed as [$relative, $message]) {
    echo '  ' . $relative . ' — ' . $message . PHP_EOL;
}

exit(1);

/**
 * @return list<string>
 */
function collectExampleFiles(string $root): array
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );

    $files = [];
    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo || !$file->isFile()) {
            continue;
        }

        if (strtolower($file->getExtension()) !== 'php') {
            continue;
        }

        $path = $file->getPathname();
        $normalized = str_replace('\\', '/', $path);
        if (preg_match('#/(vendor|src|scripts)/#', $normalized) === 1) {
            continue;
        }

        $contents = file_get_contents($path);
        if ($contents === false) {
            continue;
        }

        if (preg_match('/@executable\s+false/', $contents) === 1) {
            continue;
        }

        $files[] = $path;
    }

    sort($files);

    return $files;
}

/**
 * @param list<string> $command
 * @return array{exitCode: int, output: string}
 */
function runPhp(array $command): array
{
    $process = proc_open(
        $command,
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
        null,
        null,
        ['bypass_shell' => true],
    );

    if (!is_resource($process)) {
        return ['exitCode' => 1, 'output' => 'Nie udało się uruchomić interpretera.'];
    }

    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    return [
        'exitCode' => proc_close($process),
        'output' => trim((string) $output . PHP_EOL . (string) $error),
    ];
}

function requiredPhpVersion(string $path, string $contents): string
{
    if (preg_match('/Minimalna wersja:\s*PHP\s+(\d+\.\d+)/', $contents, $matches) === 1) {
        return $matches[1];
    }

    $normalized = str_replace('\\', '/', $path);
    if (str_contains($normalized, '/php85/')) {
        return '8.5';
    }

    if (str_contains($normalized, '/php84/')) {
        return '8.4';
    }

    return '8.3';
}

function relativePath(string $root, string $path): string
{
    $root = rtrim(str_replace('\\', '/', $root), '/') . '/';
    $normalized = str_replace('\\', '/', $path);

    if (str_starts_with($normalized, $root)) {
        return substr($normalized, strlen($root));
    }

    return $normalized;
}
