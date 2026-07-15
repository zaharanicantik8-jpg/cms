<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaction_detail extends Model
{
    use HasFactory;

    protected $table = 'TRANSACTION_DETAIL';

    /**
     * Hubungan ke model Product
     */
    public function product()
    {
        return $this->belongsTo(products::class, 'PRODUCT_ID', 'id');
    }

    /**
     * Hubungan balik ke induk Transaction
     */
    public function transaction()
    {
        return $this->belongsTo(transaction::class, 'TRANSACTION_ID', 'id');
    }
}