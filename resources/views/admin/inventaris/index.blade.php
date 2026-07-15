@extends('admin.layout.layout')

@section('content')
<main class="ml-64 p-8 min-h-screen">
    <!-- Header Minimalis -->
    <div class="mb-8">
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Stok Barang</h2>
        <p class="text-sm text-on-surface-variant mt-1">Pantau dan sesuaikan ketersediaan kapasitas kuantitas produk sembako secara real-time.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-primary-fixed text-on-primary-fixed rounded-xl border border-outline-variant shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            <p class="text-sm font-label-md">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-4 bg-primary-fixed rounded-2xl text-on-primary-fixed">
                <span class="material-symbols-outlined text-3xl">inventory</span>
            </div>
            <div>
                <p class="text-on-surface-variant font-label-sm">Total SKU</p>
                <p class="text-2xl font-bold text-on-surface">{{ number_format($totalSKU, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-4 bg-secondary-fixed rounded-2xl text-on-secondary-fixed">
                <span class="material-symbols-outlined text-3xl">warning</span>
            </div>
            <div>
                <p class="text-on-surface-variant font-label-sm">Low Stock Items</p>
                <p class="text-2xl font-bold text-on-surface text-amber-600">{{ $lowStockItems }}</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-4 bg-error-container rounded-2xl text-on-error-container">
                <span class="material-symbols-outlined text-3xl">block</span>
            </div>
            <div>
                <p class="text-on-surface-variant font-label-sm">Out of Stock</p>
                <p class="text-2xl font-bold text-on-surface text-error">{{ $outOfStock }}</p>
            </div>
        </div>
    </div>

    <!-- Filter & Search Form -->
    <form action="{{ route('inventaris.index') }}" method="GET" class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm mb-6 flex flex-wrap items-center gap-4">
        <div class="flex-grow min-w-[300px] flex gap-2">
            <div class="relative flex-grow">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm">search</span>
                <input name="search" value="{{ request('search') }}" class="w-full pl-9 pr-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low transition-all" placeholder="Filter berdasarkan nama produk..." type="text"/>
            </div>
            <button type="submit" class="px-4 py-2 bg-primary text-white font-label-md hover:brightness-95 rounded-lg transition-all text-sm shadow-sm">Cari</button>
        </div>

        <select name="category" onchange="this.form.submit()" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm cursor-pointer outline-none">
            <option value="all">Semua Kategori</option>
            @foreach($categories as $category)
                @php
                    $catId = data_get($category, 'ID') ?? data_get($category, 'id');
                    $catName = data_get($category, 'NAME') ?? data_get($category, 'name');
                @endphp
                <option value="{{ $catId }}" {{ request('category') == $catId ? 'selected' : '' }}>
                    {{ $catName }}
                </option>
            @endforeach
        </select>

        <select name="status" onchange="this.form.submit()" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm cursor-pointer outline-none">
            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
            <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
            <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
        </select>

        @if(request('search') || request('category') || request('status'))
            <!-- Diperbaiki: Menggunakan route('inventaris.index') agar tidak error -->
            <a href="{{ route('inventaris.index') }}" class="px-4 py-2 text-error text-sm font-medium border border-error/30 rounded-lg hover:bg-error-container/20 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">restart_alt</span> Reset
            </a>
        @endif
    </form>

    <!-- Tabel Data Inventaris -->
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant">
                        <th class="px-6 py-4 font-label-md text-on-surface-variant">Produk</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant">Kategori</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-center">Stok Saat Ini</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant">Status</th>
                        <th class="px-6 py-4 font-label-md text-on-surface-variant text-center">Aksi Penyesuaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($inventories as $item)
                        @php
                            $stok = data_get($item, 'STOK') ?? data_get($item, 'stok') ?? 0;
                            $namaKategori = data_get($item, 'NAMA_KATEGORI_WEB') ?? data_get($item, 'nama_kategori_web');
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-label-md text-on-surface font-medium">{{ data_get($item, 'NAME') ?? data_get($item, 'name') }}</p>
                                <p class="text-xs text-on-surface-variant">ID: #{{ data_get($item, 'ID') ?? data_get($item, 'id') }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-on-surface-variant">
                                {{ $namaKategori ?? 'Tanpa Kategori' }}
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-sm text-on-surface">
                                {{ $stok }} pcs
                            </td>
                            <td class="px-6 py-4">
                                @if($stok == 0)
                                    <span class="text-xs font-bold bg-red-100 text-red-700 px-2.5 py-1 rounded-full border border-red-200">OUT OF STOCK</span>
                                @elseif($stok <= 10)
                                    <span class="text-xs font-bold bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full border border-amber-200">ACTION NEEDED</span>
                                @else
                                    <span class="text-xs font-bold bg-green-100 text-green-700 px-2.5 py-1 rounded-full border border-green-200">IN STOCK</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('inventaris.edit', data_get($item, 'ID') ?? data_get($item, 'id')) }}" class="px-3 py-1.5 text-xs font-medium border border-outline rounded-lg text-on-surface bg-surface-container-low hover:bg-primary hover:text-white transition-all inline-flex items-center gap-1" title="Sesuaikan Kapasitas Stok">
                                    <span class="material-symbols-outlined text-sm">edit_square</span> Adjust Stok
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">Data barang tidak ditemukan di sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection