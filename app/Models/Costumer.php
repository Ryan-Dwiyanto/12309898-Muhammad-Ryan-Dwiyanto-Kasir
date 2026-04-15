<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Costumer extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'total_point',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'costumer_id');
    }
}
