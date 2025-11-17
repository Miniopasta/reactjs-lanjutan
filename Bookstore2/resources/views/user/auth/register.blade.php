@extends('layouts.admin')

@section('title', 'Register User')

@section('content')
<div class="max-w-sm mx-auto bg-white rounded-lg shadow-md p-6 mt-10 border border-gray-200">
    {{-- 🔹 Judul Halaman --}}
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-2">📝 Daftar Akun Baru</h1>
    <p class="text-gray-500 text-sm text-center mb-4">
        Isi data di bawah untuk membuat akun pengguna.
    </p>

    {{-- ✅ Form Register --}}
    <form method="POST" action="{{ route('user.register.submit') }}" class="space-y-4">
        @csrf

        {{-- Nama Lengkap --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm focus:ring-2 focus:ring-indigo-500"
                   placeholder="Masukkan nama kamu" required>
            @error('name')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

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
            <input type="password" name="password" id="password"
                   class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm focus:ring-2 focus:ring-indigo-500"
                   placeholder="Minimal 6 karakter" required>
            @error('password')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="w-full border border-gray-300 rounded-md px-3 py-2 mt-1 text-sm focus:ring-2 focus:ring-indigo-500"
                   placeholder="Ulangi password" required>
            <p id="password-warning" class="hidden text-red-600 text-xs mt-1">
                Password tidak sama!
            </p>
        </div>

        {{-- Tombol Daftar --}}
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-md text-sm font-semibold shadow-sm transition">
            Buat Akun
        </button>

        {{-- Link ke Login --}}
        <p class="text-center text-xs text-gray-600 mt-3">
            Sudah punya akun?
            <a href="{{ route('user.login') }}" class="text-indigo-600 hover:underline">Login di sini</a>
        </p>

        {{-- Link ke halaman utama --}}
        <p class="text-center text-xs text-gray-500 mt-2">
            <a href="{{ url('/') }}" class="hover:text-indigo-600 hover:underline">
                ⬅️ Kembali ke Beranda
            </a>
        </p>
    </form>
</div>

{{-- 🔧 Script: Validasi Password --}}
<script>
    const pass = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const warning = document.getElementById('password-warning');

    confirm.addEventListener('input', () => {
        if (confirm.value && confirm.value !== pass.value) {
            warning.classList.remove('hidden');
        } else {
            warning.classList.add('hidden');
        }
    });
</script>
@endsection
