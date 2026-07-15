<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class CustomerSeeder extends Seeder
{
    public function run(): void
{
    // Ganti truncate() dengan delete() agar aman dari Foreign Key
    \App\Models\Customer::query()->delete(); 

    \App\Models\Customer::create([
        'name'    => 'Budi Santoso',
        'address' => 'Jl. Raya Menteng No. 42, Jakarta Pusat',
        'phone'   => '+62 812-3456-7890',
        'email'   => 'budi.santoso@example.com',
    ]);
}
}