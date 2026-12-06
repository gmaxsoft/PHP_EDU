<?php

declare(strict_types=1);

namespace App\Models;

/** Prosty model przekazywany do widoku startowego. */
final readonly class Message
{
    public function __construct(
        public string $text,
    ) {
    }
}
