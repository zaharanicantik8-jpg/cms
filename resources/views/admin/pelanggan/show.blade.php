@extends('admin.layout.layout')
@section('content')
<main class="ml-64 w-[calc(100%-16rem)] min-h-screen flex flex-col">
            <!-- TopNavBar -->
            <header class="flex justify-between items-center h-16 px-gutter bg-surface border-b border-outline-variant sticky top-0 z-40 shadow-sm">
                <div class="flex items-center gap-4">
                    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant">
                        <span class="hover:text-primary cursor-pointer transition-colors">Admin</span>
                        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                        <span class="hover:text-primary cursor-pointer transition-colors">Customers</span>
                        <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                        <span class="text-primary font-bold">Detail Pelanggan</span>
                    </nav>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative hidden lg:block">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                        <input class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-sm w-64 focus:ring-2 focus:ring-primary" placeholder="Cari pelanggan..." type="text"/>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="p-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:scale-95">
                        <span class="material-symbols-outlined">notifications</span>
                        </button>
                        <button class="p-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:scale-95">
                        <span class="material-symbols-outlined">settings</span>
                        </button>
                        <button class="p-2 text-on-surface-variant hover:text-primary transition-colors cursor-pointer active:scale-95">
                        <span class="material-symbols-outlined">account_circle</span>
                        </button>
                    </div>
                </div>
            </header>
            <!-- Page Content -->
            <div class="p-gutter max-w-container-max mx-auto w-full space-y-gutter">
                <!-- Header Section -->
                <section class="bg-surface-container-lowest rounded-xl p-8 border border-outline-variant flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="relative">
                            <img class="w-32 h-32 rounded-full object-cover border-4 border-surface-container-high shadow-md" data-alt="A professional headshot of a middle-aged Indonesian man with a friendly smile, Budi Santoso. He is wearing a clean, casual polo shirt against a blurred warm office background. The lighting is soft and natural, emphasizing a trustworthy and reliable customer persona. The image style is sharp, modern, and fits a high-end corporate digital interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHXVUGoNjGho7EBusZYOaHHrg2SRrXpwIFfmAH34K3KbhZUSlyTRKcBsbKTGyP6ma1dCW5yzaxeyAuKbXo5Ke2ATcapB_aIs4GQL2LovRAx8jPeeFihprSdv_gR1SOG19w2p-MXLmWHoh0Vo8wrhbl8aXFgc_AI2ItMIN_0_Wz7Qty1kp_DxQC00v84R9ADTPcNARwh2LHDp5Esim_TUNjxXq7_gj3r-kMabTI2lkQKPfNxw1R6euJb6c34gEuZQ3X2eEaV07WLd0"/>
                            <span class="absolute bottom-1 right-1 bg-primary text-on-primary p-1.5 rounded-full border-2 border-white flex items-center justify-center">
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">verified</span>
                            </span>
                        </div>
                        <div class="text-center md:text-left">
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Detail Profil: Budi Santoso</h2>
                            <div class="flex items-center justify-center md:justify-start gap-2 mt-2">
                                <span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-label-sm font-bold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                                Platinum Member
                                </span>
                                <span class="text-on-surface-variant text-body-sm">• Sejak 12 Jan 2023</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button class="flex items-center justify-center gap-2 px-6 py-3 bg-secondary text-on-secondary rounded-lg font-bold hover:opacity-90 transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit Profil
                        </button>
                        <button class="flex items-center justify-center gap-2 px-6 py-3 border-2 border-primary text-primary rounded-lg font-bold hover:bg-primary/5 transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[18px]">undo</span>
                        Kembali ke Daftar
                        </button>
                    </div>
                </section>
                <!-- Grid: Info & Transactions -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                    <!-- Left: Customer Information -->
                    <div class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-gutter border border-outline-variant shadow-sm h-full">
                        <div class="flex items-center gap-2 mb-6 text-primary">
                            <span class="material-symbols-outlined">person_pin</span>
                            <h3 class="font-headline-md text-headline-md">Informasi Pelanggan</h3>
                        </div>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <label class="text-label-sm text-on-surface-variant block">Email Address</label>
                                    <p class="font-body-md text-on-surface flex items-center gap-2">
                                        <span class="material-symbols-outlined text-outline text-[18px]">mail</span>
                                        budi.santoso@example.com
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-label-sm text-on-surface-variant block">Phone Number</label>
                                    <p class="font-body-md text-on-surface flex items-center gap-2">
                                        <span class="material-symbols-outlined text-outline text-[18px]">call</span>
                                        +62 812-3456-7890
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-1 pt-4 border-t border-surface-container-high">
                                <label class="text-label-sm text-on-surface-variant block">Delivery Address</label>
                                <p class="font-body-md text-on-surface flex items-start gap-2 leading-relaxed">
                                    <span class="material-symbols-outlined text-outline text-[18px] mt-1">location_on</span>
                                    Jl. Raya Menteng No. 42, Kel. Menteng, Kec. Menteng, Jakarta Pusat, 10310
                                </p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-surface-container-high">
                                <div class="space-y-1">
                                    <label class="text-label-sm text-on-surface-variant block">Join Date</label>
                                    <p class="font-body-md text-on-surface flex items-center gap-2">
                                        <span class="material-symbols-outlined text-outline text-[18px]">calendar_today</span>
                                        12 Januari 2023
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-label-sm text-on-surface-variant block">Preferensi Pembayaran</label>
                                    <p class="font-body-md text-on-surface flex items-center gap-2">
                                        <span class="material-symbols-outlined text-outline text-[18px]">account_balance_wallet</span>
                                        Gopay / QRIS
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Right: Transaction Summary -->
                    <div class="lg:col-span-5 flex flex-col gap-gutter">
                        <!-- Total Orders Card -->
                        <div class="bg-primary text-on-primary rounded-xl p-6 shadow-md relative overflow-hidden group">
                            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-10 rotate-12 transition-transform group-hover:rotate-0 duration-500">shopping_cart</span>
                            <div class="relative z-10">
                                <p class="text-primary-fixed/80 text-label-md font-medium">Total Orders</p>
                                <h4 class="text-4xl font-black mt-2">142 <span class="text-lg font-medium opacity-70">Pesanan</span></h4>
                                <p class="text-primary-fixed/60 text-body-sm mt-4">Peningkatan 12% dari bulan lalu</p>
                            </div>
                        </div>
                        <!-- Total Spend Card -->
                        <div class="bg-secondary-container text-on-secondary-container rounded-xl p-6 shadow-sm border border-outline-variant relative overflow-hidden group">
                            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-9xl opacity-10 -rotate-12 transition-transform group-hover:rotate-0 duration-500">payments</span>
                            <div class="relative z-10">
                                <p class="text-on-secondary-container/70 text-label-md font-medium">Total Spend</p>
                                <h4 class="text-4xl font-black mt-2">Rp 12.450.000</h4>
                                <p class="text-on-secondary-container/60 text-body-sm mt-4">Rata-rata Rp 87.000 / order</p>
                            </div>
                        </div>
                        <!-- Last Order Date Card -->
                        <div class="bg-surface-container-highest rounded-xl p-6 shadow-sm border border-outline-variant">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-on-surface-variant text-label-sm font-medium">Last Order Date</p>
                                    <h4 class="text-xl font-bold text-on-surface mt-1">Kemarin, 14:30</h4>
                                </div>
                                <div class="w-12 h-12 bg-surface-container-low rounded-full flex items-center justify-center border border-outline-variant">
                                    <span class="material-symbols-outlined text-primary">schedule</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Bottom Section: Order History -->
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                    <div class="p-gutter border-b border-surface-container-high flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="flex items-center gap-2 text-primary">
                            <span class="material-symbols-outlined">history</span>
                            <h3 class="font-headline-md text-headline-md">Riwayat Pesanan Terakhir</h3>
                        </div>
                        <button class="text-primary font-label-md hover:underline flex items-center gap-1">
                        Lihat Semua Pesanan
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-surface-container-low text-on-surface-variant border-b border-outline-variant">
                                    <th class="px-gutter py-4 font-label-md">Order ID</th>
                                    <th class="px-gutter py-4 font-label-md">Tanggal</th>
                                    <th class="px-gutter py-4 font-label-md">Total</th>
                                    <th class="px-gutter py-4 font-label-md">Status</th>
                                    <th class="px-gutter py-4 font-label-md text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-container-high">
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-gutter py-4 font-medium text-primary">#ORD-2023-8902</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">14 Okt 2023, 14:30</td>
                                    <td class="px-gutter py-4 font-bold">Rp 450.000</td>
                                    <td class="px-gutter py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase tracking-wider">Selesai</span>
                                    </td>
                                    <td class="px-gutter py-4 text-right">
                                        <button class="p-2 text-primary hover:bg-primary/10 rounded-full transition-colors">
                                        <span class="material-symbols-outlined">visibility</span>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-gutter py-4 font-medium text-primary">#ORD-2023-8845</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">10 Okt 2023, 09:15</td>
                                    <td class="px-gutter py-4 font-bold">Rp 1.200.000</td>
                                    <td class="px-gutter py-4">
                                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase tracking-wider">Selesai</span>
                                    </td>
                                    <td class="px-gutter py-4 text-right">
                                        <button class="p-2 text-primary hover:bg-primary/10 rounded-full transition-colors">
                                        <span class="material-symbols-outlined">visibility</span>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-gutter py-4 font-medium text-primary">#ORD-2023-8710</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">03 Okt 2023, 11:45</td>
                                    <td class="px-gutter py-4 font-bold">Rp 325.000</td>
                                    <td class="px-gutter py-4">
                                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold uppercase tracking-wider">Dibatalkan</span>
                                    </td>
                                    <td class="px-gutter py-4 text-right">
                                        <button class="p-2 text-primary hover:bg-primary/10 rounded-full transition-colors">
                                        <span class="material-symbols-outlined">visibility</span>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <footer class="mt-auto p-gutter border-t border-outline-variant bg-surface-container-low flex justify-center items-center">
                <p class="text-label-sm text-on-surface-variant">© 2023 Toko Sembako Admin Panel. All Rights Reserved.</p>
            </footer>
        </main>
        @endsection