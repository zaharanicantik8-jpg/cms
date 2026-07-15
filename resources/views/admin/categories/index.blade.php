@extends('admin.layout.layout')
@section('content')
<main class="ml-64 p-8 min-h-screen flex flex-col">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <nav class="flex items-center gap-2 text-on-surface-variant font-label-sm mb-2">
                <span class="hover:text-primary cursor-pointer">Admin</span>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary font-bold">Kategori</span>
            </nav>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Manajemen Kategori</h2>
        </div>
        
        <div class="flex flex-col items-end gap-1">
            <form action="{{ route('categories.store') }}" method="POST" class="flex gap-2 bg-surface-container-lowest p-2 rounded-xl border border-outline-variant shadow-sm">
                @csrf
                <input class="px-4 py-2 border @error('name') border-error focus:ring-error @else border-outline-variant focus:ring-primary @enderror rounded-lg text-sm bg-surface-container-low outline-none focus:ring-1" 
                    type="text" name="name" placeholder="Nama Kategori Baru" value="{{ old('name') }}" required/>
                <button type="submit" class="flex items-center gap-1 px-4 py-2 bg-primary text-on-primary text-sm font-medium rounded-lg hover:brightness-95 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-sm">add</span>
                    Tambah
                </button>
            </form>
            @error('name')
                <p class="text-error text-xs mt-1 pr-2">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl flex items-center gap-2 text-sm shadow-sm animate-fade-in">
            <span class="material-symbols-outlined">check_circle</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low border-b border-outline-variant text-on-surface-variant font-label-md">
                    <th class="p-4 w-16 text-center">No</th>
                    <th class="p-4">Nama Kategori</th>
                    <th class="p-4 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant text-sm text-on-surface">
                @forelse($categories as $index => $category)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="p-4 text-center font-medium opacity-70">{{ $index + 1 }}</td>
                        <td class="p-4 font-semibold">{{ $category->NAME ?? $category->name }}</td>
                        <td class="p-4 text-center">
                            <form action="{{ route('categories.destroy', $category->ID ?? $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Semua produk di dalamnya mungkin akan terpengaruh.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:text-red-700 p-1 rounded transition-colors inline-flex items-center active:scale-90">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-8 text-center text-on-surface-variant opacity-60">Belum ada data kategori. Silakan tambah melalui form di atas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection