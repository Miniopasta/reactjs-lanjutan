@extends('layouts.admin')

@section('title', 'Keranjang Saya')

@section('content')
<div class="p-6 bg-white rounded-lg shadow-sm border border-gray-200">

    {{-- 🧺 Header --}}
    <h1 class="text-2xl font-bold text-gray-800 mb-4">🛒 Keranjang Belanja</h1>

    {{-- ✅ Pesan sukses --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- 🚫 Jika keranjang kosong --}}
    @if(empty($cart) || count($cart) === 0)
        <p class="text-gray-500 text-sm text-center py-6">Keranjang kamu masih kosong.</p>
        <div class="text-center mt-3">
            <a href="{{ route('admin.books.index') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-md shadow transition">
               📚 Lihat Buku
            </a>
        </div>

    @else
        {{-- 🧾 Daftar item --}}
        <table class="min-w-full text-sm border border-gray-200 mb-6">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 border text-left">Buku</th>
                    <th class="px-3 py-2 border text-left">Harga</th>
                    <th class="px-3 py-2 border text-center w-24">Jumlah</th>
                    <th class="px-3 py-2 border text-right">Subtotal</th>
                    <th class="px-3 py-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($cart as $bookId => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 py-2 border">
                            <div class="flex items-center gap-2">
                                <img src="{{ $item['cover'] ?? asset('images/default-book.png') }}"
                                     alt="{{ $item['title'] }}"
                                     class="w-10 h-14 object-cover rounded shadow-sm">
                                <span class="font-medium text-gray-800">{{ $item['title'] }}</span>
                            </div>
                        </td>
                        <td class="px-3 py-2 border">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td class="px-3 py-2 border text-center">
                            <form action="{{ route('admin.cart.update', $bookId) }}" method="POST" class="flex justify-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                       class="w-16 border border-gray-300 rounded-md text-center text-sm py-1">
                                <button type="submit"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 text-xs rounded-md">
                                    🔄
                                </button>
                            </form>
                        </td>
                        <td class="px-3 py-2 border text-right font-semibold">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-2 border text-center">
                            <form action="{{ route('admin.cart.remove', $bookId) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus item ini dari keranjang?')"
                                        class="text-red-600 hover:text-red-800 text-xs font-medium">
                                    ❌ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- 💰 Total & Aksi --}}
        <div class="flex flex-col sm:flex-row justify-between items-center border-t pt-4">
            <p class="text-lg font-semibold text-gray-800 mb-3 sm:mb-0">
                Total: <span class="text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </p>
            <div class="flex gap-2">
                <form action="{{ route('admin.cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua item di keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-semibold shadow">
                        🗑 Kosongkan
                    </button>
                </form>

                <form action="{{ route('admin.cart.checkout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow">
                        ✅ Checkout
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
