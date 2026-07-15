<nav class="fixed top-0 left-0 w-full bg-surface-container-low border-b border-outline-variant z-50">
    <div class="max-w-container-max mx-auto px-4 md:px-gutter h-16 flex items-center justify-between">
        
        <!-- Brand / User Info -->
        <div class="flex items-center gap-3">
            <div class="text-[12px] font-bold text-on-surface">Toko Sembako Jan Elon</div>
        </div>

        <!-- Menu Navigation -->
        <div class="flex items-center space-x-1 overflow-x-auto">
            <!-- Home -->
            <a class="flex items-center gap-2 px-3 py-2 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors font-label-md" 
               href="{{ route('front.dashboard') }}">
                <span class="material-symbols-outlined text-[20px]">home</span> <span class="hidden md:inline">Home</span>
            </a>

            <!-- Categories (Arahkan ke Katalog) -->
            <a class="flex items-center gap-2 px-3 py-2 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors font-label-md" 
               href="{{ route('front.katalog') }}">
                <span class="material-symbols-outlined text-[20px]">category</span> <span class="hidden md:inline">Categories</span>
            </a>

            <!-- Orders -->
            <a class="flex items-center gap-2 px-3 py-2 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors font-label-md" 
               href="{{ route('transaksi.index') }}">
                <span class="material-symbols-outlined text-[20px]">receipt_long</span> <span class="hidden md:inline">Orders</span>
            </a>

            <!-- Settings / Profile -->
            <a class="flex items-center gap-2 px-3 py-2 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors font-label-md" 
               href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined text-[20px]">settings</span> <span class="hidden md:inline">Settings</span>
            </a>
        </div>

    </div>
</nav>