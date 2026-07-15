<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarisController extends Controller
{
    // ====== 1. READ (Hanya Melihat Saja) ======
    public function index(Request $request)
    {
        $categories = DB::table('CATEGORY')->get();

        $query = DB::table('PRODUCT')
            ->leftJoin('CATEGORY', 'PRODUCT.CATEGORY_ID', '=', 'CATEGORY.ID')
            ->select(
                'PRODUCT.*',
                'CATEGORY.NAME as NAMA_KATEGORI_WEB'
            );

        // Filter Pencarian
        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . strtoupper($request->search) . '%';
            $query->whereRaw('UPPER(PRODUCT.NAME) LIKE ?', [$searchTerm]);
        }

        // Filter Kategori
        if ($request->has('category') && $request->category != '' && $request->category != 'all') {
            $query->where('PRODUCT.CATEGORY_ID', $request->category);
        }

        // Filter Status Tingkat Ketersediaan
        if ($request->has('status') && $request->status != '' && $request->status != 'all') {
            if ($request->status == 'in_stock') {
                $query->where('PRODUCT.STOK', '>', 10);
            } elseif ($request->status == 'low_stock') {
                $query->where('PRODUCT.STOK', '>', 0)->where('PRODUCT.STOK', '<=', 10);
            } elseif ($request->status == 'out_of_stock') {
                $query->where('PRODUCT.STOK', 0);
            }
        }

        $inventories = $query->orderBy('PRODUCT.ID', 'desc')->get();

        // Hitung Statistik Dasar Real-time dari Oracle
        $totalSKU = DB::table('PRODUCT')->count();
        $lowStockItems = DB::table('PRODUCT')->where('STOK', '>', 0)->where('STOK', '<=', 10)->count();
        $outOfStock = DB::table('PRODUCT')->where('STOK', 0)->count();

        return view('admin.inventaris.index', compact('inventories', 'categories', 'totalSKU', 'lowStockItems', 'outOfStock'));
    }

    // ====== 2. EDIT FORM (Hanya Mengambil Data yang Ada) ======
    public function edit($id)
    {
        $inventory = DB::table('PRODUCT')->where('ID', $id)->first();
        
        if (!$inventory) {
            return redirect()->route('Inventaris')->with('error', 'Data barang tidak ditemukan.');
        }

        return view('admin.inventaris.edit', compact('inventory'));
    }

    // ====== 3. UPDATE (Hanya Menyesuaikan Kuantitas Angka) ======
    public function update(Request $request, $id)
    {
        $request->validate([
            'stok' => 'required|integer|min:0',
        ]);

        try {
            DB::table('PRODUCT')
                ->where('ID', $id)
                ->update([
                    'STOK' => $request->stok,
                    'UPDATED_AT' => now()
                ]);

            // Ganti menjadi 'inventaris.index'
return redirect()->route('inventaris.index')->with('success', 'Data berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui database Oracle: ' . $e->getMessage());
        }
    }
}