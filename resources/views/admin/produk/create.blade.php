@extends('admin.layout.layout')

@section('content')
<main class="ml-64 p-8 min-h-screen">
    <div class="mb-8">
        <nav class="flex items-center gap-2 text-on-surface-variant font-label-sm mb-2">
            <span class="hover:text-primary cursor-pointer">Admin</span>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="hover:text-primary cursor-pointer">Produk</span>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-primary font-bold">Tambah Produk</span>
        </nav>
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Tambah Produk Baru</h2>
    </div>

    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm max-w-2xl">
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-label-md text-on-surface mb-2">Nama Produk</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('name') border-error @enderror" placeholder="Contoh: Minyak Goreng Bimoli 1L" required>
                @error('name') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-sm font-label-md text-on-surface mb-2">Kategori Produk</label>
                <select name="category_id" id="category_id" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('category_id') border-error @enderror" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        @php
                            $catId = data_get($category, 'ID') ?? data_get($category, 'id');
                            $catName = data_get($category, 'NAME') ?? data_get($category, 'name');
                        @endphp
                        <option value="{{ $catId }}" {{ old('category_id') == $catId ? 'selected' : '' }}>{{ $catName }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="price_buy" class="block text-sm font-label-md text-on-surface mb-2">Harga Beli (Rp)</label>
                    <input type="number" name="price_buy" id="price_buy" value="{{ old('price_buy') }}" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('price_buy') border-error @enderror" placeholder="14000" required>
                    @error('price_buy') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price_sell" class="block text-sm font-label-md text-on-surface mb-2">Harga Jual (Rp)</label>
                    <input type="number" name="price_sell" id="price_sell" value="{{ old('price_sell') }}" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('price_sell') border-error @enderror" placeholder="16500" required>
                    @error('price_sell') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="stok" class="block text-sm font-label-md text-on-surface mb-2">Stok Awal</label>
                    <input type="number" name="stok" id="stok" min="0" value="{{ old('stok', 0) }}" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('stok') border-error @enderror" placeholder="8" required>
                    @error('stok') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="expired_date" class="block text-sm font-label-md text-on-surface mb-2">Tanggal Kadaluarsa</label>
                <input type="date" name="expired_date" id="expired_date" value="{{ old('expired_date') }}" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('expired_date') border-error @enderror" required>
                @error('expired_date') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-label-md text-on-surface mb-2">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="3" class="w-full px-4 py-2 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-low @error('description') border-error @enderror" placeholder="Keterangan tambahan produk..." required>{{ old('description') }}</textarea>
                @error('description') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-label-md mb-2">Gambar Produk</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('produk.index') }}" class="px-5 py-2.5 border border-outline-variant text-on-surface-variant text-sm font-label-md rounded-xl hover:bg-surface-container transition-all">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary text-sm font-label-md rounded-xl hover:brightness-95 active:scale-95 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span> Simpan Produk
                </button>
            </div>
        </form>
    </div>
</main>
@endsection