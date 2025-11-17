@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md p-8 space-y-6">

    {{-- Header --}}
    <div class="mb-6 border-b pb-3">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
            📚 Tambah Buku Baru
        </h1>
        <p class="text-gray-500 mt-1">
            Lengkapi informasi di bawah untuk menambahkan buku ke dalam sistem.
        </p>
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

    {{-- Form Tambah Buku --}}
    <form action="{{ route('admin.books.store') }}" method="POST" class="space-y-6">
        @csrf
        @include('admin.books._form', [
            'authors' => $authors,
            'genres' => $genres
        ])
    </form>

</div>
@endsection
