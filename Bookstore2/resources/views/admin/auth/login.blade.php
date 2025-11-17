@extends('layouts.admin')

@section('title', 'Login Admin')

@section('content')

<div class="flex items-center justify-center min-h-[90vh] bg-gradient-to-br from-indigo-50 to-gray-100">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md border border-gray-200">

        {{-- 🧭 Header --}}
        <div class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">🔐 Login Admin</h1>
            <p class="text-gray-500 mt-1 text-sm">Masuk untuk mengelola data Bookstore</p>
        </div>

        {{-- ⚠️ Pesan Error --}}
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm text-sm text-center">
                {{ session('error') }}
            </div>
        @endif

        {{-- ⚠️ Pesan Warning (jika admin sudah ada) --}}
        @if (session('warning'))
            <div class="mb-4 p-3 bg-yellow-100 border border-yellow-400 text-yellow-800 rounded-lg shadow-sm text-sm text-center">
                ⚠️ {{ session('warning') }}
            </div>
        @endif

        {{-- ✅ Pesan Sukses --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- 🧾 Form Login --}}
        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="admin@example.com"
                    value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required autofocus
                >
                @error('email')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="••••••••"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required
                >
                @error('password')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Masuk --}}
            <div>
                <button 
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg shadow-md transition-all focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                >
                    Masuk Sekarang
                </button>
            </div>
        </form>

        {{-- 🔗 Link ke Register --}}
        <p class="text-center text-sm text-gray-500 mt-5">
            Belum punya akun?
            <a href="{{ route('admin.register') }}" class="text-indigo-600 hover:underline font-semibold">
                Daftar di sini
            </a>
        </p>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-400 mt-6">
            © {{ date('Y') }} <span class="font-semibold text-gray-600">Bookstore Admin</span>. All rights reserved.
        </p>
    </div>
</div>

@endsection
