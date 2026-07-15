@extends('front.layout.layout')

@section('content')
<main class="max-w-container-max mx-auto px-gutter py-stack-lg">
    <!-- Form Utama -->
    <form action="{{ route('front.checkout.store') }}" method="POST" id="checkout-form">
        @csrf

        <!-- Tampilan Error Jika Validasi Gagal -->
        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 p-4 text-red-700">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Sisi Kiri: Formulir -->
            <div class="lg:col-span-8 space-y-stack-lg">
                
                <!-- Metode Pembayaran Baru -->
                <section class="checkout-card bg-surface-container-lowest rounded-xl p-stack-md">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-primary">payments</span>
                        <h2 class="text-headline-md font-headline-md">Metode Pembayaran</h2>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer hover:bg-surface-container-low transition-all">
                            <input type="radio" name="payment_method" value="TRANSFER" required checked>
                            <span>Transfer Bank</span>
                        </label>

                        <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer hover:bg-surface-container-low transition-all">
                            <input type="radio" name="payment_method" value="E-WALLET">
                            <span>E-Wallet</span>
                        </label>

                        <label class="flex items-center gap-3 border rounded-lg p-4 cursor-pointer hover:bg-surface-container-low transition-all">
                            <input type="radio" name="payment_method" value="COD">
                            <span>Cash On Delivery (COD)</span>
                        </label>
                    </div>
                </section>

                <!-- Metode Pengiriman -->
                <section class="checkout-card bg-surface-container-lowest rounded-xl p-stack-md">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="material-symbols-outlined text-local_shipping">local_shipping</span>
                        <h2 class="text-headline-md font-headline-md">Metode Pengiriman</h2>
                    </div>
                    <div class="space-y-3">
                        @foreach([
                            ['val' => 'instan', 'title' => 'Instan (2-3 Jam)', 'price' => 15000],
                            ['val' => 'sameday', 'title' => 'Sameday (6-8 Jam)', 'price' => 10000],
                            ['val' => 'reguler', 'title' => 'Reguler (1-2 Hari)', 'price' => 5000]
                        ] as $ship)
                            <label class="flex items-center justify-between p-4 border rounded-lg cursor-pointer hover:bg-surface-container-low transition-all">
                                <div class="flex items-center gap-4">
                                    <input class="shipping-radio w-5 h-5 text-primary" name="shipping_method" type="radio" value="{{ $ship['val'] }}" data-price="{{ $ship['price'] }}" required />
                                    <div>
                                        <p class="font-bold text-on-surface">{{ $ship['title'] }}</p>
                                    </div>
                                </div>
                                <span class="font-bold text-primary">Rp {{ number_format($ship['price'], 0, ',', '.') }}</span>
                            </label>
                        @endforeach
                    </div>
                </section>
            </div>

            <!-- Sisi Kanan: Ringkasan Pesanan -->
            <div class="lg:col-span-4 sticky top-24">
                <aside class="checkout-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant">
                    <div class="p-stack-md bg-primary-container text-on-primary">
                        <h2 class="font-headline-md text-headline-md">Ringkasan Pesanan</h2>
                    </div>
                    
                    <div class="p-stack-md space-y-4">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between py-2 text-on-surface">
                                <div>
                                    <p class="font-bold">{{ $item->name }}</p>
                                    <p class="text-sm text-on-surface-variant">Qty : {{ $item->quantity }}</p>
                                </div>
                                <div class="font-bold">
                                    Rp {{ number_format($item->price_sell * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach

                        <hr class="border-outline-variant">

                        <div class="flex justify-between text-on-surface-variant">
                            <span>Biaya Pengiriman</span>
                            <span id="shipping-display">-</span>
                        </div>

                        <div class="flex justify-between font-bold text-lg text-primary">
                            <span>Total</span>
                            <span id="total-display">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <button type="submit" class="w-full mt-6 py-4 bg-primary text-white rounded-xl font-bold hover:bg-primary-hover transition-colors">
                            Konfirmasi & Bayar
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </form>
</main>

<script>
    const subtotal = {{ $total }};
    const displayTotal = document.getElementById('total-display');
    const displayShipping = document.getElementById('shipping-display');
    const radios = document.querySelectorAll('.shipping-radio');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            const ongkir = parseInt(this.getAttribute('data-price'));
            displayShipping.innerText = 'Rp ' + ongkir.toLocaleString('id-ID');
            const grandTotal = subtotal + ongkir;
            displayTotal.innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
        });
    });
</script>
@endsection