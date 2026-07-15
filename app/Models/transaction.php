<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaction extends Model
{
    use HasFactory;

    protected $table = 'TRANSACTION';

    /**
     * Hubungan relasi ke model Customer dengan toleransi Case-Sensitivity Oracle
     */
    public function customer()
    {
        // Mencoba menghubungkan lewat CUSTOMER_ID (Huruf Besar) ke primary key 'id' atau 'ID'
        return $this->belongsTo(customer::class, 'CUSTOMER_ID', 'ID')
                    ->withDefault([
                        'NAME' => 'Pelanggan FreshHarvest',
                        'name' => 'Pelanggan FreshHarvest'
                    ]);
    }

    public function transaction_details()
    {
        return $this->hasMany(transaction_detail::class, 'TRANSACTION_ID', 'ID');
    }
}