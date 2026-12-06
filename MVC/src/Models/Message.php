<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Prosty model przekazywany do widoku.
 *
 * Po skonfigurowaniu MySQL w .env możesz tu przejść na Eloquent
 * (extends Illuminate\Database\Eloquent\Model).
 */
final readonly class Message
{
    public function __construct(
        public string $text,
    ) {
    }
}
