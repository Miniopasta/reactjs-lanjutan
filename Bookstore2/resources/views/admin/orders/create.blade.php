@extends('layouts.admin')

@section('title', 'Buat Pesanan')

@section('content')
<div class="p-8 space-y-8" x-data="{ books: [{}] }">

    {{-- 🧭 Header --}}
    <header class="border-b pb-4 mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🛒 Buat Pesanan Baru</h1>
        <p class="text-gray-500 mt-1">Isi data pelanggan dan pilih buku yang ingin dipesan.</p>
    </header>

    {{-- ⚠️ Pesan Error --}}
    @if ($errors->any())
        <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm">
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🧾 Form Pesanan --}}
    <form method="POST" action="{{ route('admin.orders.store') }}" class="space-y-6">
        @csrf

        {{-- 🧍‍♂️ Data Pelanggan --}}
        <section class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">📋 Data Pelanggan</h2>
            <div class="grid md:grid-cols-2 gap-6">
                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
                    <input type="text" name="customer_name"
                           value="{{ old('customer_name') }}"
                           class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Masukkan nama pelanggan..." required>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="customer_email"
                           value="{{ old('customer_email') }}"
                           class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Email (opsional)">
                </div>
            </div>
        </section>

        {{-- 📚 Pilihan Buku --}}
        <section class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">📦 Pilihan Buku</h2>

            {{-- Template Dinamis Buku --}}
            <template x-for="(item, index) in books" :key="index">
                <div class="flex flex-col sm:flex-row gap-3 mb-3 items-center">
                    {{-- Dropdown Buku --}}
                    <div class="flex-1 w-full">
                        <select :name="'books[' + index + ']'" required
                                class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Pilih Buku</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}">
                                    {{ $book->title }} — Rp{{ number_format($book->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jumlah Buku --}}
                    <div class="w-28">
                        <input type="number" min="1" value="1" required
                               :name="'quantities[' + index + ']'"
                               class="w-full border-gray-300 rounded-lg px-3 py-2 text-center focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Tombol Hapus --}}
                    <button type="button"
                            @click="books.splice(index, 1)"
                            class="bg-red-100 text-red-600 px-3 py-2 rounded-lg hover:bg-red-200 transition"
                            title="Hapus buku">
                        🗑
                    </button>
                </div>
            </template>

            {{-- Tombol Tambah Buku --}}
            <button type="button"
                    @click="books.push({})"
                    class="mt-4 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow font-medium transition">
                + Tambah Buku
            </button>
        </section>

        {{-- ✅ Tombol Simpan --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-lg shadow-md font-semibold transition">
                ✅ Simpan Pesanan
            </button>
        </div>
    </form>

</div>
@endsection
