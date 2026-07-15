<!DOCTYPE html>

<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-low": "#f4f4f0",
                        "on-secondary-fixed": "#221b00",
                        "error-container": "#ffdad6",
                        "inverse-surface": "#2f312f",
                        "surface-container": "#eeeeea",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#e9c400",
                        "secondary-fixed": "#ffe16d",
                        "inverse-on-surface": "#f1f1ed",
                        "tertiary": "#363a38",
                        "error": "#ba1a1a",
                        "primary-container": "#2d5a27",
                        "on-error-container": "#93000a",
                        "secondary-container": "#fcd400",
                        "primary": "#154212",
                        "surface-container-high": "#e8e8e5",
                        "on-primary-fixed-variant": "#23501e",
                        "primary-fixed": "#bcf0ae",
                        "outline-variant": "#c2c9bb",
                        "on-primary-fixed": "#002201",
                        "on-error": "#ffffff",
                        "on-background": "#1a1c1a",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-dim": "#dadad7",
                        "on-tertiary-fixed-variant": "#444846",
                        "on-tertiary-container": "#c0c3c1",
                        "primary-fixed-dim": "#a1d494",
                        "tertiary-fixed-dim": "#c4c7c5",
                        "inverse-primary": "#a1d494",
                        "on-surface": "#1a1c1a",
                        "background": "#faf9f6",
                        "secondary": "#705d00",
                        "outline": "#72796e",
                        "on-primary-container": "#9dd090",
                        "surface-container-highest": "#e2e3df",
                        "tertiary-fixed": "#e0e3e0",
                        "on-surface-variant": "#42493e",
                        "surface": "#faf9f6",
                        "on-secondary-container": "#6e5c00",
                        "on-tertiary-fixed": "#181c1b",
                        "surface-bright": "#faf9f6",
                        "on-secondary-fixed-variant": "#544600",
                        "tertiary-container": "#4d514f",
                        "surface-variant": "#e2e3df",
                        "surface-tint": "#3b6934",
                        "on-primary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1280px",
                        "stack-md": "16px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "stack-lg": "32px",
                        "margin-mobile": "16px",
                        "base": "4px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-xl": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "16px", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-background text-on-surface">
<!-- TopNavBar -->
<header class="sticky top-0 w-full z-50 flex items-center justify-between px-margin-mobile md:px-gutter max-w-container-max mx-auto bg-surface dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none h-16">
<div class="flex items-center gap-8">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Toko Sembako Jan Elon</h1>
<nav class="hidden md:flex gap-6 items-center">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Home</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Catalog</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Orders</a>
</nav>
</div>
<div class="flex items-center gap-4">
<div class="hidden md:flex items-center bg-surface-container rounded-full px-4 py-1 border border-outline-variant">
<span class="material-symbols-outlined text-on-surface-variant text-lg">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm w-48" placeholder="Cari sembako..." type="text"/>
</div>
<div class="flex gap-2">
<button class="p-2 text-on-surface-variant active:scale-95 transition-transform"><span class="material-symbols-outlined">shopping_cart</span></button>
<button class="p-2 text-on-surface-variant active:scale-95 transition-transform"><span class="material-symbols-outlined">account_circle</span></button>
</div>
</div>
</header>
<div class="flex min-h-screen">
<!-- SideNavBar -->
<aside class="hidden lg:flex flex-col h-screen w-64 sticky left-0 top-16 p-4 gap-2 bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant dark:border-outline shadow-md dark:shadow-none">
<div class="mb-6 px-2">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary-fixed">person</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface">Admin Panel</p>
<p class="text-xs text-on-surface-variant">Management Suite</p>
</div>
</div>
</div>
<nav class="flex flex-col gap-1 flex-1">
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined">dashboard</span> Dashboard
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined">inventory_2</span> Inventory
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined">receipt_long</span> Orders
                </a>
<a class="bg-secondary-container text-on-secondary-container rounded-lg font-bold flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">group</span> Customers
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined">settings</span> Settings
                </a>
</nav>
<button class="mt-auto w-full bg-primary text-on-primary font-bold py-3 rounded-lg flex items-center justify-center gap-2 hover:opacity-90 active:scale-95 transition-all">
<span class="material-symbols-outlined">add</span> Add Product
            </button>
</aside>
<!-- Main Content Area -->
<main class="flex-1 w-full max-w-5xl mx-auto px-margin-mobile md:px-gutter py-stack-lg">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 mb-stack-lg text-on-surface-variant overflow-x-auto whitespace-nowrap">
<a class="hover:text-primary transition-colors flex items-center gap-1 font-body-sm text-body-sm" href="#">
<span class="material-symbols-outlined text-base">home</span> Beranda
                </a>
<span class="material-symbols-outlined text-base">chevron_right</span>
<a class="hover:text-primary transition-colors font-body-sm text-body-sm" href="#">Layanan Pelanggan</a>
<span class="material-symbols-outlined text-base">chevron_right</span>
<span class="text-on-surface font-bold font-body-sm text-body-sm">Edit Pesan Kontak</span>
</nav>
<!-- Page Header -->
<div class="mb-stack-lg">
<h2 class="font-headline-lg text-headline-lg text-primary mb-2">Edit Pesan Pelanggan</h2>
<p class="text-on-surface-variant font-body-md text-body-md">Perbarui detail pesan atau informasi kontak yang telah diajukan sebelumnya.</p>
</div>
<!-- Bento Layout Form Container -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<!-- Main Form Section -->
<div class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-lg shadow-sm">
<form action="#" class="space-y-6" method="POST">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface-variant" for="nama">Nama Lengkap</label>
<input class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary bg-surface font-body-md text-body-md" id="nama" placeholder="Masukkan nama anda" type="text" value="Ahmad Subarjo"/>
</div>
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface-variant" for="email">Alamat Email</label>
<input class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary bg-surface font-body-md text-body-md" id="email" placeholder="contoh@email.com" type="email" value="ahmad.subarjo@email.com"/>
</div>
</div>
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface-variant" for="subjek">Subjek Pesan</label>
<select class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary bg-surface font-body-md text-body-md" id="subjek">
<option>Keluhan Pesanan</option>
<option selected="">Pertanyaan Produk Sembako</option>
<option>Kemitraan Toko</option>
<option>Lainnya</option>
</select>
</div>
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface-variant" for="pesan">Detail Pesan</label>
<textarea class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary bg-surface font-body-md text-body-md" id="pesan" placeholder="Tuliskan pesan anda di sini..." rows="6">Halo Jan Elon, saya ingin menanyakan ketersediaan stok Minyak Goreng kemasan 2 liter untuk pengiriman hari esok di area kebayoran. Terima kasih.</textarea>
</div>
<div class="pt-4 flex flex-col md:flex-row gap-4 items-center justify-between border-t border-outline-variant">
<p class="text-xs text-on-surface-variant italic flex items-center gap-1">
<span class="material-symbols-outlined text-sm">info</span> Terakhir diubah pada 24 Okt 2023, 14:20
                            </p>
<div class="flex gap-3 w-full md:w-auto">
<button class="flex-1 md:flex-none px-6 py-3 border border-primary text-primary font-bold rounded-full hover:bg-surface-container transition-colors active:scale-95" type="button">Batal</button>
<button class="flex-1 md:flex-none bg-secondary-container text-on-secondary-fixed px-8 py-3 font-bold rounded-full hover:opacity-90 active:scale-95 transition-all shadow-md" type="submit">Simpan Perubahan</button>
</div>
</div>
</form>
</div>
<!-- Info Sidebar Section (Asymmetric Layout) -->
<div class="lg:col-span-4 space-y-gutter">
<!-- Status Card -->
<div class="bg-primary text-on-primary rounded-xl p-6 shadow-lg overflow-hidden relative">
<div class="absolute -right-4 -bottom-4 opacity-20">
<span class="material-symbols-outlined text-[120px]">contact_support</span>
</div>
<h3 class="font-headline-md text-headline-md mb-4 flex items-center gap-2">
<span class="material-symbols-outlined">schedule</span> Status Tiket
                        </h3>
<div class="bg-on-primary/10 rounded-lg p-4 backdrop-blur-sm border border-on-primary/20">
<p class="text-sm font-medium opacity-80">Nomor Referensi:</p>
<p class="font-bold text-lg mb-3">#ELON-20231024-001</p>
<span class="inline-flex items-center px-3 py-1 bg-secondary-container text-on-secondary-container text-xs font-bold rounded-full">DIPROSES</span>
</div>
</div>
<!-- Help Card -->
<div class="bg-surface-container-high rounded-xl p-6 border border-outline-variant">
<h3 class="font-label-md text-label-md text-primary mb-4 uppercase tracking-wider">Butuh Bantuan Cepat?</h3>
<ul class="space-y-4">
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary">call</span>
<div>
<p class="font-bold text-sm">Call Center</p>
<p class="text-xs text-on-surface-variant">+62 812-3456-7890</p>
</div>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary">chat_bubble</span>
<div>
<p class="font-bold text-sm">WhatsApp Admin</p>
<p class="text-xs text-on-surface-variant">Fast Response (08:00 - 20:00)</p>
</div>
</li>
</ul>
<hr class="my-4 border-outline-variant"/>
<div class="relative rounded-lg overflow-hidden h-32 bg-surface-dim">
<div class="absolute inset-0 bg-black/10 flex items-center justify-center">
<span class="bg-surface/80 px-3 py-1 rounded text-xs font-bold">Peta Lokasi Gudang</span>
</div>
<img alt="Warehouse Map" class="w-full h-full object-cover" data-alt="A clean, minimalist topographical map style graphic showing a urban neighborhood with a green marker pinpointing a grocery warehouse location. The map uses a soft sage and white color palette consistent with a modern corporate brand identity. Soft ambient lighting and subtle depth effects make the map look professional and reliable." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGCmd3-tZ1HQmLGsM3baWF0R0Fo_FS_Cb53V_TwoC2Wl-0VDRw_gUPgx9erEniZIRXd-L-HAo2cmdfnZJpIMPvVuhGBnVbqRz54GhXG8Zz8KErTrxjNUhdSux3BBL6PG6ke901w2pt02Xv9CrmVB44xmE0z0rNAiUssoNVimPtbZfi5C5tfLa4kik8_zTStjwYlkmyLZAFmyMmPOBdeiRi5F72i5Bwu0wWJunWNJunJBRA2kZYxSkOmJSMv9OU7xeEpIf34xsfrZw"/>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Footer -->
<footer class="w-full bg-surface-container-highest dark:bg-inverse-surface border-t border-outline-variant dark:border-outline py-stack-lg px-margin-mobile md:px-gutter max-w-container-max mx-auto">
<div class="flex flex-col md:flex-row justify-between items-center gap-6">
<div class="text-center md:text-left">
<h3 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary mb-2">Jan Elon</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">© 2024 Toko Sembako Jan Elon. Freshly Delivered.</p>
</div>
<div class="flex flex-wrap justify-center gap-6">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm" href="#">About Us</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm" href="#">Contact</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm" href="#">Privacy Policy</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm" href="#">Terms of Service</a>
</div>
<div class="flex gap-4">
<button class="w-10 h-10 rounded-full bg-surface border border-outline-variant flex items-center justify-center opacity-80 hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-on-surface">public</span>
</button>
<button class="w-10 h-10 rounded-full bg-surface border border-outline-variant flex items-center justify-center opacity-80 hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-on-surface">share</span>
</button>
</div>
</div>
</footer>
<script>
        // Micro-interaction for form focus states
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('label')?.classList.add('text-primary');
            });
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('label')?.classList.remove('text-primary');
            });
        });
    </script>
</body></html>