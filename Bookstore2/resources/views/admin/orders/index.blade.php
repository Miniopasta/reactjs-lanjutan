@extends('layouts.admin')

@section('title', '🛒 Keranjang Belanja')

@section('content')
<div class="p-8 space-y-10">

    {{-- 🧭 Header --}}
    <header class="border-b pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🛍️ Keranjang Belanja</h1>
            <p class="text-gray-500 mt-1">Lihat dan kelola item yang akan dipesan.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" 
           class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
           📦 Lihat Pesanan
        </a>
    </header>

    {{-- ✅ Pesan Sukses --}}
    @if (session('success'))
        <div class="p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- 🛒 Tabel Keranjang --}}
    <section class="bg-white p-6 rounded-xl shadow-md border border-gray-200"
             x-data="cartHandler()"
             x-init="init()">

        <h2 class="text-lg font-semibold text-gray-700 mb-5">📚 Item dalam Keranjang</h2>

        {{-- 💬 Kondisi: Kosong --}}
        <template x-if="Object.keys(cart).length === 0">
            <p class="text-gray-500 text-center py-5">Keranjang masih kosong.</p>
        </template>

        {{-- 🧾 Kondisi: Ada Item --}}
        <template x-if="Object.keys(cart).length > 0">
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 text-sm rounded-lg overflow-hidden">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="border px-4 py-3 text-center">#</th>
                            <th class="border px-4 py-3 text-left">Judul Buku</th>
                            <th class="border px-4 py-3 text-center">Harga</th>
                            <th class="border px-4 py-3 text-center">Jumlah</th>
                            <th class="border px-4 py-3 text-center">Subtotal</th>
                            <th class="border px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, id, index) in cart" :key="id">
                            <tr class="hover:bg-gray-50">
                                <td class="border px-4 py-3 text-center" x-text="index + 1"></td>
                                <td class="border px-4 py-3" x-text="item.title"></td>
                                <td class="border px-4 py-3 text-center font-medium text-gray-700"
                                    x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.price)"></td>
                                <td class="border px-4 py-3 text-center">
                                    <input type="number" min="1" 
                                           class="w-16 border-gray-300 rounded-md text-center focus:ring-indigo-500 focus:border-indigo-500"
                                           x-model="item.quantity" 
                                           @change="updateCart(id, item.quantity)">
                                </td>
                                <td class="border px-4 py-3 text-center font-semibold text-gray-800"
                                    x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.price * item.quantity)">
                                </td>
                                <td class="border px-4 py-3 text-center">
                                    <button @click="removeFromCart(id)"
                                            class="text-red-600 hover:text-red-800 font-semibold transition">
                                        🗑 Hapus
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                {{-- 💰 Total --}}
                <div class="text-right mt-5 border-t pt-4">
                    <h3 class="text-xl font-bold text-gray-800">
                        Total: 
                        <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice())"></span>
                    </h3>
                </div>

                {{-- 🧾 Tombol Checkout --}}
                <div class="flex justify-end mt-6">
                    <form method="POST" action="{{ route('admin.orders.store') }}">
                        @csrf
                        <input type="hidden" name="cart_data" :value="JSON.stringify(cart)">
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                            ✅ Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </template>
    </section>

    {{-- 🧩 Script Alpine.js Handler --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('cartHandler', () => ({
                cart: {},

                init() {
                    this.cart = @json(session('cart', []));
                },

                updateCart(id, qty) {
                    if (qty < 1) qty = 1;

                    fetch(`/admin/cart/update/${id}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ quantity: qty })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.cart[id].quantity = qty;
                    })
                    .catch(err => console.error(err));
                },

                removeFromCart(id) {
                    if (!confirm('Yakin ingin menghapus item ini dari keranjang?')) return;

                    fetch(`/admin/cart/remove/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        delete this.cart[id];
                    })
                    .catch(err => console.error(err));
                },

                totalPrice() {
                    return Object.values(this.cart).reduce(
                        (sum, item) => sum + (item.price * item.quantity), 0
                    );
                }
            }));
        });
    </script>
</div>
@endsection
