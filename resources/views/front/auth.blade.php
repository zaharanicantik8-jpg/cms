@extends('front.layout.layout')

@section('content')
<div class="max-w-md mx-auto my-16 p-8 bg-surface-container-low rounded-2xl border border-outline-variant shadow-sm">
    <!-- Tab Switcher -->
    <div class="flex gap-2 p-1 bg-surface-container rounded-lg mb-8" id="tabContainer">
        <button onclick="switchTab('login')" id="btn-login" class="flex-1 py-2 text-sm font-bold rounded-md transition-all bg-primary text-white">Login</button>
        <button onclick="switchTab('register')" id="btn-register" class="flex-1 py-2 text-sm font-bold rounded-md transition-all text-on-surface-variant">Register</button>
    </div>

    <!-- Login Form -->
    <div id="form-login">
        <h2 class="text-headline-sm font-bold mb-6">Selamat Datang Kembali</h2>
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Peringatan Error -->
            @if ($errors->any())
                <div class="p-3 text-sm text-red-600 bg-red-100 rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-bold hover:opacity-90 transition mt-4">Login</button>
        </form>
    </div>

    <!-- Register Form (Hidden by default) -->
    <div id="form-register" class="hidden">
        <h2 class="text-headline-sm font-bold mb-6">Buat Akun Baru</h2>
        <!-- Tambahkan di dalam <div id="form-register"> -->
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="name" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>
            
            <!-- TAMBAHAN FIELD -->
            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <input type="text" name="address" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                <input type="text" name="phone" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>
            <!-- END -->

            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 rounded-lg border border-outline-variant focus:border-primary outline-none transition" required>
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-bold hover:opacity-90 transition mt-4">Daftar Sekarang</button>
        </form>
    </div>
</div>

<script>
function switchTab(tab) {
    const loginForm = document.getElementById('form-login');
    const registerForm = document.getElementById('form-register');
    const btnLogin = document.getElementById('btn-login');
    const btnRegister = document.getElementById('btn-register');

    if (tab === 'login') {
        loginForm.classList.remove('hidden');
        registerForm.classList.add('hidden');
        btnLogin.classList.add('bg-primary', 'text-white');
        btnLogin.classList.remove('text-on-surface-variant');
        btnRegister.classList.remove('bg-primary', 'text-white');
        btnRegister.classList.add('text-on-surface-variant');
    } else {
        loginForm.classList.add('hidden');
        registerForm.classList.remove('hidden');
        btnRegister.classList.add('bg-primary', 'text-white');
        btnRegister.classList.remove('text-on-surface-variant');
        btnLogin.classList.remove('bg-primary', 'text-white');
        btnLogin.classList.add('text-on-surface-variant');
    }
}
</script>
@endsection