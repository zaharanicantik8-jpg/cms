<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // 1. Query Total Pendapatan
        $query = DB::table('TRANSACTION');
        if ($startDate && $endDate) {
            $query->whereRaw("TRUNC(TRANSACTION_DATE) BETWEEN TO_DATE(?, 'YYYY-MM-DD') AND TO_DATE(?, 'YYYY-MM-DD')", [$startDate, $endDate]);
        }
        $totalPendapatan = $query->sum('TOTAL_PRICE') ?? 0;

        // 2. Query Produk Terlaris
        // Menggunakan select yang sangat spesifik untuk Oracle
        $produkQuery = DB::table('TRANSACTION_DETAIL')
            ->join('TRANSACTION', 'TRANSACTION_DETAIL.TRANSACTION_ID', '=', 'TRANSACTION.ID')
            ->join('PRODUCT', 'TRANSACTION_DETAIL.PRODUCT_ID', '=', 'PRODUCT.ID')
            ->select('PRODUCT.NAME', DB::raw('SUM(TRANSACTION_DETAIL.QTY) as TOTAL_TERJUAL'));

        if ($startDate && $endDate) {
            $produkQuery->whereRaw("TRUNC(TRANSACTION.TRANSACTION_DATE) BETWEEN TO_DATE(?, 'YYYY-MM-DD') AND TO_DATE(?, 'YYYY-MM-DD')", [$startDate, $endDate]);
        }

        $produkTerlaris = $produkQuery
            ->groupBy('PRODUCT.NAME')
            ->orderBy('TOTAL_TERJUAL', 'desc')
            ->limit(5)
            ->get();

        // 3. Tambahan: Kirim data bulan untuk grafik (opsional)
        $laporanBulanan = DB::table('TRANSACTION')
            ->select(DB::raw("TO_CHAR(TRANSACTION_DATE, 'MM-YYYY') as BULAN"), DB::raw('SUM(TOTAL_PRICE) as TOTAL'))
            ->groupBy(DB::raw("TO_CHAR(TRANSACTION_DATE, 'MM-YYYY')"))
            ->orderBy(DB::raw("TO_CHAR(TRANSACTION_DATE, 'MM-YYYY')"), 'desc')
            ->get();

        return view('admin.reports.index', compact(
            'totalPendapatan', 
            'produkTerlaris', 
            'laporanBulanan', 
            'startDate', 
            'endDate'
        ));
    }
}