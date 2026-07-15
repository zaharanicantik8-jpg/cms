@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen flex flex-col">
    <header class="flex justify-between items-center px-gutter w-full sticky top-0 z-40 bg-surface border-b border-outline-variant h-16">
        <div class="flex items-center gap-stack-md px-4">
            <nav class="flex text-on-surface-variant font-label-sm text-label-sm items-center gap-2">
                <a class="hover:text-primary" href="#">Admin</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <a class="hover:text-primary" href="{{ route('pesanan.index') }}">Pesanan</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-bold">Buat Pesanan Baru</span>
            </nav>
        </div>
    </header>

    <section class="p-gutter max-w-container-max mx-auto w-full flex-1">
        <div class="mb-6">
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Tambah Pesanan baru</h2>
            <p class="text-on-surface-variant">Pilih customer dan produk sembako untuk mencatat transaksi baru.</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-4 bg-error-container text-on-error-container rounded-xl font-bold">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('pesanan.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf
            <div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col gap-4">
                <h3 class="font-bold border-b border-outline-variant pb-2 text-on-surface">Pilih Item Produk</h3>
                
                <div id="product-list" class="space-y-4">
                    <div class="flex flex-col md:flex-row gap-4 items-end border-b border-outline-variant pb-4 product-row">
                        <div class="flex-1">
                            <label class="block text-xs font-bold mb-1 text-on-surface-variant">Nama Produk</label>
                            <select name="products[]" class="w-full rounded-lg border border-outline p-2.5 bg-background text-body-sm" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $prod)
                                    @php
                                        $pId = data_get($prod, 'ID') ?? data_get($prod, 'id');
                                        $pName = data_get($prod, 'NAME') ?? data_get($prod, 'name');
                                        $pPrice = data_get($prod, 'PRICE') ?? data_get($prod, 'price') ?? 0;
                                    @endphp
                                    <option value="{{ $pId }}">
                                        {{ $pName }} (Rp {{ number_format($pPrice, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-32">
                            <label class="block text-xs font-bold mb-1 text-on-surface-variant">Jumlah (Qty)</label>
                            <input type="number" name="quantities[]" min="1" value="1" class="w-full rounded-lg border border-outline p-2.5 bg-background text-body-sm" required>
                        </div>
                        <button type="button" class="bg-error-container text-on-error-container p-2.5 rounded-lg hover:opacity-80 transition-all remove-row-btn hidden">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </div>
                </div>

                <button type="button" id="add-product-btn" class="mt-2 text-primary font-bold flex items-center gap-1 hover:underline">
                    <span class="material-symbols-outlined">add_circle</span> Tambah Baris Produk Baru
                </button>
            </div>

            <div class="flex flex-col gap-6">
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col gap-4">
                    <h3 class="font-bold border-b border-outline-variant pb-2 text-on-surface">Data Pemesan</h3>
                    
                    <div>
                        <label class="block text-xs font-bold mb-1 text-on-surface-variant">Pilih Customer</label>
                        <select name="customer_id" class="w-full rounded-lg border border-outline p-2.5 bg-background text-body-sm" required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $cust)
                                @php
                                    $cId = data_get($cust, 'ID') ?? data_get($cust, 'id');
                                    $cName = data_get($cust, 'NAME') ?? data_get($cust, 'name');
                                @endphp
                                <option value="{{ $cId }}">{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-4 border-t border-outline-variant flex flex-col gap-2">
                        <button type="submit" class="w-full bg-primary text-on-primary p-3 rounded-xl font-bold hover:opacity-90 transition-all active:scale-95 text-center shadow-md">
                            Simpan Transaksi
                        </button>
                        <a href="{{ route('pesanan.index') }}" class="w-full bg-surface-container-high text-on-surface-variant p-3 rounded-xl font-bold hover:bg-outline-variant transition-all text-center">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </section>
</main>

<script>
    // Logic Javascript sederhana untuk menambah atau menghapus baris produk belanjaan
    const productList = document.getElementById('product-list');
    const addProductBtn = document.getElementById('add-product-btn');

    addProductBtn.addEventListener('click', () => {
        const rows = document.querySelectorAll('.product-row');
        const firstRow = rows[0];
        const newRow = firstRow.cloneNode(true);
        
        // Reset nilai inputan baris baru
        newRow.querySelector('select').value = "";
        newRow.querySelector('input').value = "1";
        
        // Tampilkan tombol delete di baris baru
        const deleteBtn = newRow.querySelector('.remove-row-btn');
        deleteBtn.classList.remove('hidden');
        
        deleteBtn.addEventListener('click', () => {
            newRow.remove();
        });

        productList.appendChild(newRow);
    });
</script>
@endsection