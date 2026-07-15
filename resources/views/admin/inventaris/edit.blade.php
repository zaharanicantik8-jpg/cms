@extends('admin.layout.layout')

@section('content')
<main class="ml-64 p-8 min-h-screen">
    <div class="mb-8">
        <nav class="flex items-center gap-2 text-on-surface-variant font-label-sm mb-2">
            <span class="hover:text-primary cursor-pointer">Admin</span>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <a href="{{ route('inventaris.index') }}" class="hover:text-primary cursor-pointer">Inventaris</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-primary font-bold">Adjust Stok</span>
        </nav>
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Penyesuaian Kuantitas Stok</h2>
        <p class="text-sm text-on-surface-variant mt-1">Ubah kapasitas jumlah fisik barang yang tersedia di gudang penyimpanan.</p>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 bg-error-container text-on-error-container rounded-xl border border-outline-variant shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined">error</span>
            <p class="text-sm font-label-md">{{ session('error') }}</p>
        </div>
    @endif

    <div class="max-w-2xl bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm">
        <form action="{{ route('inventaris.update', data_get($inventory, 'ID') ?? data_get($inventory, 'id')) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-medium text-on-surface-variant mb-2">Nama Produk</label>
                <input type="text" value="{{ data_get($inventory, 'NAME') ?? data_get($inventory, 'name') }}" class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg text-sm text-on-surface-variant outline-none" readonly disabled/>
                <p class="text-xs text-on-surface-variant mt-1">*Identitas master produk hanya dapat diubah melalui Manajemen Katalog Produk.</p>
            </div>

            <div class="mb-6">
                <label for="stok" class="block text-sm font-medium text-on-surface-variant mb-2">Jumlah Kapasitas Stok Saat Ini (pcs)</label>
                <input type="number" id="stok" name="stok" value="{{ data_get($inventory, 'STOK') ?? data_get($inventory, 'stok') }}" class="w-full px-4 py-2.5 border border-outline-variant rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-surface-container-lowest @error('stok') border-error @enderror" min="0" required/>
                @error('stok')
                    <p class="text-xs text-error mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 justify-end mt-6">
                <!-- Ubah dari route('Inventaris') menjadi route('inventaris.index') -->
<a href="{{ route('inventaris.index') }}" class="px-5 py-2.5 text-sm font-medium border border-outline rounded-lg text-on-surface hover:bg-surface-container-low transition-colors">
    Batal
</a>
                </a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium bg-primary text-white rounded-lg hover:brightness-95 shadow-sm transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>
@endsection