<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    protected $fillable = [
        'produk_id',
        'order_id',
        'amount',
        'sub_total',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
