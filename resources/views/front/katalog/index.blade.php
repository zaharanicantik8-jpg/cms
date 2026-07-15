@extends('front.layout.layout')
@section('content')

<main class="pt-24 pb-stack-lg max-w-container-max mx-auto px-gutter">
    <!-- ... (Nav tetap sama) ... -->

    <div class="flex flex-col lg:flex-row gap-gutter">
        <!-- ... (Aside tetap sama) ... -->

        <section class="flex-1">
            <div class="flex items-center justify-between mb-stack-md">
                <h2 class="font-headline-lg text-headline-lg text-primary">Katalog Sembako</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-gutter">
                @forelse($products as $product)
                    @php
                        $productName  = data_get($product, 'NAME') ?? data_get($product, 'name');
                        $productImage = data_get($product, 'IMAGE') ?? data_get($product, 'image');
                        $productPrice = data_get($product, 'PRICE_SELL') ?? data_get($product, 'price_sell');
                        $productDesc  = data_get($product, 'DESCRIPTION') ?? data_get($product, 'description');
                        $productId    = data_get($product, 'ID') ?? data_get($product, 'id');
                    @endphp

                    <!-- Perbaikan: Tambahkan flex flex-col pada parent utama -->
                    <div class="group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest product-card-shadow transition-all duration-300 transform hover:-translate-y-1 flex flex-col">
                        <div class="aspect-square relative overflow-hidden bg-surface-container">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 src="{{ $productImage ? asset('storage/'.$productImage) : asset('images/no-image.png') }}" 
                                 alt="{{ $productName }}"/>
                        </div>
                        
                        <!-- Perbaikan: Gunakan flex-1 agar card isi mengikuti tinggi -->
                        <div class="p-stack-md flex flex-col flex-1">
                            <h4 class="font-headline-md text-headline-md text-primary mb-1">{{ $productName }}</h4>
                            
                            <!-- Perbaikan: Menggunakan full namespace untuk Str::limit -->
                            <p class="text-on-surface-variant font-body-sm text-body-sm mb-stack-md">
                                {{ \Illuminate\Support\Str::limit($productDesc, 60) }}
                            </p>
                            
                            <div class="mt-auto">
                                <div class="mb-stack-sm">
                                    <span class="font-headline-md text-headline-md text-on-surface">
                                        Rp {{ number_format($productPrice, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="flex gap-2">
                                    <form action="{{ route('front.keranjang.store') }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="PRODUCT_ID" value="{{ $productId }}">
                                        <input type="hidden" name="QUANTITY" value="1">
                                        <button type="submit" class="w-full bg-secondary-container text-on-secondary-container px-4 py-2 rounded-lg font-label-md hover:bg-secondary transition-all active:scale-95 text-center">
                                            Tambah
                                        </button>
                                    </form>

                                    <form action="{{ route('front.checkout.index') }}" method="GET" class="flex-1">
                                        <input type="hidden" name="product_id" value="{{ $productId }}">
                                        <button type="submit" class="w-full bg-emerald-900 text-white px-4 py-2 rounded-lg font-label-md hover:bg-emerald-800 transition-all active:scale-95 text-center">
                                            Checkout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-on-surface-variant">Belum ada produk yang tersedia.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection