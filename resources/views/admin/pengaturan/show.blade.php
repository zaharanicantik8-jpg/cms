<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Config Detail - Toko Sembako Admin</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Inter', sans-serif; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            border: 1px solid #E0E6E0;
        }
        .shimmer-effect {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "on-secondary": "#ffffff",
                      "error": "#ba1a1a",
                      "tertiary-container": "#4d514f",
                      "surface-container-low": "#f4f4f0",
                      "primary-fixed-dim": "#a1d494",
                      "tertiary-fixed-dim": "#c4c7c5",
                      "surface-container-highest": "#e2e3df",
                      "tertiary-fixed": "#e0e3e0",
                      "on-primary-fixed-variant": "#23501e",
                      "secondary": "#705d00",
                      "outline-variant": "#c2c9bb",
                      "surface-variant": "#e2e3df",
                      "surface-dim": "#dadad7",
                      "error-container": "#ffdad6",
                      "on-tertiary": "#ffffff",
                      "tertiary": "#363a38",
                      "on-surface": "#1a1c1a",
                      "on-secondary-fixed": "#221b00",
                      "on-tertiary-fixed": "#181c1b",
                      "on-surface-variant": "#42493e",
                      "secondary-fixed-dim": "#e9c400",
                      "surface-tint": "#3b6934",
                      "primary": "#154212",
                      "inverse-surface": "#2f312f",
                      "secondary-container": "#fcd400",
                      "on-secondary-container": "#6e5c00",
                      "surface-bright": "#faf9f6",
                      "surface-container-high": "#e8e8e5",
                      "on-error-container": "#93000a",
                      "surface-container-lowest": "#ffffff",
                      "inverse-primary": "#a1d494",
                      "inverse-on-surface": "#f1f1ed",
                      "on-tertiary-fixed-variant": "#444846",
                      "primary-fixed": "#bcf0ae",
                      "surface-container": "#eeeeea",
                      "on-primary-container": "#9dd090",
                      "on-primary-fixed": "#002201",
                      "on-error": "#ffffff",
                      "secondary-fixed": "#ffe16d",
                      "primary-container": "#2d5a27",
                      "on-secondary-fixed-variant": "#544600",
                      "background": "#faf9f6",
                      "on-tertiary-container": "#c0c3c1",
                      "on-primary": "#ffffff",
                      "on-background": "#1a1c1a",
                      "outline": "#72796e",
                      "surface": "#faf9f6"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "stack-sm": "8px",
                      "base": "4px",
                      "container-max": "1280px",
                      "gutter": "24px",
                      "stack-lg": "32px",
                      "margin-mobile": "16px",
                      "stack-md": "16px"
              },
              "fontFamily": {
                      "body-lg": ["Inter"],
                      "headline-xl": ["Inter"],
                      "body-md": ["Inter"],
                      "body-sm": ["Inter"],
                      "headline-md": ["Inter"],
                      "label-sm": ["Inter"],
                      "label-md": ["Inter"],
                      "headline-lg-mobile": ["Inter"],
                      "headline-lg": ["Inter"]
              },
              "fontSize": {
                      "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                      "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                      "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                      "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}],
                      "label-md": ["14px", {"lineHeight": "16px", "fontWeight": "600"}],
                      "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                      "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}]
              }
            },
          },
        }
      </script>
</head>
<body class="bg-background text-on-surface">
<!-- Side Navigation Shell -->
<aside class="fixed left-0 top-0 h-full z-40 bg-surface-container dark:bg-surface-container-low h-screen w-64 flex-col border-r border-outline-variant dark:border-tertiary-container shadow-sm flex">
<div class="px-6 py-8">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim">Toko Sembako</h1>
<p class="text-on-surface-variant font-body-sm text-body-sm">Admin Management</p>
</div>
<nav class="flex-1 px-4 space-y-2 overflow-y-auto">
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md rounded-lg" href="#">
<span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md rounded-lg" href="#">
<span class="material-symbols-outlined">inventory_2</span> Inventory
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md rounded-lg" href="#">
<span class="material-symbols-outlined">shopping_basket</span> Products
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md rounded-lg" href="#">
<span class="material-symbols-outlined">receipt_long</span> Orders
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md rounded-lg" href="#">
<span class="material-symbols-outlined">group</span> Customers
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md rounded-lg" href="#">
<span class="material-symbols-outlined">analytics</span> Reports
            </a>
<a class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold transition-all duration-200 active:scale-95 font-body-md text-body-md" href="#">
<span class="material-symbols-outlined">settings</span> Settings
            </a>
</nav>
<div class="p-4 border-t border-outline-variant">
<div class="flex items-center gap-3 p-2 rounded-lg bg-surface-container-high">
<div class="w-10 h-10 rounded-full overflow-hidden bg-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary-container">person</span>
</div>
<div class="flex-1 min-w-0">
<p class="text-on-surface font-label-md text-label-md truncate">Admin Store</p>
<p class="text-on-surface-variant text-[10px] uppercase tracking-wider">Super Admin</p>
</div>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen transition-all">
<!-- Top Bar Shell -->
<header class="fixed top-0 right-0 left-64 z-30 flex items-center justify-between px-gutter bg-surface dark:bg-surface-dim w-full h-16 border-b border-outline-variant dark:border-tertiary-container shadow-sm">
<div class="flex items-center gap-4">
<a class="p-2 hover:bg-surface-variant rounded-full text-on-surface-variant transition-all" href="#">
<span class="material-symbols-outlined">arrow_back</span>
</a>
<h2 class="font-headline-md text-headline-md font-bold text-primary">Configuration Details</h2>
</div>
<div class="flex items-center gap-4">
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-on-surface-variant">search</span>
<input class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-body-sm focus:ring-2 focus:ring-primary w-64 transition-all" placeholder="Search config..." type="text"/>
</div>
<button class="hover:bg-surface-variant rounded-full p-2 relative text-on-surface-variant">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full"></span>
</button>
<button class="hover:bg-surface-variant rounded-full p-2 text-on-surface-variant">
<span class="material-symbols-outlined">help</span>
</button>
</div>
</header>
<!-- Canvas -->
<div class="pt-24 pb-12 px-gutter max-w-container-max mx-auto">
<div class="grid grid-cols-12 gap-8">
<!-- Left Column: Core Metadata -->
<div class="col-span-12 lg:col-span-8 space-y-6">
<!-- Detail Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden group">
<div class="p-1 bg-primary-container h-1 shimmer-effect"></div>
<div class="p-8">
<div class="flex justify-between items-start mb-8">
<div>
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-label-sm font-label-sm mb-2 inline-block">SYSTEM_CORE</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">inventory_auto_restock_threshold</h3>
<p class="text-on-surface-variant font-body-md text-body-md mt-1">ID: CFG-2024-00892</p>
</div>
<div class="flex gap-3">
<button class="flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:opacity-90 transition-all active:scale-95 shadow-md">
<span class="material-symbols-outlined text-[20px]">edit</span> Edit Configuration
                                    </button>
<button class="flex items-center gap-2 px-5 py-2.5 bg-surface-container-high text-on-surface-variant rounded-lg font-label-md text-label-md hover:bg-surface-variant transition-all active:scale-95">
<span class="material-symbols-outlined text-[20px]">history</span> Audit Log
                                    </button>
</div>
</div>
<div class="grid grid-cols-2 gap-y-8 gap-x-12">
<div class="space-y-1">
<p class="text-on-surface-variant text-[12px] font-bold uppercase tracking-widest">Configuration Value</p>
<div class="p-4 bg-surface-container-low rounded-lg border border-outline-variant">
<code class="text-primary font-bold text-headline-md">150 units</code>
</div>
</div>
<div class="space-y-1">
<p class="text-on-surface-variant text-[12px] font-bold uppercase tracking-widest">Category</p>
<div class="flex items-center gap-2 py-4">
<span class="material-symbols-outlined text-secondary">inventory</span>
<span class="text-on-surface font-body-lg text-body-lg">Inventory Management</span>
</div>
</div>
<div class="col-span-2 space-y-1">
<p class="text-on-surface-variant text-[12px] font-bold uppercase tracking-widest">Description</p>
<p class="text-on-surface font-body-md text-body-md leading-relaxed">
                                        Defines the minimum stock level for "Essential Sembako" products before the system triggers an automatic purchase order to verified suppliers. This setting ensures that core commodities never drop below a 3-day safety margin based on historical velocity.
                                    </p>
</div>
<div class="space-y-1">
<p class="text-on-surface-variant text-[12px] font-bold uppercase tracking-widest">Last Updated</p>
<div class="flex items-center gap-2 py-2">
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">schedule</span>
<span class="text-on-surface font-body-md text-body-md">Oct 24, 2023 • 14:22 WIB</span>
</div>
</div>
<div class="space-y-1">
<p class="text-on-surface-variant text-[12px] font-bold uppercase tracking-widest">Updated By</p>
<div class="flex items-center gap-2 py-2">
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">person_check</span>
<span class="text-on-surface font-body-md text-body-md">Budi Setiawan (Lead Ops)</span>
</div>
</div>
</div>
</div>
</div>
<!-- Impact Analysis Section -->
<div class="bg-surface-container-low rounded-xl p-8 border border-outline-variant">
<div class="flex items-center gap-3 mb-6">
<div class="p-2 bg-error-container rounded-lg">
<span class="material-symbols-outlined text-on-error-container">warning</span>
</div>
<h4 class="font-headline-md text-headline-md text-on-surface">Impact Analysis</h4>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="p-4 bg-surface-container-lowest rounded-lg border border-outline-variant">
<p class="text-on-surface-variant font-label-sm text-label-sm mb-2">Affected Module</p>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">local_shipping</span>
<span class="font-body-md text-body-md font-bold">Supplier API</span>
</div>
<p class="text-[12px] text-error mt-2">High Dependency</p>
</div>
<div class="p-4 bg-surface-container-lowest rounded-lg border border-outline-variant">
<p class="text-on-surface-variant font-label-sm text-label-sm mb-2">Affected Module</p>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">account_balance_wallet</span>
<span class="font-body-md text-body-md font-bold">Finance Module</span>
</div>
<p class="text-[12px] text-secondary mt-2">Medium Dependency</p>
</div>
<div class="p-4 bg-surface-container-lowest rounded-lg border border-outline-variant">
<p class="text-on-surface-variant font-label-sm text-label-sm mb-2">Affected Module</p>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">monitoring</span>
<span class="font-body-md text-body-md font-bold">Analytics Engine</span>
</div>
<p class="text-[12px] text-on-surface-variant mt-2">Low Dependency</p>
</div>
</div>
<div class="mt-6 p-4 bg-tertiary-container text-on-tertiary rounded-lg font-body-sm text-body-sm flex items-start gap-3">
<span class="material-symbols-outlined">info</span>
<p>Changing this value will trigger a re-calculation of the next 48 hours' purchase orders. Ensure the 'Finance Buffer' allows for immediate transaction spikes.</p>
</div>
</div>
</div>
<!-- Right Column: Visuals & Quick Stats -->
<div class="col-span-12 lg:col-span-4 space-y-6">
<!-- Config Visualization -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 shadow-sm">
<h4 class="font-label-md text-label-md text-on-surface-variant uppercase mb-4 tracking-widest">Stability Status</h4>
<div class="relative h-48 w-full bg-surface-container rounded-lg overflow-hidden flex items-center justify-center">

<div class="relative z-10 text-center">
<div class="text-headline-xl font-headline-xl text-primary mb-0">98.4%</div>
<p class="text-label-sm font-label-sm text-on-surface-variant">System Uptime Contribution</p>
</div>
</div>
<div class="mt-6 space-y-4">
<div class="flex justify-between items-center">
<span class="text-body-sm font-body-sm">Config Health</span>
<div class="w-32 h-2 bg-surface-container-high rounded-full overflow-hidden">
<div class="bg-primary h-full w-[95%]"></div>
</div>
</div>
<div class="flex justify-between items-center">
<span class="text-body-sm font-body-sm">Sync Status</span>
<span class="flex items-center gap-1 text-primary text-[14px] font-bold">
<span class="material-symbols-outlined text-[16px]">check_circle</span> Synchronized
                                </span>
</div>
</div>
</div>
<!-- Related Configurations -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden shadow-sm">
<div class="p-4 border-b border-outline-variant bg-surface-container-low">
<h4 class="font-label-md text-label-md text-on-surface font-bold">Related Configurations</h4>
</div>
<div class="divide-y divide-outline-variant">
<a class="p-4 flex items-center justify-between hover:bg-surface-container transition-colors group" href="#">
<div>
<p class="text-body-sm font-bold text-on-surface">bulk_order_discount</p>
<p class="text-[12px] text-on-surface-variant">Finance Category</p>
</div>
<span class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-all">chevron_right</span>
</a>
<a class="p-4 flex items-center justify-between hover:bg-surface-container transition-colors group" href="#">
<div>
<p class="text-body-sm font-bold text-on-surface">supplier_lead_time_buffer</p>
<p class="text-[12px] text-on-surface-variant">Operations Category</p>
</div>
<span class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-all">chevron_right</span>
</a>
<a class="p-4 flex items-center justify-between hover:bg-surface-container transition-colors group" href="#">
<div>
<p class="text-body-sm font-bold text-on-surface">critical_stock_alert_sms</p>
<p class="text-[12px] text-on-surface-variant">Notifications Category</p>
</div>
<span class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-all">chevron_right</span>
</a>
</div>
<div class="p-4 bg-surface-container-low text-center">
<button class="text-primary font-label-sm text-label-sm hover:underline">View All System Configs</button>
</div>
</div>
<!-- Documentation Snippet -->
<div class="bg-secondary-container/10 rounded-xl p-6 border border-secondary/20 relative overflow-hidden">
<div class="absolute -right-4 -bottom-4 opacity-10">
<span class="material-symbols-outlined text-[80px]">description</span>
</div>
<h5 class="text-on-secondary-container font-bold text-body-md mb-2">Internal Documentation</h5>
<p class="text-on-secondary-container/80 text-body-sm mb-4">Refer to the 'SOP-2023-INV' for guidelines on adjusting the restock threshold per seasonal demand.</p>
<a class="text-primary font-bold text-label-md flex items-center gap-1" href="#">
                            Read Manual <span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
</div>
</div>
</div>
</main>
<!-- Contextual Toast Notification (Mock) -->
<div class="fixed bottom-8 left-1/2 -translate-x-1/2 flex items-center gap-4 px-6 py-3 bg-inverse-surface text-inverse-on-surface rounded-full shadow-xl z-50 transform translate-y-24 transition-transform duration-300" id="toast">
<span class="material-symbols-outlined text-primary-fixed-dim">check_circle</span>
<span class="font-label-md text-label-md">Configuration loaded successfully</span>
<button class="ml-4 hover:opacity-70" onclick="document.getElementById('toast').style.transform = 'translateY(100px)'">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<script>
        // Simple logic to show toast on load
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const toast = document.getElementById('toast');
                toast.style.transform = 'translateY(0)';
                setTimeout(() => {
                    toast.style.transform = 'translateY(100px)';
                }, 5000);
            }, 500);
        });

        // Hover lift effect logic (purely visual interaction)
        document.querySelectorAll('.group').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
                card.style.transition = 'transform 0.2s ease-out';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    </script>
</body></html>