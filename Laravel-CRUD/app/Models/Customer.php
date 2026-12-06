<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Firma (Eloquent) – tabela customers.
 */
class Customer extends Model
{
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
        return $this->hasOne(CustomerRegon::class);
    }
}
