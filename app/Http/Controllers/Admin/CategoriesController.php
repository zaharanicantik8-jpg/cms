<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\categories; // Model categories huruf kecil milikmu
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Tampilkan halaman daftar kategori (Halaman Utama)
     */
    public function index()
    {
        $categories = categories::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * MENGALIHKAN FUNGSI CREATE BANYAK KE INDEX
     * Karena kita menggunakan form cepat di halaman index, fungsi ini dialihkan saja
     */
    public function create()
    {
        return redirect()->route('categories.index');
    }

    /**
     * Simpan kategori baru ke database ORACLE
     */
    public function store(Request $request)
    {
        $request->validate([
            // Pastikan pengecekan unik merujuk ke tabel 'CATEGORY' di Oracle
            'name' => 'required|string|unique:CATEGORY,name|max:255', 
        ]);

        categories::create([
            'name' => $request->name,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil disimpan!');
    }

    /**
     * Hapus kategori
     */
    public function destroy(string $id)
    {
        $category = categories::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}