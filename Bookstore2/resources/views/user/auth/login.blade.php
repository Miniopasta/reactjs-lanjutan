@extends('layouts.admin')

@section('title', 'Login User')

@section('content')
<div class="max-w-sm mx-auto bg-white rounded-lg shadow-md p-6 mt-10 border border-gray-200">
    {{-- 🔹 Judul --}}
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">👤 Login Pengguna</h1>
    <p class="text-gray-500 text-sm text-center mb-4">
        Masuk untuk melanjutkan ke halaman utama Bookstore.
    </p>

    {{-- ✅ Pesan Sukses --}}
    @if(session('success'))
        <div class="p-2 mb-3 bg-green-100 border border-green-400 text-green-700 rounded text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- ❌ Pesan Error --}}
    @if($errors->any())
        <div class="p-2 mb-3 bg-red-100 border border-red-400 text-red-700 rounded text-sm text-center">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- 🔐 Form Login --}}
    <form method="POST" action="{{ route('user.login.submit') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm focus:ring-2 focus:ring-indigo-500"
                   placeholder="contoh@email.com" required>
            @error('email')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password"
                   class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm focus:ring-2 focus:ring-indigo-500"
                   placeholder="Masukkan password kamu" required>
            @error('password')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                <span class="ml-2 text-gray-600">Ingat saya</span>
            </label>

            <a href="#" class="text-indigo-600 hover:underline text-xs">
                Lupa password?
            </a>
        </div>

        {{-- Tombol Login --}}
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-md text-sm font-semibold shadow-sm transition">
            Login Sekarang
        </button>

        {{-- Link ke Register --}}
        <p class="text-center text-xs text-gray-600 mt-3">
            Belum punya akun?
            <a href="{{ route('user.register') }}" class="text-indigo-600 hover:underline">Daftar sekarang</a>
        </p>

        {{-- Link ke halaman utama --}}
        <p class="text-center text-xs text-gray-500 mt-2">
            <a href="{{ url('/') }}" class="hover:text-indigo-600 hover:underline">
                ⬅️ Kembali ke Beranda
            </a>
        </p>
    </form>
</div>
@endsection
