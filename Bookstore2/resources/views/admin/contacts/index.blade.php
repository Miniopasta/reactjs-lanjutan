@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
<div class="p-6 bg-white rounded-lg shadow-sm border border-gray-200">
    
    {{-- 🏷️ Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📬 Pesan Kontak</h1>

        <a href="{{ route('contact') }}" 
           class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md shadow-sm transition">
            ✉️ Kirim Pesan Baru
        </a>
    </div>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm shadow-sm">
            {{ session('success') }}
        </div>
    @elseif(session('error'))
        <div class="p-3 mb-4 bg-red-100 border border-red-400 text-red-700 rounded-md text-sm shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- 📋 Tabel Pesan --}}
    @if($contacts->isEmpty())
        <p class="text-gray-500 text-sm text-center py-6 italic">
            Belum ada pesan masuk.
        </p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full border text-sm">
                <thead class="bg-gray-100 text-gray-700 font-semibold">
                    <tr>
                        <th class="border px-3 py-2 text-left">Nama</th>
                        <th class="border px-3 py-2 text-left">Email</th>
                        <th class="border px-3 py-2 text-left">Pesan</th>
                        <th class="border px-3 py-2 text-left">Dikirim</th>
                        <th class="border px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach ($contacts as $contact)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="border px-3 py-2 font-medium text-gray-800">
                                {{ $contact->name }}
                            </td>
                            <td class="border px-3 py-2 text-gray-600">
                                <a href="mailto:{{ $contact->email }}" class="text-indigo-600 hover:underline">
                                    {{ $contact->email }}
                                </a>
                            </td>
                            <td class="border px-3 py-2 text-gray-700">
                                {{ Str::limit($contact->message, 80) }}
                            </td>
                            <td class="border px-3 py-2 text-gray-500 whitespace-nowrap">
                                {{ $contact->created_at->diffForHumans() }}
                            </td>
                            <td class="border px-3 py-2 text-center">
                                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus pesan ini? 🗑️')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- 📄 Pagination --}}
        <div class="mt-6">
            {{ $contacts->links('pagination::tailwind') }}
        </div>
    @endif
</div>
@endsection
