 @extends('front.layout.layout')
@section('content')
 <main class="max-w-container-max mx-auto px-gutter py-stack-lg min-h-screen">
            <!-- Breadcrumb -->
            <nav class="mb-stack-md flex items-center gap-base text-label-md font-label-md text-on-surface-variant">
                <a class="hover:text-primary" href="#">Beranda</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <a class="hover:text-primary" href="#">Pesanan Saya</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface">Detail Transaksi</span>
            </nav>
            <!-- Transaction Header -->
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-stack-md mb-stack-lg">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-on-surface mb-base">#ELON-20240512</h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Dipesan pada 12 Mei 2024, 14:30 WIB</p>
                </div>
                <div class="flex items-center">
                    <span class="bg-secondary-container text-on-secondary-container px-stack-md py-base rounded-full font-label-md text-label-md flex items-center gap-base">
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">pending_actions</span>
                    Menunggu Pembayaran
                    </span>
                </div>
            </header>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <!-- Main Content Area -->
                <div class="lg:col-span-2 space-y-gutter">
                    <!-- Shipping & Payment Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <div class="bg-surface-container-lowest p-stack-md rounded-xl transaction-card">
                            <div class="flex items-center gap-base mb-stack-sm text-primary">
                                <span class="material-symbols-outlined">local_shipping</span>
                                <h3 class="font-label-md text-label-md">Alamat Pengiriman</h3>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface font-semibold">Jan Elon</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-base">
                                Jl. Kemakmuran No. 45, Kebayoran Baru<br/>
                                Jakarta Selatan, DKI Jakarta 12110<br/>
                                Telepon: +62 812-3456-7890
                            </p>
                        </div>
                        <div class="bg-surface-container-lowest p-stack-md rounded-xl transaction-card">
                            <div class="flex items-center gap-base mb-stack-sm text-primary">
                                <span class="material-symbols-outlined">payments</span>
                                <h3 class="font-label-md text-label-md">Metode Pembayaran</h3>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface font-semibold">Transfer Bank (Manual)</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mt-base">
                                Bank Central Asia (BCA)<br/>
                                Verifikasi manual dalam 1x24 jam setelah konfirmasi.
                            </p>
                        </div>
                    </div>
                    <!-- Product List Table -->
                    <div class="bg-surface-container-lowest rounded-xl transaction-card overflow-hidden">
                        <div class="p-stack-md border-b border-outline-variant bg-surface-container-low">
                            <h3 class="font-label-md text-label-md text-on-surface">Daftar Produk</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low/50 text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">
                                    <tr>
                                        <th class="px-stack-md py-stack-sm">Produk</th>
                                        <th class="px-stack-md py-stack-sm text-center">Harga</th>
                                        <th class="px-stack-md py-stack-sm text-center">Jumlah</th>
                                        <th class="px-stack-md py-stack-sm text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr>
                                        <td class="px-stack-md py-stack-md">
                                            <div class="flex items-center gap-stack-md">
                                                <div class="w-16 h-16 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 border border-outline-variant">
                                                    <img class="w-full h-full object-cover" data-alt="A high-quality studio close-up shot of a 5kg bag of premium jasmine rice with a minimalist green label. The lighting is soft and natural, emphasizing the organic texture of the packaging. The background is a clean, neutral sage green that matches the fresh harvest professional branding of Jan Elon's store." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAHewFwCnp_SJOcm8c3zzO-bPvwEusHg15osZ6Ouo2kqWJzrTaePZEU7mQVSAHO44oKTgKWr4op6AYJ7xWsjduMAwr277SufPDYE4BX3gAvXaFOiQocEGxmMCC4YQLqWcFMx1qU-odF8bZMTeqsk5KjdMlvM2ru4mTNRrcZoTQLmHiFHMMdY6F5zlhW-y80RfOb0_ZUrVgKFLqQQVCvPOfhOJbV-FyfO5bnye2jj_P-EQ_GXxYRdPriovS-01R-rXLLBnrelOoYmVw"/>
                                                </div>
                                                <div>
                                                    <p class="font-body-md text-body-md font-semibold text-on-surface">Beras Premium Pandan Wangi 5kg</p>
                                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Kategori: Sembako Utama</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-stack-md py-stack-md text-center font-body-md text-body-md">Rp 75.000</td>
                                        <td class="px-stack-md py-stack-md text-center font-body-md text-body-md">2x</td>
                                        <td class="px-stack-md py-stack-md text-right font-body-md text-body-md font-bold text-primary">Rp 150.000</td>
                                    </tr>
                                    <tr>
                                        <td class="px-stack-md py-stack-md">
                                            <div class="flex items-center gap-stack-md">
                                                <div class="w-16 h-16 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 border border-outline-variant">
                                                    <img class="w-full h-full object-cover" data-alt="A professional commercial photograph of a 2-liter bottle of clear, high-quality cooking oil. The golden liquid catches the light beautifully, suggesting freshness and purity. Set against a bright, professional light-mode background with soft diffused shadows to highlight the bottle's ergonomic design and high-end label." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDm-QJyFjeweJe2wM5kQr8WQ-EMC3wrwUQ9xXDBGL3IDIZlJIb4BMjMomHPn7XNrujuKJVpIXquFYGD1yasP16F6k-hviGb5eA17lzeCLQDNDooPMvyAhEGY_aMX_r9AqmLXj8eoIwYnDZuxec8yrqhDyb-nvr2vGWQEIool61DsO12Zy957UiNLsX7L1WFjJbqeay7HSVwTLya7Bur6HcAtbe6MMflwG1AJfoeGYqgd6g6Qe6FaboVWFH1mtwsb9bEmWrcVBMrjw8"/>
                                                </div>
                                                <div>
                                                    <p class="font-body-md text-body-md font-semibold text-on-surface">Minyak Goreng Sania 2L</p>
                                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Kategori: Minyak &amp; Lemak</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-stack-md py-stack-md text-center font-body-md text-body-md">Rp 34.500</td>
                                        <td class="px-stack-md py-stack-md text-center font-body-md text-body-md">1x</td>
                                        <td class="px-stack-md py-stack-md text-right font-body-md text-body-md font-bold text-primary">Rp 34.500</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Payment Instructions -->
                    <div class="bg-primary/5 border border-primary-container/20 rounded-xl p-stack-md">
                        <div class="flex items-center gap-base mb-stack-md text-primary-container">
                            <span class="material-symbols-outlined">info</span>
                            <h3 class="font-headline-md text-headline-md">Instruksi Pembayaran</h3>
                        </div>
                        <div class="space-y-stack-md">
                            <div class="bg-white p-stack-sm rounded-lg border border-outline-variant flex items-center justify-between">
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Nomor Rekening BCA</p>
                                    <p class="font-headline-md text-headline-md text-primary font-bold tracking-widest" id="accNumber">8820 9912 34</p>
                                </div>
                                <button class="flex items-center gap-base text-secondary font-bold hover:underline" onclick="copyToClipboard('8820 9912 34')">
                                <span class="material-symbols-outlined text-[18px]">content_copy</span> Salin
                                </button>
                            </div>
                            <ol class="list-decimal list-inside font-body-sm text-body-sm space-y-base text-on-surface-variant">
                                <li>Lakukan transfer sesuai total tagihan ke rekening di atas.</li>
                                <li>Pastikan Anda memasukkan nomor referensi <span class="font-bold text-on-surface">#ELON20240512</span> pada catatan transfer.</li>
                                <li>Unggah bukti transfer pada halaman "Konfirmasi Pembayaran".</li>
                                <li>Tim kami akan melakukan verifikasi maksimal dalam 1 hari kerja.</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- Sidebar / Order Summary -->
                <div class="space-y-gutter">
                    <div class="bg-surface-container-lowest p-stack-md rounded-xl transaction-card sticky top-24">
                        <h3 class="font-label-md text-label-md text-on-surface mb-stack-md">Ringkasan Biaya</h3>
                        <div class="space-y-stack-sm border-b border-outline-variant pb-stack-md mb-stack-md">
                            <div class="flex justify-between text-body-md font-body-md">
                                <span class="text-on-surface-variant">Total Harga (3 Produk)</span>
                                <span class="text-on-surface">Rp 184.500</span>
                            </div>
                            <div class="flex justify-between text-body-md font-body-md">
                                <span class="text-on-surface-variant">Ongkos Kirim</span>
                                <span class="text-on-surface">Rp 15.000</span>
                            </div>
                            <div class="flex justify-between text-body-md font-body-md">
                                <span class="text-on-surface-variant">Biaya Layanan</span>
                                <span class="text-on-surface">Rp 2.000</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center mb-stack-lg">
                            <span class="font-headline-md text-headline-md text-on-surface">Total Tagihan</span>
                            <span class="font-headline-md text-headline-md text-primary font-bold">Rp 201.500</span>
                        </div>
                        <div class="flex flex-col gap-stack-sm">
                            <button class="w-full bg-secondary-container text-on-secondary-container py-stack-sm rounded-lg font-label-md text-label-md hover:brightness-95 active:scale-95 transition-all flex items-center justify-center gap-base">
                            <span class="material-symbols-outlined">print</span>
                            Cetak Invoice
                            </button>
                            <button class="w-full border border-primary text-primary py-stack-sm rounded-lg font-label-md text-label-md hover:bg-primary/5 active:scale-95 transition-all flex items-center justify-center gap-base">
                            <span class="material-symbols-outlined">home</span>
                            Kembali ke Beranda
                            </button>
                        </div>
                    </div>
                    <div class="bg-surface-container-high/50 p-stack-md rounded-xl border border-dashed border-outline">
                        <p class="font-body-sm text-body-sm text-on-surface-variant text-center">
                            Butuh bantuan? <a class="text-primary font-bold hover:underline" href="#">Hubungi Kami</a> (Tersedia 08.00 - 21.00 WIB)
                        </p>
                    </div>
                </div>
            </div>
        </main>
        @endsection