@extends('front.layout.layout')

@section('content')
<main class="ml-64 p-8 bg-background min-h-screen">
    <form action="{{ route('keranjang.store') }}" method="POST" class="max-w-xl bg-white p-8 rounded-lg shadow">
        @csrf
        <div class="mb-4">
            <label class="block font-bold mb-2">Pilih Produk</label>
           <select name="PRODUCT_ID" class="w-full p-3 border rounded-lg" required>
  @foreach($products as $product)
    <option value="{{ $product->id }}">
        {{ $product->name }} - Rp {{ number_format($product->price_sell, 0, ',', '.') }}
    </option>
@endforeach
</select>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Jumlah</label>
            <input type="number" name="QUANTITY" value="1" min="1" class="w-full p-3 border rounded-lg">
        </div>

        <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-bold">
            Simpan ke Keranjang
        </button>
    </form>
</main>
@endsection