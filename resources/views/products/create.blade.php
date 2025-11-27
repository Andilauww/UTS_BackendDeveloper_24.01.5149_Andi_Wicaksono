@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">➕ Tambah Produk</h1>

        {{-- FORM TAMBAH PRODUK --}}
        <form action="{{ route('products.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="space-y-4">

            @csrf

            <div>
                <label class="font-semibold text-gray-700">Nama Produk</label>
                <input type="text" name="name"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    required>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Harga Produk</label>
                <input type="number" name="price"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    required>
            </div>

            <div>
                <label class="font-semibold text-gray-700">Stok Produk</label>
                <input type="number" name="stock"
                    class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                    required>
            </div>

            <div>
                <label class="block mb-2 font-medium">Gambar Produk</label>
                <input type="file" name="image"
                       class="w-full border p-2 rounded mb-4">
            </div>

            <button
                class="w-full mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Simpan Produk
            </button>

            <a href="{{ route('products.index') }}" class="block text-center text-gray-600 hover:underline mt-2">
                ← Kembali
            </a>
        </form>
    </div>

</div>
@endsection
