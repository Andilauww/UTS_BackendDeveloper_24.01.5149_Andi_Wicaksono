@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Title + Button -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📦 Daftar Produk</h1>

        <a href="{{ route('products.create') }}"
            class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 transition">
            + Tambah Produk
        </a>
    </div>

    <!-- Grid Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @foreach ($products as $product)
        <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition p-4">

            <!-- Product Image -->
            <div class="w-full h-40 bg-gray-100 rounded-lg overflow-hidden mb-3">
                <img src="{{ asset('uploads/products/' . $product->image) }}"
                    class="w-full h-full object-cover">
            </div>

            <!-- Product Info -->
            <h2 class="text-lg font-bold text-gray-800">{{ $product->name }}</h2>
            <p class="text-sm text-gray-500">Stock: {{ $product->stock }}</p>
            <p class="text-blue-600 font-semibold text-lg mt-1">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <!-- Buttons -->
            <div class="mt-4 flex gap-2">
                <a href="{{ route('products.show', $product->id) }}"
                    class="flex-1 px-3 py-2 bg-gray-700 text-white text-center rounded-lg hover:bg-gray-900 transition">
                    Detail
                </a>

                <button onclick="openModal({{ $product->id }})"
                        class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Manipulasi
                </button>
            </div>
        </div>

        <!-- MODAL -->
        <div id="modal-{{ $product->id }}"
            class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

            <div class="bg-white w-80 rounded-xl p-6 shadow-lg text-center">

                <h2 class="text-xl font-semibold mb-4">Manipulasi Data</h2>

                <div class="space-y-3">
                    <a href="{{ route('products.edit', $product->id) }}"
                        class="block w-full px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                        Edit Produk
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}" 
                        method="POST"
                        onsubmit="return confirm('Yakin hapus produk ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Hapus Produk
                        </button>
                    </form>
                </div>

                <button onclick="closeModal({{ $product->id }})"
                        class="mt-5 text-gray-600 hover:underline">
                    Tutup
                </button>
            </div>
        </div>

        @endforeach
    </div>
</div>

<!-- MODAL JS -->
<script>
    function openModal(id) {
        document.getElementById('modal-' + id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById('modal-' + id).classList.add('hidden');
    }
</script>

@endsection
