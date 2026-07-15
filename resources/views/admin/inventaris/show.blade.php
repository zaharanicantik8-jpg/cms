 @extends('admin.layout.layout')
@section('content')
 <main class="md:ml-64 flex flex-col min-h-screen">
            <!-- TopNavBar -->
            <header class="flex justify-between items-center px-gutter w-full h-16 sticky top-0 z-50 bg-surface border-b border-outline-variant">
                <div class="flex items-center gap-4">
                    <span class="material-symbols-outlined md:hidden text-primary cursor-pointer" data-icon="menu">menu</span>
                    <h1 class="font-headline-md text-primary">Toko Sembako Admin</h1>
                </div>
                <div class="flex-1 max-w-md mx-gutter hidden sm:block">
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" data-icon="search">search</span>
                        <input class="w-full bg-surface-container-low border-none rounded-full pl-10 pr-4 py-2 focus:ring-2 focus:ring-primary transition-all" placeholder="Cari SKU atau Produk..." type="text"/>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button class="p-2 rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors relative">
                    <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
                    </button>
                    <button class="p-2 rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined" data-icon="settings">settings</span>
                    </button>
                    <div class="h-8 w-8 rounded-full bg-primary-fixed flex items-center justify-center overflow-hidden border border-outline-variant">
                        <img alt="Admin User Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBG1UUk9wjxWN5Am_uOFvZ5yTx-VbaLvU9ZjU3mB20Wd9XWdt7OVoMocQ6NwuJOfL0RDjgkCl9WPwGtjpnhfJztXFOmwZZFGfiNFLAhCztGsIpbljMr1ZnfB_BpIw5lM6w0leqym3EbpVQ8UHKXZGLGttHEgPRlbDsIWrFhivKa1ocLs2c9MtPGh_0cL7IiCROF_DyS4wEHXlE_f8gdwd7DvPEtc-nsqk7E2xXBs1ys694zXXNlRN5gABf-ilvEM30cZMJszugAM4w"/>
                    </div>
                </div>
            </header>
            <!-- Canvas -->
            <div class="p-gutter max-w-container-max mx-auto w-full">
                <!-- Breadcrumbs -->
                <nav class="flex items-center gap-2 mb-stack-md text-on-surface-variant font-label-sm">
                    <a class="hover:text-primary" href="#">Admin</a>
                    <span class="material-symbols-outlined text-[16px]" data-icon="chevron_right">chevron_right</span>
                    <a class="hover:text-primary" href="#">Inventaris</a>
                    <span class="material-symbols-outlined text-[16px]" data-icon="chevron_right">chevron_right</span>
                    <span class="text-primary font-semibold">Detail Inventaris</span>
                </nav>
                <!-- Header Section (Hero Card) -->
                <div class="bg-surface border border-outline-variant rounded-xl p-stack-lg shadow-sm mb-stack-lg relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 opacity-5 pointer-events-none">
                        <span class="material-symbols-outlined text-[120px]" data-icon="inventory_2">inventory_2</span>
                    </div>
                    <div class="flex flex-col md:flex-row gap-gutter items-start md:items-center">
                        <!-- Product Image -->
                        <div class="w-32 h-32 md:w-40 md:h-40 bg-surface-container rounded-lg border border-outline-variant overflow-hidden flex-shrink-0 group relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" data-alt="A high-quality studio photograph of premium jasmine rice in a clear professional packaging. The lighting is bright and clean, reflecting a high-trust grocery e-commerce aesthetic. The background is a soft neutral sage green, emphasizing freshness and quality. The product is centered, appearing organized and ready for retail distribution." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBKkEgdCqUUwHvoy1oAYCcB7CL94DXAOUHgLE1reWbAbZkLRguTdkt63tuaalU-GnnNd3-sWwGTMr7ZcFcKw6m90odj6ycPkfoS8Q40MvWKoMrSungmC-W1dajp-PY86twqjJ3EXA4CsS36oWwXy4l7-NjOyjQsbYn4PGoOc_Xug1j4-lzmJL6j2ObjnnsZtoDMgnmOaWN10nRKyK4xDt_FEUEMU-7rRde7hd4iyXnAubw2FUayXV7UIvLC-KWK1TPuW-tiASdY3uY"/>
                            <div class="absolute bottom-2 right-2 bg-primary/80 backdrop-blur text-white p-1 rounded-md cursor-pointer hover:bg-primary">
                                <span class="material-symbols-outlined text-[18px]" data-icon="zoom_in">zoom_in</span>
                            </div>
                        </div>
                        <!-- Product Info -->
                        <div class="flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="bg-primary-container/10 text-primary-container px-3 py-1 rounded-full font-label-sm border border-primary-container/20">Beras &amp; Sembako</span>
                                <span class="text-on-surface-variant font-label-md">SKU: BR-JSM-001</span>
                            </div>
                            <h2 class="font-headline-lg text-primary">Beras Jasmine Premium 5kg</h2>
                            <p class="text-on-surface-variant font-body-md max-w-xl">Beras putih berkualitas tinggi dengan aroma wangi alami. Cocok untuk konsumsi harian keluarga dan kebutuhan restoran.</p>
                            <div class="flex items-center gap-4 pt-2">
                                <button class="flex items-center gap-2 bg-secondary-container text-on-secondary-container px-6 py-2 rounded-xl font-label-md hover:opacity-90 active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-[20px]" data-icon="edit">edit</span>
                                Ubah Stok
                                </button>
                                <button class="flex items-center gap-2 text-primary hover:bg-primary/5 px-4 py-2 rounded-xl font-label-md transition-all">
                                <span class="material-symbols-outlined text-[20px]" data-icon="print">print</span>
                                Label SKU
                                </button>
                            </div>
                        </div>
                        <!-- Stock Counter -->
                        <div class="w-full md:w-auto bg-surface-container-low border border-outline-variant rounded-2xl p-6 text-center md:min-w-[200px]">
                            <p class="text-on-surface-variant font-label-md mb-1">Total Current Stock</p>
                            <div class="flex flex-col">
                                <span class="font-headline-xl text-primary leading-none">142</span>
                                <span class="font-label-md text-on-surface-variant mt-2">Pack / Unit</span>
                            </div>
                            <div class="mt-4 flex items-center justify-center gap-1 text-primary-container">
                                <span class="material-symbols-outlined text-[16px]" data-icon="check_circle">check_circle</span>
                                <span class="font-label-sm">Stok Aman</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Title & Filters -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-stack-md">
                    <h3 class="font-headline-md text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined" data-icon="list_alt">list_alt</span>
                        Detail Pergerakan Stok
                    </h3>
                    <div class="flex items-center gap-2 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0">
                        <button class="flex items-center gap-2 bg-surface border border-outline-variant px-4 py-2 rounded-lg font-label-md hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[18px]" data-icon="filter_list">filter_list</span>
                        Semua Tipe
                        </button>
                        <button class="flex items-center gap-2 bg-surface border border-outline-variant px-4 py-2 rounded-lg font-label-md hover:bg-surface-container-low whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]" data-icon="calendar_today">calendar_today</span>
                        30 Hari Terakhir
                        </button>
                        <button class="p-2 border border-outline-variant rounded-lg hover:bg-surface-container-low">
                        <span class="material-symbols-outlined" data-icon="download">download</span>
                        </button>
                    </div>
                </div>
                <!-- Movement History Table -->
                <div class="bg-surface border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto custom-scrollbar">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low text-on-surface-variant font-label-md border-b border-outline-variant">
                                <tr>
                                    <th class="px-gutter py-4">Date/Time</th>
                                    <th class="px-gutter py-4">Transaction Type</th>
                                    <th class="px-gutter py-4 text-right">Quantity</th>
                                    <th class="px-gutter py-4 text-right">Balance After</th>
                                    <th class="px-gutter py-4">Staff/User</th>
                                    <th class="px-gutter py-4">Ref ID / Description</th>
                                </tr>
                            </thead>
                            <tbody class="text-body-sm font-body-md divide-y divide-outline-variant">
                                <!-- Row 1: Inbound -->
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-gutter py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md">24 Oct 2024</span>
                                            <span class="text-on-surface-variant text-[12px]">14:20 PM</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4">
                                        <div class="flex items-center gap-2 text-primary-container">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="south_west">south_west</span>
                                            <span class="font-label-md">Inbound</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4 text-right font-bold text-primary-container">+50</td>
                                    <td class="px-gutter py-4 text-right">142</td>
                                    <td class="px-gutter py-4">Jan Elon (Admin)</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">PO #8821 - Supplier Utama</td>
                                </tr>
                                <!-- Row 2: Outbound -->
                                <tr class="bg-tertiary/5 hover:bg-surface-container-low transition-colors">
                                    <td class="px-gutter py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md">23 Oct 2024</span>
                                            <span class="text-on-surface-variant text-[12px]">09:15 AM</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4">
                                        <div class="flex items-center gap-2 text-error">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="north_east">north_east</span>
                                            <span class="font-label-md">Outbound</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4 text-right font-bold text-error">-8</td>
                                    <td class="px-gutter py-4 text-right">92</td>
                                    <td class="px-gutter py-4">Siti Aminah (Cashier)</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">Sales Order #INV-2210</td>
                                </tr>
                                <!-- Row 3: Adjustment -->
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-gutter py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md">21 Oct 2024</span>
                                            <span class="text-on-surface-variant text-[12px]">16:45 PM</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4">
                                        <div class="flex items-center gap-2 text-secondary">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="settings_suggest">settings_suggest</span>
                                            <span class="font-label-md">Adjustment</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4 text-right font-bold text-secondary">-2</td>
                                    <td class="px-gutter py-4 text-right">100</td>
                                    <td class="px-gutter py-4">Budi Santoso (Warehouse)</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">Barang rusak / bocor</td>
                                </tr>
                                <!-- Row 4: Inbound -->
                                <tr class="bg-tertiary/5 hover:bg-surface-container-low transition-colors">
                                    <td class="px-gutter py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md">18 Oct 2024</span>
                                            <span class="text-on-surface-variant text-[12px]">10:00 AM</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4">
                                        <div class="flex items-center gap-2 text-primary-container">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="south_west">south_west</span>
                                            <span class="font-label-md">Inbound</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4 text-right font-bold text-primary-container">+100</td>
                                    <td class="px-gutter py-4 text-right">102</td>
                                    <td class="px-gutter py-4">Jan Elon (Admin)</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">PO #8790 - Supplier Utama</td>
                                </tr>
                                <!-- Row 5: Outbound -->
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-gutter py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md">15 Oct 2024</span>
                                            <span class="text-on-surface-variant text-[12px]">11:22 AM</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4">
                                        <div class="flex items-center gap-2 text-error">
                                            <span class="material-symbols-outlined text-[20px]" data-icon="north_east">north_east</span>
                                            <span class="font-label-md">Outbound</span>
                                        </div>
                                    </td>
                                    <td class="px-gutter py-4 text-right font-bold text-error">-15</td>
                                    <td class="px-gutter py-4 text-right">2</td>
                                    <td class="px-gutter py-4">Siti Aminah (Cashier)</td>
                                    <td class="px-gutter py-4 text-on-surface-variant">Sales Order #INV-2105</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination Footer -->
                    <div class="px-gutter py-4 bg-surface border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-4">
                        <p class="text-on-surface-variant font-label-sm">Menampilkan 1 - 5 dari 48 entri</p>
                        <div class="flex items-center gap-1">
                            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low disabled:opacity-50" disabled="">
                            <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
                            </button>
                            <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-primary text-on-primary font-label-md">1</button>
                            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low font-label-md">2</button>
                            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low font-label-md">3</button>
                            <span class="px-2">...</span>
                            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low font-label-md">10</button>
                            <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant hover:bg-surface-container-low">
                            <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer -->
            <footer class="flex flex-row justify-between items-center px-gutter w-full mt-auto py-stack-md bg-surface border-t border-outline-variant">
                <div class="flex flex-col">
                    <p class="font-label-md text-primary">Toko Sembako Jan Elon</p>
                    <p class="font-body-sm text-on-surface-variant">© 2024 Toko Sembako Professional Inventory Systems</p>
                </div>
                <div class="hidden md:flex gap-gutter">
                    <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Privacy Policy</a>
                    <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="#">Terms of Service</a>
                    <a class="font-body-sm text-on-surface-variant hover:text-primary transition-colors" href="#">API Documentation</a>
                </div>
            </footer>
        </main
        @endsection