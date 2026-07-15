<aside class="fixed inset-y-0 left-0 w-64 bg-surface-container-lowest border-r border-outline-variant dark:border-outline flex flex-col z-50">
    <!-- Header Sidebar (Logo / Nama Toko) -->
    <div class="px-6 py-5 border-b border-outline-variant">
        <h1 class="font-headline-md text-headline-md font-bold text-primary">Toko Sembako</h1>
        <p class="text-label-sm text-on-surface-variant">Admin Management</p>
    </div>

    <!-- Grup Menu Navigasi Samping -->
    <nav class="flex-1 flex flex-col gap-1 p-4 overflow-y-auto">
        <!-- Menu Dashboard -->
        <a href="{{ route('admin.beranda') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('admin.beranda') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>

        <!-- Menu Inventory -->
        <a href="{{ route('inventaris.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('Inventaris*') || request()->is('admin/inventaris*') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">inventory_2</span>
            <span>Inventory</span>
        </a>

        <!-- Menu Products -->
        <a href="{{ route('produk.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('produk.*') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">shopping_bag</span>
            <span>Products</span>
        </a>

        <!-- Menu Orders -->
        <a href="{{ route('pesanan.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('pesanan.*') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">description</span>
            <span>Orders</span>
        </a>

        <!-- Menu Customers -->
        <a href="{{ route('pelanggan.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('pelanggan.*') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">group</span>
            <span>Customers</span>
        </a>

        <!-- Menu Reports (Belum Ada Route) -->
        <a href="{{ route('laporan.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('laporan.*') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">analytics</span>
            <span>Reports</span>
        </a>

        <!-- Menu Settings (Belum Ada Route) -->
        <a href="{{ route('pengaturan.index') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-label-md text-label-md {{ request()->routeIs('settings.*') ? 'bg-amber-400 font-bold text-on-surface shadow-sm' : 'hover:bg-surface-container text-on-surface-variant' }}">
            <span class="material-symbols-outlined">settings</span>
            <span>Settings</span>
        </a>
    </nav>

    <!-- Bagian Footer Sidebar (Profile Admin Singkat) -->
    <div class="p-4 border-t border-outline-variant bg-surface-container-low">
        <div class="flex items-center gap-3 p-2 rounded-xl">

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="flex items-center gap-3 w-full text-red-600 hover:bg-red-50 p-2 rounded-lg transition-colors">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-medium">Logout</span>
        </button>
    </form>
</div>
        </div>
    </div>
</aside>