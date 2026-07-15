<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
public function index()
{
    $user = auth()->user();

    $customer = DB::table('CUSTOMER')
        ->whereRaw('UPPER(EMAIL)=?', [strtoupper($user->email)])
        ->first();

    if (!$customer) {
        return view('front.transaksi.index', [
            'transactions' => collect()
        ]);
    }

    $transactions = DB::table('TRANSACTION')
        ->where('CUSTOMER_ID', $customer->id)
        ->orderBy('CREATED_AT', 'DESC')
        ->get();

    return view('front.transaksi.index', compact('transactions'));
}

    public function show($id)
    {
        $user = auth()->user();
        $customer = DB::table('CUSTOMER')
            ->whereRaw('UPPER(EMAIL)=?', [strtoupper($user->email)])
            ->first();
            
        if (!$customer) abort(404);

        $customerId = data_get($customer, 'ID') ?? data_get($customer, 'id');

        $transaction = DB::table('TRANSACTION')
            ->where('ID', $id) // ID biasanya tetap terbaca, namun jika error bisa diganti ke data_get
            ->where('CUSTOMER_ID', $customerId)
            ->first();

        if (!$transaction) {
            abort(404);
        }

        $details = DB::table('TRANSACTION_DETAIL')
            ->join('PRODUCT', 'TRANSACTION_DETAIL.PRODUCT_ID', '=', 'PRODUCT.ID')
            ->where('TRANSACTION_DETAIL.TRANSACTION_ID', $id)
            ->select('TRANSACTION_DETAIL.*', 'PRODUCT.NAME')
            ->get();

        return view('front.transaksi.show', compact('transaction', 'details'));
    }

   public function store(Request $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $user = auth()->user();
                $userId = $user->id;

                // 1. Ambil isi keranjang
                $cartItems = DB::table('CARTS')
                    ->join('PRODUCT', 'CARTS.PRODUCT_ID', '=', 'PRODUCT.ID')
                    ->select(
                        'CARTS.PRODUCT_ID', 
                        'CARTS.QUANTITY', 
                        'PRODUCT.PRICE_SELL'
                    )
                    ->where('CARTS.USER_ID', $userId)
                    ->get();

                // 2. Hitung total
                $total = $cartItems->sum(function ($item) {
                    $price = data_get($item, 'PRICE_SELL') ?? data_get($item, 'price_sell') ?? 0;
                    $qty   = data_get($item, 'QUANTITY') ?? data_get($item, 'quantity') ?? 0;
                    return (float) $price * (int) $qty;
                });

                if ($cartItems->isEmpty()) {
                    throw new \Exception('Keranjang kosong.');
                }
                
                if ($total <= 0) {
                    throw new \Exception('Total transaksi 0.');
                }

                // 3. Cari customer
                $customer = DB::table('CUSTOMER')
                    ->whereRaw('UPPER(EMAIL)=?', [strtoupper($user->email)])
                    ->first();

                if (!$customer) {
                    throw new \Exception('Customer tidak ditemukan.');
                }

                $customerId = data_get($customer, 'id');

                // 4. Simpan transaksi
                $transactionId = DB::table('TRANSACTION')->insertGetId([
                    'CUSTOMER_ID'        => $customerId,
                    'TRANSACTION_DATE'   => now(),
                    'TOTAL_PRICE'        => $total,
                    'TRANSACTION_NUMBER' => 'TRX' . date('YmdHis'),
                    'PAYMENT_METHOD'     => 'COD',
                    'PAYMENT_DATE'       => now(),
                    'STATUS'             => 'Pending',
                    'CREATED_AT'         => now(),
                ]);

                // 5. Simpan detail transaksi
                // 5. Simpan detail transaksi
foreach ($cartItems as $item) {
    // Akses properti langsung dengan huruf kecil
    $price     = $item->price_sell;
    $qty       = $item->quantity;
    $productId = $item->product_id;

    DB::table('TRANSACTION_DETAIL')->insert([
        'TRANSACTION_ID' => $transactionId,
        'PRODUCT_ID'     => $productId,
        'QTY'            => $qty,
        'PRICE'          => $price,
        'SUB_TOTAL'      => $price * $qty,
        'CREATED_AT'     => now(),
    ]);
}

                // 6. Hapus keranjang
                DB::table('CARTS')
                    ->where('USER_ID', $userId)
                    ->delete();
            });

            return redirect()->route('front.transaksi.index')
                ->with('success', 'Checkout berhasil!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}