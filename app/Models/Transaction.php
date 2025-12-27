<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'customer_id',
        'from_currency',
        'to_currency',
        'amount_from',
        'exchange_rate',
        'amount_to',
        'base_amount_aed',
        'fee_aed',
        'reference'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function ledgerEntries()
    {
        return $this->hasMany(LedgerEntry::class);
    }
}
