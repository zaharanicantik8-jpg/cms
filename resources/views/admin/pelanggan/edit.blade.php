@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen flex flex-col">
    <header class="docked full-width top-0 sticky z-40 bg-surface border-b border-outline-variant shadow-sm flex justify-between items-center h-16 px-gutter w-full">
        <div class="flex items-center gap-4">
            <nav class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
                <a class="hover:text-primary" href="#">Admin</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <a class="hover:text-primary" href="{{ route('pelanggan.index') }}">Customers</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-on-surface font-bold">Edit Pelanggan</span>
            </nav>
        </div>
    </header>

    <div class="p-8 max-w-container-max mx-auto w-full space-y-8">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Ubah Data Pelanggan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Perbarui profil, kontak, atau alamat rumah pelanggan Anda.</p>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant shadow-sm p-8 max-w-2xl">
            <form action="{{ route('pelanggan.update', $customer->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-2">
                    <label for="name" class="font-label-md text-on-surface-variant">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" 
                        class="w-full px-4 py-3 border @error('name') border-error focus:ring-error @else border-outline-variant focus:ring-primary @enderror rounded-xl bg-surface-container-lowest focus:ring-2 transition-all text-body-md font-body-md" required/>
                    @error('name')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="email" class="font-label-md text-on-surface-variant">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}" 
                        class="w-full px-4 py-3 border @error('email') border-error focus:ring-error @else border-outline-variant focus:ring-primary @enderror rounded-xl bg-surface-container-lowest focus:ring-2 transition-all text-body-md font-body-md" required/>
                    @error('email')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="phone" class="font-label-md text-on-surface-variant">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}" 
                        class="w-full px-4 py-3 border @error('phone') border-error focus:ring-error @else border-outline-variant focus:ring-primary @enderror rounded-xl bg-surface-container-lowest focus:ring-2 transition-all text-body-md font-body-md" required/>
                    @error('phone')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="address" class="font-label-md text-on-surface-variant">Alamat Tempat Tinggal</label>
                    <textarea name="address" id="address" rows="4" 
                        class="w-full px-4 py-3 border @error('address') border-error focus:ring-error @else border-outline-variant focus:ring-primary @enderror rounded-xl bg-surface-container-lowest focus:ring-2 transition-all text-body-md font-body-md" required>{{ old('address', $customer->address) }}</textarea>
                    @error('address')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-4 pt-4 border-t border-outline-variant/50">
                    <button type="submit" class="px-6 py-3 bg-primary text-on-primary rounded-xl font-bold flex items-center gap-2 shadow-sm hover:shadow-md transition-all active:scale-95">
                        <span class="material-symbols-outlined">save</span>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('pelanggan.index') }}" class="px-6 py-3 border border-outline-variant text-on-surface-variant rounded-xl font-bold flex items-center gap-2 hover:bg-surface-variant transition-all active:scale-95">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection