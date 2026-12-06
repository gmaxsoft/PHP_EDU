<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pomoc de minimis – tabela customers_pomoc (bez FK do customers).
 */
class CustomerPomoc extends Model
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

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'granted_at' => 'date',
        ];
    }
}
