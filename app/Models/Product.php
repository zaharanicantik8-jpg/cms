<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'Product';

   protected $fillable = [
    'category_id',
    'name',
    'price_buy',
    'price_sell',
    'stok',
    'expired_date',
    'description',
    'image',
];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}