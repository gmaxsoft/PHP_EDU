<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Prosty model – reprezentuje dane przekazywane do widoku.
 *
 * Nie korzysta z bazy danych. W pełnej aplikacji tu pojawią się
 * reguły dziedziny albo dostęp do magazynu danych.
 */
final readonly class Message
{
    public function __construct(
        public string $text,
    ) {
    }
}
