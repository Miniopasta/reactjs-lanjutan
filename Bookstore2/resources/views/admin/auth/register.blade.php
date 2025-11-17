@extends('layouts.admin')

@section('title', 'Register Admin')

@section('content')
<div class="flex items-center justify-center min-h-[85vh] bg-gray-50">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md border border-gray-200"
         x-data="registerForm()">

        {{-- 🔹 Header --}}
        <div class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">📝 Daftar Akun Admin</h1>
            <p class="text-gray-500 mt-1 text-sm">Buat akun baru untuk mengakses panel Bookstore</p>
        </div>

        {{-- ⚠️ Pesan Error dari Server --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Pesan Sukses --}}
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- 🧾 Form Register --}}
        <form method="POST"
              action="{{ route('admin.register.submit') }}"
              class="space-y-5"
              @submit.prevent="validateBeforeSubmit">
            @csrf

            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input 
                    type="text" 
                    name="name"
                    x-model="name"
                    placeholder="John Doe"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required>
                <p x-show="errors.name" class="text-red-500 text-xs mt-1" x-text="errors.name"></p>
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input 
                    type="email" 
                    name="email"
                    x-model="email"
                    placeholder="admin@example.com"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required>
                <p x-show="errors.email" class="text-red-500 text-xs mt-1" x-text="errors.email"></p>
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input 
                    type="password" 
                    name="password"
                    x-model="password"
                    placeholder="••••••••"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required>
                <p x-show="errors.password" class="text-red-500 text-xs mt-1" x-text="errors.password"></p>
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input 
                    type="password" 
                    name="password_confirmation"
                    x-model="password_confirmation"
                    placeholder="Ulangi password"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 shadow-sm 
                           focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    required>
                <p x-show="errors.password_confirmation" class="text-red-500 text-xs mt-1" x-text="errors.password_confirmation"></p>
            </div>

            {{-- Tombol Register --}}
            <div>
                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg 
                               shadow-md transition-all focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                    🚀 Daftar Sekarang
                </button>
            </div>
        </form>

        {{-- 🔗 Link ke Login --}}
        <p class="text-center text-sm text-gray-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('admin.login') }}" class="text-indigo-600 hover:underline font-medium">
                Login di sini
            </a>
        </p>
    </div>
</div>

{{-- 🧠 Alpine.js Logic --}}
<script>
    function registerForm() {
        return {
            name: '',
            email: '',
            password: '',
            password_confirmation: '',
            errors: {},

            validateBeforeSubmit() {
                this.errors = {};

                if (this.name.trim() === '') {
                    this.errors.name = 'Nama tidak boleh kosong.';
                }

                if (!this.email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                    this.errors.email = 'Format email tidak valid.';
                }

                if (this.password.length < 6) {
                    this.errors.password = 'Password minimal 6 karakter.';
                }

                if (this.password_confirmation !== this.password) {
                    this.errors.password_confirmation = 'Konfirmasi password tidak cocok.';
                }

                if (Object.keys(this.errors).length === 0) {
                    document.querySelector('form').submit();
                }
            }
        }
    }
</script>
@endsection
