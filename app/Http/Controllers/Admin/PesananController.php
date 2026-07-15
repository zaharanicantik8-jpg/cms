<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PesananController extends Controller
{
   public function index()
{
    // Menggunakan DB::table agar lebih aman dari konflik model
    $transactions = \Illuminate\Support\Facades\DB::table('PESANAN')->get();
    
    return view('admin.pesanan.index', compact('transactions'));
}
}