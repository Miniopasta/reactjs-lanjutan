@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md p-8 mt-10 border border-gray-200 space-y-8">

    {{-- 🏷️ Header --}}
    <div class="text-center border-b pb-4">
        <h1 class="text-4xl font-bold text-gray-800">Tentang Kami 📚</h1>
        <p class="text-gray-500 text-sm mt-2">
            Platform <strong>Bookstore</strong> menghadirkan koleksi buku & komik digital terbaik untuk semua pecinta bacaan.
        </p>
    </div>

    {{-- 💡 Deskripsi --}}
    <div class="text-gray-700 leading-relaxed text-base space-y-4">
        <p>
            <strong>Bookstore</strong> adalah aplikasi web yang menyediakan berbagai koleksi buku dan komik digital
            dari berbagai genre, penulis, dan penerbit. Website ini dibuat untuk memberikan pengalaman membaca
            dan belanja buku yang nyaman bagi pengguna.
        </p>

        <p>
            Dengan sistem berbasis <strong>Laravel Framework</strong>, pengguna dapat menjelajahi koleksi buku,
            menambahkannya ke keranjang belanja, dan melakukan checkout dengan mudah. Kami juga memiliki sistem
            autentikasi aman yang memisahkan antara pengguna <span class="font-medium text-indigo-600">Admin</span>
            dan <span class="font-medium text-indigo-600">User</span>.
        </p>

        <p>
            Aplikasi ini didesain responsif dan ringan, sehingga bisa diakses dengan baik di komputer maupun smartphone 📱.
        </p>
    </div>

    {{-- 🌟 Misi Kami --}}
    <div class="mt-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 flex items-center gap-2">
            <span>🎯</span> <span>Misi Kami</span>
        </h2>
        <ul class="list-disc list-inside text-gray-600 space-y-2">
            <li>Menyediakan koleksi buku dan komik digital yang lengkap dan up-to-date.</li>
            <li>Memberikan pengalaman belanja buku online yang mudah dan aman.</li>
            <li>Mendorong minat baca masyarakat Indonesia.</li>
            <li>Mendukung karya penulis lokal maupun internasional.</li>
        </ul>
    </div>

    {{-- 🧑‍💻 Info Developer --}}
    <div class="mt-10 border-t pt-4 text-center text-gray-500 text-sm">
        <p>
            Dibuat dengan ❤️ oleh <span class="font-semibold text-indigo-600">Tim Pengembang Bookstore</span><br>
            <span class="block mt-1">
                Menggunakan Laravel <strong>{{ app()->version() }}</strong> & PHP <strong>{{ phpversion() }}</strong>
            </span>
        </p>
    </div>

</div>
@endsection
