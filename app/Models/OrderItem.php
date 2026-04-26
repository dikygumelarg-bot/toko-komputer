<?php

namespace App\Models;

use App\Models\Order;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
     protected $table = 'orders_items';
    protected $fillable = ['order_id', 'product_id', 'qty', 'price'];

  
public function order()
{
    return $this->belongsTo(Order::class);
}

public function products()
{
    return $this->belongsTo(Products::class, 'product_id');
}
}
