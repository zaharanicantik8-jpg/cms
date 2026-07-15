@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen flex flex-col">
    <!-- Top Bar -->
    <header class="flex justify-between items-center px-gutter w-full sticky top-0 z-40 bg-surface dark:bg-surface-dim border-b border-outline-variant dark:border-outline shadow-sm h-16">
        <div class="flex items-center gap-stack-md">
            <nav class="flex text-on-surface-variant font-label-sm text-label-sm items-center gap-2">
                <a class="hover:text-primary" href="#">Admin</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <a class="hover:text-primary" href="{{ route('pesanan.index') }}">Pesanan</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-bold">Detail #{{ data_get($transaction, 'TRANSACTION_CODE') ?? data_get($transaction, 'transaction_code') ?? data_get($transaction, 'id') }}</span>
            </nav>
        </div>
        <div class="flex items-center gap-4 px-4">
            <a href="{{ route('pesanan.index') }}" class="flex items-center gap-2 text-primary font-bold hover:underline">
                <span class="material-symbols-outlined">arrow_back</span> Kembali ke Daftar
            </a>
        </div>
    </header>

    @php
        // Pemetaan data transaksi utama Oracle
        $tId = data_get($transaction, 'ID') ?? data_get($transaction, 'id');
        $tCode = data_get($transaction, 'TRANSACTION_CODE') ?? data_get($transaction, 'transaction_code') ?? ('#ORD-'.$tId);
        $tDate = data_get($transaction, 'CREATED_AT') ?? data_get($transaction, 'created_at');
        $tStatus = data_get($transaction, 'STATUS') ?? data_get($transaction, 'status') ?? 'Pending';
        $tTotal = data_get($transaction, 'TOTAL_PRICE') ?? data_get($transaction, 'total_price') ?? 0;

        // Pemetaan data Customer
        $custName = data_get($transaction, 'customer.NAME') ?? data_get($transaction, 'customer.name') ?? 'Guest';
        $custEmail = data_get($transaction, 'customer.EMAIL') ?? data_get($transaction, 'customer.email') ?? '-';
        $custPhone = data_get($transaction, 'customer.PHONE') ?? data_get($transaction, 'customer.phone') ?? '-';
        $custAddress = data_get($transaction, 'customer.ADDRESS') ?? data_get($transaction, 'customer.address') ?? 'Tidak ada alamat.';
    @endphp

    <!-- Main Workspace -->
    <section class="p-gutter max-w-container-max mx-auto w-full flex-1">
        <!-- Header Info -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Detail Transaksi {{ $tCode }}</h2>
                <p class="text-on-surface-variant">Dibuat pada {{ $tDate ? \Carbon\Carbon::parse($tDate)->format('d F Y, H:i') : '-' }}</p>
            </div>
            <div>
                @if(strtolower($tStatus) == 'paid' || strtolower($tStatus) == 'completed')
                    <span class="px-4 py-2 rounded-xl font-bold bg-primary-container text-on-primary-container text-sm">
                        Status: {{ ucfirst($tStatus) }}
                    </span>
                @elseif(strtolower($tStatus) == 'cancelled')
                    <span class="px-4 py-2 rounded-xl font-bold bg-error-container text-on-error-container text-sm">
                        Status: {{ ucfirst($tStatus) }}
                    </span>
                @else
                    <span class="px-4 py-2 rounded-xl font-bold bg-secondary-container text-on-secondary-container text-sm">
                        Status: {{ ucfirst($tStatus) }}
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Side: Rincian Produk / Item Pembelian -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                    <div class="p-4 bg-surface-container-low border-b border-outline-variant font-bold text-on-surface">
                        Item yang Dibeli
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-outline-variant text-xs uppercase tracking-wider text-on-surface-variant">
                                    <th class="p-4">Produk</th>
                                    <th class="p-4 text-center">Harga Satuan</th>
                                    <th class="p-4 text-center">Jumlah</th>
                                    <th class="p-4 text-right">Total Harga</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                @php
                                    // Mengambil array detail dari relasi 'transaction_details' atau 'transactionDetails'
                                    $details = data_get($transaction, 'transaction_details') ?? data_get($transaction, 'transactionDetails') ?? [];
                                @endphp
                                @forelse($details as $detail)
                                    @php
                                        $pName = data_get($detail, 'product.NAME') ?? data_get($detail, 'product.name') ?? 'Produk Tidak Diketahui';
                                        $pPrice = data_get($detail, 'PRICE') ?? data_get($detail, 'price') ?? 0;
                                        $pQty = data_get($detail, 'QUANTITY') ?? data_get($detail, 'quantity') ?? 0;
                                        $subTotal = $pPrice * $pQty;
                                    @endphp
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="p-4">
                                            <span class="font-bold text-on-surface">{{ $pName }}</span>
                                        </td>
                                        <td class="p-4 text-center">
                                            Rp {{ number_format($pPrice, 0, ',', '.') }}
                                        </td>
                                        <td class="p-4 text-center">
                                            {{ $pQty }}
                                        </td>
                                        <td class="p-4 text-right font-bold text-on-surface">
                                            Rp {{ number_format($subTotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-on-surface-variant">
                                            Tidak ada rincian item untuk transaksi ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- Ringkasan Pembayaran di bawah tabel -->
                    <div class="p-6 border-t border-outline-variant bg-surface-container-low flex flex-col items-end gap-2">
                        <div class="flex justify-between w-full max-w-xs text-sm">
                            <span class="text-on-surface-variant">Subtotal:</span>
                            <span class="font-medium">Rp {{ number_format($tTotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between w-full max-w-xs text-sm">
                            <span class="text-on-surface-variant">Pajak / Ongkir:</span>
                            <span class="font-medium">Rp 0</span>
                        </div>
                        <div class="h-px bg-outline-variant w-full max-w-xs my-1"></div>
                        <div class="flex justify-between w-full max-w-xs font-headline-sm text-headline-sm font-bold text-primary">
                            <span>Total Bayar:</span>
                            <span>Rp {{ number_format($tTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Info Customer & Pengiriman (Bento Card Style) -->
            <div class="flex flex-col gap-6">
                <!-- Profil Pelanggan -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col gap-4">
                    <h3 class="font-bold border-b border-outline-variant pb-2 text-on-surface">Informasi Pelanggan</h3>
                    <div class="flex flex-col gap-2 text-sm">
                        <div>
                            <span class="text-xs text-on-surface-variant block">Nama Lengkap</span>
                            <strong class="text-on-surface">{{ $custName }}</strong>
                        </div>
                        <div>
                            <span class="text-xs text-on-surface-variant block">Email</span>
                            <span class="text-on-surface">{{ $custEmail }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-on-surface-variant block">Nomor Telepon</span>
                            <span class="text-on-surface">{{ $custPhone }}</span>
                        </div>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col gap-4">
                    <h3 class="font-bold border-b border-outline-variant pb-2 text-on-surface">Alamat Pengiriman</h3>
                    <div class="text-sm flex gap-2 items-start text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">location_on</span>
                        <p class="leading-relaxed">{{ $custAddress }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="p-gutter border-t border-outline-variant bg-surface-container-low text-center">
        <p class="text-body-sm text-on-surface-variant">© 2026 FreshHarvest SembakoAdmin Management System. All rights reserved.</p>
    </footer>
</main>
@endsection