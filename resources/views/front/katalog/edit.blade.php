<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Edit Favorite Product - Toko Sembako Jan Elon</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        /* Custom scrollbar for better UI */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1ed;
        }
        ::-webkit-scrollbar-thumb {
            background: #c2c9bb;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #72796e;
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
                        "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "label-md": ["14px", { "lineHeight": "16px", "fontWeight": "600" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "headline-xl": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }],
                        "label-sm": ["12px", { "lineHeight": "14px", "fontWeight": "500" }]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-surface text-on-surface font-body-md text-body-md overflow-x-hidden">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 flex items-center justify-between px-gutter py-base max-w-container-max mx-auto shadow-sm bg-surface dark:bg-surface-dim">
<div class="flex items-center gap-stack-md">
<span class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed">Toko Sembako Jan Elon</span>
</div>
<div class="hidden md:flex items-center gap-stack-lg flex-1 justify-center max-w-md mx-8">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
<input class="w-full bg-surface-container-low border-none rounded-full py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary-container text-body-sm" placeholder="Cari kebutuhan dapur..." type="text"/>
</div>
</div>
<nav class="flex items-center gap-stack-md">
<button class="p-2 transition-all duration-200 ease-in-out hover:text-secondary dark:hover:text-secondary-fixed">
<span class="material-symbols-outlined" data-icon="shopping_cart">shopping_cart</span>
</button>
<button class="p-2 transition-all duration-200 ease-in-out hover:text-secondary dark:hover:text-secondary-fixed">
<span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
</button>
</nav>
</header>
<!-- Sidebar (Suppressed on focused form pages, but here for structural context in this app) -->
<aside class="hidden md:flex flex-col fixed left-0 top-16 h-[calc(100vh-64px)] w-64 p-gutter bg-surface-container-low dark:bg-inverse-surface shadow-md">
<div class="flex flex-col gap-base mb-stack-lg">
<span class="font-headline-md text-headline-md text-primary dark:text-primary-fixed">Admin Panel</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Jan Elon Store</span>
</div>
<nav class="flex flex-col gap-stack-sm flex-1">
<a class="flex items-center gap-stack-md text-on-surface-variant hover:bg-surface-container-high rounded-lg p-stack-md transition-all active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="flex items-center gap-stack-md bg-secondary-container text-on-secondary-container rounded-lg p-stack-md active:scale-95 transition-transform" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
<span class="font-label-md text-label-md">Inventory</span>
</a>
<a class="flex items-center gap-stack-md text-on-surface-variant hover:bg-surface-container-high rounded-lg p-stack-md transition-all active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="shopping_bag">shopping_bag</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="flex items-center gap-stack-md text-on-surface-variant hover:bg-surface-container-high rounded-lg p-stack-md transition-all active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-label-md text-label-md">Customers</span>
</a>
<a class="flex items-center gap-stack-md text-on-surface-variant hover:bg-surface-container-high rounded-lg p-stack-md transition-all active:scale-95" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
</nav>
<button class="mt-auto bg-primary text-on-primary py-stack-md rounded-lg font-label-md flex items-center justify-center gap-2 hover:opacity-90 active:scale-95 transition-all">
<span class="material-symbols-outlined text-body-md" data-icon="add">add</span>
            Add New Product
        </button>
</aside>
<!-- Main Content Canvas -->
<main class="pt-24 pb-stack-lg px-gutter md:ml-64 max-w-container-max mx-auto">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 mb-stack-lg text-on-surface-variant font-body-sm text-body-sm">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined !text-base" data-icon="home">home</span>
                Beranda
            </a>
<span class="material-symbols-outlined !text-base" data-icon="chevron_right">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Katalog Favorit</a>
<span class="material-symbols-outlined !text-base" data-icon="chevron_right">chevron_right</span>
<span class="text-primary font-semibold">Edit Beras Premium</span>
</nav>
<!-- Form Section -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
<!-- Left: Product Preview (Visual Anchor) -->
<div class="lg:col-span-4 space-y-stack-md">
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant">
<div class="aspect-square relative group">
<img alt="Beras Premium" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="A macro photograph of high-quality long-grain white rice held in a rustic wooden bowl, with individual grains sharp and glistening under soft, natural morning light. The background is a clean, minimalist kitchen setting with warm earthy tones, evoking a sense of freshness, purity, and domestic reliability consistent with premium grocery branding." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD7kk7eL-wHpYzVTqu7VglW6PKCgSas43WAuEuWyopg6Qca80bT_OXHFXUhG8FiLSTrRyta-k8OX3v4121AmGEd5X5JzunNzAPOk6ra3Z8FQpJGAwSMsJszcKvUY5fN0JBZ7Nd6befOAHOgTZtGGPl6pxYkGA3vt47cmOUVOq_ukcRaqQ22_CUhx8LJcImZfO0TcUKW7a38KQA4gc31asb1S8nTn7wHzYuzU-v1NXXAxI6wqTe6s5VynSJ7ZXj4uzgg5W6l6VtdqYY"/>
<div class="absolute top-4 right-4 bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-md text-label-md shadow-md">
                            Stok: 240kg
                        </div>
</div>
<div class="p-stack-md space-y-base">
<h2 class="font-headline-md text-headline-md text-primary">Beras Premium Pandan Wangi</h2>
<p class="text-body-sm text-on-surface-variant">Kategori: Sembako Utama</p>
<p class="font-headline-md text-headline-md text-secondary-fixed-dim bg-secondary p-2 rounded-lg text-center mt-4">Rp 75.000 / 5kg</p>
</div>
</div>
<div class="bg-primary-container text-on-primary-container p-stack-md rounded-xl shadow-sm">
<div class="flex items-center gap-stack-sm mb-2">
<span class="material-symbols-outlined" data-icon="info">info</span>
<span class="font-label-md text-label-md">Tips Inventaris</span>
</div>
<p class="font-body-sm text-body-sm opacity-90">
                        Pastikan catatan favorit mencakup frekuensi restock bulanan untuk menjaga ketersediaan Beras Premium tetap optimal di gudang.
                    </p>
</div>
</div>
<!-- Right: Edit Form (The Task) -->
<div class="lg:col-span-8">
<div class="bg-surface-container-lowest rounded-xl p-stack-lg shadow-md border border-outline-variant">
<div class="flex items-center justify-between mb-stack-lg border-b border-surface-container-high pb-4">
<h1 class="font-headline-lg text-headline-lg text-on-surface flex items-center gap-stack-md">
<span class="material-symbols-outlined text-primary text-3xl" data-icon="edit_note">edit_note</span>
                            Detail Favorit
                        </h1>
<span class="text-body-sm text-on-surface-variant italic">ID Produk: BJL-99201</span>
</div>
<form class="space-y-stack-lg">
<!-- Personal Notes -->
<div class="space-y-2">
<label class="block font-label-md text-label-md text-primary" for="personal-notes">Catatan Pribadi</label>
<textarea class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-stack-md focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all text-body-md placeholder-on-surface-variant/50" id="personal-notes" placeholder="Tuliskan catatan khusus untuk produk ini..." rows="6">Beras ini menjadi produk paling laris setiap awal bulan. Pastikan supply dari petani Cianjur aman untuk kuota 2 ton/bulan. Kualitas butiran harus dipantau per batch kedatangan.</textarea>
<p class="text-body-sm text-on-surface-variant">Catatan ini hanya dapat dilihat oleh tim internal operasional Jan Elon.</p>
</div>
<!-- Priority Level & Tagging -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<div class="space-y-2">
<label class="block font-label-md text-label-md text-primary" for="priority">Level Prioritas</label>
<div class="relative">
<select class="w-full appearance-none bg-surface-container-low border border-outline-variant rounded-lg p-stack-md focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all font-body-md" id="priority">
<option value="low">Rendah (Back-up)</option>
<option selected="" value="medium">Menengah (Reguler)</option>
<option value="high">Tinggi (Fast-Moving)</option>
<option value="critical">Kritis (Vital)</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-outline" data-icon="unfold_more">unfold_more</span>
</div>
</div>
<div class="space-y-2">
<label class="block font-label-md text-label-md text-primary" for="tags">Label Katalog</label>
<input class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-stack-md focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all text-body-md" id="tags" type="text" value="Bestseller, Pokok, Premium"/>
</div>
</div>
<!-- Visibility Toggle -->
<div class="flex items-center justify-between p-stack-md bg-surface-container-low rounded-lg border border-outline-variant/30">
<div>
<h4 class="font-label-md text-label-md text-on-surface">Tampilkan di Homepage</h4>
<p class="text-body-sm text-on-surface-variant">Tandai sebagai produk unggulan di carousel depan.</p>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row items-center justify-end gap-stack-md pt-stack-lg border-t border-surface-container-high">
<button class="w-full sm:w-auto px-stack-lg py-3 rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-high transition-all active:scale-95 flex items-center justify-center gap-2 border border-outline-variant" type="button">
                                Batal
                            </button>
<button class="w-full sm:w-auto px-stack-lg py-3 rounded-lg font-label-md bg-secondary-container text-on-secondary-container hover:shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2 shadow-sm" type="submit">
<span class="material-symbols-outlined !text-xl" data-icon="save">save</span>
                                Simpan Perubahan
                            </button>
</div>
</form>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full mt-auto bg-surface-container-highest dark:bg-inverse-surface py-stack-lg px-gutter flex flex-col md:flex-row justify-between items-center max-w-container-max mx-auto shadow-none">
<div class="flex flex-col mb-stack-md md:mb-0">
<span class="font-headline-md text-headline-md text-primary dark:text-primary-fixed mb-2">Toko Sembako Jan Elon</span>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-xs">
                © 2024 Toko Sembako Jan Elon. Reliable, Fresh, Efficient. Penyedia kebutuhan pokok terpercaya.
            </p>
</div>
<nav class="flex flex-wrap justify-center gap-stack-lg">
<a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity" href="#">About Us</a>
<a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity" href="#">Contact</a>
<a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity" href="#">Privacy Policy</a>
<a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity" href="#">Terms of Service</a>
</nav>
</footer>
<!-- Simple Interaction Script -->
<script>
        document.querySelector('form').addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = e.submitter;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin" data-icon="sync">sync</span> Menyimpan...';
            btn.disabled = true;
            
            setTimeout(() => {
                alert('Perubahan untuk Beras Premium berhasil disimpan!');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 1200);
        });

        // Toggle focus state visual for the whole card
        const formInputs = document.querySelectorAll('textarea, select, input');
        formInputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.closest('.bg-surface-container-low')?.classList.add('border-primary-container');
            });
            input.addEventListener('blur', () => {
                input.closest('.bg-surface-container-low')?.classList.remove('border-primary-container');
            });
        });
    </script>
</body></html>