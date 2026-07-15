@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen">
    <!-- TopAppBar -->
    <header class="flex justify-between items-center h-16 px-gutter bg-surface dark:bg-surface-dim border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none sticky top-0 z-40">
        <div class="flex items-center gap-4 flex-1">
            <div class="relative w-full max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline" data-icon="search">search</span>
                <input class="w-full pl-10 pr-4 py-2 bg-surface-container-high border-none rounded-full text-body-sm focus:ring-2 focus:ring-primary" placeholder="Cari transaksi, produk..." type="text"/>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-4">
                <button class="text-on-surface-variant hover:text-primary transition-colors">
                    <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                </button>
                <button class="text-on-surface-variant hover:text-primary transition-colors">
                    <span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
                </button>
            </div>
            <div class="flex items-center gap-3 border-l border-outline-variant pl-6">
                <!-- Cari bagian ini di index.blade.php dan ubah menjadi: -->
<div class="text-right">
    <!-- Mengambil nama dari user yang sedang login -->
    <p class="font-bold text-gray-900">{{ Auth::user()->name }}</p>
    
    <!-- Mengambil role dari user yang sedang login -->
    <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
</div>
                <img alt="Administrator Profile" class="w-10 h-10 rounded-full object-cover border-2 border-primary-container" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAKZVa0qlFVhxJWrwhx1Z2-L23MCTvPQNRcxdVsxQaS7m4G4OPUIItV53CfZ6ND_WsMPyF_ttFnyLBNJ-DzCbIpG5PfjJ8pVYiNOfO8B249RL3gERYORWVARQjm4nW1Yg12OZiMBz12M4YC8_BBrMt_k-ot9rCWQPMr9Nky36KO7vDOHb5wk5yBwdX-3L3f2cYASHzUBZ84FKtqHpZC-ZE-1_9hgF7-mC7GeeU7YVuTHg_qwFNcNH1DTOmcEJkLf-jsCorJKg7klsM"/>
            </div>
        </div>
    </header>

    <div class="p-gutter space-y-stack-lg">
        <!-- Welcome Alert -->
        <div class="flex items-center justify-between p-4 bg-primary-container text-on-primary rounded-xl shadow-lg transform transition-all hover:scale-[1.01]">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined" data-icon="verified_user">verified_user</span>
                <p class="font-label-md">Selamat datang kembali, Admin! Data dashboard telah diperbarui secara otomatis.</p>
            </div>
            <button class="hover:opacity-75" onclick="this.parentElement.remove()">
                <span class="material-symbols-outlined" data-icon="close">close</span>
            </button>
        </div>

        <!-- Breadcrumb & Header -->
        <div class="flex items-end justify-between">
            <div>
                <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-2">
                    <span>Admin</span>
                    <span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
                    <span class="text-primary font-bold">Dashboard</span>
                </nav>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Overview Bisnis</h2>
            </div>
            <div class="flex gap-stack-sm">
                <button class="flex items-center gap-2 px-4 py-2 border border-outline rounded-lg text-label-md hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[20px]" data-icon="calendar_today">calendar_today</span>
                    Terakhir 30 Hari
                </button>
                <button class="flex items-center gap-2 px-4 py-2 bg-secondary-container text-on-secondary-container rounded-lg font-bold shadow-md hover:brightness-95 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[20px]" data-icon="download">download</span>
                    Export Report
                </button>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
            <!-- Total Sales -->
            <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-primary-container/10 rounded-lg text-primary group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined" data-icon="payments">payments</span>
                    </div>
                    <span class="flex items-center gap-1 text-primary font-bold text-label-sm">
                        <span class="material-symbols-outlined text-[16px]" data-icon="trending_up">trending_up</span>
                        +12.5%
                    </span>
                </div>
                <p class="text-on-surface-variant text-label-md">Total Sales</p>
                <h3 class="font-headline-md text-headline-md mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
            </div>

            <!-- Total Products -->
            <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-secondary-container/10 rounded-lg text-secondary group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
                    </div>
                </div>
                <p class="text-on-surface-variant text-label-md">Total Products</p>
                <!-- Baris 65 -->
<h3 class="font-headline-md text-headline-md mt-1">{{ $totalProduk }}</h3>
                <p class="text-label-sm text-primary mt-2">12 added this week</p>
            </div>

            <!-- Total Customers (Sudah Diubah Menjadi Link Aktif) -->
            <a href="{{ route('pelanggan.index') }}" class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm hover:shadow-md hover:border-primary transition-all group block">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-blue-100 rounded-lg text-blue-600 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined" data-icon="group">group</span>
                    </div>
                    <span class="text-label-sm text-primary font-bold flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        Lihat Data <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </span>
                </div>
                <p class="text-on-surface-variant text-label-md">Total Customers</p>
               <!-- Baris 82 -->
<h3 class="font-headline-md text-headline-md mt-1 group-hover:text-primary transition-colors">{{ $totalCustomers }}</h3>
            </a>

            <!-- Total Orders -->
            <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-orange-100 rounded-lg text-orange-600 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined" data-icon="shopping_cart">shopping_cart</span>
                    </div>
                    <span class="px-2 py-1 bg-error-container text-on-error-container rounded-full text-[10px] font-bold uppercase tracking-wider">Pending</span>
                </div>
                <p class="text-on-surface-variant text-label-md">Total Orders</p>
               <!-- Baris 93 -->
<h3 class="font-headline-md text-headline-md mt-1">{{ $totalOrders }}</h3>
            </div>
        </div>

        <!-- Main Grid: Charts and Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
            <!-- Sales Graph Mockup -->
            <div class="lg:col-span-2 p-6 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h4 class="font-headline-md text-on-surface">Monthly Sales Trend</h4>
                        <p class="text-body-sm text-on-surface-variant">Laporan penjualan dalam 6 bulan terakhir</p>
                    </div>
                    <div class="flex gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-primary"></span>
                            <span class="text-label-sm">2024</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-outline-variant"></span>
                            <span class="text-label-sm">2023</span>
                        </div>
                    </div>
                </div>
                <div class="flex-1 flex items-end justify-between gap-4 h-64 relative pt-4">
                    <!-- Chart Lines Background -->
                    <div class="absolute inset-0 flex flex-col justify-between py-4 pointer-events-none">
                        <div class="border-t border-outline-variant/30 w-full"></div>
                        <div class="border-t border-outline-variant/30 w-full"></div>
                        <div class="border-t border-outline-variant/30 w-full"></div>
                        <div class="border-t border-outline-variant/30 w-full"></div>
                        <div class="border-t border-outline-variant/30 w-full"></div>
                    </div>
                    <!-- Chart Bars (CSS Mockup) -->
                    <div class="group relative flex-1 flex flex-col items-center gap-2">
                        <div class="chart-bar w-full max-w-[40px] bg-primary/20 rounded-t-lg relative" style="height: 60%;">
                            <div class="absolute inset-x-0 bottom-0 bg-primary h-1/2 rounded-t-lg group-hover:h-[80%] transition-all duration-500"></div>
                        </div>
                        <span class="text-label-sm">Jan</span>
                    </div>
                    <div class="group relative flex-1 flex flex-col items-center gap-2">
                        <div class="chart-bar w-full max-w-[40px] bg-primary/20 rounded-t-lg relative" style="height: 45%;">
                            <div class="absolute inset-x-0 bottom-0 bg-primary h-2/3 rounded-t-lg group-hover:h-[90%] transition-all duration-500"></div>
                        </div>
                        <span class="text-label-sm">Feb</span>
                    </div>
                    <div class="group relative flex-1 flex flex-col items-center gap-2">
                        <div class="chart-bar w-full max-w-[40px] bg-primary/20 rounded-t-lg relative" style="height: 85%;">
                            <div class="absolute inset-x-0 bottom-0 bg-primary h-3/4 rounded-t-lg group-hover:h-full transition-all duration-500"></div>
                        </div>
                        <span class="text-label-sm">Mar</span>
                    </div>
                    <div class="group relative flex-1 flex flex-col items-center gap-2">
                        <div class="chart-bar w-full max-w-[40px] bg-primary/20 rounded-t-lg relative" style="height: 70%;">
                            <div class="absolute inset-x-0 bottom-0 bg-primary h-1/2 rounded-t-lg group-hover:h-[85%] transition-all duration-500"></div>
                        </div>
                        <span class="text-label-sm">Apr</span>
                    </div>
                    <div class="group relative flex-1 flex flex-col items-center gap-2">
                        <div class="chart-bar w-full max-w-[40px] bg-primary/20 rounded-t-lg relative" style="height: 95%;">
                            <div class="absolute inset-x-0 bottom-0 bg-primary h-2/3 rounded-t-lg group-hover:h-full transition-all duration-500"></div>
                        </div>
                        <span class="text-label-sm">Mei</span>
                    </div>
                    <div class="group relative flex-1 flex flex-col items-center gap-2">
                        <div class="chart-bar w-full max-w-[40px] bg-primary/20 rounded-t-lg relative" style="height: 55%;">
                            <div class="absolute inset-x-0 bottom-0 bg-primary h-1/2 rounded-t-lg group-hover:h-[75%] transition-all duration-500"></div>
                        </div>
                        <span class="text-label-sm">Jun</span>
                    </div>
                </div>
            </div>

            <!-- Stock Alerts Sidebar -->
            <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm space-y-6">
                <div class="flex justify-between items-center">
                    <h4 class="font-headline-md text-on-surface">Stok Menipis</h4>
                    <a class="text-primary font-bold text-label-sm hover:underline" href="#">Lihat Semua</a>
                </div>
                <div class="space-y-4">
    @foreach($stokMenipis as $item)
    <div class="flex items-center gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-colors border border-transparent hover:border-outline-variant">
        <!-- Anda bisa menyesuaikan src image jika ada kolom image di database -->
        <div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center font-bold text-xs text-on-surface-variant">
            {{ substr($item->name, 0, 2) }}
        </div>
        <div class="flex-1">
            <p class="font-label-md text-on-surface">{{ $item->name }}</p>
            <div class="w-full bg-outline-variant/30 h-1.5 rounded-full mt-1">
                <div class="bg-error w-[{{ min($item->stok * 10, 100) }}%] h-full rounded-full"></div>
            </div>
        </div>
        <p class="text-error font-bold text-label-sm">{{ $item->stok }} Sisa</p>
    </div>
    @endforeach
</div>
                    <div class="flex items-center gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-colors border border-transparent hover:border-outline-variant">
                        <img alt="Minyak Goreng" class="w-12 h-12 rounded-lg object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBU2ciLmRlRAHmFUHcBWWc3NkgdavCSDLAORTIYuWeIb9Ai7oEAo3B67CKbzreFgT6kn51KonUT4l38KDwc4zWADMFaCUKC-3VO2teehaRjjXdRXGWE6ib0gLxcDTX-OlgoZZF-UVBl0BH1EPJjwRwA4kM9uSl2egBX0G5UH8u78yLCnhuNiQtSdXTakWQGfCSm8kzSPCYVICse25PqUjxRI5v3Wv8CzUxGIUuezkCqiuVdjbT1HBhen4eAKHLUPW99VPE4ZFAfcyA"/>
                        <div class="flex-1">
                            <p class="font-label-md text-on-surface">Minyak Kelapa 2L</p>
                            <div class="w-full bg-outline-variant/30 h-1.5 rounded-full mt-1">
                                <div class="bg-secondary-container w-2/5 h-full rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-on-secondary-container font-bold text-label-sm">12 Sisa</p>
                    </div>
                    <div class="flex items-center gap-4 p-3 hover:bg-surface-container-low rounded-lg transition-colors border border-transparent hover:border-outline-variant">
                        <img alt="Gula Pasir" class="w-12 h-12 rounded-lg object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWyB7D8kZIBsmDqmuH9L2driMIiRkQO-rZq5JIKdamoSz_3qWFEugbbzArlg6UMXzL8dLkKQ839JF1IhVVnLC5mABHT1b7bVSkmTH1yLV3M93110sC4SQJ08Sq1y5Wky-vuniCV1bX_Cn3nt65wzQMtx4smfdYHwbUere0bfVJoCpqg5dYBLHaXVrliEPAROp60reu5pP-sR54cXJQQUdT6UmLLsyCHwVTc-YoG14KuZI0t5TQi5huZhnmbJjsO3nFkMr2Vtgxeaw"/>
                        <div class="flex-1">
                            <p class="font-label-md text-on-surface">Gula Pasir 1kg</p>
                            <div class="w-full bg-outline-variant/30 h-1.5 rounded-full mt-1">
                                <div class="bg-error w-1/4 h-full rounded-full"></div>
                            </div>
                        </div>
                        <p class="text-error font-bold text-label-sm">8 Sisa</p>
                    </div>
                </div>
               <!-- Ganti dari <button> menjadi <a> -->
<a href="{{ route('produk.index') }}" class="w-full py-3 bg-primary text-on-primary rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-primary-container transition-all">
    <span class="material-symbols-outlined text-[20px]" data-icon="add_shopping_cart">add_shopping_cart</span>
    Restok Sekarang
</a>
            </div>

            <!-- Recent Orders Table -->
            <div class="lg:col-span-3 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <h4 class="font-headline-md text-on-surface">Recent Orders</h4>
                    <button class="text-primary font-bold text-label-sm flex items-center gap-1 hover:bg-primary/5 px-3 py-1 rounded-md transition-colors">
                        View All <span class="material-symbols-outlined text-[16px]" data-icon="open_in_new">open_in_new</span>
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low/50">
                                <th class="p-4 font-label-md text-on-surface-variant">Order ID</th>
                                <th class="p-4 font-label-md text-on-surface-variant">Customer</th>
                                <th class="p-4 font-label-md text-on-surface-variant">Date</th>
                                <th class="p-4 font-label-md text-on-surface-variant">Total</th>
                                <th class="p-4 font-label-md text-on-surface-variant">Status</th>
                                <th class="p-4 font-label-md text-on-surface-variant text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="p-4 font-bold text-primary">#ORD-8562</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">BK</div>
                                        <span class="text-body-sm font-medium">Budi Kusuma</span>
                                    </div>
                                </td>
                                <td class="p-4 text-body-sm">Oct 24, 2023</td>
                                <td class="p-4 font-bold">Rp 450.000</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-bold">Success</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button class="p-2 hover:bg-surface-container-high rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="material-symbols-outlined text-outline" data-icon="more_vert">more_vert</span>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="p-4 font-bold text-primary">#ORD-8561</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-secondary-container/20 flex items-center justify-center text-secondary font-bold text-xs">SP</div>
                                        <span class="text-body-sm font-medium">Siti Pertiwi</span>
                                    </div>
                                </td>
                                <td class="p-4 text-body-sm">Oct 24, 2023</td>
                                <td class="p-4 font-bold">Rp 125.500</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 bg-secondary-container/20 text-on-secondary-container rounded-full text-xs font-bold">Pending</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button class="p-2 hover:bg-surface-container-high rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="material-symbols-outlined text-outline" data-icon="more_vert">more_vert</span>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="p-4 font-bold text-primary">#ORD-8560</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-error-container/20 flex items-center justify-center text-error font-bold text-xs">AJ</div>
                                        <span class="text-body-sm font-medium">Andi Jaya</span>
                                    </div>
                                </td>
                                <td class="p-4 text-body-sm">Oct 23, 2023</td>
                                <td class="p-4 font-bold">Rp 2.100.000</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-xs font-bold">Cancelled</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button class="p-2 hover:bg-surface-container-high rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="material-symbols-outlined text-outline" data-icon="more_vert">more_vert</span>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="p-4 font-bold text-primary">#ORD-8559</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">ML</div>
                                        <span class="text-body-sm font-medium">Maya Lestari</span>
                                    </div>
                                </td>
                                <td class="p-4 text-body-sm">Oct 23, 2023</td>
                                <td class="p-4 font-bold">Rp 89.000</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-bold">Success</span>
                                </td>
                                <td class="p-4 text-right">
                                    <button class="p-2 hover:bg-surface-container-high rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="material-symbols-outlined text-outline" data-icon="more_vert">more_vert</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Credits -->
    <footer class="p-gutter text-center border-t border-outline-variant bg-surface-container-lowest mt-10">
        <p class="text-label-sm text-on-surface-variant">© 2026 Toko Sembako Jan Elon. Modern Admin Management System. Built for Reliability.</p>
    </footer>
</main>
@endsection