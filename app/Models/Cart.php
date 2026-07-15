<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    // Penting: Oracle butuh nama tabel dalam huruf besar
    protected $table = 'CARTS'; 
    
    protected $fillable = ['user_id', 'name', 'price', 'quantity', 'image_url'];
}