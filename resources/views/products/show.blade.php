@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <div class="max-w-lg mx-auto bg-white shadow-xl rounded-xl p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-4">📄 Detail Produk</h1>

        <div class="space-y-3">
            <div>
                <span class="text-gray-600">ID Produk:</span>
                <p class="text-lg font-semibold">{{ $product->id }}</p>
            </div>

            <div>
                <span class="text-gray-600">Nama Produk:</span>
                <p class="text-lg font-semibold">{{ $product->name }}</p>
            </div>

            <div>
                <span class="text-gray-600">Harga Produk:</span>
                <p class="text-lg font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('products.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                ← Kembali
            </a>

            <a href="{{ route('products.edit', $product->id) }}"
                class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                Edit
            </a>
        </div>

    </div>

</div>
@endsection
