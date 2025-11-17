@extends('layouts.user')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col">

    {{-- 🌐 Navbar --}}
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-600 flex items-center gap-2">
                📚 <span>Bookstore</span>
            </h1>

            <div class="flex items-center gap-5 text-sm font-medium text-gray-700">
                <a href="{{ route('user.books') }}" class="hover:text-indigo-600 transition">Buku</a>
                <a href="{{ route('user.cart') }}" class="hover:text-indigo-600 transition">Keranjang</a>
                <a href="{{ route('about') }}" class="hover:text-indigo-600 transition">Tentang</a>
                <a href="{{ route('contact') }}" class="hover:text-indigo-600 transition">Kontak</a>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-gray-700 font-semibold">👋 {{ Auth::user()->name }}</span>
                <form action="{{ route('user.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md shadow-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- 🏠 Hero Section --}}
    <header class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white py-16 px-6 text-center shadow-md">
        <h2 class="text-3xl font-extrabold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p class="text-sm md:text-base text-indigo-100">
            Nikmati pengalaman berbelanja buku terbaik di Bookstore — baca, pilih, dan beli dengan mudah.
        </p>
    </header>

    {{-- 📊 Statistik Singkat --}}
    <section class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-6 px-6 mt-8">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 text-center hover:shadow-md transition">
            <h3 class="text-gray-500 text-sm font-semibold">📚 Jumlah Buku</h3>
            <p class="text-3xl font-bold text-indigo-600 mt-2">
                {{ $booksCount ?? 120 }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Total koleksi di toko</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 text-center hover:shadow-md transition">
            <h3 class="text-gray-500 text-sm font-semibold">🛒 Keranjang Aktif</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">
                {{ $cartCount ?? 5 }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Item siap dibeli</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 text-center hover:shadow-md transition">
            <h3 class="text-gray-500 text-sm font-semibold">📦 Pesanan</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-2">
                {{ $ordersCount ?? 2 }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Menunggu konfirmasi</p>
        </div>
    </section>

    {{-- 🔍 Navigasi Cepat --}}
    <section class="max-w-6xl mx-auto px-6 mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('user.books') }}"
            class="bg-white hover:bg-indigo-50 border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition text-center">
            <div class="text-4xl mb-3">📖</div>
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Lihat Koleksi Buku</h3>
            <p class="text-gray-500 text-sm">Jelajahi ribuan judul buku dan temukan favoritmu.</p>
        </a>

        <a href="{{ route('user.cart') }}"
            class="bg-white hover:bg-green-50 border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition text-center">
            <div class="text-4xl mb-3">🛍️</div>
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Keranjang Saya</h3>
            <p class="text-gray-500 text-sm">Lihat, ubah, dan lanjutkan pesanan dengan mudah.</p>
        </a>

        <a href="{{ route('about') }}"
            class="bg-white hover:bg-yellow-50 border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition text-center">
            <div class="text-4xl mb-3">ℹ️</div>
            <h3 class="text-lg font-semibold text-gray-800 mb-1">Tentang Bookstore</h3>
            <p class="text-gray-500 text-sm">Pelajari lebih lanjut tentang tim dan visi kami.</p>
        </a>
    </section>

    {{-- ❤️ Footer --}}
    <footer class="mt-16 py-6 text-center text-sm text-gray-500 border-t bg-white">
        © {{ date('Y') }} <span class="font-semibold text-indigo-600">Bookstore</span> •
        Dibuat dengan <span class="text-red-500">❤</span> oleh <strong>Villian Shah</strong>
    </footer>
</div>
@endsection
