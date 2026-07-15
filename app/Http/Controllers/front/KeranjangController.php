<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
   public function index()
{
    $cartItems = \Illuminate\Support\Facades\DB::table('CARTS')
        ->join('PRODUCT', 'CARTS.PRODUCT_ID', '=', 'PRODUCT.ID')
        ->select('CARTS.*', 'PRODUCT.PRICE_SELL', 'PRODUCT.NAME')
        ->where('CARTS.USER_ID', auth()->id())
        ->get();

    $total = $cartItems->sum(function($item) {
        // Mengubah objek menjadi array agar bisa mengakses key apa saja
        $itemArray = (array) $item;
        
        // Mencari key harga dengan berbagai kemungkinan nama yang diberikan Oracle
        $price = $itemArray['PRICE_SELL'] ?? $itemArray['price_sell'] ?? 0;
        $qty = $itemArray['QUANTITY'] ?? $itemArray['quantity'] ?? 0;
        
        return $price * $qty;
    });

    return view('front.keranjang.index', compact('cartItems', 'total'));
}
    public function create()
    {
        $products = DB::table('PRODUCT')->get();
        return view('front.keranjang.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'PRODUCT_ID' => 'required',
            'QUANTITY'   => 'required|integer|min:1',
        ]);

        $product = (array) DB::table('PRODUCT')->where('ID', $request->PRODUCT_ID)->first();

        DB::table('CARTS')->insert([
            'USER_ID'    => auth()->id(),
            'PRODUCT_ID' => $request->PRODUCT_ID,
            'NAME'       => $product['NAME'] ?? $product['name'] ?? 'Produk',
            'PRICE'      => $product['PRICE'] ?? $product['price'] ?? 0,
            'QUANTITY'   => $request->QUANTITY,
            'CREATED_AT' => now(),
            'UPDATED_AT' => now()
        ]);

        return redirect()->route('front.keranjang.index')
    ->with('success', 'Berhasil!');
    }

 public function update(Request $request, $id)
{
    DB::table('CARTS')
        ->where('id', $id)
        ->where('user_id', auth()->id())
        ->update([
            'quantity' => $request->QUANTITY,
            'updated_at' => now()
        ]);

    return redirect()->route('front.keranjang.index')
        ->with('success', 'Keranjang berhasil diperbarui.');
}

    public function destroy($id)
    {
        DB::table('CARTS')->where('ID', $id)->where('USER_ID', auth()->id())->delete();
        return redirect()->route('front.keranjang.index')
    ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}