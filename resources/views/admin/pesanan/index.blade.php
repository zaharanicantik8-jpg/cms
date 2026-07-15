@extends('admin.layout.layout')
@section('content')
<main class="ml-64 min-h-screen flex flex-col">
    <header class="flex justify-between items-center px-gutter w-full sticky top-0 z-40 bg-surface dark:bg-surface-dim border-b border-outline-variant dark:border-outline shadow-sm h-16">
        <div class="flex items-center gap-stack-md">
            <nav class="flex text-on-surface-variant font-label-sm text-label-sm items-center gap-2">
                <a class="hover:text-primary" href="#">Admin</a>
                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                <span class="text-on-surface font-bold">Pesanan</span>
            </nav>
        </div>
    </header>

    <section class="p-gutter max-w-container-max mx-auto w-full">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-stack-lg gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Pesanan Masuk</h2>
                <p class="text-on-surface-variant">Kelola dan pantau semua status pesanan pelanggan FreshHarvest.</p>
            </div>
           
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-primary-container text-on-primary-container rounded-xl font-bold shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- WIDGET STATISTIK 3 KOLOM --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-stack-md mb-stack-lg">
            <div class="bg-surface-container-low p-stack-md rounded-xl border border-outline-variant shadow-sm flex flex-col gap-1">
                <span class="text-on-surface-variant font-label-md text-label-md">Total Pesanan</span>
                <div class="flex items-end justify-between">
                    <span class="font-headline-md text-headline-md font-bold">{{ $totalPesanan ?? 0 }}</span>
                    <span class="text-primary font-bold text-label-sm">+12%</span>
                </div>
            </div>
            <div class="bg-surface-container-low p-stack-md rounded-xl border border-outline-variant shadow-sm flex flex-col gap-1">
                <span class="text-on-surface-variant font-label-md text-label-md">Pending</span>
                <div class="flex items-end justify-between">
                    <span class="font-headline-md text-headline-md font-bold">{{ $pending ?? 0 }}</span>
                    <div class="h-2 w-16 bg-outline-variant rounded-full overflow-hidden">
                        <div class="bg-secondary h-full w-[30%]"></div>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-low p-stack-md rounded-xl border border-outline-variant shadow-sm flex flex-col gap-1">
                <span class="text-on-surface-variant font-label-md text-label-md">Pendapatan Hari Ini</span>
                <div class="flex items-end justify-between">
                    <span class="font-headline-md text-headline-md font-bold text-primary">Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}</span>
                    <span class="material-symbols-outlined text-primary">trending_up</span>
                </div>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
            <div class="p-gutter border-b border-outline-variant flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <button class="px-4 py-2 rounded-full font-label-md text-label-md bg-primary text-on-primary transition-colors">All</button>
                    <button class="px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-high text-on-surface-variant hover:bg-outline-variant transition-colors">Pending</button>
                    <button class="px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-high text-on-surface-variant hover:bg-outline-variant transition-colors">Paid</button>
                    <button class="px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-high text-on-surface-variant hover:bg-outline-variant transition-colors">Shipped</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant">
                            <th class="px-gutter py-4 font-label-md text-on-surface-variant uppercase tracking-wider">Order ID</th>
                            <th class="px-gutter py-4 font-label-md text-on-surface-variant uppercase tracking-wider">Customer</th>
                            <th class="px-gutter py-4 font-label-md text-on-surface-variant uppercase tracking-wider">Date</th>
                            <th class="px-gutter py-4 font-label-md text-on-surface-variant uppercase tracking-wider text-right">Total</th>
                            <th class="px-gutter py-4 font-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                            <th class="px-gutter py-4 font-label-md text-on-surface-variant uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
         <tbody class="divide-y divide-outline-variant">
    @forelse($transactions as $trx)
        @php
            $tId      = $trx->id;
            $tCode    = $trx->transaction_number ?? '#ORD-' . $tId;
            $tDate    = $trx->transaction_date;
            $tStatus  = $trx->status;
            $custName = 'Customer ID: ' . $trx->customer_id;
        @endphp
        <tr class="hover:bg-surface-container-low transition-colors">
            <td class="px-gutter py-5 font-bold text-primary">{{ $tCode }}</td>
            <td class="px-gutter py-5">{{ $custName }}</td>
            <td class="px-gutter py-5 text-on-surface-variant">
                @if(!empty($tDate))
                    {{ \Carbon\Carbon::parse($tDate)->format('d-m-Y H:i') }}
                @else
                    -
                @endif
            </td>
            <td class="px-gutter py-5 text-right font-bold">
                Rp {{ number_format($trx->total_price, 0, ',', '.') }}
            </td>
            <td class="px-gutter py-5">
                <span class="capitalize">{{ $tStatus }}</span>
            </td>
            <td class="px-gutter py-5">
                <a href="#" class="p-2 text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined">visibility</span>
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="px-gutter py-10 text-center text-on-surface-variant">
                Belum ada data pesanan masuk saat ini.
            </td>
        </tr>
    @endforelse
</tbody>
                </table>
            </div>
        </div>
    </section>
</main>
@endsection