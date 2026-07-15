<!DOCTYPE html>

<html lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Tambah Produk Favorit - Toko Sembako Jan Elon</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-input-focus:focus {
            border-color: #2D5A27;
            ring-color: #2D5A27;
            outline: none;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-container": "#2d5a27",
                        "inverse-surface": "#2f312f",
                        "surface-container-highest": "#e2e3df",
                        "on-error": "#ffffff",
                        "background": "#faf9f6",
                        "primary-fixed": "#bcf0ae",
                        "surface-dim": "#dadad7",
                        "error": "#ba1a1a",
                        "surface-tint": "#3b6934",
                        "surface-variant": "#e2e3df",
                        "on-primary": "#ffffff",
                        "on-secondary-container": "#6e5c00",
                        "surface": "#faf9f6",
                        "on-secondary-fixed": "#221b00",
                        "secondary-fixed-dim": "#e9c400",
                        "on-tertiary-fixed": "#181c1b",
                        "inverse-primary": "#a1d494",
                        "on-primary-fixed-variant": "#23501e",
                        "primary-fixed-dim": "#a1d494",
                        "surface-container-high": "#e8e8e5",
                        "on-secondary-fixed-variant": "#544600",
                        "on-primary-fixed": "#002201",
                        "primary": "#154212",
                        "on-surface-variant": "#42493e",
                        "on-surface": "#1a1c1a",
                        "secondary-container": "#fcd400",
                        "outline": "#72796e",
                        "inverse-on-surface": "#f1f1ed",
                        "tertiary-fixed": "#e0e3e0",
                        "on-primary-container": "#9dd090",
                        "tertiary": "#363a38",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#444846",
                        "surface-container": "#eeeeea",
                        "on-secondary": "#ffffff",
                        "on-background": "#1a1c1a",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f4f4f0",
                        "surface-bright": "#faf9f6",
                        "outline-variant": "#c2c9bb",
                        "on-tertiary-container": "#c0c3c1",
                        "tertiary-fixed-dim": "#c4c7c5",
                        "secondary-fixed": "#ffe16d",
                        "on-error-container": "#93000a",
                        "secondary": "#705d00",
                        "tertiary-container": "#4d514f"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-md": "16px",
                        "base": "4px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "stack-lg": "32px",
                        "margin-mobile": "16px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-xl": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "16px", "fontWeight": "600"}],
                        "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 flex items-center justify-between px-gutter py-base bg-surface dark:bg-surface-dim shadow-sm">
<div class="max-w-container-max mx-auto w-full flex items-center justify-between">
<div class="flex items-center gap-4">
<span class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed">Toko Sembako Jan Elon</span>
</div>
<div class="hidden md:flex items-center gap-stack-lg">
<nav class="flex items-center gap-stack-md">
<a class="text-on-surface-variant dark:text-outline-variant font-label-md text-label-md hover:text-secondary transition-colors" href="#">Home</a>
<a class="text-primary font-bold border-b-2 border-secondary font-label-md text-label-md" href="#">Catalog</a>
<a class="text-on-surface-variant dark:text-outline-variant font-label-md text-label-md hover:text-secondary transition-colors" href="#">Orders</a>
</nav>
<div class="flex items-center gap-stack-md">
<span class="material-symbols-outlined text-primary" data-icon="shopping_cart">shopping_cart</span>
<span class="material-symbols-outlined text-primary" data-icon="account_circle">account_circle</span>
</div>
</div>
</div>
</header>
<main class="flex-grow pt-24 pb-stack-lg px-gutter max-w-container-max mx-auto w-full">
<!-- Breadcrumbs -->
<nav class="mb-stack-md flex items-center gap-base text-on-surface-variant">
<a class="font-label-sm text-label-sm hover:text-primary transition-colors" href="#">Home</a>
<span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
<a class="font-label-sm text-label-sm hover:text-primary transition-colors" href="#">Katalog</a>
<span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
<span class="font-label-sm text-label-sm font-bold text-on-surface">Tambah Favorit</span>
</nav>
<!-- Success Alert Placeholder (Hidden by default) -->
<div class="hidden mb-stack-md p-stack-md bg-primary-container text-on-primary rounded-lg flex items-center justify-between shadow-md" id="success-alert">
<div class="flex items-center gap-stack-sm">
<span class="material-symbols-outlined" data-icon="check_circle">check_circle</span>
<p class="font-body-md text-body-md">Produk berhasil ditambahkan ke daftar favorit Anda!</p>
</div>
<button class="hover:opacity-75" onclick="document.getElementById('success-alert').classList.add('hidden')">
<span class="material-symbols-outlined" data-icon="close">close</span>
</button>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg">
<!-- Form Section -->
<div class="lg:col-span-7 bg-surface-container-lowest border border-outline-variant p-stack-lg rounded-xl shadow-sm">
<div class="mb-stack-lg">
<h1 class="font-headline-lg text-headline-lg text-primary mb-base">Tambah Produk ke Favorit</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Simpan produk kebutuhan pokok harian Anda agar lebih mudah ditemukan nanti.</p>
</div>
<form class="space-y-stack-md needs-validation" id="favorite-form" novalidate="">
<!-- Product Selection -->
<div class="space-y-base">
<label class="font-label-md text-label-md text-on-surface block" for="product-select">Pilih Produk</label>
<div class="relative">
<span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline" data-icon="search">search</span>
<select class="w-full pl-10 pr-4 py-3 border border-outline-variant rounded-lg bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary-container focus:border-primary border-slate-300 transition-all appearance-none" id="product-select" required="">
<option disabled="" selected="" value="">Cari produk sembako...</option>
<option value="1">Beras Pandan Wangi 5kg - Rp 75.000</option>
<option value="2">Minyak Goreng SunCo 2L - Rp 38.500</option>
<option value="3">Gula Pasir Gulaku 1kg - Rp 16.000</option>
<option value="4">Telur Ayam Negeri 1kg - Rp 28.000</option>
<option value="5">Tepung Terigu Segitiga Biru 1kg - Rp 12.500</option>
</select>
<span class="absolute right-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline pointer-events-none" data-icon="expand_more">expand_more</span>
</div>
<p class="hidden text-error font-label-sm text-label-sm invalid-feedback">Mohon pilih produk terlebih dahulu.</p>
</div>
<!-- Personal Notes -->
<div class="space-y-base">
<label class="font-label-md text-label-md text-on-surface block" for="notes">Catatan Pribadi (Opsional)</label>
<textarea class="w-full p-3 border border-outline-variant rounded-lg bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary-container focus:border-primary border-slate-300 transition-all resize-none" id="notes" placeholder="Contoh: Stok bulanan, favorit anak-anak, atau alasan lainnya..." rows="4"></textarea>
<p class="font-body-sm text-body-sm text-outline">Catatan ini hanya dapat dilihat oleh Anda.</p>
</div>
<!-- Notification Toggle -->
<div class="flex items-center gap-stack-sm p-stack-md bg-surface-container-high rounded-lg">
<input class="w-5 h-5 rounded border-outline text-primary-container focus:ring-primary-container" id="notify" type="checkbox"/>
<label class="font-body-md text-body-md text-on-surface-variant cursor-pointer" for="notify">Ingatkan saya jika produk favorit ini sedang promo atau diskon.</label>
</div>
<!-- Action Buttons -->
<div class="pt-stack-md flex flex-col sm:flex-row gap-stack-md">
<button class="flex-1 bg-secondary-container text-on-secondary-container font-label-md text-label-md py-3 rounded-lg hover:brightness-95 active:scale-95 transition-all flex items-center justify-center gap-stack-sm" type="submit">
<span class="material-symbols-outlined" data-icon="favorite" style="font-variation-settings: 'FILL' 1;">favorite</span>
                            Simpan ke Favorit
                        </button>
<button class="flex-1 border border-primary text-primary font-label-md text-label-md py-3 rounded-lg hover:bg-surface-container-high transition-all flex items-center justify-center gap-stack-sm" type="button">
                            Batal
                        </button>
</div>
</form>
</div>
<!-- Contextual Card / Illustration -->
<div class="lg:col-span-5 space-y-stack-lg">
<div class="bg-primary-container text-on-primary p-stack-lg rounded-xl shadow-md relative overflow-hidden h-full flex flex-col justify-end min-h-[320px]">
<div class="absolute top-0 left-0 w-full h-full opacity-10">

</div>
<div class="relative z-10">
<div class="mb-stack-md inline-flex p-stack-sm bg-surface-container-lowest text-primary rounded-full">
<span class="material-symbols-outlined text-[32px]" data-icon="loyalty">loyalty</span>
</div>
<h2 class="font-headline-md text-headline-md mb-stack-sm">Kenapa Menggunakan Favorit?</h2>
<ul class="space-y-stack-sm font-body-md text-body-md opacity-90">
<li class="flex gap-stack-sm">
<span class="material-symbols-outlined" data-icon="speed">speed</span>
                                Belanja lebih cepat tanpa mencari lagi.
                            </li>
<li class="flex gap-stack-sm">
<span class="material-symbols-outlined" data-icon="notifications_active">notifications_active</span>
                                Dapatkan notifikasi harga turun khusus favorit Anda.
                            </li>
<li class="flex gap-stack-sm">
<span class="material-symbols-outlined" data-icon="history">history</span>
                                Kelola kebutuhan rutin dalam satu dashboard.
                            </li>
</ul>
</div>
</div>
<!-- Related Product Preview -->
<div class="border border-outline-variant rounded-xl p-stack-md bg-surface-container-low flex gap-stack-md items-center shadow-sm">
<img alt="Beras Premium" class="w-20 h-20 object-cover rounded-lg" data-alt="A high-quality close-up studio shot of premium long-grain white rice in a rustic burlap sack. The lighting is soft and natural, emphasizing the texture and purity of the grains. The color palette is composed of warm earthy tones, clean whites, and deep green accents from a small laurel leaf garnish. The overall mood is fresh, organic, and reliable, consistent with a modern high-end grocery brand." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXn6uS6_AnG9cHcOO1QzLHOSQRhPhvItkvj1H-AD7qFraJR1Oe65TxVYHgfFnXdo_Vs_8p8OvwEzgYsFpPdvyH313f2KnvSg8k6mhk62ujiEzZPGznxckJ0Cag770nzwqLOfepavK_UWW5bQ13SHWpdIr4EHZRntcf311tDU5KxyjR1LPLc6Jd9Xo3cDa3mU7k00TZ3Dew_LNQO2dzM56kMLwrzDhH9NZ9efl6x4bNWu4HIp4qgzRadCWjVfQIrb3jRXCVqDjOHTM"/>
<div>
<span class="font-label-sm text-label-sm text-secondary-container bg-primary-container px-2 py-0.5 rounded-full mb-base inline-block">Sering Dibeli</span>
<h4 class="font-label-md text-label-md">Beras Pandan Wangi 5kg</h4>
<p class="font-headline-md text-primary">Rp 75.000</p>
</div>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="bg-surface-container-highest dark:bg-inverse-surface w-full mt-auto">
<div class="max-w-container-max mx-auto py-stack-lg px-gutter flex flex-col md:flex-row justify-between items-center">
<div class="flex flex-col items-center md:items-start mb-stack-md md:mb-0">
<span class="font-headline-md text-headline-md text-primary dark:text-primary-fixed mb-base">Toko Sembako Jan Elon</span>
<p class="font-body-sm text-body-sm text-on-surface-variant dark:text-outline-variant">© 2024 Toko Sembako Jan Elon. Reliable, Fresh, Efficient.</p>
</div>
<nav class="flex gap-stack-md">
<a class="text-on-surface-variant font-label-sm text-label-sm hover:text-primary transition-opacity" href="#">About Us</a>
<a class="text-on-surface-variant font-label-sm text-label-sm hover:text-primary transition-opacity" href="#">Contact</a>
<a class="text-on-surface-variant font-label-sm text-label-sm hover:text-primary transition-opacity" href="#">Privacy Policy</a>
<a class="text-on-surface-variant font-label-sm text-label-sm hover:text-primary transition-opacity" href="#">Terms of Service</a>
</nav>
</div>
</footer>
<script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('favorite-form');
            const alert = document.getElementById('success-alert');

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                event.stopPropagation();

                const select = document.getElementById('product-select');
                let isValid = true;

                if (!select.value) {
                    select.classList.add('border-error', 'ring-1', 'ring-error');
                    select.nextElementSibling.classList.remove('hidden');
                    isValid = false;
                } else {
                    select.classList.remove('border-error', 'ring-1', 'ring-error');
                    select.nextElementSibling.classList.add('hidden');
                }

                if (isValid) {
                    // Simulate Success
                    alert.classList.remove('hidden');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    form.reset();
                    
                    // Interaction: active scale effect handled by tailwind active:scale-95
                }
            });

            // Real-time validation feedback
            document.getElementById('product-select').addEventListener('change', function() {
                if (this.value) {
                    this.classList.remove('border-error', 'ring-1', 'ring-error');
                    this.nextElementSibling.classList.add('hidden');
                }
            });
        });
    </script>
</body></html>