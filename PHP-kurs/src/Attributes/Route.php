<?php

declare(strict_types=1);

namespace App\Attributes;

use Attribute;

/**
 * Metadana opisująca ścieżkę i metodę protokołu HTTP
 * (Hypertext Transfer Protocol – protokół przesyłania dokumentów hipertekstowych).
 *
 * Sam atrybut niczego nie routuje. Jest informacją odczytywaną
 * przez Reflection API (Application Programming Interface – interfejs programistyczny).
 * To przykład dydaktyczny, a nie router frameworka Laravel.
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
final readonly class Route
{
    public function __construct(
        public string $path,
        public string $method = 'GET',
    ) {
    }
}
