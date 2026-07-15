@extends('admin.layout.layout')

@section('content')
 <main class="ml-64 p-8 min-h-screen">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Daftar Produk</h2>
                </div>
                <a href="{{ route('produk.create') }}" class="flex items-center justify-center gap-2 px-6 py-3 bg-secondary-container text-on-secondary-container font-label-md rounded-xl shadow-sm hover:brightness-95 active:scale-95 transition-all">
                    <span class="material-symbols-outlined">add_circle</span>
                    Tambah Produk Baru
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-primary-fixed text-on-primary-fixed rounded-xl border border-outline-variant shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span>
                    <p class="text-sm font-label-md">{{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('produk.index') }}" method="GET" class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm mb-6 flex flex-wrap items-center gap-4">
                <div class="flex-grow min-w-[350px] flex gap-2">
                    <div class="relative flex-grow">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm">search</span>
                        <input name="search" 
                               value="{{ request('search') }}" 
                               class="w-full pl-9 pr-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low transition-all" 
                               placeholder="Cari nama produk..." 
                               type="text"
                               onkeypress="if(event.key === 'Enter') { event.preventDefault(); this.form.submit(); }"/>
                    </div>
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-primary text-white font-label-md hover:brightness-95 rounded-lg transition-all text-sm shadow-sm">
                        Cari
                    </button>
                </div>

                <select name="category" onchange="this.form.submit()" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm text-on-surface focus:border-primary focus:ring-0 outline-none cursor-pointer">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $category)
                        @php
                            $catFilterId = data_get($category, 'ID') ?? data_get($category, 'id');
                            $catFilterName = data_get($category, 'NAME') ?? data_get($category, 'name');
                        @endphp
                        <option value="{{ $catFilterId }}" {{ request('category') == $catFilterId ? 'selected' : '' }}>{{ $catFilterName }}</option>
                    @endforeach
                </select>

                <select name="sort" onchange="this.form.submit()" class="px-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm text-on-surface focus:border-primary focus:ring-0 outline-none cursor-pointer">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Terendah</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tertinggi</option>
                </select>

                @if(request('search') || (request('category') && request('category') != 'all') || (request('sort') != 'latest' && request('sort') != ''))
                    <a href="{{ route('produk.index') }}" class="flex items-center gap-2 px-4 py-2 text-error font-label-md hover:bg-error-container/20 rounded-lg transition-colors border border-error/30 text-sm">
                        <span class="material-symbols-outlined text-sm">restart_alt</span> Reset Filter
                    </a>
                @endif
            </form>

            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                <div class="table-scrollbar overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-center">Gambar</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Nama Produk</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Kategori</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Harga Beli</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Harga Jual</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-center">Stok</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant">Expired</th>
                                <th class="px-6 py-4 font-label-md text-on-surface-variant text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse($products as $product)
                                @php
                                    $pId        = data_get($product, 'ID') ?? data_get($product, 'id');
                                    $pName      = data_get($product, 'NAME') ?? data_get($product, 'name');
                                    $pPriceBuy  = data_get($product, 'PRICE_BUY') ?? data_get($product, 'price_buy');
                                    $pPriceSell = data_get($product, 'PRICE_SELL') ?? data_get($product, 'price_sell');
                                    $pStok      = data_get($product, 'STOK') ?? data_get($product, 'stok') ?? 0;
                                    $pExpired   = data_get($product, 'EXPIRED_DATE') ?? data_get($product, 'expired_date');
                                    $pCategoryName = data_get($product, 'NAMA_KATEGORI_WEB') ?? data_get($product, 'nama_kategori_web') ?? 'Tanpa Kategori';
                                    $pImage     = data_get($product, 'IMAGE') ?? data_get($product, 'image');
                                @endphp
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4 text-center">
                                        @if($pImage)
                                            <img src="{{ asset('storage/'.$pImage) }}" alt="{{ $pName }}" class="w-16 h-16 rounded-lg object-cover border mx-auto shadow">
                                        @else
                                            <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="w-16 h-16 rounded-lg object-cover border mx-auto">
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-label-md text-on-surface">{{ $pName }}</p>
                                        <p class="text-xs text-on-surface-variant">ID: #{{ $pId }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm px-3 py-1 bg-tertiary-fixed rounded-full text-on-tertiary-fixed font-medium">
                                            {{ $pCategoryName }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-label-md text-on-surface-variant">Rp {{ number_format($pPriceBuy, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-label-md text-primary">Rp {{ number_format($pPriceSell, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($pStok == 0)
                                            <span class="text-xs font-bold bg-red-100 text-red-700 px-2.5 py-1 rounded-full border border-red-200">Kosong (0)</span>
                                        @elseif($pStok <= 10)
                                            <span class="text-xs font-bold bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full border border-amber-200">Menipis ({{ $pStok }})</span>
                                        @else
                                            <span class="text-sm font-bold bg-green-100 text-green-700 px-2.5 py-1 rounded-full border border-green-200">{{ $pStok }} Item</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-on-surface-variant">
                                            {{ $pExpired ? \Carbon\Carbon::parse($pExpired)->format('d M Y') : '-' }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('produk.show', $pId) }}" class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed transition-all rounded-lg active:scale-90 inline-flex items-center" title="Detail">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </a>
                                            <a href="{{ route('produk.edit', $pId) }}" class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary-fixed transition-all rounded-lg active:scale-90 inline-flex items-center" title="Edit">
                                                <span class="material-symbols-outlined">edit</span>
                                            </a>
                                            <form action="{{ route('produk.destroy', $pId) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-on-surface-variant hover:text-error hover:bg-error-container transition-all rounded-lg active:scale-90 inline-flex items-center" title="Hapus">
                                                    <span class="material-symbols-outlined">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-on-surface-variant font-body-md">
                                        Belum ada data produk. Silakan gunakan tombol di atas untuk menambahkan produk baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex items-center justify-between">
                    <p class="text-sm text-on-surface-variant">Menampilkan <span class="font-bold">{{ $products->count() }}</span> Produk</p>
                </div>
            </div>
            
            <!-- (Bagian statistik statistik tetap sama seperti sebelumnya) -->
         </main>
@endsection