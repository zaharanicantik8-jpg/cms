<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Gunakan 'Category' (kapital)

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Bumbu Dapur'],
            ['name' => 'Minuman'],
            ['name' => 'Makanan'],
            ['name' => 'Kecantikan'],
            ['name' => 'Ciki'],
            ['name' => 'Mainan'],
            ['name' => 'Alat Sekolah'],

        
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(['name' => $data['name']], $data);
        }
    }
}