@extends('layouts.admin')

@section('title', 'Edit Penulis')

@section('content')
<div class="max-w-4xl mx-auto p-8 space-y-8">

    {{-- 🧭 Header --}}
    <header class="border-b pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">✏️ Edit Penulis</h1>
            <p class="text-gray-500 mt-1">Ubah informasi penulis di bawah ini.</p>
        </div>

        {{-- Tombol kembali --}}
        <a href="{{ route('admin.authors.index') }}"
           class="text-indigo-600 hover:underline font-medium flex items-center gap-1">
            ← Kembali
        </a>
    </header>

    {{-- 🧩 Form Edit --}}
    <section class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        
        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.authors.update', $author->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Reuse form --}}
            @include('admin.authors._form', ['author' => $author])

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
