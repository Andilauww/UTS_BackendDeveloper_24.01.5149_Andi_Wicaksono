@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">✏️ Edit Produk</h1>

        <form action="{{ route('products.update', $product->id) }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="font-semibold text-gray-700">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    required>
            </div>

            <!-- Harga -->
            <div>
                <label class="font-semibold text-gray-700">Harga Produk</label>
                <input type="number" name="price" value="{{ $product->price }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    required>
            </div>

            <!-- Stok -->
            <div>
                <label class="font-semibold text-gray-700">Stok Produk</label>
                <input type="number" name="stock" value="{{ $product->stock }}"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    required>
            </div>

            <!-- Gambar lama -->
            <div>
                <label class="font-semibold text-gray-700">Gambar Lama</label>
                
                @if ($product->image)
                    <img src="{{ asset('uploads/products/' . $product->image) }}" 
                         class="w-32 h-32 object-cover mb-4 rounded">
                @else
                    <p class="text-gray-400 italic">Tidak ada gambar</p>
                @endif
            </div>

            <!-- Upload gambar baru -->
            <div>
                <label class="font-semibold text-gray-700">Ganti Gambar (Optional)</label>
                <input type="file" name="image" class="w-full border p-2 rounded">
            </div>

            <button
                class="w-full mt-4 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                Update Produk
            </button>

            <a href="{{ route('products.index') }}" 
               class="block text-center text-gray-600 hover:underline mt-2">
                ← Kembali
            </a>
        </form>
    </div>

</div>
@endsection
