<!DOCTYPE html>
<html class="light" lang="id">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Toko Sembako Jan Elon | Keperluan Dapur Lengkap</title>
        
       @include('front.layout.scripts')
        @include('front.layout.styles')
    </head>
    <body class="bg-surface text-on-surface">
        <!-- Top Navigation Bar -->
       
        @include('front.layout.header')

        @if(session('success'))
    <div class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
@endif
        @yield('content')
        <!-- Footer -->
        @include('front.layout.footer')
        <script>
            let currentSlide = 0;
            const totalSlides = 3;
            const track = document.getElementById('carouselTrack');
            const dots = document.getElementById('carouselDots').children;
            
            function updateCarousel() {
                track.style.transform = `translateX(-${currentSlide * (100 / totalSlides)}%)`;
                
                // Update dots
                Array.from(dots).forEach((dot, idx) => {
                    if (idx === currentSlide) {
                        dot.classList.add('scale-125', 'bg-white');
                        dot.classList.remove('bg-white/50');
                    } else {
                        dot.classList.remove('scale-125', 'bg-white');
                        dot.classList.add('bg-white/50');
                    }
                });
            }
            
            function moveCarousel(direction) {
                currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
                updateCarousel();
            }
            
            function goToSlide(slideIndex) {
                currentSlide = slideIndex;
                updateCarousel();
            }
            
            // Auto play
            let autoPlayInterval = setInterval(() => moveCarousel(1), 5000);
            
            // Pause auto play on hover
            const carouselEl = document.getElementById('carousel');
            carouselEl.addEventListener('mouseenter', () => clearInterval(autoPlayInterval));
            carouselEl.addEventListener('mouseleave', () => {
                autoPlayInterval = setInterval(() => moveCarousel(1), 5000);
            });
        </script>
    </body>
</html>