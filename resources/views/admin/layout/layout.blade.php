<!DOCTYPE html>
<html class="light" lang="id">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Pengaturan - Toko Sembako Admin</title>
        @include('admin.layout.scripts')
        @include('admin.layout.styles')
    </head>
    <body class="bg-background text-on-surface">
        <!-- SideNavBar Shell -->
        @include('admin.layout.sidenavbar')
        <!-- Main Content Area -->
         
        @yield('content')
        <!-- Micro-interaction Scripts -->
        <script>
            // Simple animation for numbers or highlights if needed
            document.querySelectorAll('.hover\\:shadow-md').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-4px)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });
            
            // Search highlight mock interaction
            const searchInput = document.querySelector('input[type="text"]');
            searchInput.addEventListener('focus', () => {
                searchInput.parentElement.classList.add('ring-2', 'ring-primary/20');
            });
            searchInput.addEventListener('blur', () => {
                searchInput.parentElement.classList.remove('ring-2', 'ring-primary/20');
            });
        </script>
    </body>
</html>