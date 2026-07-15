<!DOCTYPE html>

<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Detail Pesan - Toko Sembako Jan Elon</title>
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
                    "headline-lg-mobile": ["Inter"],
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
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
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
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bento-shadow {
            box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
        }
        .message-bg-mesh {
            background-color: #faf9f6;
            background-image: radial-gradient(at 0% 0%, #fcf4d4 0px, transparent 50%),
                              radial-gradient(at 100% 100%, #e8f0e6 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="sticky top-0 w-full z-50 flex items-center justify-between px-margin-mobile md:px-gutter max-w-container-max mx-auto bg-surface dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none h-16">
<div class="flex items-center gap-8">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Toko Sembako Jan Elon</h1>
<nav class="hidden md:flex gap-6 items-center h-full pt-1">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Home</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Catalog</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Orders</a>
</nav>
</div>
<div class="flex items-center gap-4">
<div class="relative hidden sm:block">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
<input class="pl-10 pr-4 py-1.5 rounded-full border border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary focus:border-primary transition-all w-64 text-body-sm" placeholder="Cari kebutuhan..." type="text"/>
</div>
<div class="flex items-center gap-3">
<button class="material-symbols-outlined text-primary dark:text-inverse-primary active:scale-95 transition-transform" data-icon="shopping_cart">shopping_cart</button>
<button class="material-symbols-outlined text-primary dark:text-inverse-primary active:scale-95 transition-transform" data-icon="account_circle">account_circle</button>
</div>
</div>
</header>
<div class="flex flex-1 max-w-container-max mx-auto w-full">
<!-- SideNavBar (Admin View Context) -->
<aside class="hidden lg:flex flex-col h-[calc(100vh-4rem)] w-64 sticky top-16 p-4 gap-2 bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant dark:border-outline shadow-md dark:shadow-none">
<div class="mb-6 px-4">
<h2 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Admin Panel</h2>
<p class="text-on-surface-variant text-label-sm">Management Suite</p>
</div>
<nav class="flex flex-col gap-1">
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                    Dashboard
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
                    Inventory
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                    Orders
                </a>
<a class="bg-secondary-container text-on-secondary-container rounded-lg font-bold flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="group" style="font-variation-settings: 'FILL' 1;">group</span>
                    Customers
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
                    Settings
                </a>
</nav>
<div class="mt-auto p-4">
<button class="w-full py-3 bg-primary text-on-primary rounded-lg font-bold flex items-center justify-center gap-2 active:scale-95 transition-all">
<span class="material-symbols-outlined">add</span>
                    Add Product
                </button>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 px-margin-mobile md:px-gutter py-stack-lg overflow-x-hidden">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 mb-stack-lg text-body-sm text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="#">Admin</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Pelanggan</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Kontak</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface font-semibold">Detail Pesan</span>
</nav>
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-stack-lg">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Detail Pesan Masuk</h2>
<p class="text-body-md text-on-surface-variant">Informasi lengkap pesan dari pelanggan Toko Sembako Jan Elon.</p>
</div>
<a class="inline-flex items-center gap-2 px-6 py-2.5 bg-surface-container-high text-on-surface border border-outline-variant rounded-lg hover:bg-surface-variant transition-all font-label-md active:scale-95" href="#">
<span class="material-symbols-outlined">arrow_back</span>
                    Kembali ke Kontak
                </a>
</div>
<!-- Content Bento Grid / Card Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<!-- Left: Profile & Metadata -->
<div class="lg:col-span-1 flex flex-col gap-gutter">
<!-- User Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 bento-shadow flex flex-col items-center text-center">
<div class="w-24 h-24 rounded-full bg-secondary-fixed flex items-center justify-center mb-4 text-on-secondary-fixed">
<span class="material-symbols-outlined text-[48px]" style="font-variation-settings: 'FILL' 1;">person</span>
</div>
<h3 class="font-headline-md text-headline-md mb-1">Ahmad Subardjo</h3>
<span class="px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-label-sm font-bold mb-4">PELANGGAN SETIA</span>
<div class="w-full pt-4 border-t border-outline-variant flex flex-col gap-3 items-start">
<div class="flex items-center gap-3 text-body-sm">
<span class="material-symbols-outlined text-primary">mail</span>
<span>ahmad.subardjo@email.com</span>
</div>
<div class="flex items-center gap-3 text-body-sm">
<span class="material-symbols-outlined text-primary">calendar_today</span>
<span>14 Oktober 2023, 09:45 WIB</span>
</div>
</div>
</div>
<!-- Statistics Card -->
<div class="bg-surface-container-low border border-outline-variant rounded-xl p-6">
<h4 class="font-label-md text-label-md mb-4 text-on-surface-variant uppercase tracking-wider">Status Pesan</h4>
<div class="flex flex-col gap-4">
<div class="flex justify-between items-center">
<span class="text-body-sm">Prioritas</span>
<span class="text-body-sm font-bold text-error">Tinggi</span>
</div>
<div class="flex justify-between items-center">
<span class="text-body-sm">Kategori</span>
<span class="text-body-sm font-bold">Komplain Produk</span>
</div>
<div class="flex justify-between items-center">
<span class="text-body-sm">Status Respon</span>
<span class="px-2 py-0.5 bg-secondary-container text-on-secondary-container rounded text-[10px] font-bold">BELUM DIBALAS</span>
</div>
</div>
</div>
</div>
<!-- Right: Message Content -->
<div class="lg:col-span-2 flex flex-col gap-gutter">
<!-- Message Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden bento-shadow flex flex-col h-full">
<div class="p-6 bg-primary-container text-on-primary-container">
<div class="flex items-center gap-3 mb-2">
<span class="material-symbols-outlined">subject</span>
<h4 class="font-label-md text-label-md uppercase tracking-widest opacity-80">Subjek Pesan</h4>
</div>
<h3 class="font-headline-md text-headline-md font-bold leading-tight">Kendala Pengiriman Beras Cianjur Premium</h3>
</div>
<div class="p-8 flex-1 message-bg-mesh">
<div class="flex items-center gap-2 mb-6">
<span class="material-symbols-outlined text-primary">format_quote</span>
<p class="text-label-md text-primary font-bold">Isi Pesan:</p>
</div>
<div class="text-body-lg text-on-surface leading-relaxed space-y-4">
<p>Halo Tim Toko Sembako Jan Elon,</p>
<p>Saya ingin menanyakan perihal pesanan saya dengan nomor invoice #SEMB-88912 yang baru saja sampai pagi ini. Saya memesan Beras Cianjur Premium kemasan 10kg sebanyak 2 karung.</p>
<p>Namun saat barang diterima, salah satu karung beras dalam kondisi robek kecil dan isinya sedikit tumpah di dalam plastik pembungkus luar. Selain itu, kurir yang mengantar tampak terburu-buru sehingga saya tidak sempat melakukan pengecekan di tempat.</p>
<p>Mohon arahan bagaimana prosedur untuk penggantian atau komplain barang ini. Saya sudah melampirkan foto karung yang robek jika dibutuhkan nanti. Terima kasih atas bantuannya.</p>
<p>Salam hangat,<br/><strong>Ahmad Subardjo</strong></p>
</div>
</div>
<div class="p-6 bg-surface-container-high border-t border-outline-variant flex justify-end gap-3">
<button class="px-6 py-2 border border-outline text-on-surface rounded-lg font-label-md hover:bg-surface-variant transition-all active:scale-95">
                                Tandai Sudah Dibaca
                            </button>
<button class="px-6 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:shadow-lg transition-all active:scale-95 flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">reply</span>
                                Balas Pesan
                            </button>
</div>
</div>
<!-- Attachment Preview (Contextual Addition) -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 bento-shadow">
<h4 class="font-label-md text-label-md mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">attach_file</span>
                            Lampiran (1 File)
                        </h4>
<div class="group relative aspect-video w-full max-w-md rounded-lg overflow-hidden border border-outline-variant bg-surface-container cursor-zoom-in">
<img alt="Beras" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A high-quality, professional product photograph of a white woven sack of premium long-grain rice placed on a clean, light-colored wooden floor. The lighting is soft and natural, coming from a side window, creating gentle shadows and emphasizing the texture of the rice grains visible through a small tear in the bag. The overall aesthetic is clean, trustworthy, and minimal, following a modern e-commerce visual style with neutral tones and sharp focus." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_4l1F6FMJD8c-DcI0nmSTzRaukE5dD4CMPrntVSwFICXE6Dd8H9vnp1L9hQX8ieOXwuZ1XLCDSjt6svffv_9f3t8rQC_0Dy0OLXrQQC-ovnRYvGHy5InmLwbJkte0l4MUAGq8rAVQkA10G7QMt8e4QaOMn4ltdbEjW0SSLbdRRvm_zhaCXHkFPHx3Ot7inFDcWjw2UYkMhoVxCszFy9su7OZyERQMxosBV81Ihm7gl1AFzlOLCl0eUd1OJ9uxQiAOCBKQwDUIC0E"/>
<div class="absolute inset-0 bg-on-surface/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<span class="bg-surface text-on-surface px-4 py-2 rounded-full font-label-md shadow-lg">Lihat Foto Lengkap</span>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Footer -->
<footer class="w-full bg-surface-container-highest dark:bg-inverse-surface border-t border-outline-variant dark:border-outline py-stack-lg px-margin-mobile md:px-gutter max-w-container-max mx-auto">
<div class="flex flex-col md:flex-row justify-between items-center gap-6">
<div class="flex flex-col items-center md:items-start gap-2">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Toko Sembako Jan Elon</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant dark:text-on-surface-variant">© 2024 Toko Sembako Jan Elon. Freshly Delivered.</p>
</div>
<div class="flex flex-wrap justify-center gap-6">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">About Us</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">Contact</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">Privacy Policy</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">Terms of Service</a>
</div>
</div>
</footer>
<script>
        // Simple micro-interaction for marking as read
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function() {
                if(this.innerText.includes('Tandai Sudah Dibaca')) {
                    this.innerHTML = '<span class="material-symbols-outlined text-[18px]">check_circle</span> Sudah Dibaca';
                    this.classList.replace('text-on-surface', 'text-primary');
                    this.classList.add('bg-primary-fixed');
                }
            });
        });
    </script>
</body></html><!DOCTYPE html>

<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Detail Pesan - Toko Sembako Jan Elon</title>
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
                    "headline-lg-mobile": ["Inter"],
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
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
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
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bento-shadow {
            box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
        }
        .message-bg-mesh {
            background-color: #faf9f6;
            background-image: radial-gradient(at 0% 0%, #fcf4d4 0px, transparent 50%),
                              radial-gradient(at 100% 100%, #e8f0e6 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="sticky top-0 w-full z-50 flex items-center justify-between px-margin-mobile md:px-gutter max-w-container-max mx-auto bg-surface dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none h-16">
<div class="flex items-center gap-8">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Toko Sembako Jan Elon</h1>
<nav class="hidden md:flex gap-6 items-center h-full pt-1">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Home</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Catalog</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors font-body-md text-body-md" href="#">Orders</a>
</nav>
</div>
<div class="flex items-center gap-4">
<div class="relative hidden sm:block">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
<input class="pl-10 pr-4 py-1.5 rounded-full border border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary focus:border-primary transition-all w-64 text-body-sm" placeholder="Cari kebutuhan..." type="text"/>
</div>
<div class="flex items-center gap-3">
<button class="material-symbols-outlined text-primary dark:text-inverse-primary active:scale-95 transition-transform" data-icon="shopping_cart">shopping_cart</button>
<button class="material-symbols-outlined text-primary dark:text-inverse-primary active:scale-95 transition-transform" data-icon="account_circle">account_circle</button>
</div>
</div>
</header>
<div class="flex flex-1 max-w-container-max mx-auto w-full">
<!-- SideNavBar (Admin View Context) -->
<aside class="hidden lg:flex flex-col h-[calc(100vh-4rem)] w-64 sticky top-16 p-4 gap-2 bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant dark:border-outline shadow-md dark:shadow-none">
<div class="mb-6 px-4">
<h2 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Admin Panel</h2>
<p class="text-on-surface-variant text-label-sm">Management Suite</p>
</div>
<nav class="flex flex-col gap-1">
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                    Dashboard
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
                    Inventory
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                    Orders
                </a>
<a class="bg-secondary-container text-on-secondary-container rounded-lg font-bold flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="group" style="font-variation-settings: 'FILL' 1;">group</span>
                    Customers
                </a>
<a class="text-on-surface-variant hover:bg-surface-variant rounded-lg flex items-center gap-3 px-4 py-3 active:translate-x-1 transition-transform font-label-md text-label-md" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
                    Settings
                </a>
</nav>
<div class="mt-auto p-4">
<button class="w-full py-3 bg-primary text-on-primary rounded-lg font-bold flex items-center justify-center gap-2 active:scale-95 transition-all">
<span class="material-symbols-outlined">add</span>
                    Add Product
                </button>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 px-margin-mobile md:px-gutter py-stack-lg overflow-x-hidden">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 mb-stack-lg text-body-sm text-on-surface-variant">
<a class="hover:text-primary transition-colors" href="#">Admin</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Pelanggan</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Kontak</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface font-semibold">Detail Pesan</span>
</nav>
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-stack-lg">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Detail Pesan Masuk</h2>
<p class="text-body-md text-on-surface-variant">Informasi lengkap pesan dari pelanggan Toko Sembako Jan Elon.</p>
</div>
<a class="inline-flex items-center gap-2 px-6 py-2.5 bg-surface-container-high text-on-surface border border-outline-variant rounded-lg hover:bg-surface-variant transition-all font-label-md active:scale-95" href="#">
<span class="material-symbols-outlined">arrow_back</span>
                    Kembali ke Kontak
                </a>
</div>
<!-- Content Bento Grid / Card Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
<!-- Left: Profile & Metadata -->
<div class="lg:col-span-1 flex flex-col gap-gutter">
<!-- User Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 bento-shadow flex flex-col items-center text-center">
<div class="w-24 h-24 rounded-full bg-secondary-fixed flex items-center justify-center mb-4 text-on-secondary-fixed">
<span class="material-symbols-outlined text-[48px]" style="font-variation-settings: 'FILL' 1;">person</span>
</div>
<h3 class="font-headline-md text-headline-md mb-1">Ahmad Subardjo</h3>
<span class="px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-label-sm font-bold mb-4">PELANGGAN SETIA</span>
<div class="w-full pt-4 border-t border-outline-variant flex flex-col gap-3 items-start">
<div class="flex items-center gap-3 text-body-sm">
<span class="material-symbols-outlined text-primary">mail</span>
<span>ahmad.subardjo@email.com</span>
</div>
<div class="flex items-center gap-3 text-body-sm">
<span class="material-symbols-outlined text-primary">calendar_today</span>
<span>14 Oktober 2023, 09:45 WIB</span>
</div>
</div>
</div>
<!-- Statistics Card -->
<div class="bg-surface-container-low border border-outline-variant rounded-xl p-6">
<h4 class="font-label-md text-label-md mb-4 text-on-surface-variant uppercase tracking-wider">Status Pesan</h4>
<div class="flex flex-col gap-4">
<div class="flex justify-between items-center">
<span class="text-body-sm">Prioritas</span>
<span class="text-body-sm font-bold text-error">Tinggi</span>
</div>
<div class="flex justify-between items-center">
<span class="text-body-sm">Kategori</span>
<span class="text-body-sm font-bold">Komplain Produk</span>
</div>
<div class="flex justify-between items-center">
<span class="text-body-sm">Status Respon</span>
<span class="px-2 py-0.5 bg-secondary-container text-on-secondary-container rounded text-[10px] font-bold">BELUM DIBALAS</span>
</div>
</div>
</div>
</div>
<!-- Right: Message Content -->
<div class="lg:col-span-2 flex flex-col gap-gutter">
<!-- Message Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden bento-shadow flex flex-col h-full">
<div class="p-6 bg-primary-container text-on-primary-container">
<div class="flex items-center gap-3 mb-2">
<span class="material-symbols-outlined">subject</span>
<h4 class="font-label-md text-label-md uppercase tracking-widest opacity-80">Subjek Pesan</h4>
</div>
<h3 class="font-headline-md text-headline-md font-bold leading-tight">Kendala Pengiriman Beras Cianjur Premium</h3>
</div>
<div class="p-8 flex-1 message-bg-mesh">
<div class="flex items-center gap-2 mb-6">
<span class="material-symbols-outlined text-primary">format_quote</span>
<p class="text-label-md text-primary font-bold">Isi Pesan:</p>
</div>
<div class="text-body-lg text-on-surface leading-relaxed space-y-4">
<p>Halo Tim Toko Sembako Jan Elon,</p>
<p>Saya ingin menanyakan perihal pesanan saya dengan nomor invoice #SEMB-88912 yang baru saja sampai pagi ini. Saya memesan Beras Cianjur Premium kemasan 10kg sebanyak 2 karung.</p>
<p>Namun saat barang diterima, salah satu karung beras dalam kondisi robek kecil dan isinya sedikit tumpah di dalam plastik pembungkus luar. Selain itu, kurir yang mengantar tampak terburu-buru sehingga saya tidak sempat melakukan pengecekan di tempat.</p>
<p>Mohon arahan bagaimana prosedur untuk penggantian atau komplain barang ini. Saya sudah melampirkan foto karung yang robek jika dibutuhkan nanti. Terima kasih atas bantuannya.</p>
<p>Salam hangat,<br/><strong>Ahmad Subardjo</strong></p>
</div>
</div>
<div class="p-6 bg-surface-container-high border-t border-outline-variant flex justify-end gap-3">
<button class="px-6 py-2 border border-outline text-on-surface rounded-lg font-label-md hover:bg-surface-variant transition-all active:scale-95">
                                Tandai Sudah Dibaca
                            </button>
<button class="px-6 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:shadow-lg transition-all active:scale-95 flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">reply</span>
                                Balas Pesan
                            </button>
</div>
</div>
<!-- Attachment Preview (Contextual Addition) -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 bento-shadow">
<h4 class="font-label-md text-label-md mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">attach_file</span>
                            Lampiran (1 File)
                        </h4>
<div class="group relative aspect-video w-full max-w-md rounded-lg overflow-hidden border border-outline-variant bg-surface-container cursor-zoom-in">
<img alt="Beras" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A high-quality, professional product photograph of a white woven sack of premium long-grain rice placed on a clean, light-colored wooden floor. The lighting is soft and natural, coming from a side window, creating gentle shadows and emphasizing the texture of the rice grains visible through a small tear in the bag. The overall aesthetic is clean, trustworthy, and minimal, following a modern e-commerce visual style with neutral tones and sharp focus." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_4l1F6FMJD8c-DcI0nmSTzRaukE5dD4CMPrntVSwFICXE6Dd8H9vnp1L9hQX8ieOXwuZ1XLCDSjt6svffv_9f3t8rQC_0Dy0OLXrQQC-ovnRYvGHy5InmLwbJkte0l4MUAGq8rAVQkA10G7QMt8e4QaOMn4ltdbEjW0SSLbdRRvm_zhaCXHkFPHx3Ot7inFDcWjw2UYkMhoVxCszFy9su7OZyERQMxosBV81Ihm7gl1AFzlOLCl0eUd1OJ9uxQiAOCBKQwDUIC0E"/>
<div class="absolute inset-0 bg-on-surface/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
<span class="bg-surface text-on-surface px-4 py-2 rounded-full font-label-md shadow-lg">Lihat Foto Lengkap</span>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Footer -->
<footer class="w-full bg-surface-container-highest dark:bg-inverse-surface border-t border-outline-variant dark:border-outline py-stack-lg px-margin-mobile md:px-gutter max-w-container-max mx-auto">
<div class="flex flex-col md:flex-row justify-between items-center gap-6">
<div class="flex flex-col items-center md:items-start gap-2">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">Toko Sembako Jan Elon</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant dark:text-on-surface-variant">© 2024 Toko Sembako Jan Elon. Freshly Delivered.</p>
</div>
<div class="flex flex-wrap justify-center gap-6">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">About Us</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">Contact</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">Privacy Policy</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors font-body-sm text-body-sm opacity-80 hover:opacity-100" href="#">Terms of Service</a>
</div>
</div>
</footer>
<script>
        // Simple micro-interaction for marking as read
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function() {
                if(this.innerText.includes('Tandai Sudah Dibaca')) {
                    this.innerHTML = '<span class="material-symbols-outlined text-[18px]">check_circle</span> Sudah Dibaca';
                    this.classList.replace('text-on-surface', 'text-primary');
                    this.classList.add('bg-primary-fixed');
                }
            });
        });
    </script>
</body></html>