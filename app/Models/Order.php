<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'costumer_id',
        'sale_date',
        'total_price',
        'total_pay',
        'total_return',
        'points_earned',
        'points_used',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function costumer()
    {
        return $this->belongsTo(Costumer::class, 'costumer_id');
    }

    public function details()
    {
        return $this->hasMany(DetailOrder::class, 'order_id');
    }
}
