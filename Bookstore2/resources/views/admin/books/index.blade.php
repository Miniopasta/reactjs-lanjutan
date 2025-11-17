@extends('layouts.admin')

@section('title', 'Manajemen Buku')

@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="p-6 space-y-8">

    {{-- 🧭 Header --}}
    <header class="border-b pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">📚 Manajemen Buku</h1>
            <p class="text-gray-500 text-sm mt-1">
                Kelola dan lihat koleksi buku serta komik dalam tampilan galeri mini.
            </p>
        </div>

        <a href="{{ url('/books/create') }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow transition">
            + Tambah Buku
        </a>
    </header>

    {{-- ✅ Pesan Sukses --}}
    @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- 🔍 Filter & Pencarian --}}
    <div class="flex flex-col md:flex-row justify-between items-center mt-2 gap-3">
        <form method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
                   class="border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500 w-full md:w-64" />
            <select name="genre" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-1.5 text-sm">
                <option value="">Semua Genre</option>
                <option value="Komik" {{ request('genre') == 'Komik' ? 'selected' : '' }}>Komik</option>
                <option value="Novel" {{ request('genre') == 'Novel' ? 'selected' : '' }}>Novel</option>
                <option value="Fantasy" {{ request('genre') == 'Fantasy' ? 'selected' : '' }}>Fantasy</option>
            </select>
        </form>
    </div>

    {{-- 🖼️ Grid Buku --}}
    <section class="bg-white p-5 rounded-lg shadow-sm border border-gray-200 mt-4">
        <h2 class="text-base font-semibold text-gray-700 mb-4">📖 Koleksi Buku</h2>

        @if($books->isEmpty())
            <p class="text-center text-gray-500 py-8 text-sm">Belum ada buku yang tersedia.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">
                @foreach ($books as $book)
                    <div class="group bg-gray-50 hover:bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition p-2 flex flex-col items-center text-center">

                        {{-- 📘 Cover Buku --}}
                        @php
                            $img = $book->cover_image
                                ? (Str::startsWith($book->cover_image, 'http')
                                    ? $book->cover_image
                                    : asset('storage/' . $book->cover_image))
                                : asset('images/default-book.png');
                        @endphp

                        <div class="relative w-[80px] h-[110px] overflow-hidden rounded-md border border-gray-300 shadow-sm">
                            <img src="{{ $img }}"
                                 alt="{{ $book->title }}"
                                 onerror="this.onerror=null; this.src='{{ asset('images/default-book.png') }}';"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 ease-in-out">
                        </div>

                        {{-- 🏷️ Info Buku --}}
                        <div class="mt-2 flex-1 w-full">
                            <h3 class="font-semibold text-gray-800 text-[11px] truncate" title="{{ $book->title }}">
                                {{ $book->title }}
                            </h3>
                            <p class="text-gray-500 text-[10px]">{{ $book->author->name ?? '-' }}</p>
                            <p class="text-[10px] text-gray-600">
                                {{ $book->genre->name ?? 'Umum' }} •
                                <span class="text-indigo-600 font-medium">{{ ucfirst($book->comic_type) }}</span>
                            </p>
                        </div>

                        {{-- 💰 Harga --}}
                        <p class="mt-1 text-indigo-700 font-semibold text-[11px]">
                            Rp {{ number_format($book->price ?? 0, 0, ',', '.') }}
                        </p>

                        {{-- ⚙️ Aksi --}}
                        <div class="mt-1 flex justify-center gap-1 border-t pt-1 w-full">

                            {{-- 🔍 Detail Buku --}}
                            <a href="{{ url('/books/' . $book->id) }}"
                               class="text-blue-600 hover:text-blue-800 text-[11px]"
                               title="Lihat Buku">📖</a>

                            {{-- ✏️ Edit Buku --}}
                            <a href="{{ url('/books/' . $book->id . '/edit') }}"
                               class="text-indigo-600 hover:text-indigo-800 text-[11px]" title="Edit Buku">✏️</a>

                            {{-- 🗑 Hapus Buku --}}
                            <form action="{{ url('/books/' . $book->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                        class="text-red-600 hover:text-red-800 text-[11px]" title="Hapus Buku">🗑</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>

{{-- 🌈 Efek Hover --}}
<style>
    .group:hover img {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }
</style>
@endsection
