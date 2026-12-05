<?php

declare(strict_types=1);

/**
 * Bootstrap – ręczny autoload PSR-4 dla przestrzeni App\,
 * dopóki nie wygenerowano vendor/autoload.php.
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require_once $path;
    }
});
