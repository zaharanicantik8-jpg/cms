<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        // Admin melihat SEMUA transaksi dari seluruh pelanggan
        // Menggunakan nama tabel 'TRANSACTION' sesuai skema database Anda
        $transactions = DB::table('TRANSACTION')
            ->orderBy('CREATED_AT', 'DESC')
            ->get();
            
        // Mengembalikan ke halaman view khusus admin
        return view('admin.pesanan.index', compact('transactions'));
    }

    public function show($id)
    {
        // Admin mencari transaksi berdasarkan ID tanpa filter USER_ID (bisa melihat milik siapa saja)
        $transaction = DB::table('TRANSACTION')
            ->where('ID', $id)
            ->first();

        if (!$transaction) {
            abort(404); // Atau redirect()->route('pesanan.index')->with('error', 'Pesanan tidak ditemukan');
        }

        // Mengembalikan ke halaman detail khusus admin
        return view('admin.pesanan.show', compact('transaction'));
    }
}