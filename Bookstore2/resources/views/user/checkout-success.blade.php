@extends('layouts.admin')

@section('title', 'Checkout Berhasil')

@section('content')
<div class="p-6 bg-white rounded-lg shadow-sm border border-gray-200 text-center">

    {{-- ✅ Pesan sukses --}}
    <div class="mb-6">
        <div class="text-6xl mb-3">🎉</div>
        <h1 class="text-2xl font-bold text-green-700 mb-2">Checkout Berhasil!</h1>
        <p class="text-gray-600 text-sm">
            Terima kasih telah melakukan pembelian di <strong>Bookstore</strong>!  
            Pesanan kamu sedang diproses dan akan segera dikonfirmasi.
        </p>
    </div>

    {{-- 📦 Ringkasan Pesanan --}}
    @if(session('order'))
        @php $order = session('order'); @endphp
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-left max-w-md mx-auto mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">🧾 Ringkasan Pesanan</h2>
            <ul class="text-sm text-gray-600 space-y-1">
                <li><strong>Tanggal:</strong> {{ now()->format('d M Y, H:i') }}</li>
                <li><strong>Jumlah Item:</strong> {{ count($order['items']) }}</li>
                <li><strong>Total Pembayaran:</strong> 
                    <span class="text-indigo-600 font-semibold">
                        Rp {{ number_format($order['total'], 0, ',', '.') }}
                    </span>
                </li>
            </ul>
        </div>

        {{-- 🧍 Daftar Item --}}
        <div class="max-w-2xl mx-auto mb-6">
            <table class="min-w-full text-sm border border-gray-200">
                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-3 py-2 border text-left">Judul Buku</th>
                        <th class="px-3 py-2 border text-center">Jumlah</th>
                        <th class="px-3 py-2 border text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order['items'] as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 border">{{ $item['title'] }}</td>
                            <td class="px-3 py-2 border text-center">{{ $item['quantity'] }}</td>
                            <td class="px-3 py-2 border text-right">
                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- 🔁 Tombol Navigasi --}}
    <div class="flex justify-center gap-3 mt-6">
        <a href="{{ route('admin.books.index') }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-md shadow transition">
            📚 Lanjut Belanja
        </a>

        <a href="{{ route('admin.cart.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm px-4 py-2 rounded-md shadow transition">
            🛒 Lihat Keranjang
        </a>
    </div>

</div>
@endsection
