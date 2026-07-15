<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Update Order Status | SembakoAdmin</title>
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
                        "surface-tint": "#3b6934",
                        "primary-fixed-dim": "#a1d494",
                        "on-secondary-container": "#6e5c00",
                        "on-background": "#1a1c1a",
                        "on-tertiary-fixed-variant": "#444846",
                        "surface-dim": "#dadad7",
                        "secondary": "#705d00",
                        "inverse-primary": "#a1d494",
                        "tertiary": "#363a38",
                        "surface-container-high": "#e8e8e5",
                        "surface-container-highest": "#e2e3df",
                        "secondary-container": "#fcd400",
                        "on-tertiary": "#ffffff",
                        "on-primary": "#ffffff",
                        "on-secondary-fixed": "#221b00",
                        "primary": "#154212",
                        "surface-variant": "#e2e3df",
                        "on-primary-fixed": "#002201",
                        "secondary-fixed-dim": "#e9c400",
                        "on-error-container": "#93000a",
                        "error-container": "#ffdad6",
                        "on-primary-fixed-variant": "#23501e",
                        "outline": "#72796e",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#eeeeea",
                        "on-tertiary-fixed": "#181c1b",
                        "background": "#faf9f6",
                        "on-surface": "#1a1c1a",
                        "on-secondary": "#ffffff",
                        "primary-container": "#2d5a27",
                        "outline-variant": "#c2c9bb",
                        "inverse-surface": "#2f312f",
                        "surface-container-low": "#f4f4f0",
                        "surface-bright": "#faf9f6",
                        "on-secondary-fixed-variant": "#544600",
                        "secondary-fixed": "#ffe16d",
                        "inverse-on-surface": "#f1f1ed",
                        "surface": "#faf9f6",
                        "error": "#ba1a1a",
                        "tertiary-container": "#4d514f",
                        "tertiary-fixed-dim": "#c4c7c5",
                        "on-surface-variant": "#42493e",
                        "tertiary-fixed": "#e0e3e0",
                        "on-error": "#ffffff",
                        "primary-fixed": "#bcf0ae",
                        "on-tertiary-container": "#c0c3c1",
                        "on-primary-container": "#9dd090"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-sm": "8px",
                        "stack-lg": "32px",
                        "margin-mobile": "16px",
                        "base": "4px",
                        "container-max": "1280px",
                        "stack-md": "16px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "label-sm": ["Inter"],
                        "headline-xl": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "16px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}]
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
        .glass-panel {
            background: rgba(250, 249, 246, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(224, 230, 224, 1);
        }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen">
<!-- Sidebar (Shared Component SideNavBar) -->
<aside class="hidden md:flex flex-col h-full py-stack-md px-base bg-surface-container-low border-r border-outline-variant h-screen w-64 fixed left-0 top-0 z-50">
<div class="px-gutter mb-stack-lg">
<h1 class="font-headline-md text-headline-md font-extrabold text-primary">FreshHarvest</h1>
<p class="font-label-md text-label-md text-on-surface-variant">Management Portal</p>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center px-gutter py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out transform active:scale-95 font-label-md text-label-md group" href="#">
<span class="material-symbols-outlined mr-3">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center px-gutter py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out transform active:scale-95 font-label-md text-label-md group" href="#">
<span class="material-symbols-outlined mr-3">inventory_2</span>
                Inventory
            </a>
<a class="flex items-center px-gutter py-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold transition-all duration-200 ease-in-out transform active:scale-95 font-label-md text-label-md" href="#">
<span class="material-symbols-outlined mr-3">shopping_cart</span>
                Orders
            </a>
<a class="flex items-center px-gutter py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out transform active:scale-95 font-label-md text-label-md group" href="#">
<span class="material-symbols-outlined mr-3">group</span>
                Customers
            </a>
<a class="flex items-center px-gutter py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out transform active:scale-95 font-label-md text-label-md group" href="#">
<span class="material-symbols-outlined mr-3">settings</span>
                Settings
            </a>
</nav>
<div class="mt-auto border-t border-outline-variant pt-stack-md">
<a class="flex items-center px-gutter py-3 text-on-surface-variant hover:bg-surface-container-high transition-all font-label-md text-label-md" href="#">
<span class="material-symbols-outlined mr-3">help</span>
                Help Center
            </a>
<a class="flex items-center px-gutter py-3 text-on-surface-variant hover:bg-surface-container-high transition-all font-label-md text-label-md text-error" href="#">
<span class="material-symbols-outlined mr-3 text-error">logout</span>
                Logout
            </a>
</div>
</aside>
<!-- Main Content Area -->
<main class="md:ml-64 min-h-screen flex flex-col">
<!-- TopNavBar (Shared Component) -->
<header class="flex justify-between items-center px-gutter w-full sticky top-0 z-40 bg-surface border-b border-outline-variant shadow-sm h-16">
<div class="flex items-center space-x-4">
<span class="material-symbols-outlined md:hidden cursor-pointer">menu</span>
<div class="hidden md:flex items-center bg-surface-container px-3 py-1.5 rounded-full border border-outline-variant">
<span class="material-symbols-outlined text-on-surface-variant mr-2">search</span>
<input class="bg-transparent border-none focus:ring-0 text-body-sm w-48" placeholder="Search orders..." type="text"/>
</div>
</div>
<div class="flex items-center space-x-stack-md">
<button class="p-2 hover:bg-surface-container rounded-full transition-colors relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
</button>
<div class="flex items-center space-x-3 cursor-pointer p-1 hover:bg-surface-container rounded-lg transition-colors">
<img alt="Admin avatar" class="w-8 h-8 rounded-full object-cover" data-alt="A professional headshot of a middle-aged male administrator in a modern office setting. He is wearing a clean white shirt and has a friendly, authoritative expression. The lighting is bright and professional, following a high-trust corporate aesthetic with a soft-focus background of a digital management dashboard." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBpknz1LWWcggPuKjmGkRoGPSGOu48r3MsNlp0-AN2W1i4YPR6PKdiy9erNiCyW0MxYqmg-bx7oAVX6T7OQ4IWPFtDPBZyNikiAwAoehN0m3GsvH5O-qM00s8XmEm_TnYdOSvAoI-j1yb4QHNMcsPtk-f8kLlq81pOqHAmMKHmOv0WxBmrQ6fVGlanpxuHIsEIjjOmSKk3hkFjdO1zQFkSqhVSVAtzJmUTWJPo7dEtQnvsp22jbSPokmdMpv03OdFIzaLCFQS0ORxo"/>
<span class="hidden lg:block font-label-md text-label-md">Admin Profile</span>
</div>
</div>
</header>
<!-- Content Canvas -->
<div class="flex-1 p-gutter max-w-container-max mx-auto w-full">
<!-- Breadcrumbs -->
<nav class="flex items-center space-x-2 text-on-surface-variant font-label-sm text-label-sm mb-stack-lg">
<a class="hover:text-primary transition-colors" href="#">Admin</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<a class="hover:text-primary transition-colors" href="#">Pesanan</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface font-bold">Update Status</span>
</nav>
<div class="flex flex-col lg:flex-row gap-gutter">
<!-- Main Form Section (Bento Style) -->
<div class="lg:w-2/3 space-y-gutter">
<div class="glass-panel rounded-xl p-stack-lg shadow-sm">
<div class="flex items-center space-x-3 mb-6">
<div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center text-on-primary-container">
<span class="material-symbols-outlined">edit_square</span>
</div>
<h2 class="font-headline-md text-headline-md">Update Order Status</h2>
</div>
<form class="space-y-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Payment Status -->
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface">Payment Status</label>
<div class="relative">
<select class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 appearance-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-body-md">
<option value="unpaid">Unpaid</option>
<option selected="" value="paid">Paid</option>
<option value="refunded">Refunded</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-on-surface-variant">expand_more</span>
</div>
</div>
<!-- Shipping Status -->
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface">Shipping Status</label>
<div class="relative">
<select class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 appearance-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-body-md">
<option selected="" value="processing">Processing</option>
<option value="shipped">Shipped</option>
<option value="delivered">Delivered</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-3 pointer-events-none text-on-surface-variant">expand_more</span>
</div>
</div>
</div>
<!-- Tracking Number -->
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface">Tracking Number / AWB</label>
<input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 focus:border-primary focus:ring-1 focus:ring-primary transition-all text-body-md" placeholder="e.g. JNE123456789" type="text"/>
</div>
<!-- Order Notes -->
<div class="space-y-2">
<label class="block font-label-md text-label-md text-on-surface">Internal Order Notes</label>
<textarea class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 focus:border-primary focus:ring-1 focus:ring-primary transition-all text-body-md resize-none" placeholder="Add any internal updates or customer instructions here..." rows="4"></textarea>
</div>
<div class="flex flex-col sm:flex-row gap-3 pt-4">
<button class="flex-1 bg-secondary-container text-on-secondary-container font-bold py-3 px-6 rounded-lg hover:brightness-105 active:scale-[0.98] transition-all flex items-center justify-center" type="submit">
<span class="material-symbols-outlined mr-2">save</span>
                                    Save Status Changes
                                </button>
<button class="px-6 py-3 border border-outline text-on-surface font-bold rounded-lg hover:bg-surface-container transition-colors" type="button">
                                    Cancel
                                </button>
</div>
</form>
</div>
<!-- Timeline / Recent Activity (Asymmetric Detail) -->
<div class="glass-panel rounded-xl p-stack-lg shadow-sm border-l-4 border-l-primary">
<h3 class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant mb-4">Order History</h3>
<div class="space-y-6">
<div class="flex gap-4">
<div class="flex flex-col items-center">
<div class="w-2 h-2 rounded-full bg-primary mt-2"></div>
<div class="w-0.5 h-full bg-outline-variant"></div>
</div>
<div class="pb-2">
<p class="font-label-md text-label-md">Status updated to 'Paid'</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Oct 12, 2023 - 10:45 AM by Admin</p>
</div>
</div>
<div class="flex gap-4">
<div class="flex flex-col items-center">
<div class="w-2 h-2 rounded-full bg-outline-variant mt-2"></div>
<div class="w-0.5 h-full bg-outline-variant"></div>
</div>
<div class="pb-2">
<p class="font-label-md text-label-md">Order Created</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Oct 12, 2023 - 09:30 AM by System</p>
</div>
</div>
</div>
</div>
</div>
<!-- Context Sidebar -->
<div class="lg:w-1/3 space-y-gutter">
<div class="glass-panel rounded-xl p-stack-lg shadow-sm sticky top-24">
<h3 class="font-headline-md text-headline-md mb-6">Order Context</h3>
<div class="space-y-stack-lg">
<div class="flex justify-between items-center pb-stack-md border-b border-outline-variant">
<span class="text-on-surface-variant font-label-md text-label-md">Order ID</span>
<span class="font-bold text-primary">#ORD-2023-8842</span>
</div>
<div>
<span class="text-on-surface-variant font-label-sm text-label-sm uppercase">Customer</span>
<div class="flex items-center mt-2">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed flex items-center justify-center mr-3 font-bold text-on-tertiary-fixed">
                                        JD
                                    </div>
<div>
<p class="font-label-md text-label-md">Jane Doe</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">jane.doe@example.com</p>
</div>
</div>
</div>
<div class="space-y-stack-sm">
<span class="text-on-surface-variant font-label-sm text-label-sm uppercase">Summary</span>
<div class="flex justify-between font-body-md text-body-md">
<span>Subtotal (5 items)</span>
<span>Rp 245.000</span>
</div>
<div class="flex justify-between font-body-md text-body-md">
<span>Shipping Fee</span>
<span>Rp 15.000</span>
</div>
<div class="flex justify-between font-headline-md text-headline-md pt-stack-md text-primary">
<span>Total Amount</span>
<span>Rp 260.000</span>
</div>
</div>
<div class="bg-surface-container rounded-lg p-stack-md">
<span class="flex items-center font-label-md text-label-md text-on-surface-variant mb-2">
<span class="material-symbols-outlined text-[18px] mr-2">location_on</span>
                                    Shipping Address
                                </span>
<p class="font-body-sm text-body-sm leading-relaxed">
                                    Jl. Merdeka No. 45, Kebayoran Baru,<br/>
                                    Jakarta Selatan, DKI Jakarta 12110<br/>
                                    (+62) 812-3456-7890
                                </p>
</div>
<button class="w-full flex items-center justify-center font-label-md text-label-md text-primary border border-primary-container py-3 rounded-lg hover:bg-primary-container/10 transition-colors">
<span class="material-symbols-outlined mr-2">visibility</span>
                                View Full Order Details
                            </button>
</div>
</div>
</div>
</div>
</div>
</main>
<!-- Success Notification (Micro-interaction mockup) -->
<div class="fixed bottom-8 right-8 bg-inverse-surface text-inverse-on-surface px-6 py-4 rounded-xl shadow-xl flex items-center space-x-3 translate-y-24 opacity-0 transition-all duration-500 pointer-events-none z-50" id="toast">
<span class="material-symbols-outlined text-primary-fixed-dim">check_circle</span>
<span class="font-label-md text-label-md">Status updated successfully</span>
</div>
<script>
        // Simple micro-interaction for the "Save" button
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const toast = document.getElementById('toast');
            toast.classList.remove('translate-y-24', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
            
            setTimeout(() => {
                toast.classList.add('translate-y-24', 'opacity-0');
                toast.classList.remove('translate-y-0', 'opacity-100');
            }, 3000);
        });

        // Hover lift effect for panels
        document.querySelectorAll('.glass-panel').forEach(panel => {
            panel.addEventListener('mouseenter', () => {
                panel.style.transform = 'translateY(-4px)';
                panel.style.boxShadow = '0 12px 24px rgba(0,0,0,0.08)';
                panel.style.transition = 'all 0.3s ease';
            });
            panel.addEventListener('mouseleave', () => {
                panel.style.transform = 'translateY(0)';
                panel.style.boxShadow = '0 4px 12px rgba(0,0,0,0.05)';
            });
        });
    </script>
</body></html>