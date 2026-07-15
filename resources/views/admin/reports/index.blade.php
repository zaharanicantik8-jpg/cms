@extends('admin.layout.layout')

@section('content')
<main class="ml-64 p-8 min-h-screen">
    <div class="mb-8">
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Laporan & Analisis</h2>
        
        <form action="{{ route('laporan.index') }}" method="GET" class="flex gap-4 mt-4 bg-surface-container p-4 rounded-xl items-end">
    <div>
        <label class="block text-xs font-bold text-on-surface-variant uppercase">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="border rounded-lg p-2">
    </div>
    <div>
        <label class="block text-xs font-bold text-on-surface-variant uppercase">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="border rounded-lg p-2">
    </div>
    <button type="submit" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold">Filter</button>
    <a href="{{ route('laporan.index') }}" class="text-on-surface-variant underline text-sm ml-2">Reset</a>
</form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-primary-container p-6 rounded-2xl shadow-sm border border-outline-variant">
            <p class="text-on-primary-container font-label-md">Total Pendapatan {{ $startDate ? "($startDate s/d $endDate)" : 'Keseluruhan' }}</p>
            <h3 class="text-3xl font-bold text-on-primary-container mt-2">
                Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm">
        <h3 class="font-bold text-lg mb-4 text-on-surface">5 Produk Paling Laris</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-outline-variant text-on-surface-variant">
                        <th class="py-3 font-label-md uppercase">Nama Produk</th>
                        <th class="py-3 font-label-md uppercase text-right">Total Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produkTerlaris as $item)
                    @php
                        $namaProduk = data_get($item, 'NAME') ?? data_get($item, 'name') ?? 'Produk Tanpa Nama';
                        $totalJual  = data_get($item, 'total_terjual') ?? data_get($item, 'TOTAL_TERJUAL') ?? 0;
                    @endphp
                    <tr class="border-b border-outline-variant/50">
                        <td class="py-4 text-on-surface font-medium">{{ $namaProduk }}</td>
                        <td class="py-4 text-on-surface text-right">{{ number_format($totalJual, 0) }} pcs</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection