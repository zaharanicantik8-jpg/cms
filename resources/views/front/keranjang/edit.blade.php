<!DOCTYPE html>

<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Ubah Jumlah Item - Toko Sembako Jan Elon</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        .tonal-layer {
            background: linear-gradient(180deg, rgba(250, 249, 246, 0) 0%, rgba(238, 238, 234, 0.5) 100%);
        }
        .product-image-container {
            aspect-ratio: 1 / 1;
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-fixed": "#e0e3e0",
                        "surface-tint": "#3b6934",
                        "surface-container-low": "#f4f4f0",
                        "on-surface": "#1a1c1a",
                        "on-surface-variant": "#42493e",
                        "on-background": "#1a1c1a",
                        "on-tertiary": "#ffffff",
                        "background": "#faf9f6",
                        "inverse-surface": "#2f312f",
                        "tertiary": "#363a38",
                        "on-primary-container": "#9dd090",
                        "primary-fixed-dim": "#a1d494",
                        "surface-variant": "#e2e3df",
                        "secondary-fixed-dim": "#e9c400",
                        "surface": "#faf9f6",
                        "inverse-primary": "#a1d494",
                        "surface-dim": "#dadad7",
                        "tertiary-fixed-dim": "#c4c7c5",
                        "surface-container": "#eeeeea",
                        "on-error-container": "#93000a",
                        "primary-container": "#2d5a27",
                        "on-primary-fixed": "#002201",
                        "surface-container-high": "#e8e8e5",
                        "on-tertiary-container": "#c0c3c1",
                        "surface-container-lowest": "#ffffff",
                        "outline-variant": "#c2c9bb",
                        "on-tertiary-fixed-variant": "#444846",
                        "on-secondary-container": "#6e5c00",
                        "on-tertiary-fixed": "#181c1b",
                        "on-secondary-fixed-variant": "#544600",
                        "secondary-container": "#fcd400",
                        "on-error": "#ffffff",
                        "secondary": "#705d00",
                        "surface-container-highest": "#e2e3df",
                        "on-primary": "#ffffff",
                        "surface-bright": "#faf9f6",
                        "outline": "#72796e",
                        "inverse-on-surface": "#f1f1ed",
                        "tertiary-container": "#4d514f",
                        "secondary-fixed": "#ffe16d",
                        "on-secondary-fixed": "#221b00",
                        "primary-fixed": "#bcf0ae",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a",
                        "primary": "#154212",
                        "on-secondary": "#ffffff",
                        "on-primary-fixed-variant": "#23501e"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1280px",
                        "base": "4px",
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "stack-lg": "32px",
                        "gutter": "24px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-xl": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {"lineHeight": "16px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface">
<!-- TopNavBar -->
<nav class="sticky top-0 w-full z-50 flex justify-between items-center px-4 md:px-gutter py-3 max-w-container-max mx-auto shadow-sm bg-surface dark:bg-surface-dim">
<div class="flex items-center gap-4">
<button class="md:hidden flex items-center justify-center w-10 h-10 rounded-full hover:bg-surface-variant transition-colors" onclick="history.back()">
<span class="material-symbols-outlined">arrow_back</span>
</button>
<div class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">Toko Sembako Jan Elon</div>
</div>
<div class="hidden md:flex items-center gap-gutter">
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-md text-label-md" href="#">Home</a>
<a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-md text-label-md" href="#">Categories</a>
<a class="text-primary font-bold border-b-2 border-primary pb-1 font-label-md text-label-md" href="#">Orders</a>
</div>
<div class="flex items-center gap-4">
<button class="active:scale-95 transition-transform text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined">shopping_cart</span></button>
<button class="active:scale-95 transition-transform text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined">account_circle</span></button>
</div>
</nav>
<main class="max-w-container-max mx-auto px-4 md:px-gutter py-stack-lg min-h-screen">
<!-- Breadcrumb (Desktop) -->
<nav class="hidden md:flex items-center gap-2 mb-stack-md text-on-surface-variant font-body-sm text-body-sm">
<a class="hover:text-primary" href="#">Keranjang</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface font-semibold">Ubah Jumlah</span>
</nav>
<section class="grid grid-cols-1 lg:grid-cols-12 gap-stack-lg items-start">
<!-- Left Side: Product Image Display -->
<div class="lg:col-span-7 flex flex-col gap-stack-md">
<div class="relative bg-white rounded-xl overflow-hidden border border-outline-variant shadow-sm group">
<img alt="Beras Premium 5kg" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105" data-alt="A high-resolution, professional studio photograph of a premium 5kg bag of jasmine rice. The packaging is vibrant green and gold, placed on a clean wooden surface with soft, warm morning light streaming from the side. Scattered grains of uncooked white rice are artistically arranged around the base of the bag. The background is a soft-focus modern kitchen, conveying a reliable and fresh household essential vibe consistent with the Jan Elon brand identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQ0EM-P3W1nxaA2sM9fLc30bLik_OZz9NojcO--1DTLfSmIwmn2mOXXhndQMGvFX-BJuFUYJ-6JkDt3ynh-K-MXegAwk-Lg-WQ9PyDCC7DDrF2aR9LFsYjtiqeWa3P8byaKEJfujqEgJTUBbUj8wv3RZf69f-RmZ3KJ0pBLkGf3ocF_y5zYBBw_KRNfzXjHXZ8t3XhnS1kJ6CeRoZaLu9LdBB7ljZvH1XtdL7yPOaZ8eVNwOeP4mnhEmJQ9NQ5_3xgb4VJJcbZEAk"/>
<div class="absolute top-4 left-4">
<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-sm text-label-sm shadow-sm">
                            Terlaris
                        </span>
</div>
</div>
</div>
<!-- Right Side: Interaction & Details -->
<div class="lg:col-span-5 bg-white p-stack-lg rounded-xl border border-outline-variant shadow-sm sticky top-24">
<div class="mb-stack-md">
<h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-2">Beras Wangi Pandan Premium</h1>
<p class="text-on-surface-variant font-body-md text-body-md mb-4">Kemasan 5kg - Kualitas Super, Putih &amp; Wangi</p>
<div class="flex items-center gap-3 mb-stack-lg">
<span class="bg-green-100 text-green-800 px-2 py-1 rounded-md font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">inventory_2</span>
                            Stok: 42 Sak
                        </span>
<span class="text-error font-label-sm text-label-sm">Batas pembelian: 5 Sak</span>
</div>
<div class="border-t border-b border-outline-variant py-stack-md mb-stack-lg">
<div class="flex justify-between items-center mb-2">
<span class="text-on-surface-variant font-body-md text-body-md">Harga per unit</span>
<span class="font-headline-md text-headline-md text-on-surface">Rp 82.500</span>
</div>
</div>
</div>
<!-- Quantity Control Interaction -->
<div class="flex flex-col gap-stack-md">
<label class="font-label-md text-label-md text-on-surface">Ubah Jumlah Pesanan</label>
<div class="flex items-center justify-between bg-surface-container p-2 rounded-lg border border-outline-variant">
<button class="w-12 h-12 flex items-center justify-center bg-white rounded-md shadow-sm active:scale-90 transition-transform text-primary hover:bg-primary hover:text-white" onclick="decrement()">
<span class="material-symbols-outlined">remove</span>
</button>
<input class="bg-transparent border-none text-center font-headline-md text-headline-md focus:ring-0 w-20" id="qty-input" max="5" min="1" readonly="" type="number" value="1"/>
<button class="w-12 h-12 flex items-center justify-center bg-white rounded-md shadow-sm active:scale-90 transition-transform text-primary hover:bg-primary hover:text-white" onclick="increment()">
<span class="material-symbols-outlined">add</span>
</button>
</div>
<div class="mt-4 p-stack-sm bg-surface-container-low rounded-lg flex justify-between items-center">
<span class="text-on-surface font-label-md text-label-md">Total Harga:</span>
<span class="text-primary font-headline-md text-headline-md" id="total-price">Rp 82.500</span>
</div>
<button class="w-full bg-secondary-container text-on-secondary-container py-4 rounded-xl font-headline-md text-headline-md hover:bg-opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-md mt-stack-md">
<span class="material-symbols-outlined">save</span>
                        Simpan Perubahan
                    </button>
<button class="w-full text-error border border-error bg-transparent py-3 rounded-xl font-label-md text-label-md hover:bg-error-container transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">delete</span>
                        Hapus dari Keranjang
                    </button>
</div>
</div>
</section>
<!-- Cross Selling: Pelanggan Juga Membeli -->
<section class="mt-stack-lg pt-stack-lg border-t border-outline-variant">
<div class="flex justify-between items-end mb-stack-md">
<div>
<h2 class="font-headline-md text-headline-md text-primary">Pelanggan juga membeli</h2>
<p class="text-on-surface-variant font-body-sm text-body-sm">Lengkapi kebutuhan dapur Anda</p>
</div>
<a class="text-primary font-label-md text-label-md flex items-center gap-1 hover:underline" href="#">
                    Lihat Semua <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
<!-- Card 1 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden group hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
<div class="relative aspect-square overflow-hidden bg-surface-container-low">
<img alt="Minyak Goreng" class="w-full h-full object-cover" data-alt="A close-up high-detail product shot of a clear bottle of premium cooking oil with golden liquid inside. The lighting is bright and crisp, reflecting off the bottle's surface to emphasize clarity and purity. The setting is a minimalist white marble countertop with a blurred green leaf in the background, maintaining a fresh and reliable grocery atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBdpTbFDCW_N3oFaqZmcO1l20Q9hYhxzA1Orq8S0DiFuTdONy176Aw9qwY04EpG82hcQeMDjgWf90X2eWa3-1qyglKkgGIcm1Wb6gUA5rTOXmf11tMmkYaQBsCDpQN7YSN-iNrhsQ2pdyc8K8gBqrz3WaZb0GsamqrmJUhccnsxngbHN7889dZvF7Odjd5Ym40WRLPUYJkOnWpudPb3WAiWqbvU2lhAQsrl4hlWlXZ8sMzaOwt30o_T51xgoVrdb9rRphpSFwQtvn4"/>
<div class="absolute bottom-2 right-2">
<button class="bg-secondary-container p-2 rounded-full shadow-md active:scale-90 transition-transform">
<span class="material-symbols-outlined text-on-secondary-container">add_shopping_cart</span>
</button>
</div>
</div>
<div class="p-3">
<h3 class="font-label-md text-label-md text-on-surface truncate">Minyak Goreng 2L</h3>
<p class="text-primary font-bold mt-1">Rp 34.000</p>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden group hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
<div class="relative aspect-square overflow-hidden bg-surface-container-low">
<img alt="Telur Ayam" class="w-full h-full object-cover" data-alt="A top-down view of organic brown eggs in a rustic carton on a light grey textured background. The eggs have natural specks and varying shades of brown, lit by soft natural light. The image looks clean and wholesome, reinforcing the 'fresh from the farm' brand promise of Toko Sembako Jan Elon." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhtMnRQDyx7uyWvChROrvexrBV6ezG0gS9UKY__Mr4qy9ei3mNqBYwG-jvKpTMr53JNjrv4Cwp7QIwrHCFhhTi66LR_oxoKjktI9waOJ_WHCMhVdR_Nml2YlIY1TDuivRMp2IN2glz2tcNY4jQi5gDYcxeBm2lqViRTjsNZ7DN_ylVbA3v51zYwpQ6QlQ7sP43pq3fVo-w6OMk_hnI-2C5suFxls09JSElM-zJnMr2QoKhFZ7wWk_qk8TeMrK_e8FJofbvPBRwTlw"/>
<div class="absolute bottom-2 right-2">
<button class="bg-secondary-container p-2 rounded-full shadow-md active:scale-90 transition-transform">
<span class="material-symbols-outlined text-on-secondary-container">add_shopping_cart</span>
</button>
</div>
</div>
<div class="p-3">
<h3 class="font-label-md text-label-md text-on-surface truncate">Telur Ayam 1kg</h3>
<p class="text-primary font-bold mt-1">Rp 28.500</p>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden group hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
<div class="relative aspect-square overflow-hidden bg-surface-container-low">
<img alt="Gula Pasir" class="w-full h-full object-cover" data-alt="A clean, vibrant shot of a 1kg pack of granulated white sugar. The packaging is minimalist and transparent, showcasing the pure white crystals. It is placed on a soft sage green surface, with high-key lighting that evokes a sense of hygiene and reliability, perfect for an e-commerce grocery interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBFrZvB3x44sE3Z_leXxIgeMU9sNA8BiheLpv2SdvYtBZz4k4L1PlXhJHkRxUnerDGEVCxbmX0adKVHLqkxVM4Z1F_5E1ESWfHnDbVIQbeOUIzBoRsMJ-04D7wqZWZrHuN9MdRtNCkBZhBSH4654qypNosyj59gS3O0kWoNq6XfXpjhaoeHvAIFq3gTaFzmNrTpJfC-fnq_RmsZd-tRZSGtlY779GzJOFfM4Rlu1LiOTnObBsSzmvZYfPxZf9qPgMvRqSM6cUUJ1XM"/>
<div class="absolute bottom-2 right-2">
<button class="bg-secondary-container p-2 rounded-full shadow-md active:scale-90 transition-transform">
<span class="material-symbols-outlined text-on-secondary-container">add_shopping_cart</span>
</button>
</div>
</div>
<div class="p-3">
<h3 class="font-label-md text-label-md text-on-surface truncate">Gula Pasir Putih 1kg</h3>
<p class="text-primary font-bold mt-1">Rp 16.000</p>
</div>
</div>
<!-- Card 4 -->
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden group hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
<div class="relative aspect-square overflow-hidden bg-surface-container-low">
<img alt="Garam" class="w-full h-full object-cover" data-alt="A close-up of premium salt crystals in a modern glass jar with a wooden lid. The setting is a bright, sunlit kitchen with subtle green herb accents. The photography is crisp and clear, focusing on the texture of the sea salt, projecting a professional and high-quality image of kitchen essentials." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD9ZPqSqKpJt86t4VtLHyymLArjbWvPUX0gBKuzwJShwDe4BHNEfG0Y1CGzl2-leQe6VNbLt3q2rAaJIeO1QNYmphaLo1nHwgqR-_LcRJTo6cVXqhNvGZxZ9-IRsuqMOHKBhEqqiulb8-FdmmDsPI_ozVVKXldv8SQNn3ysIY0Z6B8BHiamFSgCYqj31lCpZ4rrIEbYotCgccRzsiI30ctthL_e8K3iWAXA6VAZ6d8ACNl-A73AORQZmUooeceLIyHC8GbY-V5wtT4"/>
<div class="absolute bottom-2 right-2">
<button class="bg-secondary-container p-2 rounded-full shadow-md active:scale-90 transition-transform">
<span class="material-symbols-outlined text-on-secondary-container">add_shopping_cart</span>
</button>
</div>
</div>
<div class="p-3">
<h3 class="font-label-md text-label-md text-on-surface truncate">Garam Beriodium 500g</h3>
<p class="text-primary font-bold mt-1">Rp 5.500</p>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="w-full py-stack-lg px-4 md:px-gutter flex flex-col md:flex-row justify-between items-center gap-stack-md bg-surface-container-highest dark:bg-tertiary-container border-t border-outline-variant dark:border-outline">
<div class="flex flex-col items-center md:items-start gap-2">
<div class="font-headline-md text-headline-md font-bold text-primary">Toko Sembako Jan Elon</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">© 2024 Toko Sembako Jan Elon. Reliable, Fresh, and Efficient.</p>
</div>
<div class="flex flex-wrap justify-center gap-gutter">
<a class="text-on-surface-variant hover:text-secondary transition-colors font-body-sm text-body-sm" href="#">About Us</a>
<a class="text-on-surface-variant hover:text-secondary transition-colors font-body-sm text-body-sm" href="#">Terms of Service</a>
<a class="text-on-surface-variant hover:text-secondary transition-colors font-body-sm text-body-sm" href="#">Privacy Policy</a>
<a class="text-on-surface-variant hover:text-secondary transition-colors font-body-sm text-body-sm" href="#">Contact Support</a>
</div>
</footer>
<script>
        const unitPrice = 82500;
        const maxQty = 5;
        const qtyInput = document.getElementById('qty-input');
        const totalPriceEl = document.getElementById('total-price');

        function updatePrice() {
            const qty = parseInt(qtyInput.value);
            const total = qty * unitPrice;
            totalPriceEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }

        function increment() {
            let current = parseInt(qtyInput.value);
            if (current < maxQty) {
                qtyInput.value = current + 1;
                updatePrice();
            }
        }

        function decrement() {
            let current = parseInt(qtyInput.value);
            if (current > 1) {
                qtyInput.value = current - 1;
                updatePrice();
            }
        }

        // Initialize price
        updatePrice();
    </script>
</body></html>