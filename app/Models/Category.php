<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model // Ubah 'categories' menjadi 'Category'
{
    use HasFactory;

    protected $table = 'CATEGORY'; 
    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id'); // Pastikan Model Product ada
    }
}