@extends('front.layout.layout')
@section('content')
<div class="p-8 max-w-container-max mx-auto">
    <h1 class="font-headline-lg text-primary mb-6">Riwayat Transaksi</h1>
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
        @foreach($transactions as $t)
        <div class="flex justify-between items-center py-4 border-b border-outline-variant">
            <div>
                <p class="font-bold">Transaksi #{{ $t->id }}</p>
                <p class="text-sm text-on-surface-variant">{{ $t->created_at }}</p>
            </div>
            <a href="{{ route('front.transaksi.show', $t->id) }}" class="text-primary font-bold">Lihat Detail</a>
        </div>
        @endforeach
    </div>
</div>
@endsection