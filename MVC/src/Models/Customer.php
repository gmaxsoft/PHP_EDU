<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Firma (Eloquent) – tabela customers.
 */
final class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'krs',
        'nip',
        'street',
        'postal_code',
        'city',
    ];

    public function regon(): HasOne
    {
        return $this->hasOne(CustomerRegon::class, 'customer_id');
    }
}
