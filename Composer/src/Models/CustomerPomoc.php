<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pomoc de minimis – tabela customers_pomoc (bez FK do customers).
 */
final class CustomerPomoc extends Model
{
    protected $table = 'customers_pomoc';

    protected $fillable = [
        'beneficiary_name',
        'krs',
        'nip',
        'amount',
        'currency',
        'granted_at',
        'program_name',
        'decision_number',
        'granting_authority',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'granted_at' => 'date',
    ];
}
