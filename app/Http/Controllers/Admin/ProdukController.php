<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;     
use App\Models\Category;   
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProdukController extends Controller
{
    // ====== 1. INDEX ======
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = DB::table('PRODUCT')
            ->leftJoin('CATEGORY', 'PRODUCT.CATEGORY_ID', '=', 'CATEGORY.ID')
            ->select('PRODUCT.*', 'CATEGORY.NAME as NAMA_KATEGORI_WEB');

        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . strtoupper($request->search) . '%';
            $query->where(function($q) use ($searchTerm, $request) {
                $q->whereRaw('UPPER(PRODUCT.NAME) LIKE ?', [$searchTerm])
                  ->orWhere('PRODUCT.ID', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->has('category') && $request->category != '' && $request->category != 'all') {
            $query->where('PRODUCT.CATEGORY_ID', $request->category);
        }

        $sortBy = $request->get('sort', 'latest');
        if ($sortBy == 'price_low') {
            $query->orderBy('PRODUCT.PRICE_SELL', 'asc');
        } elseif ($sortBy == 'price_high') {
            $query->orderBy('PRODUCT.PRICE_SELL', 'desc');
        } else {
            $query->orderBy('PRODUCT.ID', 'desc'); 
        }

        $products = $query->get();

        $totalProduk = DB::table('PRODUCT')->count();
        $stokMenipis = DB::table('PRODUCT')->where('STOK', '>', 0)->where('STOK', '<=', 10)->count();
        $produkKosong = DB::table('PRODUCT')->where('STOK', 0)->count();

        return view('admin.produk.index', compact('products', 'categories', 'totalProduk', 'stokMenipis', 'produkKosong'));
        
    }

    // ====== 2. CREATE ======
    public function create()
    {
        $categories = Category::all();
        return view('admin.produk.create', compact('categories'));
    }

    // ====== 3. STORE ======
    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required',
            'name'         => 'required|string|max:255',
            'price_buy'    => 'required|numeric',
            'price_sell'   => 'required|numeric',
            'stok'         => 'required|integer',
            'expired_date' => 'required|date',
            'description'  => 'required',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $imageName = null;
            if ($request->hasFile('image')) {
                $imageName = $request->file('image')->store('products', 'public');
            }

            Product::create([
                'category_id'  => $request->category_id,
                'name'         => $request->name,
                'price_buy'    => $request->price_buy,
                'price_sell'   => $request->price_sell,
                'stok'         => $request->stok,
                'expired_date' => $request->expired_date,
                'description'  => $request->description,
                'image'        => $imageName,
            ]);

            return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // ====== 4. EDIT ======
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.produk.edit', compact('product', 'categories'));
    }

    // ====== 5. UPDATE ======
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'  => 'required',
            'name'         => 'required|string|max:255',
            'price_buy'    => 'required|numeric',
            'price_sell'   => 'required|numeric',
            'stok'         => 'required|integer', 
            'expired_date' => 'required|date',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $product = Product::findOrFail($id);
            $imageName = $product->image;

            if ($request->hasFile('image')) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $imageName = $request->file('image')->store('products', 'public');
            }

            $updated = DB::table('PRODUCT')
                ->where('ID', $id)
                ->update([
                    'CATEGORY_ID'  => $request->category_id,
                    'NAME'         => $request->name,
                    'PRICE_BUY'    => $request->price_buy,
                    'PRICE_SELL'   => $request->price_sell,
                    'STOK'         => $request->stok,
                    'EXPIRED_DATE' => Carbon::parse($request->expired_date),
                    'DESCRIPTION'  => $request->description,
                    'IMAGE'        => $imageName,
                    'UPDATED_BY'   => Auth::id() ?? 1
                ]);

            return redirect()->route('produk.index')->with('success', 'Data berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // ====== 6. SHOW ======
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all(); 
        return view('admin.produk.show', compact('product', 'categories'));
    }

    // ====== 7. DESTROY ======
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('produk.index')->with('success', 'Produk dihapus!');
    }
}