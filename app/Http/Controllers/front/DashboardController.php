<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    // Mengarahkan ke file beranda.blade.php yang ada di folder front
    return view('front.beranda'); 
}

// public function __construct()
// {
//     $this->middleware('auth'); // HAPUS BARIS INI agar bisa diakses publik
// }

}