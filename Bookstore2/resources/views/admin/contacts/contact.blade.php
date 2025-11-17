@extends('layouts.admin')

@section('title', 'Hubungi Kami')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-sm border border-gray-200">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">📞 Hubungi Kami</h1>

    <p class="text-gray-600 mb-6">
        Jika kamu memiliki pertanyaan, saran, atau ingin bekerja sama dengan kami — silakan isi formulir di bawah ini.
        Tim kami akan segera menanggapi pesanmu secepat mungkin.
    </p>

    {{-- ✅ Formulir Kontak --}}
    <form method="POST" action="{{ route('contact.send') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" required
                   placeholder="Masukkan nama kamu..."
                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required
                   placeholder="Alamat email aktif..."
                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
            <textarea name="message" required rows="5"
                      placeholder="Tulis pesan kamu di sini..."
                      class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-md text-sm shadow-sm transition">
            Kirim Pesan
        </button>
    </form>

    {{-- ✅ Info Tambahan --}}
    <div class="mt-8 border-t pt-4 text-sm text-gray-600">
        <p>Atau hubungi kami langsung di:</p>
        <ul class="mt-2 space-y-1">
            <li>📧 Email: <a href="mailto:info@bookstore.com" class="text-indigo-600 hover:underline">info@bookstore.com</a></li>
            <li>📞 Telepon: <span class="text-gray-800">+62 812 3456 7890</span></li>
            <li>🏢 Alamat: <span class="text-gray-800">Jl. Laravel No. 5, Jakarta</span></li>
        </ul>
    </div>
</div>
@endsection
