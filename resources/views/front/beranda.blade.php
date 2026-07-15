@extends('front.layout.layout')
@section('content')
<main>
            <!-- Hero Carousel Section -->
            <section class="relative overflow-hidden w-full max-w-container-max mx-auto px-4 md:px-gutter mt-stack-md group">
                <div class="relative h-[300px] md:h-[500px] rounded-xl overflow-hidden shadow-sm" id="carousel">
                    <div class="carousel-track flex h-full w-[300%]" id="carouselTrack">
                        <!-- Slide 1 -->
                        <div class="w-full h-full relative flex-shrink-0">
                            <div class="absolute inset-0 bg-black/30 z-10"></div>
                            <div class="w-full h-full bg-contain bg-center bg-no-repeat" data-alt="A cinematic high-angle shot of a rustic wooden table filled with bags of premium rice, bottles of cooking oil, and sacks of sugar. Warm morning sunlight streams through a nearby window, casting a golden glow on the fresh groceries. The atmosphere is reliable and bountiful, featuring a rich palette of harvest greens and deep earthy tones." 
                            style="background-image: url('https://i.pinimg.com/736x/1c/2f/ca/1c2fcaf2d6216f9c4fab85167c587fed.jpg')"></div>
                            <div class="absolute inset-0 z-20 flex flex-col justify-center px-12 md:px-24 text-white">
                                <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-md font-label-md w-fit mb-4">Promo Terbatas</span>
                                <h1 class="font-headline-xl text-[32px] md:text-headline-xl mb-4">Diskon Sembako Mingguan</h1>
                                <p class="font-body-lg text-body-lg mb-8 max-w-xl">Dapatkan paket beras dan minyak dengan harga spesial hanya minggu ini. Hemat hingga 30%!</p>
                                <button class="bg-secondary-container text-on-secondary-container px-8 py-3 rounded-lg font-bold w-fit hover:brightness-110 transition-all active:scale-95">Belanja Sekarang</button>
                            </div>
                        </div>
                        <!-- Slide 2 -->
                        <div class="w-full h-full relative flex-shrink-0">
                            <div class="absolute inset-0 bg-black/40 z-10"></div>
                            <div class="w-full h-full bg-contain bg-center bg-no-repeat" data-alt="A clean, professional studio shot of a delivery person in a smart green uniform holding a neatly packed brown paper bag filled with fresh groceries. The background is a soft, minimalist grey, emphasizing speed and efficiency. The lighting is high-key and bright, evoking trust and professional service for a modern grocery delivery brand." 
                            style="background-image: url('https://i.pinimg.com/736x/1c/2f/ca/1c2fcaf2d6216f9c4fab85167c587fed.jpg')"></div>
                            <div class="absolute inset-0 z-20 flex flex-col justify-center px-12 md:px-24 text-white text-center items-center">
                                <h1 class="font-headline-xl text-[32px] md:text-headline-xl mb-4">Gratis Ongkir Seluruh Kota</h1>
                                <p class="font-body-lg text-body-lg mb-8 max-w-xl">Tanpa minimum pembelian untuk pelanggan baru. Pesan sekarang, sampai dalam 1 jam!</p>
                                <button class="bg-secondary-container text-on-secondary-container px-8 py-3 rounded-lg font-bold w-fit hover:brightness-110 transition-all active:scale-95">Gunakan Voucher</button>
                            </div>
                        </div>
                        <!-- Slide 3 -->
                        <div class="w-full h-full relative flex-shrink-0">
                            <div class="absolute inset-0 bg-black/20 z-10"></div>
                            <div class="w-full h-full bg-contain bg-center bg-no-repeat" data-alt="A vibrant and colorful top-down flat lay of diverse kitchen spices, grains, and fresh ingredients. Red chilies, golden turmeric, white sea salt, and dark peppercorns are arranged artistically on a clean white marble surface. The lighting is sharp and professional, highlighting the freshness and high quality of the sembako products." 
                            style="background-image: url('https://i.pinimg.com/736x/1c/2f/ca/1c2fcaf2d6216f9c4fab85167c587fed.jpg')"></div>
                            <div class="absolute inset-0 z-20 flex flex-col justify-end p-12 md:p-24 text-white">
                                <h1 class="font-headline-xl text-[32px] md:text-headline-xl mb-4">Kualitas Terjamin 100%</h1>
                                <p class="font-body-lg text-body-lg mb-8">Hanya produk pilihan untuk dapur keluarga Anda.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Controls -->
                    <button class="absolute left-4 top-1/2 -translate-y-1/2 z-30 bg-white/20 hover:bg-white/40 p-2 rounded-full backdrop-blur-md transition-all opacity-0 group-hover:opacity-100" onclick="moveCarousel(-1)">
                    <span class="material-symbols-outlined text-white">chevron_left</span>
                    </button>
                    <button class="absolute right-4 top-1/2 -translate-y-1/2 z-30 bg-white/20 hover:bg-white/40 p-2 rounded-full backdrop-blur-md transition-all opacity-0 group-hover:opacity-100" onclick="moveCarousel(1)">
                    <span class="material-symbols-outlined text-white">chevron_right</span>
                    </button>
                    <!-- Dots -->
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-30 flex gap-2" id="carouselDots">
                        <button class="w-3 h-3 rounded-full bg-white transition-all scale-125" onclick="goToSlide(0)"></button>
                        <button class="w-3 h-3 rounded-full bg-white/50 transition-all" onclick="goToSlide(1)"></button>
                        <button class="w-3 h-3 rounded-full bg-white/50 transition-all" onclick="goToSlide(2)"></button>
                    </div>
                </div>
            </section>
            <!-- Feature Highlights -->
            <section class="max-w-container-max mx-auto px-4 md:px-gutter py-stack-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-center gap-4 p-6 bg-surface-container-low rounded-xl border border-outline-variant">
                        <div class="bg-primary-container p-3 rounded-full text-on-primary-container flex items-center justify-center">
                            <span class="material-symbols-outlined">bolt</span>
                        </div>
                        <div>
                            <h3 class="font-label-md text-label-md text-primary">Pesan Cepat</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Hanya beberapa klik, pesanan diproses.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-6 bg-surface-container-low rounded-xl border border-outline-variant">
                        <div class="bg-primary-container p-3 rounded-full text-on-primary-container flex items-center justify-center">
                            <span class="material-symbols-outlined">verified</span>
                        </div>
                        <div>
                            <h3 class="font-label-md text-label-md text-primary">Kualitas Terjamin</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Produk segar dan masa kadaluarsa lama.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-6 bg-surface-container-low rounded-xl border border-outline-variant">
                        <div class="bg-primary-container p-3 rounded-full text-on-primary-container flex items-center justify-center">
                            <span class="material-symbols-outlined">local_shipping</span>
                        </div>
                        <div>
                            <h3 class="font-label-md text-label-md text-primary">Pengiriman Aman</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">Kurir profesional menjaga integritas paket.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Categories Section -->
            <section class="max-w-container-max mx-auto px-4 md:px-gutter pb-stack-lg">
                <div class="flex justify-between items-end mb-6">
                    <h2 class="font-headline-md text-headline-md">Kategori Populer</h2>
                    <a class="text-primary font-label-md text-label-md hover:underline" href="#">Lihat Semua</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a class="group relative aspect-[4/3] rounded-xl overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="A detailed closeup of different types of rice and grains in burlap sacks. Texture is rich with grains of white, brown, and red rice clearly visible. The lighting is bright and clean, emphasizing purity and high-quality staples for a professional grocery store." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDeAO1G-GHCGLH-XYmcV8WLlINYwnPyvX-ewG9pFGTSI96qHTIks7mX4BoyxtGcqaufajsNN2dFFfS32UluQC9_kxfESgUYNDpRvciaMtNcXIycMHTSLt4fO5-WRdu6iV8KNCm00-XFvO6w4RBIM5MeT-OkoP32520vxUvmMyLAveRvFEQ2F_Fxwuj3rmER5UN8x9MzJgjgUiTMjkGXwnUdhhhlCqBV_tsFP_y6AbWqMoNVnr3uRfUd-55GYcW3XEWLb5cg4b8BNBE')"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-4">
                            <span class="text-white font-label-md text-label-md">Beras &amp; Gandum</span>
                        </div>
                    </a>
                    <a class="group relative aspect-[4/3] rounded-xl overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="A clean, bright shot of golden cooking oil in a sleek glass bottle alongside a block of fresh yellow butter on a ceramic plate. Soft, natural lighting creates a fresh and appetizing atmosphere. The style is modern and professional, focusing on household kitchen essentials." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCLeIk4LNI292dCiBWLf8PCj4-0trrb3hYYp2PEcA2uYKsyCpZnfbqAZUqVnNu3bTMAkHIIlTMRd-DDkYXnsH1lIm1rsAoHDovzdcrwr5QIe1uaEEEAsXVxJpyebVYCNZt4l7ZbA_Xy3jUS1n5Q6yqXD2XFt-ttilqE1rjEsIshE0frbL8gZNWWDmLy8YgoTQuh4Mogv4gEYoN9HiHgMzT_va3QL9cdyviUhBZyb-gbvFl528ieIgMW5upjJIjbAu6LsuVeD1YYXEY')"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-4">
                            <span class="text-white font-label-md text-label-md">Minyak &amp; Lemak</span>
                        </div>
                    </a>
                    <a class="group relative aspect-[4/3] rounded-xl overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="Close-up of vibrant cooking spices including garlic bulbs, red onions, and bird's eye chilies. The ingredients look crisp and high-quality, presented on a dark wooden cutting board. The lighting is focused and warm, suggesting traditional Indonesian kitchen heritage and freshness." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCJ9kXqNF3MDlER0uAjsEv1dGttUk5woJeVK02sE3nyLJbnVrslsqdLM7oe4oaR_muVTNL74PnNLa8DohhU7YX_-9ZOE1IAmK09-XU0GAzXgtHwsPNV7cbqUx1vBiN47Y69F6kGrfSXUCjMWbINYaVlvTP4g4JpwZTUoQghLKWcUBS7FvIcKnzbQvciyW3mA5Uf6sV_6OGYxU58MQ2D7L_6d9JgxHomsfcmBvPsf-x4Cad6XOVoyaBVNmt_kwQw-7i2HhJkV8P5W3Q')"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-4">
                            <span class="text-white font-label-md text-label-md">Bumbu Dapur</span>
                        </div>
                    </a>
                    <a class="group relative aspect-[4/3] rounded-xl overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110" data-alt="A minimalist and hygienic display of personal care products including soap bars, shampoo bottles, and soft white towels. The colors are muted pastels and whites, evoking a sense of cleanliness and freshness. High-key lighting creates a professional retail aesthetic." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDZGKOaOtptM2_dx4Iwk1IxWbJGTvPXYJLWCh_7PHyUwee2Xf4eiyKmjphC6DljTY-LHZhs35gA2q2ASIVq0Z3YeKnHVzX1t6j0IDKq35Bh7HqxVwI0TthkebO7KGDMGcgPTQoCJVE6tfURAc1meu15_6YidbSQfiFZAP5pDilAnbgvgeDWjOgl7mfrmKpMuq4oYpC3K9quNqvcBSwFFuX-OW9dcQFDrOqQJqPoNTKG5fLvueE1I2-bAbSlWJkhnR32JMexETflmaE')"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-4">
                            <span class="text-white font-label-md text-label-md">Kebutuhan Mandi</span>
                        </div>
                    </a>
                </div>
            </section>
            <!-- Product Catalog -->
            <section class="max-w-container-max mx-auto px-4 md:px-gutter pb-stack-lg">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h2 class="font-headline-md text-headline-md mb-2">Produk Terlaris</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Pilihan utama pelanggan setia Toko Jan Elon</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="p-2 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors"><span class="material-symbols-outlined">filter_list</span></button>
                        <button class="p-2 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors"><span class="material-symbols-outlined">sort</span></button>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
                    <!-- Product Card 1 -->
                    <div class="product-card group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col transition-all duration-300">
                        <div class="relative aspect-square overflow-hidden bg-surface-container">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="High-quality professional studio product photography of a 5kg bag of premium long-grain white rice. The packaging is clean and modern. The lighting is bright and even, casting soft shadows to show depth. The image emphasizes cleanliness and staple grocery quality." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBImBiTVRae41QR8ID7CxNzR5ZsqU47WJlwi79Ecsk_vtW3i2t_izqvREq4on28N89KLye8ovy2nyr_C9sX4cDY87Ph8g5eMlYQ9yQ1HMIpZNhUlFphdacbAFHLROZRJ7xllb4CrsTXSpg0dpJfDFjYDNx2_Ebo4DGZopK_Nw_TxFBum-r6mGa8qBVbT7XP4Uo-HLp2OtaM5u6o53Y1wposmOSgi-S2InqbYDhIkgpo2ZZYsAT2T-j2qPdRtcbBw2z7ecy6BXXh_O8')"></div>
                            <span class="absolute top-2 left-2 bg-primary-container text-on-primary-container px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Terlaris</span>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-label-md text-label-md text-on-surface mb-1 truncate">Beras Premium Pandan Wangi 5kg</h3>
                            
                            <div class="flex items-center gap-1 mb-4">
                               
                                <span class="font-body-sm text-body-sm text-green-600">produk terlaris yang menjadi pilihan utama pelanggan berkat kualitas beras premium, aroma pandan yang harum, serta tekstur nasi yang pulen dan lezat untuk konsumsi sehari-hari.</span>
                            </div>
                
                        </div>
                    </div>
                    <!-- Product Card 2 -->
                    <div class="product-card group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col transition-all duration-300">
                        <div class="relative aspect-square overflow-hidden bg-surface-container">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Commercial photography of a 2-liter bottle of clear, golden yellow palm cooking oil. The bottle reflects soft studio lighting, appearing fresh and pure. The background is a clean, neutral kitchen setting. Professional grocery store product style." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDlEwEBaY3Ue7DEdP-dj7dqU37vCnxBAaKJ5YZ2AMCTN3xV_ua5IAGCl4aBoOb9VIkK78ehOW93kOdhFmOmtetmnpfh3vZ6kPsRTKlGXkYskcHOrj8ikVwNH8nAgtGxcE2PEoJ-g_WSk-03Vq-wxdvaKXut7D67noYWf_G86ff5w6Crz1czTVKV9kajoaBta6UfBR25dRfpNCq5hEUc-1kAVeJWoPmpO3n2MP7xp6gs9GpQ28cRjngdtIywTiK4iXxCtHtGIOn9Fuw')"></div>
                            
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-label-md text-label-md text-on-surface mb-1 truncate">Minyak Goreng Sawit 2L</h3>
                            <div class="flex flex-col mb-2">
        
                            </div>
                            <div class="flex items-center gap-1 mb-4">
                               
                                <span class="font-body-sm text-body-sm text-yellow-600">produk favorit pelanggan berkat kualitasnya yang baik, kemasan praktis, serta cocok digunakan untuk berbagai kebutuhan memasak sehari-hari di rumah maupun usaha kuliner.</span>
                            </div>
                            
                        </div>
                    </div>
                    <!-- Product Card 3 -->
                    <div class="product-card group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col transition-all duration-300">
                        <div class="relative aspect-square overflow-hidden bg-surface-container">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="A macro studio shot of refined white granulated sugar. The texture of the individual crystals is sharp and detailed. A wooden scoop sits next to the heap of sugar. Bright, high-contrast lighting emphasizes the pristine quality of the essential ingredient." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB_WSnLRNjxIbZ_KZdKBf_icT1wi6cAF3X3INyB9nUQmMiBEU78FsGZKU2EaP32ZsFaffI3ooMHUUCES_iOgM-qjmLlRRNB8_BNJM00oHU8M9Oxiy5UugmCaAs9mdD26-Dw4ukiBXoOLL4DTHpSq_PMThBEEWY8N0g7qJVbIsA0gcPZ6ELC_2wSqLJtLKwkYCNgSCjNiPhHGlcoxvdEVqu-XWb813hTFEiWRYoNhB6SRUZhW_yjy46fAsEYM7I5Yj7RP-WzVZJNmwM')"></div>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-label-md text-label-md text-on-surface mb-1 truncate">Gula Pasir Putih 1kg</h3>
                           
                            <div class="flex items-center gap-1 mb-4">
                               
                                <span class="font-body-sm text-body-sm text-green-600">gula berkualitas, bersih, dan cocok untuk kebutuhan sehari-hari.</span>
                            </div>
                           
                        </div>
                    </div>
                    <!-- Product Card 4 -->
                    <div class="product-card group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col transition-all duration-300">
                        <div class="relative aspect-square overflow-hidden bg-surface-container">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Professional retail shot of a 1kg package of refined sea salt next to a bunch of fresh garlic. The packaging is minimalist and clean. Lighting is bright, airy, and professional, characteristic of a high-trust digital marketplace for household essentials." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD7awdGtxE1ZJcDYiZOobDqH63nertzo-51btGt4pPjHh43YwqBeyBFOy_ZpsWgSUtxlCLS1fIbh7R__96yvJheG6jIaekUMzEL8sxSaEgoygtLjMDOuDynloRlojUwFbPWqU9LQaH_PMrGVybloaiLKlxRyO_r6qsOEvMd-ZP3j5AQ-gEvC2nNE2ouANy0yK2JeTv6aLIaGlvmGkydngds7SnytW1GEfIqA-3M8IIVdp4vZ-nN-IVleMj_sOa5kQNC1n7l-MIz2F0')"></div>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-label-md text-label-md text-on-surface mb-1 truncate">Garam Meja Beryodium 500g</h3>
                            
                            <div class="flex items-center gap-1 mb-4">
                               
                                <span class="font-body-sm text-body-sm text-green-600">Garam beryodium berkualitas untuk melengkapi cita rasa masakan.</span>
                            </div>
                           
                        </div>
                    </div>
                    <!-- Repeat Product Card (Bento Style Variation) -->
                    <div class="product-card group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col transition-all duration-300">
                        <div class="relative aspect-square overflow-hidden bg-surface-container">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="A tray of fresh brown organic eggs nestled in a traditional cardboard carton. The lighting is warm and rustic yet professional, highlighting the fresh and healthy quality of the eggs. The scene is presented on a clean white countertop." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA0fFacDiSmDSHmEPgsHCQ3k3glCfJE60G6X9RuBGnmsYi3UMMl9hrkpDh2iFbHi5hgy-GfcctMB3mSGk-vjckRT3XOVLpqOcsR7c-atIBwb0KzZaiE_0C9WRtwCAwsJMeIXjmZHympMZna4f9F4DaxrXsDU0aTGDn9YCuC6wEf__BdYLncZgPUHTPRaU3xtKINJfTh7OUtzszO2vzIdxtB3pmxUw4OodCWA1FxW9evofrZ2lUZv3sRO5z2lXeLPKhOiGtMS6D-7VM')"></div>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-label-md text-label-md text-on-surface mb-1 truncate">Telur Ayam Negeri 1kg (Isi 16)</h3>
                            
                            <div class="flex items-center gap-1 mb-4">
                                
                                <span class="font-body-sm text-body-sm text-green-600">Telur ayam segar dengan kualitas terjamin untuk berbagai hidangan.</span>
                            </div>
                           
                        </div>
                    </div>
                    <div class="product-card group bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden flex flex-col transition-all duration-300">
                        <div class="relative aspect-square overflow-hidden bg-surface-container">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Studio shot of premium wheat flour in a clean 1kg paper bag. A small dusting of flour on the table creates an artistic yet professional touch. The lighting is bright and neutral, highlighting the smooth texture of the product." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAulVFauVUIE9blLX6YRIkf5xVEPIyc8Z8zQS2cTWfPamODFzY5TLoYYAf8yrBuCbs8W9n020QKtWgqu2Ya5wrioBDY-ACwmeXaRzcH8e4fOINqmNZvyQeZMdxQrWMBEz_O4xBFgCbWI0BnENp3u0nSRFAHiLAiWP3fRn70pE-mLOUjSSUQPG9RQvFFu4CxIknV7wUyHPwgk0hQmyw4QQWTjz-AzOGZTasq_GwjPqU5XEiBueQef4RppqT1yWD2644RsRz_DvVjBEc')"></div>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-label-md text-label-md text-on-surface mb-1 truncate">Tepung Terigu Serbaguna 1kg</h3>
                            
                            <div class="flex items-center gap-1 mb-4">
                                
                                <span class="font-body-sm text-body-sm text-green-600">Tepung terigu halus dengan kualitas terbaik untuk hasil maksimal.</span>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="mt-stack-lg flex justify-center">
                    <button class="px-8 py-3 border-2 border-primary text-primary rounded-full font-bold font-label-md hover:bg-primary-container hover:text-white transition-all">Lihat Semua Produk</button>
                </div>
            </section>
        </main>
        @endsection