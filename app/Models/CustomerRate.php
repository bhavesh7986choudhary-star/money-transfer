<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRate extends Model
{
    protected $fillable = [
        'customer_id',
        'from_currency',
        'to_currency',
        'rate'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
