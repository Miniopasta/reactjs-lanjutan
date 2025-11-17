@extends('layouts.admin')

@section('title', 'Manajemen Penulis')

@section('content')
<div class="p-8 space-y-10">

    {{-- 🧭 Header --}}
    <header class="border-b pb-4 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">✍️ Manajemen Penulis</h1>
            <p class="text-gray-500 mt-1">Kelola data semua penulis di sistem Bookstore.</p>
        </div>
    </header>

    {{-- ✅ Flash Messages --}}
    @if (session('success'))
        <div class="p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- ➕ Form Tambah Penulis --}}
    <section class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-700 mb-5">➕ Tambah Penulis Baru</h2>

        <form action="{{ route('admin.authors.store') }}" method="POST" class="space-y-6">
            @include('admin.authors._form')
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-2 rounded-lg shadow-md transition">
                    + Tambah Penulis
                </button>
            </div>
        </form>
    </section>

    {{-- 📜 Daftar Penulis --}}
    <section class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">📖 Daftar Penulis</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="border px-4 py-3 text-center">#</th>
                        <th class="border px-4 py-3 text-left">Nama</th>
                        <th class="border px-4 py-3 text-left">Email</th>
                        <th class="border px-4 py-3 text-left">Kebangsaan</th>
                        <th class="border px-4 py-3 text-center">Status</th>
                        <th class="border px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($authors as $author)
                        <tr class="{{ $author->deleted_at ? 'bg-red-50' : 'hover:bg-gray-50' }}">
                            <td class="border px-4 py-3 text-center">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-3">{{ $author->name }}</td>
                            <td class="border px-4 py-3">{{ $author->email }}</td>
                            <td class="border px-4 py-3">{{ $author->nationality ?? '-' }}</td>
                            <td class="border px-4 py-3 text-center">
                                @if($author->deleted_at)
                                    <span class="text-red-600 font-medium">Dihapus</span>
                                @else
                                    <span class="text-green-600 font-medium">Aktif</span>
                                @endif
                            </td>

                            {{-- 🔧 Tombol Aksi --}}
                            <td class="border px-4 py-3 text-center space-x-3">

                                {{-- ✏️ Edit --}}
                                @if (!$author->deleted_at)
                                    <a href="{{ route('admin.authors.edit', $author->id) }}"
                                       class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                        ✏️ Edit
                                    </a>
                                @endif

                                {{-- 🗑 Hapus --}}
                                @if (!$author->deleted_at)
                                    <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus penulis ini?')"
                                                class="text-red-600 hover:text-red-800 font-semibold">
                                            🗑 Hapus
                                        </button>
                                    </form>
                                @else
                                    {{-- 🔁 Pulihkan --}}
                                    <form action="{{ route('admin.authors.restore', $author->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="text-green-600 hover:text-green-800 font-semibold">
                                            🔁 Pulihkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-gray-500">
                                Belum ada data penulis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
