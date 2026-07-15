<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $cartItems = DB::table('CARTS')
            ->join('PRODUCT', 'CARTS.PRODUCT_ID', '=', 'PRODUCT.ID')
            ->select(
                'PRODUCT.ID as id',
                'PRODUCT.NAME as name',
                'PRODUCT.PRICE_SELL as price_sell',
                'CARTS.QUANTITY as quantity'
            )
            ->where('CARTS.USER_ID', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('front.keranjang.index')->with('error', 'Keranjang kosong.');
        }

        $total = $cartItems->sum(fn($item) => $item->price_sell * $item->quantity);

        return view('front.checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method'  => 'required',
            'shipping_method' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $user = auth()->user();

       $customer = DB::table('CUSTOMER')
    ->where('USER_ID', auth()->id())
    ->first();

            if (!$customer) {
                throw new \Exception('Customer tidak ditemukan.');
            }

            $customerId = data_get($customer, 'id') ?? data_get($customer, 'ID');

            $cartItems = DB::table('CARTS')
                ->join('PRODUCT', 'CARTS.PRODUCT_ID', '=', 'PRODUCT.ID')
                ->select('CARTS.PRODUCT_ID as product_id', 'CARTS.QUANTITY as quantity', 'PRODUCT.PRICE_SELL as price_sell')
                ->where('CARTS.USER_ID', $user->id)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Keranjang kosong.');
            }

            $total = $cartItems->sum(fn($item) => $item->price_sell * $item->quantity);

            // Perbaikan pengambilan ID dengan casting ke array
            $resTrx = (array) DB::selectOne("SELECT TRANSACTION_ID_SEQ.NEXTVAL AS ID FROM DUAL");
            $transactionId = array_values($resTrx)[0];

            // Simpan TRANSACTION (SHIPPING_METHOD dihapus)
            DB::table('TRANSACTION')->insert([
                'ID'                 => $transactionId,
                'CUSTOMER_ID'        => $customerId,
                'TRANSACTION_DATE'   => now(),
                'TOTAL_PRICE'        => $total,
                'TRANSACTION_NUMBER' => 'TRX' . date('YmdHis'),
                'PAYMENT_METHOD'     => $request->payment_method,
                'PAYMENT_DATE'       => now(),
                'STATUS'             => 'PENDING',
                'CREATED_BY'         => $user->id,
                'CREATED_AT'         => now(),
            ]);

            // Simpan DETAIL
            foreach ($cartItems as $item) {
                $resDet = (array) DB::selectOne("SELECT TRANSACTION_DETAIL_ID_SEQ.NEXTVAL AS ID FROM DUAL");
                $detailId = array_values($resDet)[0];

                DB::table('TRANSACTION_DETAIL')->insert([
                    'ID'             => $detailId,
                    'TRANSACTION_ID' => $transactionId,
                    'PRODUCT_ID'     => $item->product_id,
                    'QTY'            => $item->quantity,
                    'PRICE'          => $item->price_sell,
                    'SUB_TOTAL'      => $item->price_sell * $item->quantity,
                    'CREATED_BY'     => $user->id,
                    'CREATED_AT'     => now(),
                ]);
            }

            DB::table('CARTS')->where('USER_ID', $user->id)->delete();
            DB::commit();

            return redirect()->route('front.transaksi.index')->with('success', 'Checkout berhasil.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal checkout: ' . $e->getMessage()]);
        }
    }
}