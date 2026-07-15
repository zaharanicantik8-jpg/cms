<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Detail Laporan - Toko Sembako Jan Elon</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            border: 1px solid #E0E6E0;
        }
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
                        "body-md": ["Inter"],
                        "headline-xl": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "label-md": ["14px", {"lineHeight": "16px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-on-background min-h-screen">
<!-- SideNavBar Anchor -->
<aside class="fixed left-0 top-0 h-full flex flex-col p-4 bg-surface-container-lowest border-r border-outline-variant w-64 z-50">
<div class="mb-8 px-2">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Toko Elon</h1>
<p class="text-on-surface-variant font-label-sm text-label-sm">Management Panel</p>
</div>
<nav class="flex-1 space-y-1">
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
<!-- Main Content Wrapper -->
<div class="ml-64 min-h-screen flex flex-col">
<!-- TopAppBar Anchor -->
<header class="flex justify-between items-center h-16 px-6 bg-surface border-b border-outline-variant sticky top-0 z-40 shadow-sm">
<div class="flex items-center gap-4">
<button class="material-symbols-outlined text-on-surface-variant p-2 hover:bg-surface-variant rounded-full transition-colors">arrow_back</button>
<h2 class="font-headline-md text-headline-md font-bold text-primary">Toko Sembako Jan Elon</h2>
</div>
<div class="flex items-center gap-4">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
<input class="bg-surface-container-low border-none rounded-full pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary w-64" placeholder="Search reports..." type="text"/>
</div>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors">notifications</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors">help</button>
<div class="w-8 h-8 rounded-full overflow-hidden bg-outline-variant">
<img alt="Admin Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtcFir9RS-AHyNbDHZHXPcYMselBrWbEtZjm3cZ8kRoY0gnAkOaVRTYVQAfiW38rUaekmH-G23r3MELtFSPvfmybplgJIFyJFUVBMvyu_kmpmajOz_-XCFUDtjdv14Jye_0jrGQNBLyj5zbJEE6bmdi73_SoEmiLklg6Z5f7lpomO9KbmP3nBIfOQ9yVDZmjVHAy2pd3ghh1QJH5ZOHIFVwYKJHGT9AiRg51tBLqf0y_E1ARXQeavIQh1mBSXHPBw95swN3dcUTdM"/>
</div>
</div>
</header>
<!-- Content Canvas -->
<main class="p-8 max-w-[1280px] mx-auto w-full">
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
<div>
<div class="flex items-center gap-3 mb-2">
<span class="bg-primary-container text-on-primary-container text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Financial Report</span>
<span class="text-outline text-label-sm font-label-sm">ID: REP-2023-11-042</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface mb-1">Laporan Penjualan Bulanan - November 2023</h1>
<p class="text-on-surface-variant flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        Generated on Oct 27, 2023 • 09:45 AM
                    </p>
</div>
<div class="flex gap-3">
<button class="flex items-center gap-2 px-4 py-2 bg-surface-container-high text-on-surface-variant hover:bg-outline-variant transition-colors rounded-lg font-label-md text-label-md">
<span class="material-symbols-outlined text-[20px]">share</span>
                        Email
                    </button>
<button class="flex items-center gap-2 px-4 py-2 bg-surface-container-high text-on-surface-variant hover:bg-outline-variant transition-colors rounded-lg font-label-md text-label-md">
<span class="material-symbols-outlined text-[20px]">print</span>
                        Print
                    </button>
<button class="flex items-center gap-2 px-6 py-2 bg-secondary-container text-on-secondary-container hover:opacity-90 transition-all rounded-lg font-bold text-label-md shadow-sm active:scale-95">
<span class="material-symbols-outlined text-[20px]">download</span>
                        Download Again
                    </button>
</div>
</div>
<!-- Dashboard Style Bento Grid -->
<div class="grid grid-cols-12 gap-6">
<!-- Metadata Card -->
<div class="col-span-12 lg:col-span-4 space-y-6">
<div class="bg-surface border border-outline-variant rounded-xl p-6 shadow-sm">
<h3 class="font-headline-md text-headline-md text-on-surface mb-4 border-b border-outline-variant pb-2">Report Metadata</h3>
<dl class="space-y-4">
<div>
<dt class="text-label-sm font-label-sm text-outline uppercase tracking-tight">Generated By</dt>
<dd class="flex items-center gap-3 mt-1">
<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">JE</div>
<span class="font-body-md text-body-md text-on-surface">Jan Elon (Super Admin)</span>
</dd>
</div>
<div>
<dt class="text-label-sm font-label-sm text-outline uppercase tracking-tight">Format</dt>
<dd class="mt-1 flex items-center gap-2">
<span class="material-symbols-outlined text-error">description</span>
<span class="font-body-md text-body-md text-on-surface">PDF / XLSX (Spreadsheet)</span>
</dd>
</div>
<div>
<dt class="text-label-sm font-label-sm text-outline uppercase tracking-tight">Date Range</dt>
<dd class="mt-1 font-body-md text-body-md text-on-surface">01 Nov 2023 - 30 Nov 2023</dd>
</div>
<div>
<dt class="text-label-sm font-label-sm text-outline uppercase tracking-tight">Included Modules</dt>
<div class="mt-2 flex flex-wrap gap-2">
<span class="px-3 py-1 bg-surface-container-highest rounded-full text-label-sm font-label-sm text-on-surface-variant">Sales Volume</span>
<span class="px-3 py-1 bg-surface-container-highest rounded-full text-label-sm font-label-sm text-on-surface-variant">Inventory Flux</span>
<span class="px-3 py-1 bg-surface-container-highest rounded-full text-label-sm font-label-sm text-on-surface-variant">Profit Margin</span>
</div>
</div>
</dl>
</div>
<div class="bg-surface border border-outline-variant rounded-xl p-6 shadow-sm">
<h3 class="font-headline-md text-headline-md text-on-surface mb-4">Quick Statistics</h3>
<div class="space-y-4">
<div class="p-3 bg-surface-container-low rounded-lg">
<p class="text-label-sm font-label-sm text-outline">Total Revenue</p>
<p class="text-headline-md font-bold text-primary">Rp 142.500.000</p>
</div>
<div class="p-3 bg-surface-container-low rounded-lg">
<p class="text-label-sm font-label-sm text-outline">Total Transactions</p>
<p class="text-headline-md font-bold text-secondary">3,412 Orders</p>
</div>
</div>
</div>
<button class="w-full flex items-center justify-center gap-2 py-3 text-error border border-error/20 hover:bg-error/5 rounded-xl transition-colors font-label-md text-label-md">
<span class="material-symbols-outlined">delete</span>
                        Delete Permanent Record
                    </button>
</div>
<!-- Visual Preview Area -->
<div class="col-span-12 lg:col-span-8">
<div class="bg-surface-container-highest border border-outline-variant rounded-xl overflow-hidden shadow-sm flex flex-col h-full min-h-[800px]">
<!-- Toolbar -->
<div class="bg-surface px-6 py-3 border-b border-outline-variant flex items-center justify-between">
<div class="flex items-center gap-4">
<span class="font-label-md text-label-md text-on-surface-variant">Page 1 of 4</span>
<div class="flex border border-outline-variant rounded overflow-hidden">
<button class="p-1 hover:bg-surface-variant transition-colors border-r border-outline-variant"><span class="material-symbols-outlined">chevron_left</span></button>
<button class="p-1 hover:bg-surface-variant transition-colors"><span class="material-symbols-outlined">chevron_right</span></button>
</div>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center gap-2 border border-outline-variant rounded px-2">
<span class="material-symbols-outlined text-[18px]">zoom_out</span>
<span class="text-label-sm font-label-sm">85%</span>
<span class="material-symbols-outlined text-[18px]">zoom_in</span>
</div>
<button class="material-symbols-outlined text-on-surface-variant">fullscreen</button>
</div>
</div>
<!-- Document Body Mockup -->
<div class="flex-1 overflow-auto bg-outline-variant/30 p-8 flex justify-center">
<div class="bg-white w-full max-w-[700px] shadow-xl p-12 min-h-[1000px] relative">
<!-- Watermark/Branding in Doc -->
<div class="flex justify-between items-start border-b-2 border-primary pb-6 mb-8">
<div>
<h4 class="text-xl font-bold text-primary uppercase">Jan Elon Sembako</h4>
<p class="text-xs text-outline leading-tight">Jl. Raya Pasar Induk No. 12<br/>Jakarta Timur, Indonesia</p>
</div>
<div class="text-right">
<h5 class="text-sm font-bold">MONTHLY PERFORMANCE</h5>
<p class="text-[10px] text-outline">CONFIDENTIAL DOCUMENT</p>
</div>
</div>
<!-- Chart Mockup -->
<div class="mb-10">
<h6 class="text-xs font-bold text-on-surface uppercase mb-4 tracking-widest">Revenue Overview (Weekly)</h6>
<div class="h-48 w-full flex items-end gap-2 px-4 border-b border-l border-outline-variant">
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors h-[40%] rounded-t-sm" title="Week 1"></div>
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors h-[65%] rounded-t-sm" title="Week 2"></div>
<div class="flex-1 bg-primary h-[90%] rounded-t-sm shadow-md" title="Week 3"></div>
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors h-[55%] rounded-t-sm" title="Week 4"></div>
</div>
<div class="flex justify-between mt-2 px-4">
<span class="text-[10px] text-outline">W1</span>
<span class="text-[10px] text-outline">W2</span>
<span class="text-[10px] text-outline">W3</span>
<span class="text-[10px] text-outline">W4</span>
</div>
</div>
<!-- Table Mockup -->
<div>
<h6 class="text-xs font-bold text-on-surface uppercase mb-4 tracking-widest">Top Selling Products</h6>
<table class="w-full text-left text-xs">
<thead>
<tr class="bg-surface-container-low">
<th class="py-2 px-3 border-b border-outline-variant">Product Name</th>
<th class="py-2 px-3 border-b border-outline-variant">Units</th>
<th class="py-2 px-3 border-b border-outline-variant">Revenue</th>
<th class="py-2 px-3 border-b border-outline-variant">Trend</th>
</tr>
</thead>
<tbody class="text-on-surface-variant">
<tr>
<td class="py-3 px-3 border-b border-outline-variant font-medium">Beras Premium 5kg</td>
<td class="py-3 px-3 border-b border-outline-variant">850</td>
<td class="py-3 px-3 border-b border-outline-variant">Rp 63.750.000</td>
<td class="py-3 px-3 border-b border-outline-variant text-primary">▲ 12%</td>
</tr>
<tr>
<td class="py-3 px-3 border-b border-outline-variant font-medium">Minyak Goreng 2L</td>
<td class="py-3 px-3 border-b border-outline-variant">1,200</td>
<td class="py-3 px-3 border-b border-outline-variant">Rp 42.000.000</td>
<td class="py-3 px-3 border-b border-outline-variant text-primary">▲ 05%</td>
</tr>
<tr>
<td class="py-3 px-3 border-b border-outline-variant font-medium">Gula Pasir 1kg</td>
<td class="py-3 px-3 border-b border-outline-variant">2,150</td>
<td class="py-3 px-3 border-b border-outline-variant">Rp 32.250.000</td>
<td class="py-3 px-3 border-b border-outline-variant text-error">▼ 02%</td>
</tr>
<tr>
<td class="py-3 px-3 border-b border-outline-variant font-medium">Telur Ayam (Tray)</td>
<td class="py-3 px-3 border-b border-outline-variant">420</td>
<td class="py-3 px-3 border-b border-outline-variant">Rp 21.000.000</td>
<td class="py-3 px-3 border-b border-outline-variant text-outline">—</td>
</tr>
</tbody>
</table>
</div>
<!-- Document Footer -->
<div class="absolute bottom-12 left-12 right-12 border-t border-outline-variant pt-4 flex justify-between items-center opacity-50">
<span class="text-[8px]">System-Generated Report • Token: 99a2-4412-bc71</span>
<span class="text-[8px]">Page 1</span>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Micro-interaction Script -->
<script>
        document.addEventListener('DOMContentLoaded', () => {
            // Active state hover effects for cards
            const cards = document.querySelectorAll('.bg-surface.border');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.classList.add('-translate-y-1', 'shadow-md');
                    card.style.transition = 'all 0.3s ease';
                });
                card.addEventListener('mouseleave', () => {
                    card.classList.remove('-translate-y-1', 'shadow-md');
                });
            });

            // Mock download animation
            const downloadBtn = document.querySelector('button.bg-secondary-container');
            downloadBtn.addEventListener('click', () => {
                const originalContent = downloadBtn.innerHTML;
                downloadBtn.innerHTML = `<span class="material-symbols-outlined animate-spin">sync</span> Preparing...`;
                downloadBtn.disabled = true;
                
                setTimeout(() => {
                    downloadBtn.innerHTML = `<span class="material-symbols-outlined">check_circle</span> Ready!`;
                    setTimeout(() => {
                        downloadBtn.innerHTML = originalContent;
                        downloadBtn.disabled = false;
                    }, 2000);
                }, 1500);
            });
        });
    </script>
</body></html>