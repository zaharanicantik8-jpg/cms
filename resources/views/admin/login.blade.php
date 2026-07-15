<!DOCTYPE html>
<html class="light" lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Admin Login - Toko Sembako Jan Elon</title>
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
                          "outline": "#72796e",
                          "primary": "#154212",
                          "secondary-fixed-dim": "#e9c400",
                          "on-tertiary": "#ffffff",
                          "surface-container-low": "#f4f4f0",
                          "tertiary-fixed": "#e0e3e0",
                          "surface-container": "#eeeeea",
                          "primary-fixed-dim": "#a1d494",
                          "surface-tint": "#3b6934",
                          "on-tertiary-fixed-variant": "#444846",
                          "on-secondary-container": "#6e5c00",
                          "tertiary": "#363a38",
                          "secondary-container": "#fcd400",
                          "on-secondary-fixed": "#221b00",
                          "secondary-fixed": "#ffe16d",
                          "inverse-on-surface": "#f1f1ed",
                          "on-primary-fixed": "#002201",
                          "secondary": "#705d00",
                          "surface-dim": "#dadad7",
                          "inverse-surface": "#2f312f",
                          "on-surface-variant": "#42493e",
                          "on-surface": "#1a1c1a",
                          "on-secondary-fixed-variant": "#544600",
                          "error-container": "#ffdad6",
                          "on-error-container": "#93000a",
                          "surface-container-lowest": "#ffffff",
                          "outline-variant": "#c2c9bb",
                          "background": "#faf9f6",
                          "primary-container": "#2d5a27",
                          "tertiary-fixed-dim": "#c4c7c5",
                          "primary-fixed": "#bcf0ae",
                          "tertiary-container": "#4d514f",
                          "inverse-primary": "#a1d494",
                          "surface": "#faf9f6",
                          "on-error": "#ffffff",
                          "error": "#ba1a1a",
                          "on-background": "#1a1c1a",
                          "on-primary-container": "#9dd090",
                          "surface-container-highest": "#e2e3df",
                          "on-primary-fixed-variant": "#23501e",
                          "on-primary": "#ffffff",
                          "surface-variant": "#e2e3df",
                          "surface-container-high": "#e8e8e5",
                          "on-tertiary-fixed": "#181c1b",
                          "on-tertiary-container": "#c0c3c1",
                          "on-secondary": "#ffffff",
                          "surface-bright": "#faf9f6"
                  },
                  "borderRadius": {
                          "DEFAULT": "0.25rem",
                          "lg": "0.5rem",
                          "xl": "0.75rem",
                          "full": "9999px"
                  },
                  "spacing": {
                          "stack-lg": "32px",
                          "margin-mobile": "16px",
                          "stack-md": "16px",
                          "gutter": "24px",
                          "base": "4px",
                          "stack-sm": "8px",
                          "container-max": "1280px"
                  },
                  "fontFamily": {
                          "label-sm": ["Inter"],
                          "headline-xl": ["Inter"],
                          "headline-lg-mobile": ["Inter"],
                          "headline-lg": ["Inter"],
                          "body-sm": ["Inter"],
                          "headline-md": ["Inter"],
                          "body-lg": ["Inter"],
                          "body-md": ["Inter"],
                          "label-md": ["Inter"]
                  },
                  "fontSize": {
                          "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}],
                          "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                          "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "700"}],
                          "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                          "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                          "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                          "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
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
            .login-card {
            backdrop-filter: blur(8px);
            box-shadow: 0px 4px 12px rgba(0,0,0,0.05);
            }
        </style>
    </head>
    <body class="bg-surface font-body-md text-on-surface min-h-screen flex flex-col relative overflow-hidden">
        <!-- Atmospheric Background -->
        <div class="absolute inset-0 z-0">
            <div class="w-full h-full object-cover opacity-15 grayscale-[20%] scale-105" data-alt="A sophisticated, high-end close-up of fresh organic produce, including crisp green leaves and vibrant yellow grains, shot with a shallow depth of field. The lighting is soft and natural, creating a clean, bright light-mode aesthetic that feels fresh and reliable. The color palette focuses on deep forest greens and golden harvest yellows, maintaining a professional and tactile grocery-management atmosphere." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDbNTsqjq8CZAnzOtz1IhF39G6DXVEqQ7Tn5FwnFpoiHBIYJ-B2aLJ472Ri3wAGVp2FRfCQ8ioekpyRx9-S1DjwEXiLbcbyrGYocb6Atj5WLoEJjDs_OVLgWNPlRn0ajTLtvHPXIOKlcaNbfDYNfhg2SVXvP4SRioiCB0qvkMb2tF5L4G140Qll94fVMhXa_23no5v1xC-vXIDrS6bwpruNljN4JWLHacVjvIkuCRWaGp_UM5ZrgM_4Nafi6BsHIyocm03jiTIBdwY')"></div>
            <div class="absolute inset-0 bg-gradient-to-tr from-surface via-transparent to-surface-container-high opacity-80"></div>
        </div>
        <!-- Main Content Canvas -->
        <main class="flex-grow flex items-center justify-center p-margin-mobile relative z-10">
            <div class="w-full max-w-[440px] flex flex-col items-center">
                <!-- Brand Identity -->
                <div class="mb-stack-lg text-center">
                    <div class="flex items-center justify-center mb-stack-sm gap-2">
                        <span class="material-symbols-outlined text-primary text-[40px]" data-icon="local_mall">local_mall</span>
                        <h1 class="font-headline-md text-headline-md font-bold text-primary tracking-tight">Toko Sembako Jan Elon</h1>
                    </div>
                </div>
                <!-- Login Card -->
                <div class="login-card w-full bg-surface-container-lowest border border-outline-variant p-gutter rounded-xl">
                    <header class="mb-stack-lg">
                        <h2 class="font-headline-lg text-headline-lg text-on-surface mb-base">Admin Login</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Please enter your credentials to access the management portal.</p>
                    </header>
                    <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-stack-md" id="loginForm">
                        <!-- Username Field -->
                        <div class="flex flex-col gap-base">
                            <label class="font-label-md text-label-md text-on-surface" for="username">Username or Email</label>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors" data-icon="person">person</span>
                                <input class="w-full h-12 pl-10 pr-4 bg-surface border border-outline-variant rounded-lg font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="username" name="username" placeholder="admin@janelon.com" required="" type="text"/>
                            </div>
                        </div>
                        <!-- Password Field -->
                        <div class="flex flex-col gap-base">
                            <label class="font-label-md text-label-md text-on-surface" for="password">Password</label>
                            <div class="relative group">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors" data-icon="lock">lock</span>
                                <input class="w-full h-12 pl-10 pr-12 bg-surface border border-outline-variant rounded-lg font-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" id="password" name="password" placeholder="••••••••" required="" type="password"/>
                                <button class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer" onclick="togglePassword()" type="button">
                                <span class="material-symbols-outlined" data-icon="visibility" id="eyeIcon">visibility</span>
                                </button>
                            </div>
                        </div>
                        <!-- Utilities -->
                        <div class="flex items-center justify-between pt-base">
                            <label class="flex items-center gap-2 cursor-pointer group">
                            <input class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary transition-all" type="checkbox"/>
                            <span class="font-label-sm text-label-sm text-on-surface-variant group-hover:text-on-surface transition-colors">Remember Me</span>
                            </label>
                            <a class="font-label-sm text-label-sm text-primary hover:text-primary-container font-semibold transition-colors" href="#">Forgot Password?</a>
                        </div>
                        <!-- CTA -->
                        <button class="w-full h-14 bg-secondary-container text-on-secondary-container font-headline-md text-headline-md font-bold rounded-lg flex items-center justify-center gap-2 hover:brightness-95 active:scale-[0.98] transition-all shadow-sm" type="submit">
                        <span>Sign In</span>
                        <span class="material-symbols-outlined" data-icon="login">login</span>
                        </button>
                    </form>
                    <!-- Security Note -->
                    <div class="mt-stack-lg pt-stack-md border-t border-outline-variant flex items-center justify-center gap-2 text-on-surface-variant opacity-60">
                        <span class="material-symbols-outlined text-[16px]" data-icon="verified_user">verified_user</span>
                        <span class="font-label-sm text-label-sm">Secure AES-256 Encrypted Connection</span>
                    </div>
                </div>
                <!-- Footer -->
                <footer class="mt-stack-lg text-center space-y-base">
                    <p class="font-label-sm text-label-sm text-on-surface-variant opacity-80">© 2024 Toko Sembako Jan Elon. All rights reserved.</p>
                    <div class="flex items-center justify-center gap-2">
                        <span class="px-2 py-0.5 bg-surface-container border border-outline-variant rounded font-label-sm text-label-sm text-on-surface-variant">Version 2.1.0</span>
                    </div>
                </footer>
            </div>
        </main>
        <!-- Interactive Micro-scripts -->
        <script>
            function togglePassword() {
                const input = document.getElementById('password');
                const icon = document.getElementById('eyeIcon');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.textContent = 'visibility_off';
                } else {
                    input.type = 'password';
                    icon.textContent = 'visibility';
                }
            }
            
            document.getElementById('loginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                const originalContent = btn.innerHTML;
                
                // Interaction Feedback
                btn.disabled = true;
                btn.innerHTML = `<span class="material-symbols-outlined animate-spin" data-icon="progress_activity">progress_activity</span> Authenticating...`;
                
                setTimeout(() => {
                    // Simulate success/redirect
                    btn.classList.add('bg-primary', 'text-white');
                    btn.innerHTML = `<span class="material-symbols-outlined" data-icon="check_circle">check_circle</span> Welcome Back`;
                }, 1200);
            });
        </script>
    </body>
</html>