<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // Sesuaikan dengan model Produk kamu
use App\Models\Category;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID kategori pertama sebagai contoh relasi
        $kategoriSembako = Category::where('name', 'Beras & Sembako')->first()?->id ?? 1;
        $kategoriMinyak = Category::where('name', 'Minyak Goreng')->first()?->id ?? 2;

        // Data produk tiruan sesuai kolom di index & controller kamu
    Product::create([
    'name' => 'Beras Pandan Wangi 5kg',
    'category_id' => $kategoriSembako,
    'price_buy' => 65000,
    'price_sell' => 75000,
    'stok' => 100,
    'expired_date' => Carbon::now()->addYears(2),
    'description' => 'Beras Pandan Wangi kualitas premium',
    'created_by' => 1,
    'updated_by' => 1,
]);

Product::create([
    'name' => 'Minyak Goreng SunCo 2L',
    'category_id' => $kategoriMinyak,
    'price_buy' => 32000,
    'price_sell' => 38500,
    'stok' => 100,
    'expired_date' => Carbon::now()->addYear(),
    'description' => 'Minyak goreng berkualitas',
    'created_by' => 1,
    'updated_by' => 1,
]);
}}