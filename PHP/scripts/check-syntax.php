<?php

declare(strict_types=1);

/**
 * TEMAT: Sprawdzanie składni przykładów
 *
 * Minimalna wersja: PHP 8.3
 *
 * Skrypt rekurencyjnie wyszukuje pliki PHP, pomija katalog vendor
 * oraz pliki wymagające nowszego interpretera niż aktualnie uruchomiony.
 * Składnię sprawdza poleceniem `php -l`, wywołanym przez PHP_BINARY,
 * czyli ten sam interpreter, który uruchomił ten skrypt.
 *
 * Dzięki temu przykłady PHP 8.5 nie są parsowane przez PHP 8.3 ani 8.4:
 * ich składnia zostałaby uznana za błędną, choć w docelowej wersji jest poprawna.
 */

$root = dirname(__DIR__);
$phpBinary = PHP_BINARY;
$currentVersion = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;

$files = collectPhpFiles($root);
$checked = 0;
$skipped = [];
$failed = [];

foreach ($files as $path) {
    $contents = file_get_contents($path);
    if ($contents === false) {
        $failed[] = [$path, 'Nie udało się odczytać pliku.'];
        continue;
    }

    $required = requiredPhpVersion($path, $contents);
    if (version_compare($currentVersion, $required, '<')) {
        $skipped[] = [$path, $required];
        continue;
    }

    $result = runPhp([$phpBinary, '-l', $path]);
    $checked++;

    if ($result['exitCode'] !== 0) {
        $failed[] = [$path, trim($result['output'])];
    }
}

echo 'Interpreter: ' . PHP_VERSION . PHP_EOL;
echo 'PHP_BINARY: ' . $phpBinary . PHP_EOL;
echo 'Sprawdzone pliki: ' . $checked . PHP_EOL;
echo 'Pominięte ze względu na wersję: ' . count($skipped) . PHP_EOL;

foreach ($skipped as [$path, $required]) {
    echo '  pominięto (wymaga PHP ' . $required . '): ' . relativePath($root, $path) . PHP_EOL;
}

if ($failed === []) {
    echo 'Składnia sprawdzonych plików jest poprawna.' . PHP_EOL;
    exit(0);
}

echo 'Błędy składni: ' . count($failed) . PHP_EOL;
foreach ($failed as [$path, $message]) {
    echo relativePath($root, $path) . PHP_EOL;
    echo $message . PHP_EOL;
}

exit(1);

/**
 * @return list<string>
 */
function collectPhpFiles(string $root): array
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
        if (preg_match('#/vendor/#', $normalized) === 1) {
            continue;
        }

        $files[] = $path;
    }

    sort($files);

    return $files;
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

/**
 * Uruchamia interpreter bez powłoki i z zamkniętym standardowym wejściem.
 * Samo `php -l` bez pliku czyta kod ze stdin i potrafi zawisnąć.
 *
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

function relativePath(string $root, string $path): string
{
    $root = rtrim(str_replace('\\', '/', $root), '/') . '/';
    $normalized = str_replace('\\', '/', $path);

    if (str_starts_with($normalized, $root)) {
        return substr($normalized, strlen($root));
    }

    return $normalized;
}
