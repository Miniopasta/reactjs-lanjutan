@extends('layouts.admin')

@section('title', 'Checkout Pesanan')

@section('content')
<div class="p-8 space-y-10">

    {{-- 🧭 Header --}}
    <header class="border-b pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">💳 Checkout Pesanan</h1>
            <p class="text-gray-500 mt-1">Isi data pelanggan sebelum memproses pesanan.</p>
        </div>
    </header>

    {{-- 🧾 Ringkasan Keranjang --}}
    <section class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-700 mb-5">📚 Ringkasan Belanja</h2>

        <table class="min-w-full border border-gray-200 text-sm rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border px-4 py-3 text-center">#</th>
                    <th class="border px-4 py-3 text-left">Judul Buku</th>
                    <th class="border px-4 py-3 text-center">Jumlah</th>
                    <th class="border px-4 py-3 text-center">Harga</th>
                    <th class="border px-4 py-3 text-center">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cart as $id => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-3 text-center">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-3">{{ $item['title'] }}</td>
                        <td class="border px-4 py-3 text-center">{{ $item['quantity'] }}</td>
                        <td class="border px-4 py-3 text-center">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td class="border px-4 py-3 text-center font-semibold">
                            Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Total --}}
        <div class="text-right mt-5 border-t pt-4">
            <h3 class="text-xl font-bold text-gray-800">
                Total: Rp {{ number_format($total, 0, ',', '.') }}
            </h3>
        </div>
    </section>

    {{-- 👤 Form Pelanggan --}}
    <section class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-700 mb-5">👤 Data Pelanggan</h2>

        <form action="{{ route('admin.cart.checkout') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="customer_name"
                           class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Contoh: Rafi Nugraha"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="customer_email"
                           class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Contoh: rafi@email.com">
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.cart.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-5 py-2 rounded-lg transition">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                    ✅ Proses Pesanan
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
