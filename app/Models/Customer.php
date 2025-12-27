<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone'];

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function rates()
    {
        return $this->hasMany(CustomerRate::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
