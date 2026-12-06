<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dane REGON (Eloquent) – tabela customers_regon.
 */
final class CustomerRegon extends Model
{
    protected $table = 'customers_regon';

    protected $fillable = [
        'customer_id',
        'regon',
        'legal_form',
        'pkd_code',
        'pkd_description',
        'start_date',
        'voivodeship',
        'county',
        'commune',
        'employee_count',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
