<header class="sticky top-0 w-full z-50 flex justify-between items-center px-4 md:px-gutter py-3 max-w-container-max mx-auto shadow-sm bg-surface dark:bg-surface-dim">
            <div class="flex items-center gap-4">
                <span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">Kedai Jan Elon</span>
            </div>
            <div class="hidden md:flex flex-1 max-w-md mx-8">
                <div class="relative w-full">
                    <input class="w-full pl-10 pr-4 py-2 rounded-full border border-outline-variant bg-surface-container-low focus:outline-none focus:border-primary transition-colors" placeholder="Cari kebutuhan dapur..." type="text"/>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="hidden lg:flex items-center gap-4">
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
   href="{{ route('front.checkout.index') }}"> <span class="material-symbols-outlined text-[20px]">receipt_long</span> <span class="hidden md:inline">Orders</span>
</a>

            <!-- Settings / Profile -->
            <a class="flex items-center gap-2 px-3 py-2 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors font-label-md" 
               href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined text-[20px]">settings</span> <span class="hidden md:inline">Settings</span>
            </a>
                </div>
                <div class="flex items-center gap-4">
                    <button class="active:scale-95 transition-transform text-primary">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">shopping_cart</span>
                    </button>

                    @guest
                        <a href="{{ route('auth.show') }}" class="active:scale-95 transition-transform text-primary">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 0;">account_circle</span>
                        </a>
                    @endguest

                    @auth
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-medium text-primary hidden md:block">{{ Auth::user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <!-- Tambahkan cursor-pointer agar user tahu ini tombol -->
                                <button type="submit" class="text-primary hover:text-red-500 cursor-pointer flex items-center">
                                    <span class="material-symbols-outlined">logout</span>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </header>

        