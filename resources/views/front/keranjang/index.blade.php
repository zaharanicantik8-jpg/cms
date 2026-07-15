@extends('front.layout.layout')
@section('content')
<main class="max-w-container-max mx-auto px-4 md:px-gutter py-stack-lg min-h-screen">
    <header class="mb-stack-lg">
        <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-2">Daftar Keranjang</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Kelola belanjaan Anda sebelum checkout.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <div class="lg:col-span-8 space-y-stack-md">
            
            @foreach($cartItems as $item)
            @php
                $itemArray = (array) $item;
                $price = $itemArray['PRICE_SELL'] ?? $itemArray['price_sell'] ?? 0;
                $qty = $itemArray['QUANTITY'] ?? $itemArray['quantity'] ?? 0;
                $name = $itemArray['NAME'] ?? $itemArray['name'] ?? 'Produk Tanpa Nama';
                $id = $itemArray['ID'] ?? $itemArray['id'] ?? 0;
            @endphp

            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-col md:flex-row items-center gap-4 custom-shadow transition-lift">
                <div class="flex-grow text-center md:text-left">
                    <h3 class="font-headline-md text-headline-md text-on-surface mb-1">{{ $name }}</h3>
                    <div class="text-primary font-label-md text-label-md">Rp {{ number_format($price, 0, ',', '.') }} / item</div>
                </div>

                <div class="flex flex-col items-center md:items-end gap-3 w-full md:w-auto">
                    <form action="{{ route('keranjang.update', $id) }}" method="POST" class="flex items-center border border-outline-variant rounded-full bg-surface-container-low">
                        @csrf
                        <button type="submit" name="QUANTITY" value="{{ $qty - 1 }}" class="p-2 text-on-surface hover:text-primary">-</button>
                        <span class="px-4 font-label-md text-label-md">{{ $qty }}</span>
                        <button type="submit" name="QUANTITY" value="{{ $qty + 1 }}" class="p-2 text-on-surface hover:text-primary">+</button>
                    </form>
                    <div class="font-headline-md text-headline-md text-on-surface">
                        Rp {{ number_format($price * $qty, 0, ',', '.') }}
                    </div>
                    <a href="{{ route('keranjang.destroy', $id) }}" class="text-error text-label-sm font-label-sm hover:underline">Hapus</a>
                </div>
            </div>
            @endforeach

            <div class="bg-primary-container/10 border-2 border-dashed border-primary-container/30 rounded-xl p-8 flex flex-col items-center justify-center text-center">
                <span class="material-symbols-outlined text-primary-container text-4xl mb-2">local_offer</span>
                <p class="font-body-md text-body-md text-primary-container font-semibold">Ada promo gratis ongkir untuk belanja di atas Rp 200.000!</p>
            </div>
        </div>

        <aside class="lg:col-span-4 sticky top-24">
            <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 custom-shadow">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-stack-md">Ringkasan Pesanan</h2>
                
                <!-- Ringkasan Total Pembayaran (Hanya Menampilkan Total) -->
                <div class="flex justify-between items-center pb-6 border-b border-outline-variant mb-6">
                    <span class="font-headline-md">Total Pembayaran</span>
                    <span class="font-headline-lg text-primary">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</span>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('front.checkout.index') }}"
   class="w-full py-4 bg-secondary-container hover:bg-secondary-container/90 text-on-secondary-container font-bold rounded-xl flex items-center justify-center gap-2 shadow-md">
    <span class="material-symbols-outlined">shopping_cart_checkout</span>
    Checkout Sekarang
</a>
                    <a href="{{ url('/') }}" class="block w-full py-3 text-center bg-transparent border border-primary text-primary hover:bg-primary/5 font-semibold rounded-xl transition-all">
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </aside>
    </div>
</main>
@endsection