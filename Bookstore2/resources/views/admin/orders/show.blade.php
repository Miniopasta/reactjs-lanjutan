@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<div class="p-8 space-y-8">

    {{-- 🧭 Header --}}
    <div class="flex items-center justify-between border-b pb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🧾 Detail Pesanan #{{ $order->id }}</h1>
            <p class="text-gray-500 mt-1">Informasi lengkap pesanan pelanggan dan daftar buku yang dibeli.</p>
        </div>
        <a href="{{ route('admin.orders.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded-lg transition shadow-sm">
            ⬅️ Kembali
        </a>
    </div>

    {{-- 👤 Info Pelanggan --}}
    <section class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-700">👤 Informasi Pelanggan</h2>
        <div class="grid md:grid-cols-2 gap-4 text-gray-700">
            <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email ?? '-' }}</p>
            <p><strong>Total:</strong> <span class="font-semibold text-green-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></p>
            <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
    </section>

    {{-- 📚 Daftar Buku --}}
    <section class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">📦 Daftar Buku dalam Pesanan</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="border px-4 py-3 text-center">#</th>
                        <th class="border px-4 py-3 text-left">Judul Buku</th>
                        <th class="border px-4 py-3 text-center">Jumlah</th>
                        <th class="border px-4 py-3 text-center">Harga Satuan</th>
                        <th class="border px-4 py-3 text-center">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-3 text-center">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-3">{{ $item->book->title ?? '-' }}</td>
                            <td class="border px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="border px-4 py-3 text-center">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="border px-4 py-3 text-center font-semibold text-gray-800">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-gray-500">Tidak ada item dalam pesanan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 💰 Ringkasan Total --}}
    <section class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm p-6 text-right">
        <h3 class="text-xl font-bold text-gray-800">
            Total Pembayaran:
            <span class="text-green-700">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </h3>
    </section>

</div>
@endsection
