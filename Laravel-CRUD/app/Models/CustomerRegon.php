<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dane REGON – tabela customers_regon.
 */
class CustomerRegon extends Model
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

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
