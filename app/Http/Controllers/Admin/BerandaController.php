<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller // Pastikan nama class sama dengan nama file
{
   public function index()
{
    // 1. Definisikan semua variabel
    $totalSales = DB::table('TRANSACTION')->sum('TOTAL_PRICE');
        $totalProduk = DB::table('PRODUCT')->count();
        $totalCustomers = DB::table('USERS')->count();
        $totalOrders = DB::table('TRANSACTION')->count();
        $stokMenipis = DB::table('PRODUCT')->where('STOK', '<=', 10)->get();

        return view('admin.beranda', compact('totalSales', 'totalProduk', 'totalCustomers', 'totalOrders', 'stokMenipis'));
}
}
