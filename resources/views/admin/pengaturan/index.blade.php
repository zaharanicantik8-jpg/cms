@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen flex flex-col">
    <header class="top-0 sticky z-40 bg-white border-b border-outline-variant shadow-sm flex justify-between items-center h-16 px-6 w-full">
        <nav class="flex items-center gap-2 text-sm text-gray-500">
            <a class="hover:text-primary" href="#">Admin</a>
            <span class="material-symbols-outlined text-sm">chevron_right</span>
            <span class="text-on-surface font-bold">Pengaturan</span>
        </nav>
    </header>

    <div class="p-8 max-w-4xl mx-auto w-full space-y-8">
        <div>
            <h2 class="text-3xl font-bold text-on-surface">Pengaturan Profil</h2>
            <p class="text-gray-500">Kelola informasi biodata akun Anda.</p>
        </div>

        @if(session('success'))
            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-outline-variant shadow-sm p-8">
            <form action="{{ route('pengaturan.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <input type="text" disabled value="{{ $user->role }}" class="w-full px-4 py-3 border border-gray-100 bg-gray-50 rounded-xl text-gray-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="address" rows="3" class="w-full px-4 py-3 border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary/20">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl font-bold hover:bg-primary-container transition-all flex items-center gap-2">
                        <span class="material-symbols-outlined">save</span> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection