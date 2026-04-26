<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products';
    protected $fillable = ['nama', 'deskripsi', 'harga', 'gambar', 'category_id'];

    public function category()
{
    return $this->belongsTo(Category::class);
}
public function Items()
{
    return $this->hasMany(OrderItem::class, 'product_id');
}
}
