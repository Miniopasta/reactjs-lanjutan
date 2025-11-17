@props([
    'title' => 'Judul',
    'value' => 0,
    'color' => 'blue',
    'icon'  => '📘',
])

@php
    // 🎨 Warna tema utama
    $colorClasses = [
        'blue'   => 'text-blue-600 bg-blue-50',
        'green'  => 'text-green-600 bg-green-50',
        'purple' => 'text-purple-600 bg-purple-50',
        'red'    => 'text-red-600 bg-red-50',
        'yellow' => 'text-yellow-600 bg-yellow-50',
        'indigo' => 'text-indigo-600 bg-indigo-50',
        'orange' => 'text-orange-600 bg-orange-50',
    ];

    // 🧠 Gunakan fallback abu-abu jika warna tidak ditemukan
    $selectedColor = $colorClasses[$color] ?? 'text-gray-700 bg-gray-50';
@endphp

<div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center justify-between shadow-sm hover:shadow-md transition-all duration-200">
    {{-- 📊 Kiri: Informasi Utama --}}
    <div>
        <p class="text-sm text-gray-500 font-medium">{{ $title }}</p>
        <h2 class="text-3xl font-extrabold text-gray-800 mt-1 leading-tight">
            {{ $value }}
        </h2>
    </div>

    {{-- 🎯 Kanan: Ikon --}}
    <div class="{{ $selectedColor }} p-3 rounded-full text-3xl shadow-sm">
        {{ $icon }}
    </div>
</div>
