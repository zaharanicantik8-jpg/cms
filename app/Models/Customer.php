<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- IMPORT INI
use Illuminate\Notifications\Notifiable; // <-- Tambahkan ini jika ingin kirim notifikasi

class Customer extends Authenticatable // Sekarang dia mewarisi Authenticatable yang benar
{
    use HasFactory, Notifiable;

    protected $table = 'customer'; 

    protected $fillable = [
        'name',
        'email',
        'password',
        'address',
        'phone',
    ];

    // Tambahkan casting untuk password agar aman
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}