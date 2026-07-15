@extends('front.layout.layout')
@section('content')
<div class="p-8 max-w-container-max mx-auto">
    <h1 class="font-headline-lg text-primary">Detail Transaksi #{{ $transaction->id }}</h1>
    
    <div class="mt-6 bg-surface-container-low p-6 rounded-xl">
        <p>Status: <span class="font-bold text-primary">{{ $transaction->status }}</span></p>
        <p>Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
        <p>Tanggal: {{ $transaction->created_at }}</p>
    </div>

    <div class="mt-8 space-y-4">
        @foreach($details as $item)
        <div class="flex justify-between p-4 bg-white border border-outline-variant rounded-lg">
            <span>{{ $item->name }} (x{{ $item->qty }})</span>
            <span>Rp {{ number_format($item->sub_total, 0, ',', '.') }}</span>
        </div>
        @endforeach
    </div>
</div>
@endsection