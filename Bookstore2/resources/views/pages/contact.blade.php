@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="max-w-3xl mx-auto p-8 bg-white rounded-xl shadow-md border border-gray-200 mt-10">

    {{-- 🏷️ Header --}}
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Hubungi Kami 📞</h1>
        <p class="text-gray-500 text-sm">
            Ada pertanyaan, saran, atau masalah? Silakan kirim pesan Anda melalui formulir di bawah ini.
        </p>
    </div>

    {{-- ✅ Alert Success --}}
    @if(session('success'))
        <div class="p-4 mb-6 text-green-800 bg-green-100 border border-green-300 rounded-md text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- 📨 Contact Form --}}
    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Masukkan nama Anda..." required>
            @error('name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="nama@email.com" required>
            @error('email')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Pesan --}}
        <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
            <textarea id="message" name="message" rows="5"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Submit --}}
        <div class="text-center">
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition duration-150">
                Kirim Pesan ✉️
            </button>
        </div>
    </form>

    {{-- 📞 Info Kontak --}}
    <div class="text-center mt-10 border-t pt-6 text-gray-600 text-sm">
        <p>Atau hubungi kami melalui:</p>
        <p class="mt-2 font-medium">
            📧 <a href="mailto:support@bookstore.id" class="text-indigo-600 hover:underline">support@bookstore.id</a><br>
            📱 <a href="https://wa.me/6281234567890" target="_blank" class="text-indigo-600 hover:underline">+62 812-3456-7890</a>
        </p>
    </div>

</div>
@endsection
