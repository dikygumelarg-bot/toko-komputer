<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class order extends Model
{
 protected $table = 'orders';
    protected $fillable = ['user_id', 'customer_nama', 'customer_nomor','customer_email', 'customer_alamat', 'total_harga','status'];
    public function user()
{
    return $this->belongsTo(User::class);
}
public function items()
{
    return $this->hasMany(OrderItem::class);
}
}
 
