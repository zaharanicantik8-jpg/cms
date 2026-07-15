@extends('admin.layout.layout')
@section('content')
 <main class="ml-64 p-8 min-h-screen">
            <div class="flex items-center gap-2 text-on-surface-variant font-label-sm mb-4">
                <a href="{{ route('produk.index') }}" class="hover:text-primary cursor-pointer">Admin</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <a href="{{ route('produk.index') }}" class="hover:text-primary cursor-pointer">Produk</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary font-bold">Detail Produk</span>
            </div>

            <div class="flex items-center justify-between mb-8">
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Detail Data Produk</h2>
                <a href="{{ route('produk.index') }}" class="flex items-center justify-center gap-2 px-4 py-2 border border-outline-variant text-on-surface rounded-xl shadow-sm hover:bg-surface-container-high transition-all">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Kembali ke Daftar
                </a>
            </div>

            @php
                // Proteksi nama kolom database Oracle / MySQL secara aman
                $pId          = data_get($product, 'ID') ?? data_get($product, 'id');
                $pName        = data_get($product, 'NAME') ?? data_get($product, 'name');
                $pPriceBuy    = data_get($product, 'PRICE_BUY') ?? data_get($product, 'price_buy');
                $pPriceSell   = data_get($product, 'PRICE_SELL') ?? data_get($product, 'price_sell');
                $pExpired     = data_get($product, 'EXPIRED_DATE') ?? data_get($product, 'expired_date');
                $pDescription = data_get($product, 'DESCRIPTION') ?? data_get($product, 'description');
                $pCategoryName = data_get($product, 'category.NAME') ?? data_get($product, 'category.name') ?? 'Tanpa Kategori';
            @endphp

            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm max-w-3xl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="border-b border-outline-variant pb-4 md:col-span-2 flex items-center justify-between">
                        <div>
                            <p class="text-xs text-on-surface-variant">ID Produk</p>
                            <p class="text-lg font-bold text-primary">#{{ $pId }}</p>
                        </div>
                        <a href="{{ route('produk.edit', $pId) }}" class="flex items-center gap-1 text-sm text-primary hover:underline">
                            <span class="material-symbols-outlined text-sm">edit</span> Edit Produk
                        </a>
                    </div>

                    <div>
                        <p class="text-sm text-on-surface-variant font-label-md mb-1">Nama Produk</p>
                        <p class="text-base font-bold text-on-surface bg-surface-container-low p-3 rounded-lg border border-outline-variant">
                            {{ $pName }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-on-surface-variant font-label-md mb-1">Kategori</p>
                        <p class="text-base font-bold text-on-surface bg-surface-container-low p-3 rounded-lg border border-outline-variant">
                            {{ $pCategoryName }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-on-surface-variant font-label-md mb-1">Harga Beli</p>
                        <p class="text-base font-bold text-on-surface-variant bg-surface-container-low p-3 rounded-lg border border-outline-variant">
                            Rp {{ number_format($pPriceBuy, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-on-surface-variant font-label-md mb-1">Harga Jual</p>
                        <p class="text-base font-bold text-primary bg-surface-container-low p-3 rounded-lg border border-outline-variant">
                            Rp {{ number_format($pPriceSell, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-on-surface-variant font-label-md mb-1">Tanggal Kedaluwarsa (Expired Date)</p>
                        <p class="text-base font-bold text-on-surface bg-surface-container-low p-3 rounded-lg border border-outline-variant">
                            {{ $pExpired ? \Carbon\Carbon::parse($pExpired)->format('d F Y') : 'Tidak Ada Tanggal Expired' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-on-surface-variant font-label-md mb-1">Deskripsi Produk</p>
                        <div class="text-base text-on-surface bg-surface-container-low p-4 rounded-lg border border-outline-variant min-h-[100px] whitespace-pre-line leading-relaxed">
                            {{ $pDescription ?? 'Tidak ada deskripsi detail untuk produk ini.' }}
                        </div>
                    </div>

                </div>
            </div>
 </main>
@endsection