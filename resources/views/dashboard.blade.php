<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- Total Produk -->
                <div class="p-6 bg-white shadow rounded-xl border">
                    <h3 class="text-gray-600 text-sm font-semibold">Total Produk</h3>
                    <p class="text-3xl font-bold mt-2">{{ \App\Models\Product::count() }}</p>
                </div>

                <!-- Total User -->
                <div class="p-6 bg-white shadow rounded-xl border">
                    <h3 class="text-gray-600 text-sm font-semibold">Total User</h3>
                    <p class="text-3xl font-bold mt-2">{{ \App\Models\User::count() }}</p>
                </div>

                <!-- Last Login -->
                <div class="p-6 bg-white shadow rounded-xl border">
                    <h3 class="text-gray-600 text-sm font-semibold">Login Terakhir</h3>
                    <p class="text-xl font-semibold mt-2">
                        {{ auth()->user()->last_login_at ?? '—' }}
                    </p>
                </div>

            </div>

            <!-- CTA ke Product -->
            <div class="bg-white p-8 shadow rounded-xl text-center border">
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Kelola Produk Anda</h3>
                <p class="text-gray-600 mb-6">Klik tombol di bawah untuk melihat daftar produk.</p>

                <a href="{{ route('products.index') }}"
                    class="px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold shadow hover:bg-blue-700 transition">
                    ➜ Pergi ke Halaman Produk
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
