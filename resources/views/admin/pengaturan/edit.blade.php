<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $customer ? 'Edit' : 'Tambah' }} Pelanggan - Toko Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#faf9f6] p-8 text-gray-800">

    <div class="max-w-xl mx-auto bg-white border border-gray-200 p-6 rounded-2xl shadow-sm">
        <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ $customer ? 'Ubah Data' : 'Tambah' }} Pelanggan</h2>
        <p class="text-sm text-gray-500 mb-6">Lengkapi kolom di bawah untuk menyimpan entitas pelanggan.</p>

        <form action="{{ $customer ? route('customer.update', $customer->id) : route('customer.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($customer)
                @method('PUT')
            @endif
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-700 text-sm" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm" required>
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Level Loyalitas Member</label>
                <select name="level" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm" required>
                    <option value="Bronze" {{ old('level', $customer->level ?? '') == 'Bronze' ? 'selected' : '' }}>Bronze</option>
                    <option value="Silver" {{ old('level', $customer->level ?? '') == 'Silver' ? 'selected' : '' }}>Silver</option>
                    <option value="Gold" {{ old('level', $customer->level ?? '') == 'Gold' ? 'selected' : '' }}>Gold</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Domisili</label>
                <textarea name="address" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm resize-none" required>{{ old('address', $customer->address ?? '') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('customer.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-800 text-white font-semibold rounded-xl hover:bg-emerald-900 transition text-sm">
                    {{ $customer ? 'Simpan Perubahan' : 'Daftarkan Pelanggan' }}
                </button>
            </div>
        </form>
    </div>

</body>
</html>