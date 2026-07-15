@extends('admin.layout.layout')
@section('content')
<main class="ml-64 w-[calc(100%-16rem)] min-h-screen flex flex-col">
        
        <!-- TopNavBar (Sama seperti halaman index) -->
        <header class="flex justify-between items-center h-16 px-6 bg-surface border-b border-outline-variant sticky top-0 z-40 shadow-sm">
            <nav class="flex items-center gap-2 text-xs font-medium text-on-surface-variant">
                <span class="hover:text-primary cursor-pointer">Admin</span>
                <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                <a href="{{ route('pelanggan.index') }}" class="hover:text-primary cursor-pointer">Customers</a>
                <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                <span class="text-primary font-bold">Tambah Pelanggan</span>
            </nav>
        </header>

        <!-- Form Section -->
        <div class="p-6 max-w-[1280px] mx-auto w-full space-y-6">
            
            <section class="bg-surface-container-lowest rounded-xl p-8 border border-outline-variant shadow-sm">
                <!-- Header Form -->
                <div class="flex items-center gap-3 border-b border-outline-variant pb-4 mb-6">
                    <span class="material-symbols-outlined text-primary text-3xl">person_add</span>
                    <div>
                        <h2 class="text-xl font-bold text-on-surface">Tambah Pelanggan Baru</h2>
                        <p class="text-sm text-on-surface-variant">Masukkan data lengkap pelanggan untuk didaftarkan ke sistem.</p>
                    </div>
                </div>

                <!-- Form Mulai -->
                <form action="{{ route('pelanggan.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Input Nama -->
                        <div class="space-y-1">
                            <label for="name" class="text-xs font-semibold text-on-surface-variant block">Nama Lengkap</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">badge</span>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary @error('name') border-error @enderror" 
                                    placeholder="Contoh: Budi Santoso">
                            </div>
                            @error('name')
                                <p class="text-xs text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Input Email -->
                        <div class="space-y-1">
                            <label for="email" class="text-xs font-semibold text-on-surface-variant block">Alamat Email</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary @error('email') border-error @enderror" 
                                    placeholder="budi.santoso@example.com">
                            </div>
                            @error('email')
                                <p class="text-xs text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Input Nomor Telepon -->
                        <div class="space-y-1">
                            <label for="phone" class="text-xs font-semibold text-on-surface-variant block">Nomor Telepon / WhatsApp</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">call</span>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                                    class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary @error('phone') border-error @enderror" 
                                    placeholder="Contoh: 081234567890">
                            </div>
                            @error('phone')
                                <p class="text-xs text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Input Alamat (Full Width) -->
                    <div class="space-y-1">
                        <label for="address" class="text-xs font-semibold text-on-surface-variant block">Alamat Lengkap Pengiriman</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-4 text-on-surface-variant text-[20px]">location_on</span>
                            <textarea id="address" name="address" rows="4" required
                                class="w-full pl-10 pr-4 py-2.5 bg-surface-container-low border border-outline-variant rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary @error('address') border-error @enderror" 
                                placeholder="Tuliskan alamat lengkap beserta nama jalan, nomor rumah, RT/RW, kelurahan, dan kecamatan...">{{ old('address') }}</textarea>
                        </div>
                        @error('address')
                            <p class="text-xs text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline-variant">
                        <a href="{{ route('pelanggan.index') }}" 
                            class="px-6 py-2.5 border-2 border-primary text-primary rounded-lg font-bold hover:bg-primary/5 transition-all text-sm active:scale-95 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                            Batal
                        </a>
                        <button type="submit" 
                            class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-bold hover:opacity-90 transition-all text-sm active:scale-95 flex items-center gap-2 shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            Simpan Pelanggan
                        </button>
                    </div>

                </form>
            </section>
        </div>

    </main>
        @endsection