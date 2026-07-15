<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Generate Laporan - Toko Sembako Jan Elon</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .step-active { @apply text-primary border-primary; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c2c9bb; border-radius: 10px; }
    </style>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-background": "#1a1c1a",
                    "outline": "#72796e",
                    "inverse-primary": "#a1d494",
                    "on-surface-variant": "#42493e",
                    "outline-variant": "#c2c9bb",
                    "inverse-surface": "#2f312f",
                    "on-secondary-fixed-variant": "#544600",
                    "error": "#ba1a1a",
                    "on-secondary-fixed": "#221b00",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary-container": "#c0c3c1",
                    "surface-variant": "#e2e3df",
                    "surface-bright": "#faf9f6",
                    "surface": "#faf9f6",
                    "secondary-fixed": "#ffe16d",
                    "secondary-fixed-dim": "#e9c400",
                    "primary-container": "#2d5a27",
                    "on-tertiary-fixed-variant": "#444846",
                    "on-secondary-container": "#6e5c00",
                    "secondary": "#705d00",
                    "surface-tint": "#3b6934",
                    "inverse-on-surface": "#f1f1ed",
                    "tertiary": "#363a38",
                    "surface-container-low": "#f4f4f0",
                    "on-surface": "#1a1c1a",
                    "surface-container-high": "#e8e8e5",
                    "primary-fixed-dim": "#a1d494",
                    "surface-container-highest": "#e2e3df",
                    "error-container": "#ffdad6",
                    "on-error": "#ffffff",
                    "on-primary-fixed-variant": "#23501e",
                    "on-primary-fixed": "#002201",
                    "on-primary": "#ffffff",
                    "tertiary-container": "#4d514f",
                    "tertiary-fixed-dim": "#c4c7c5",
                    "surface-dim": "#dadad7",
                    "primary-fixed": "#bcf0ae",
                    "on-secondary": "#ffffff",
                    "on-primary-container": "#9dd090",
                    "secondary-container": "#fcd400",
                    "surface-container": "#eeeeea",
                    "on-tertiary": "#ffffff",
                    "tertiary-fixed": "#e0e3e0",
                    "on-tertiary-fixed": "#181c1b",
                    "on-error-container": "#93000a",
                    "primary": "#154212",
                    "background": "#faf9f6"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "fontFamily": {
                    "headline-md": ["Inter"],
                    "label-md": ["Inter"],
                    "body-md": ["Inter"]
            }
          }
        }
      }
    </script>
</head>
<body class="bg-background text-on-background min-h-screen">
<!-- Side Navigation Shell -->
<aside class="fixed left-0 top-0 h-full flex flex-col p-4 bg-surface-container-lowest border-r border-outline-variant w-64 z-50">
<div class="mb-8 px-2">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Toko Elon</h1>
<p class="text-on-surface-variant text-sm">Management Panel</p>
</div>
<nav class="flex-1 space-y-2">
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">inventory_2</span>
<span class="font-label-md text-label-md">Inventory</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">group</span>
<span class="font-label-md text-label-md">Customers</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold" href="#">
<span class="material-symbols-outlined">analytics</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
</nav>
<div class="mt-auto pt-4 border-t border-outline-variant space-y-1">
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</aside>
<!-- Top App Bar -->
<header class="flex justify-between items-center h-16 px-6 ml-64 w-[calc(100%-16rem)] bg-surface border-b border-outline-variant shadow-sm fixed top-0 z-40">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-on-surface focus:ring-2 focus:ring-primary" placeholder="Search data or reports..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined">help</span>
</button>
<div class="h-8 w-8 rounded-full overflow-hidden border border-outline-variant">
<img class="h-full w-full object-cover" data-alt="Close-up professional portrait of a clean-cut male administrator in a light-colored office environment. The lighting is soft and natural, emphasizing a high-trust, professional atmosphere. The aesthetic is modern and minimalist, consistent with a high-end corporate digital interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAkJiwed_UllCEG7Te4nLnzBDA3-kaT9n8OrmHxjeNCixJPHCVRUcpB76YLLrWHZ941DKV38ui_UyhQvjvBgnFU2AloMMahq9NeDr6MoBwZbOe_oaIb0HafVQImnswd_9gPxBQehTNgVOvS7Gf-v1giyziABw57BR3dsCNRcfqKzZ_LmsAC4C-562JgztcftXFAGHsJpQAxor3nYamtLD-knaUJBqnuQ7K1jagv1YtK2gWQbfimIwQHMFT6aei45v5xcI03gqTIvA0"/>
</div>
</div>
</header>
<!-- Main Content Area -->
<main class="ml-64 pt-16 min-h-screen">
<div class="p-8 max-w-6xl mx-auto">
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
<div>
<h2 class="font-headline-md text-headline-md text-primary mb-1">Generate Laporan</h2>
<p class="text-on-surface-variant">Create customized business insights with a few clicks.</p>
</div>
<div class="flex gap-3">
<button class="px-6 py-2.5 border border-outline text-outline font-label-md rounded-lg hover:bg-surface-variant transition-all" id="reset-form">
                        Reset Filters
                    </button>
<button class="px-6 py-2.5 bg-secondary-container text-on-secondary-container font-label-md rounded-lg flex items-center gap-2 hover:opacity-90 active:scale-95 transition-all shadow-sm">
<span class="material-symbols-outlined text-[20px]">download</span>
                        Generate &amp; Download
                    </button>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
<!-- Configuration Section (Left) -->
<div class="lg:col-span-8 space-y-6">
<!-- Step 1: Report Type -->
<section class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm transition-all hover:shadow-md">
<div class="flex items-center gap-3 mb-6">
<div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">1</div>
<h3 class="font-headline-md text-on-surface">Pilih Tipe Laporan</h3>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
<label class="relative cursor-pointer group">
<input checked="" class="peer sr-only" name="report_type" type="radio"/>
<div class="p-4 border border-outline-variant rounded-xl text-center flex flex-col items-center gap-2 group-hover:border-primary transition-all peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-primary-container">
<span class="material-symbols-outlined text-3xl">trending_up</span>
<span class="text-sm font-bold">Sales</span>
</div>
</label>
<label class="relative cursor-pointer group">
<input class="peer sr-only" name="report_type" type="radio"/>
<div class="p-4 border border-outline-variant rounded-xl text-center flex flex-col items-center gap-2 group-hover:border-primary transition-all peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-primary-container">
<span class="material-symbols-outlined text-3xl">inventory</span>
<span class="text-sm font-bold">Stock</span>
</div>
</label>
<label class="relative cursor-pointer group">
<input class="peer sr-only" name="report_type" type="radio"/>
<div class="p-4 border border-outline-variant rounded-xl text-center flex flex-col items-center gap-2 group-hover:border-primary transition-all peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-primary-container">
<span class="material-symbols-outlined text-3xl">person_search</span>
<span class="text-sm font-bold">Customer</span>
</div>
</label>
<label class="relative cursor-pointer group">
<input class="peer sr-only" name="report_type" type="radio"/>
<div class="p-4 border border-outline-variant rounded-xl text-center flex flex-col items-center gap-2 group-hover:border-primary transition-all peer-checked:bg-primary-container peer-checked:border-primary peer-checked:text-on-primary-container">
<span class="material-symbols-outlined text-3xl">payments</span>
<span class="text-sm font-bold">Financial</span>
</div>
</label>
</div>
</section>
<!-- Step 2: Date Range -->
<section class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm transition-all hover:shadow-md">
<div class="flex items-center gap-3 mb-6">
<div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">2</div>
<h3 class="font-headline-md text-on-surface">Rentang Waktu</h3>
</div>
<div class="flex flex-wrap gap-2 mb-6">
<button class="px-4 py-2 bg-surface-container-high rounded-full text-sm font-medium hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors">Today</button>
<button class="px-4 py-2 bg-primary-fixed text-on-primary-fixed rounded-full text-sm font-bold">Last 7 Days</button>
<button class="px-4 py-2 bg-surface-container-high rounded-full text-sm font-medium hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors">This Month</button>
<button class="px-4 py-2 bg-surface-container-high rounded-full text-sm font-medium hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors">Custom Range</button>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="block font-label-md text-on-surface mb-2">From Date</label>
<input class="w-full border-outline-variant rounded-lg focus:border-primary focus:ring-primary bg-surface-container-low" type="date" value="2023-10-20"/>
</div>
<div>
<label class="block font-label-md text-on-surface mb-2">To Date</label>
<input class="w-full border-outline-variant rounded-lg focus:border-primary focus:ring-primary bg-surface-container-low" type="date" value="2023-10-27"/>
</div>
</div>
</section>
<!-- Step 3: Advanced Filters -->
<section class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm transition-all hover:shadow-md">
<div class="flex items-center gap-3 mb-6">
<div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm">3</div>
<h3 class="font-headline-md text-on-surface">Filter Lanjutan</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<div>
<label class="block font-label-md text-on-surface mb-2">Category</label>
<select class="w-full border-outline-variant rounded-lg focus:border-primary focus:ring-primary bg-surface-container-low">
<option>All Categories</option>
<option>Sembako</option>
<option>Frozen Food</option>
<option>Beverages</option>
</select>
</div>
<div>
<label class="block font-label-md text-on-surface mb-2">Supplier</label>
<select class="w-full border-outline-variant rounded-lg focus:border-primary focus:ring-primary bg-surface-container-low">
<option>All Suppliers</option>
<option>Indofood</option>
<option>Wings Food</option>
<option>Local Producers</option>
</select>
</div>
<div>
<label class="block font-label-md text-on-surface mb-2">Status</label>
<select class="w-full border-outline-variant rounded-lg focus:border-primary focus:ring-primary bg-surface-container-low">
<option>Success</option>
<option>Pending</option>
<option>Cancelled</option>
</select>
</div>
</div>
</section>
</div>
<!-- Preview & Format (Right) -->
<div class="lg:col-span-4 space-y-6">
<!-- Format Selection -->
<section class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
<h3 class="font-headline-md text-on-surface mb-4">Export Format</h3>
<div class="space-y-3">
<label class="flex items-center justify-between p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container transition-colors group">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-red-600">picture_as_pdf</span>
<span class="font-label-md">PDF Document</span>
</div>
<input checked="" class="text-primary focus:ring-primary" name="format" type="radio" value="pdf"/>
</label>
<label class="flex items-center justify-between p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container transition-colors group">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-green-600">description</span>
<span class="font-label-md">Excel (XLSX)</span>
</div>
<input class="text-primary focus:ring-primary" name="format" type="radio" value="xlsx"/>
</label>
<label class="flex items-center justify-between p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface-container transition-colors group">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-blue-600">csv</span>
<span class="font-label-md">CSV File</span>
</div>
<input class="text-primary focus:ring-primary" name="format" type="radio" value="csv"/>
</label>
</div>
</section>
<!-- Estimator/Preview -->
<section class="bg-surface-container-low p-6 rounded-xl border border-outline-variant flex flex-col items-center justify-center min-h-[300px] text-center">
<div class="mb-4" id="loader">
<div class="relative w-16 h-16">
<div class="absolute inset-0 border-4 border-outline-variant border-t-primary rounded-full animate-spin"></div>
<span class="material-symbols-outlined absolute inset-0 flex items-center justify-center text-primary">analytics</span>
</div>
</div>
<h4 class="font-headline-md text-on-surface mb-2">Estimating Data...</h4>
<p class="text-sm text-on-surface-variant max-w-[200px] mx-auto mb-6">We are scanning approximately 1,240 records for your selected parameters.</p>
<div class="w-full bg-surface-container-highest rounded-lg p-4 text-left">
<div class="flex justify-between items-center mb-2">
<span class="text-xs font-bold uppercase tracking-wider text-outline">Summary Preview</span>
<span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">LIVE</span>
</div>
<div class="space-y-2">
<div class="flex justify-between text-sm">
<span class="text-on-surface-variant">Estimated Rows:</span>
<span class="font-bold">142</span>
</div>
<div class="flex justify-between text-sm">
<span class="text-on-surface-variant">Estimated Size:</span>
<span class="font-bold">2.4 MB</span>
</div>
<div class="flex justify-between text-sm">
<span class="text-on-surface-variant">Processing Time:</span>
<span class="font-bold">&lt; 5s</span>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
</main>
<!-- Overlay Micro-interactions -->
<div class="fixed bottom-8 right-8 bg-inverse-surface text-inverse-on-surface px-6 py-3 rounded-lg shadow-xl translate-y-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-3" id="toast">
<span class="material-symbols-outlined text-green-400">check_circle</span>
<span class="font-label-md">Report is being generated...</span>
</div>
<script>
        // Simple micro-interactions
        const generateBtn = document.querySelector('button.bg-secondary-container');
        const toast = document.getElementById('toast');
        const resetBtn = document.getElementById('reset-form');

        generateBtn.addEventListener('click', () => {
            // Trigger toast
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        });

        resetBtn.addEventListener('click', () => {
            // Animation for reset
            document.querySelectorAll('input[type="date"]').forEach(el => {
                el.classList.add('bg-secondary-container/10');
                setTimeout(() => el.classList.remove('bg-secondary-container/10'), 500);
            });
        });

        // Hover effect for side nav
        const navLinks = document.querySelectorAll('aside nav a');
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', () => {
                if (!link.classList.contains('bg-secondary-container')) {
                    link.style.transform = 'translateX(4px)';
                }
            });
            link.addEventListener('mouseleave', () => {
                link.style.transform = 'translateX(0)';
            });
        });

        // Simulating live data estimation change
        setInterval(() => {
            const rowsEl = document.querySelector('.space-y-2 div:first-child span:last-child');
            if(rowsEl) {
                const current = parseInt(rowsEl.innerText);
                const random = Math.floor(Math.random() * 5) - 2;
                rowsEl.innerText = Math.max(100, current + random);
            }
        }, 3000);
    </script>
</body></html>