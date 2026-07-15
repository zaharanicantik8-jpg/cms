<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class KatalogController extends Controller
{
    public function index()
    {
        // Menambahkan kolom 'IMAGE' ke dalam daftar select
        $products = DB::table('PRODUCT')
            ->select(
                'ID',
                'NAME',
                'PRICE_SELL',
                'STOK',
                'DESCRIPTION',
                'IMAGE'
            )
            ->where('STOK', '>', 0)
            ->get();
        
        return view('front.katalog.index', compact('products'));
    }
}