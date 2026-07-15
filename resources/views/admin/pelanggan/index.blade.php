@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen flex flex-col">
    <!-- TopNavBar -->
    <header class="docked full-width top-0 sticky z-40 bg-surface border-b border-outline-variant shadow-sm flex justify-between items-center h-16 px-gutter w-full">
        <div class="flex items-center gap-4">
            <nav class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary" href="#">Admin</a>
                <span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
                <span class="text-on-surface font-bold">Customers</span>
            </nav>
        </div>
        <div class="flex items-center gap-6">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant text-xl" data-icon="search">search</span>
                <input class="pl-10 pr-4 py-1.5 bg-surface-container rounded-full border-none focus:ring-2 focus:ring-primary-container w-64 text-sm" placeholder="Global search..." type="text"/>
            </div>
            <div class="flex items-center gap-4 text-on-surface-variant">
                <button class="relative hover:text-primary transition-colors active:scale-95">
                <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                <span class="absolute -top-1 -right-1 w-2 h-2 bg-error rounded-full"></span>
                </button>
                <button class="hover:text-primary transition-colors active:scale-95">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                </button>
                <button class="hover:text-primary transition-colors active:scale-95">
                <span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
                </button>
            </div>
        </div>
    </header>
    
    <div class="p-8 max-w-container-max mx-auto w-full space-y-8">
        <!-- Notifikasi Sukses Sistem -->
        @if(session('success'))
            <div class="p-4 bg-primary/10 border border-primary text-primary rounded-xl flex items-center gap-2 text-sm font-medium">
                <span class="material-symbols-outlined">check_circle</span>
                {{ session('success') }}
            </div>
        @endif

        <!-- Page Header & Action -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Daftar Pelanggan</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Kelola data pelanggan dan level loyalitas toko Anda.</p>
            </div>
            <!-- SINKRONISASI TOMBOL: Tambah Pelanggan Baru -->
            <a href="{{ route('pelanggan.create') }}" class="px-6 py-3 bg-secondary-container text-on-secondary-container rounded-xl font-bold flex items-center gap-2 shadow-sm hover:shadow-md transition-all active:scale-95">
                <span class="material-symbols-outlined" data-icon="person_add">person_add</span>
                Tambah Pelanggan Baru
            </a>
        </div>
        
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-3xl" data-icon="groups">groups</span>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wide">Total Customers</p>
                    <h3 class="text-2xl font-bold text-on-surface">{{ $customers->count() }}</h3>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-3xl" data-icon="person_add">person_add</span>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wide">New This Month</p>
                    <h3 class="text-2xl font-bold text-on-surface">+{{ $customers->where('created_at', '>=', now()->startOfMonth())->count() }}</h3>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-container flex items-center justify-center text-on-primary-container">
                    <span class="material-symbols-outlined text-3xl" data-icon="verified">verified</span>
                </div>
                <div>
                    <p class="text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wide">Active Members</p>
                    <h3 class="text-2xl font-bold text-on-surface">{{ $customers->count() }}</h3>
                </div>
            </div>
        </div>
        
        <!-- Content Table Section -->
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
            <!-- Filters & Search -->
            <div class="p-6 border-b border-outline-variant flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="relative w-full md:w-96">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-on-surface-variant" data-icon="search">search</span>
                    <input class="w-full pl-12 pr-4 py-3 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-all text-body-md font-body-md" placeholder="Cari nama atau email pelanggan..." type="text"/>
                </div>
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <span class="font-label-md text-label-md text-on-surface-variant whitespace-nowrap">Filter Level:</span>
                    <select class="px-4 py-3 border border-outline-variant rounded-xl bg-surface-container-lowest focus:ring-2 focus:ring-primary focus:border-primary transition-all text-body-md font-body-md min-w-[140px]">
                        <option>Semua Level</option>
                        <option>Gold</option>
                        <option>Silver</option>
                        <option>Bronze</option>
                    </select>
                    <button class="p-3 border border-outline-variant rounded-xl text-on-surface-variant hover:bg-surface-variant transition-colors active:scale-95">
                    <span class="material-symbols-outlined" data-icon="filter_list">filter_list</span>
                    </button>
                </div>
            </div>
            
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">PELANGGAN</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">INFO KONTAK</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">ALAMAT</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">TANGGAL BERGABUNG</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-surface-container transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <!-- Fallback Avatar Menggunakan Inisial Nama -->
                                        <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-sm">
                                            {{ strtoupper(substr($customer->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-label-md text-label-md text-on-surface">{{ $customer->name }}</p>
                                            <p class="text-xs text-on-surface-variant">ID: #CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="space-y-0.5">
                                        <p class="font-body-sm text-body-sm text-on-surface">{{ $customer->email }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $customer->phone }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <!-- Menampilkan potongan alamat singkat -->
                                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate max-w-xs" title="{{ $customer->address }}">
                                        {{ $customer->address }}
                                    </p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">
                                    {{ $customer->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <!-- SINKRONISASI AKSI TOMBOL: View, Edit, & Delete Dinamis -->
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <!-- 1. Detail (Show) -->
                                        <a href="{{ route('pelanggan.show', $customer->id) }}" class="p-2 hover:bg-surface-variant rounded-lg text-primary" title="View Detail">
                                            <span class="material-symbols-outlined">visibility</span>
                                        </a>
                                        
                                        <!-- 2. Ubah (Edit) -->
                                        <a href="{{ route('pelanggan.edit', $customer->id) }}" class="p-2 hover:bg-surface-variant rounded-lg text-on-surface-variant" title="Edit">
                                            <span class="material-symbols-outlined">edit</span>
                                        </a>
                                        
                                        <!-- 3. Hapus (Delete) dengan Proteksi Form Form -->
                                        <form action="{{ route('pelanggan.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 hover:bg-error-container/30 rounded-lg text-error" title="Delete">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-on-surface-variant font-body-md">
                                    Belum ada data pelanggan tersedia. Klik tombol di atas untuk menambah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-6 border-t border-outline-variant flex items-center justify-between">
                <p class="font-body-sm text-body-sm text-on-surface-variant">Menampilkan {{ $customers->count() }} pelanggan</p>
                <div class="flex items-center gap-1">
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors disabled:opacity-50" disabled="">
                    <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
                    </button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-bold">1</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors">2</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors">3</button>
                    <span class="px-2 text-on-surface-variant">...</span>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors">321</button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors">
                    <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Footer -->
    <footer class="mt-auto py-8 px-8 border-t border-outline-variant/30 text-center">
        <p class="text-on-surface-variant text-xs opacity-60">© 2026 Toko Sembako Jan Elon. All rights reserved. Managed by Fresh Harvest Pro.</p>
    </footer>
</main>
@endsection