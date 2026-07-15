<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Front\{DashboardController, KeranjangController, TransaksiController, KatalogController};
use App\Http\Controllers\Admin\{InventarisController, CustomerController, ProdukController, TransactionController, CategoriesController, ReportController};
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\BerandaController; // Import controller baru
use App\Http\Controllers\Front\CheckoutController;


// 1. AUTH ROUTES
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('auth.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

// Logout dipindahkan ke middleware auth agar aman
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// 2. PUBLIC ROUTES
Route::get('/', [DashboardController::class, 'index']);

// 3. FRONT ROUTES (Prefix 'front')
Route::prefix('front')->middleware(['auth'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('front.dashboard');

    Route::get('katalog', [KatalogController::class, 'index'])->name('front.katalog');

    // Keranjang
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('front.keranjang.index');
    Route::post('keranjang', [KeranjangController::class, 'store'])->name('front.keranjang.store');
    Route::post('keranjang/update/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::get('keranjang/destroy/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    // Checkout
    Route::get('checkout', [CheckoutController::class, 'index'])->name('front.checkout.index');
    Route::post('checkout/store', [CheckoutController::class, 'store'])->name('front.checkout.store');

    // Transaksi
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('front.transaksi.index');
    Route::get('transaksi/{id}', [TransaksiController::class, 'show'])->name('front.transaksi.show');
    Route::post('transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');

});

// 4. ADMIN ROUTES (Prefix 'admin')
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    

    Route::get('dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

   Route::get('/beranda', [BerandaController::class, 'index'])->name('admin.beranda');

    // CRUD Produk & Kategori
    Route::resource('produk', ProdukController::class);
    Route::resource('categories', CategoriesController::class);
    // Route::put('/admin/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    
    // Inventaris Admin
    Route::get('inventaris', [InventarisController::class, 'index'])->name('inventaris.index');
    Route::get('inventaris/{id}/edit', [InventarisController::class, 'edit'])->name('inventaris.edit');
    Route::put('inventaris/{id}', [InventarisController::class, 'update'])->name('inventaris.update');
    
    // Manajemen Pelanggan oleh Admin
    Route::get('pelanggan', [CustomerController::class, 'index'])->name('pelanggan.index');
    Route::get('pelanggan/create', [CustomerController::class, 'create'])->name('pelanggan.create');
    Route::get('pelanggan/{id}', [CustomerController::class, 'show'])->name('pelanggan.show');
    Route::get('pelanggan/{id}/edit', [CustomerController::class, 'edit'])->name('pelanggan.edit');
    Route::delete('pelanggan/{id}', [CustomerController::class, 'destroy'])->name('pelanggan.destroy');
    
    // Transaksi (Pesanan Masuk) & Laporan Admin
    Route::get('pesanan', [TransactionController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{id}', [TransactionController::class, 'show'])->name('pesanan.show'); // Tambahan rute show untuk Admin
    Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');

    Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('pengaturan/update', [PengaturanController::class, 'update'])->name('pengaturan.update');
});

// 5. PROFILE ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});