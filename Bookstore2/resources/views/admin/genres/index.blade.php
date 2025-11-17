@extends('layouts.app')

@section('title', 'Manajemen Genre')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-2xl">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-3">
        📚 Manajemen Genre
    </h1>

    {{-- 🔹 Pesan sukses --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- 🔹 Form Tambah Genre --}}
    <form action="{{ route('admin.genres.store') }}" method="POST" class="flex gap-3 mb-6">
        @csrf
        <input 
            type="text" 
            name="name" 
            placeholder="Nama genre baru..." 
            class="flex-grow border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 px-4 py-2"
            required
        >
        <button 
            type="submit" 
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg shadow">
            + Tambah
        </button>
    </form>

    {{-- 🔹 Daftar Genre --}}
    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Genre</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Dibuat</th>
                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($genres as $genre)
                <tr class="{{ $genre->deleted_at ? 'bg-red-50' : '' }}">
                    <td class="px-6 py-3 text-sm text-gray-600">{{ $loop->iteration }}</td>
                    <td class="px-6 py-3 text-sm text-gray-800">{{ $genre->name }}</td>
                    <td class="px-6 py-3 text-sm text-gray-600">
                        {{ $genre->formatted_created_at ?? '-' }}
                    </td>
                    <td class="px-6 py-3 text-center space-x-2">
                        @if (!$genre->deleted_at)
                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.genres.destroy', $genre->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus genre ini?')"
                                    class="text-red-600 hover:text-red-800 font-semibold">
                                    Hapus
                                </button>
                            </form>
                        @else
                            {{-- Tombol Restore --}}
                            <form action="{{ route('admin.genres.restore', $genre->id) }}" method="POST" class="inline">
                                @csrf
                                <button 
                                    type="submit"
                                    class="text-green-600 hover:text-green-800 font-semibold">
                                    Pulihkan
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-gray-500 py-4">
                        Tidak ada data genre.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
