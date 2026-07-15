<!DOCTYPE html>

<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Tambah Konfigurasi - Toko Sembako Admin</title>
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
                        "headline-lg": ["Inter"]
                    }
                }
            }
        }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        /* Custom scrollbar for sidebar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c2c9bb; border-radius: 10px; }
    </style>
</head>
<body class="bg-background text-on-surface antialiased">
<!-- Sidebar -->
<aside class="fixed left-0 top-0 h-full z-40 bg-surface-container dark:bg-surface-container-low border-r border-outline-variant dark:border-tertiary-container shadow-sm h-screen w-64 flex-col flex">
<div class="px-6 py-8">
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim">Toko Sembako</h1>
<p class="text-on-surface-variant font-label-sm">Admin Management</p>
</div>
<nav class="flex-1 px-4 space-y-1 overflow-y-auto">
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md transition-all duration-200 active:scale-95 rounded-lg" href="#">
<span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md transition-all duration-200 active:scale-95 rounded-lg" href="#">
<span class="material-symbols-outlined">inventory_2</span>
                Inventory
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md transition-all duration-200 active:scale-95 rounded-lg" href="#">
<span class="material-symbols-outlined">shopping_basket</span>
                Products
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md transition-all duration-200 active:scale-95 rounded-lg" href="#">
<span class="material-symbols-outlined">receipt_long</span>
                Orders
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md transition-all duration-200 active:scale-95 rounded-lg" href="#">
<span class="material-symbols-outlined">group</span>
                Customers
            </a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors font-body-md text-body-md transition-all duration-200 active:scale-95 rounded-lg" href="#">
<span class="material-symbols-outlined">analytics</span>
                Reports
            </a>
<a class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold font-body-md text-body-md transition-all duration-200 active:scale-95" href="#">
<span class="material-symbols-outlined">settings</span>
                Settings
            </a>
</nav>
<div class="p-4 mt-auto border-t border-outline-variant">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold">
                    SA
                </div>
<div>
<p class="font-label-md text-on-surface">Super Admin</p>
<p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Store Admin Logo</p>
</div>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 min-h-screen">
<!-- Top Bar -->
<header class="fixed top-0 right-0 left-64 z-30 flex items-center justify-between px-gutter bg-surface dark:bg-surface-dim border-b border-outline-variant dark:border-tertiary-container shadow-sm w-full h-16">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-96">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full bg-surface-container-low border-none rounded-full py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary text-body-sm" placeholder="Search configurations..." type="text"/>
</div>
</div>
<div class="flex items-center gap-2">
<button class="hover:bg-surface-variant rounded-full p-2 transition-all duration-200">
<span class="material-symbols-outlined text-on-surface-variant">notifications</span>
</button>
<button class="hover:bg-surface-variant rounded-full p-2 transition-all duration-200">
<span class="material-symbols-outlined text-on-surface-variant">help</span>
</button>
<div class="ml-2 w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
<img alt="Admin Profile" class="w-full h-full object-cover" data-alt="A professional headshot of a middle-aged male administrator with a friendly smile, set against a blurred office environment with soft, natural lighting. The image maintains a high-contrast, clean aesthetic with a focus on trust and professional reliability, reflecting the corporate modern style of the Toko Sembako management system." src="https://lh3.googleusercontent.com/aida-public/AB6AXuACWkELZRPNh83uFBObDNIe1f2DAvPLEMvNwOHoMjcE59pkVqWwfglArfnyvvHQj-3IZnaJ5XAsKG-0wwl5pl8i52klVLCakr6VQzPvzgasbYI8u-a1VmfP_xauxR-dgCCQXCqGKeIhfcvMRblV5rB53ygD7iJy-VmP6gWkQxfjz1kzTOHnmtsIm_DFdGYoDbqE-54GHvmGhHVree4e6fPvmx0n8Sinvy0llU2Vu9_7WFwXxAbtxIKmCQ1riOWFNiOx21b_03sy0tk"/>
</div>
</div>
</header>
<!-- Canvas Content -->
<div class="pt-24 pb-12 px-gutter max-w-4xl">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 text-on-surface-variant font-label-sm mb-6">
<a class="hover:text-primary" href="#">Dashboard</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<a class="hover:text-primary" href="#">Settings</a>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-on-surface font-semibold">New Configuration</span>
</nav>
<div class="flex justify-between items-end mb-8">
<div>
<h2 class="font-headline-lg text-headline-lg text-on-surface">Tambah Konfigurasi Baru</h2>
<p class="text-on-surface-variant font-body-md mt-1">Definisikan kunci konfigurasi sistem baru untuk aplikasi.</p>
</div>
</div>
<!-- Form Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
<form class="p-8 space-y-8">
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<!-- Configuration Name -->
<div class="space-y-2">
<label class="block font-label-md text-on-surface" for="config_name">Configuration Name</label>
<input class="w-full px-4 py-3 rounded-lg border border-outline focus:border-primary focus:ring-1 focus:ring-primary bg-surface transition-all outline-none text-body-md" id="config_name" name="config_name" placeholder="e.g. Minimal Order Amount" required="" type="text"/>
<p class="text-[11px] text-on-surface-variant">Nama tampilan untuk memudahkan identifikasi di dashboard.</p>
</div>
<!-- Key ID (Slug) -->
<div class="space-y-2">
<label class="block font-label-md text-on-surface" for="key_id">Key ID (slug)</label>
<div class="relative">
<input class="w-full px-4 py-3 rounded-lg border border-outline focus:border-primary focus:ring-1 focus:ring-primary bg-surface transition-all outline-none text-body-md font-mono" id="key_id" name="key_id" placeholder="min_order_amount" required="" type="text"/>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">key</span>
</div>
<p class="text-[11px] text-on-surface-variant">Gunakan format snake_case. ID ini akan digunakan dalam kode program.</p>
</div>
<!-- Category -->
<div class="space-y-2">
<label class="block font-label-md text-on-surface" for="category">Category</label>
<select class="w-full px-4 py-3 rounded-lg border border-outline focus:border-primary focus:ring-1 focus:ring-primary bg-surface transition-all outline-none text-body-md appearance-none" id="category" name="category">
<option value="general">General Settings</option>
<option value="payment">Payment Gateway</option>
<option value="shipping">Shipping &amp; Logistics</option>
<option value="inventory">Inventory Rules</option>
<option value="ui_ux">Interface / Themes</option>
</select>
</div>
<!-- Value Type -->
<div class="space-y-2">
<label class="block font-label-md text-on-surface" for="value_type">Value Type</label>
<select class="w-full px-4 py-3 rounded-lg border border-outline focus:border-primary focus:ring-1 focus:ring-primary bg-surface transition-all outline-none text-body-md appearance-none" id="value_type" name="value_type">
<option value="text">Text (String)</option>
<option value="number">Number (Integer/Float)</option>
<option value="boolean">Boolean (True/False)</option>
<option value="json">JSON Object</option>
</select>
</div>
</div>
<!-- Description -->
<div class="space-y-2">
<label class="block font-label-md text-on-surface" for="description">Description</label>
<textarea class="w-full px-4 py-3 rounded-lg border border-outline focus:border-primary focus:ring-1 focus:ring-primary bg-surface transition-all outline-none text-body-md resize-none" id="description" name="description" placeholder="Jelaskan tujuan dari konfigurasi ini..." rows="3"></textarea>
</div>
<!-- The Value -->
<div class="space-y-2">
<label class="block font-label-md text-on-surface" for="value">Value</label>
<div class="p-1 bg-surface-container rounded-lg border border-outline-variant">
<textarea class="w-full px-4 py-3 rounded-md border-none focus:ring-0 bg-surface-container-lowest text-body-md font-mono" id="value" name="value" placeholder="Enter configuration value..." rows="4"></textarea>
</div>
<p class="text-[11px] text-on-surface-variant">Pastikan format nilai sesuai dengan tipe data yang dipilih di atas.</p>
</div>
<!-- Actions -->
<div class="pt-6 flex items-center justify-end gap-4 border-t border-outline-variant">
<button class="px-6 py-2.5 rounded-full border border-primary text-primary font-label-md hover:bg-surface-container-high transition-all active:scale-95" type="button">
                            Cancel
                        </button>
<button class="px-8 py-2.5 rounded-full bg-secondary-container text-on-secondary-container font-bold hover:shadow-md transition-all active:scale-95 flex items-center gap-2" type="submit">
<span class="material-symbols-outlined text-[20px]">save</span>
                            Save Configuration
                        </button>
</div>
</form>
</div>
<!-- Information Callout -->
<div class="mt-8 p-6 bg-surface-container-high rounded-xl border-l-4 border-secondary-container flex gap-4 items-start">
<span class="material-symbols-outlined text-secondary">info</span>
<div>
<h4 class="font-label-md text-on-surface">Catatan Penting</h4>
<p class="text-body-sm text-on-surface-variant mt-1 leading-relaxed">
                        Menambahkan kunci baru akan langsung berdampak pada logika aplikasi. Pastikan developer sudah siap untuk menangani kunci baru ini di lingkungan produksi. Perubahan konfigurasi dicatat dalam sistem audit log.
                    </p>
</div>
</div>
</div>
</main>
<!-- Micro-interaction Script -->
<script>
        document.addEventListener('DOMContentLoaded', () => {
            const typeSelect = document.getElementById('value_type');
            const valueInput = document.getElementById('value');

            typeSelect.addEventListener('change', (e) => {
                const val = e.target.value;
                if(val === 'json') {
                    valueInput.placeholder = '{\n  "key": "value",\n  "status": true\n}';
                } else if (val === 'boolean') {
                    valueInput.placeholder = 'true / false';
                } else if (val === 'number') {
                    valueInput.placeholder = 'e.g. 50000';
                } else {
                    valueInput.placeholder = 'Enter configuration value...';
                }
            });

            // Form submission visual feedback
            const form = document.querySelector('form');
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                const originalContent = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = `<span class="material-symbols-outlined animate-spin">sync</span> Saving...`;
                
                setTimeout(() => {
                    btn.innerHTML = `<span class="material-symbols-outlined">check_circle</span> Saved!`;
                    btn.classList.replace('bg-secondary-container', 'bg-primary-container');
                    btn.classList.replace('text-on-secondary-container', 'text-on-primary-container');
                    
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalContent;
                        btn.classList.replace('bg-primary-container', 'bg-secondary-container');
                        btn.classList.replace('text-on-primary-container', 'text-on-secondary-container');
                    }, 2000);
                }, 1500);
            });
        });
    </script>
</body></html>