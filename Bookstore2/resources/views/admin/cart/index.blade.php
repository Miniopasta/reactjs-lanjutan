@extends('layouts.admin')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">🛒 Keranjang Belanja</h1>

    {{-- Tabel Isi Keranjang --}}
    <table class="min-w-full border border-gray-200 text-sm rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="border px-4 py-3 text-left">Buku</th>
                <th class="border px-4 py-3 text-center">Harga</th>
                <th class="border px-4 py-3 text-center">Jumlah</th>
                <th class="border px-4 py-3 text-center">Subtotal</th>
                <th class="border px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cart as $id => $item)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-3">{{ $item['title'] }}</td>
                    <td class="border px-4 py-3 text-center">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td class="border px-4 py-3 text-center">{{ $item['quantity'] }}</td>
                    <td class="border px-4 py-3 text-center">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                    <td class="border px-4 py-3 text-center">
                        <form action="{{ route('admin.cart.remove', $id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">🗑 Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-gray-500">Keranjang kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Total --}}
    <div class="flex justify-between items-center mt-4">
        <h2 class="text-lg font-semibold">Total: 
            <span class="text-indigo-600 font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </h2>
        <button @click="$refs.checkoutDialog.showModal()" 
                class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 shadow">
            🧾 Checkout
        </button>
    </div>

    {{-- Modal Checkout --}}
    <dialog x-ref="checkoutDialog" class="rounded-lg p-6 bg-white shadow-lg w-full max-w-md">
        <form method="POST" action="{{ route('admin.cart.checkout') }}" class="space-y-4">
            @csrf
            <h3 class="text-lg font-bold mb-2">🧍 Informasi Pelanggan</h3>
            <input name="customer_name" placeholder="Nama Lengkap" class="w-full border-gray-300 rounded-lg px-3 py-2" required>
            <input name="customer_email" type="email" placeholder="Email (opsional)" class="w-full border-gray-300 rounded-lg px-3 py-2">
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" @click="$refs.checkoutDialog.close()" class="bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">✅ Proses</button>
            </div>
        </form>
    </dialog>
</div>
@endsection
