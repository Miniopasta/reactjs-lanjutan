@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md p-8 space-y-8">

    {{-- Header --}}
    <div class="mb-6 border-b pb-3 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                ✏️ Edit Buku
            </h1>
            <p class="text-gray-500 mt-1">
                Perbarui informasi buku di bawah ini.
            </p>
        </div>

        <a href="{{ route('admin.books.index') }}"
           class="text-indigo-600 hover:underline font-medium">
           ← Kembali
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Edit Buku --}}
    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Reuse form --}}
        @include('admin.books._form', ['book' => $book])

        <div class="flex justify-end">
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition-all">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>

</div>
@endsection
