<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Pengaturan Laporan - Toko Elon</title>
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
            "spacing": {
                    "stack-lg": "32px",
                    "stack-md": "16px",
                    "stack-sm": "8px",
                    "margin-mobile": "16px",
                    "gutter": "24px",
                    "base": "4px",
                    "container-max": "1280px"
            },
            "fontFamily": {
                    "headline-md": ["Inter"],
                    "label-md": ["Inter"],
                    "body-md": ["Inter"],
                    "headline-xl": ["Inter"],
                    "headline-lg": ["Inter"],
                    "headline-lg-mobile": ["Inter"],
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
                    "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}]
            }
          },
        },
      }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c2c9bb; border-radius: 10px; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid #E0E6E0;
        }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen flex">
<!-- SideNavBar Shell -->
<aside class="fixed left-0 top-0 h-full flex flex-col p-4 bg-surface-container-lowest border-r border-outline-variant w-64 z-50">
<div class="mb-8 px-2">
<h1 class="font-headline-md text-headline-md font-bold text-primary">Toko Elon</h1>
<p class="font-label-sm text-label-sm text-on-surface-variant">Management Panel</p>
</div>
<nav class="flex-grow flex flex-col gap-1">
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined" data-icon="inventory_2">inventory_2</span>
<span class="font-label-md text-label-md">Inventory</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined" data-icon="shopping_cart">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg transition-colors" href="#">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-label-md text-label-md">Customers</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold transition-all duration-150 scale-95" href="#">
<span class="material-symbols-outlined" data-icon="analytics" style="font-variation-settings: 'FILL' 1;">analytics</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
</nav>
<div class="mt-auto border-t border-outline-variant pt-4 flex flex-col gap-1">
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant rounded-lg" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 flex-grow min-h-screen">
<!-- TopAppBar Shell -->
<header class="flex justify-between items-center h-16 px-6 bg-surface border-b border-outline-variant sticky top-0 z-40 shadow-sm">
<div class="flex items-center gap-4 flex-grow">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container rounded-full border-none focus:ring-2 focus:ring-primary text-sm" placeholder="Cari pengaturan..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="help">help</span>
</button>
<div class="h-8 w-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold overflow-hidden">
<img alt="Admin" class="w-full h-full object-cover" data-alt="A professional headshot of a young male store administrator with a friendly expression, set against a blurred office background with warm lighting, capturing a sense of high-trust and modern management expertise." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBJfrTQLfBqqlXdCVqNBNjvtf7lESa0h0DHmWQetnZXh3qPc6moJLFoxzRkGHQmNLXQF5SN6ZxxfI9J3m9ojbYszGIMQO8uIDDcfZAdhTimKqSpty2m5g7tHtb80JRXovcV4cLe1nAVwB2bDuk99LninEo5DaBThJcqrCLrilcc3YFTHX5bdCrnewnxz5sVBBttFRsGu212XyRKk1XAnejMs7_O0pLepwllJqPVzOed30VnxHhkgb8rCAxvEwByofW5cgw8xMamltk"/>
</div>
</div>
</header>
<!-- Canvas -->
<section class="p-8 max-w-5xl mx-auto">
<div class="mb-8 flex justify-between items-end">
<div>
<nav class="flex gap-2 text-on-surface-variant mb-2">
<span class="font-label-sm text-label-sm">Reports</span>
<span class="material-symbols-outlined text-[12px]">chevron_right</span>
<span class="font-label-sm text-label-sm text-primary">Settings</span>
</nav>
<h2 class="font-headline-lg text-headline-lg text-on-background">Pengaturan Laporan Otomatis</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Konfigurasi jadwal, penerima, dan kebijakan penyimpanan data laporan sembako.</p>
</div>
<div class="flex gap-3">
<button class="px-6 py-2.5 rounded-lg border border-outline text-on-surface font-label-md text-label-md hover:bg-surface-variant transition-colors">
                        Discard Changes
                    </button>
<button class="px-6 py-2.5 rounded-lg bg-secondary-container text-on-secondary-container font-label-md text-label-md font-bold shadow-sm hover:translate-y-[-2px] active:scale-95 transition-all">
                        Save Settings
                    </button>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-12 gap-8">
<!-- Left Column: Primary Settings -->
<div class="md:col-span-7 flex flex-col gap-8">
<!-- Scheduled Reports Toggle Card -->
<div class="glass-panel rounded-xl p-6 shadow-sm">
<div class="flex justify-between items-start mb-6">
<div class="flex gap-4">
<div class="w-12 h-12 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'opsz' 32;">event_repeat</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md">Scheduled Reports</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Enable automated report generation and delivery.</p>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-14 h-7 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-primary"></div>
</label>
</div>
<div class="space-y-6">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Frequency</label>
<div class="grid grid-cols-3 gap-3">
<button class="py-3 px-4 rounded-lg border-2 border-primary bg-primary/5 text-primary flex flex-col items-center gap-1 transition-all">
<span class="material-symbols-outlined">today</span>
<span class="font-label-sm">Daily</span>
</button>
<button class="py-3 px-4 rounded-lg border-2 border-outline-variant text-on-surface-variant flex flex-col items-center gap-1 hover:border-outline transition-all">
<span class="material-symbols-outlined">calendar_view_week</span>
<span class="font-label-sm">Weekly</span>
</button>
<button class="py-3 px-4 rounded-lg border-2 border-outline-variant text-on-surface-variant flex flex-col items-center gap-1 hover:border-outline transition-all">
<span class="material-symbols-outlined">calendar_month</span>
<span class="font-label-sm">Monthly</span>
</button>
</div>
</div>
<div class="grid grid-cols-2 gap-4">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Delivery Time</label>
<input class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary" type="time" value="08:00"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Report Format</label>
<select class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary">
<option>PDF Document</option>
<option>Excel Spreadsheet</option>
<option>CSV Data</option>
</select>
</div>
</div>
</div>
</div>
<!-- Email Recipient Management -->
<div class="glass-panel rounded-xl p-6 shadow-sm">
<div class="flex items-center gap-4 mb-6">
<div class="w-12 h-12 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined">mail</span>
</div>
<h3 class="font-headline-md text-headline-md">Recipient Email List</h3>
</div>
<div class="space-y-3 mb-6">
<div class="flex items-center justify-between p-3 bg-surface-container rounded-lg border border-outline-variant">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold">JD</div>
<span class="font-body-md text-body-md">jan.elon@tokosembako.com</span>
</div>
<span class="px-2 py-1 bg-primary-container text-on-primary-container text-[10px] rounded uppercase font-bold">Owner</span>
</div>
<div class="flex items-center justify-between p-3 bg-surface-container rounded-lg border border-outline-variant">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-outline-variant text-on-surface-variant flex items-center justify-center text-xs font-bold">AM</div>
<span class="font-body-md text-body-md">admin.manager@tokosembako.com</span>
</div>
<button class="text-error hover:bg-error/10 p-1 rounded transition-colors">
<span class="material-symbols-outlined">delete</span>
</button>
</div>
</div>
<div class="flex gap-2">
<input class="flex-grow rounded-lg border-outline-variant focus:border-primary focus:ring-primary" placeholder="Add email address..." type="email"/>
<button class="px-4 py-2 bg-primary text-white rounded-lg font-label-md hover:opacity-90 transition-opacity">Add</button>
</div>
</div>
</div>
<!-- Right Column: Secondary Settings -->
<div class="md:col-span-5 flex flex-col gap-8">
<!-- Data Retention Policy -->
<div class="glass-panel rounded-xl p-6 shadow-sm">
<div class="flex items-center gap-4 mb-6">
<div class="w-12 h-12 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined">auto_delete</span>
</div>
<h3 class="font-headline-md text-headline-md">Retention Policy</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-4">Automatically clear old reports to save storage space.</p>
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Auto-delete after</label>
<div class="relative">
<input class="w-full pr-16 rounded-lg border-outline-variant focus:border-primary focus:ring-primary" type="number" value="90"/>
<span class="absolute right-4 top-1/2 -translate-y-1/2 font-label-md text-on-surface-variant">Days</span>
</div>
<div class="mt-4 flex items-center gap-2">
<input class="rounded border-outline-variant text-primary focus:ring-primary" id="archive" type="checkbox"/>
<label class="font-body-sm text-body-sm" for="archive">Compress and archive before deletion</label>
</div>
</div>
</div>
<!-- Custom Branding -->
<div class="glass-panel rounded-xl p-6 shadow-sm">
<div class="flex items-center gap-4 mb-6">
<div class="w-12 h-12 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined">branding_watermark</span>
</div>
<h3 class="font-headline-md text-headline-md">Report Branding</h3>
</div>
<div class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center text-center hover:bg-surface-container transition-colors cursor-pointer mb-4">
<img alt="Current Logo" class="h-16 w-auto mb-4 object-contain opacity-50" data-alt="A clean, minimalist vector logo design of a grocery basket or a stylized rice grain, rendered in deep forest green and vibrant yellow on a transparent background, following professional corporate branding aesthetics." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDKV853N-KUfbCjWBB8HlRBeRP0uCTIozfn7e6pj-MCx8RabUEc47I_98YZkQLytJ0SGqO_fyW5aDHyLNMXfykQM3qVST5i_hd_wfd7iACp47fFUksEyUDpBQTqAUMGXa9wZ16hunGVsvco2aDVGNioi0mWnSZts4KIVk_u8GkLepqtStK8IACRMLYxbQcqJqaMJuRPe2XFPxylogqdxug90ufI6nPqodb4xAavcetpp4vLLYmKbE7JFAjWq-YriNRIdEacNhKjRW8"/>
<p class="font-label-md text-label-md text-on-surface mb-1">Upload Corporate Logo</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Max 2MB. Format: PNG, JPG.</p>
</div>
<div class="space-y-4">
<div>
<label class="block font-label-md text-label-md text-on-surface mb-2">Report Header Title</label>
<input class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary" type="text" value="Laporan Inventaris Jan Elon"/>
</div>
<div class="flex items-center gap-2">
<input checked="" class="rounded border-outline-variant text-primary focus:ring-primary" id="footer" type="checkbox"/>
<label class="font-body-sm text-body-sm" for="footer">Show store address in footer</label>
</div>
</div>
</div>
<!-- Mini Preview Card -->
<div class="bg-surface-container-highest rounded-xl p-6 border border-outline-variant/30">
<div class="flex items-center justify-between mb-4">
<h4 class="font-label-md text-label-md">Next Delivery Preview</h4>
<span class="px-2 py-0.5 bg-secondary text-white text-[10px] rounded-full font-bold">UPCOMING</span>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary">schedule_send</span>
<div>
<p class="font-body-sm text-body-sm font-bold">Daily Sales Summary</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">Tomorrow, 08:00 AM</p>
<p class="font-label-sm text-label-sm text-on-surface-variant mt-2 italic">Sent to 2 recipients</p>
</div>
</div>
</div>
</div>
</div>
<!-- Mobile Bottom Spacing -->
<div class="h-12 md:hidden"></div>
</section>
</main>
<script>
        // Micro-interactions and logic
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function() {
                // Temporary visual feedback for selection buttons (Daily/Weekly/Monthly)
                if (this.parentElement.classList.contains('grid-cols-3')) {
                    this.parentElement.querySelectorAll('button').forEach(b => {
                        b.classList.remove('border-primary', 'bg-primary/5', 'text-primary');
                        b.classList.add('border-outline-variant', 'text-on-surface-variant');
                    });
                    this.classList.remove('border-outline-variant', 'text-on-surface-variant');
                    this.classList.add('border-primary', 'bg-primary/5', 'text-primary');
                }
            });
        });

        // Simple Toggle Behavior Simulation
        const toggle = document.querySelector('input[type="checkbox"]');
        const sectionsToFade = document.querySelectorAll('.space-y-6, .space-y-3');
        
        toggle?.addEventListener('change', (e) => {
            const opacity = e.target.checked ? '1' : '0.4';
            const pointerEvents = e.target.checked ? 'auto' : 'none';
            
            // This is just a UI demonstration of state
            const parent = e.target.closest('.glass-panel');
            const controls = parent.querySelector('.space-y-6');
            if (controls) {
                controls.style.opacity = opacity;
                controls.style.pointerEvents = pointerEvents;
                controls.style.transition = 'all 0.3s ease';
            }
        });
    </script>
</body></html>