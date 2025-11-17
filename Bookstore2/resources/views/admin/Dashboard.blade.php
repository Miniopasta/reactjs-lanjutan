@extends('layouts.admin')

@section('title', '📊 Dashboard Admin')

@section('content')

<div class="p-6 space-y-10">

```
{{-- 🔹 Header --}}
<header class="flex flex-col sm:flex-row items-start sm:items-center justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">📊 Dashboard Admin</h1>
        <p class="text-gray-500 mt-1 text-sm">
            Selamat datang di panel admin Bookstore. Pantau data dan kelola konten di sini.
        </p>
    </div>
</header>

{{-- 🔹 Statistik Ringkas --}}
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    {{-- Total Genre --}}
    <x-dashboard-card 
        title="Total Genre" 
        value="{{ \App\Models\Genre::count() }}" 
        color="blue" 
        icon="🎵" />

    {{-- Total Author --}}
    <x-dashboard-card 
        title="Total Author" 
        value="{{ \App\Models\Author::count() }}" 
        color="green" 
        icon="✍️" />

    {{-- Total Buku --}}
    <x-dashboard-card 
        title="Total Buku" 
        value="{{ \App\Models\Book::count() }}" 
        color="purple" 
        icon="📚" />
</section>

{{-- 🔹 Statistik Buku per Genre --}}
<section class="bg-white border border-gray-200 rounded-xl p-6 shadow-md">
    <h2 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
        📈 Statistik Buku per Genre
    </h2>
    <div class="relative h-[350px] w-full overflow-hidden">
        <canvas id="booksChart"></canvas>
    </div>
</section>

{{-- 🔹 Navigasi Cepat --}}
<section class="bg-gray-50 border border-gray-200 rounded-xl p-6 shadow-sm">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">🚀 Akses Cepat</h2>
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('admin.genres.index') }}"
           class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition shadow">
            Kelola Genre
        </a>

        <a href="{{ route('admin.authors.index') }}"
           class="bg-green-600 text-white px-5 py-2.5 rounded-lg hover:bg-green-700 transition shadow">
            Kelola Author
        </a>

        <a href="{{ route('admin.books.index') }}"
           class="bg-purple-600 text-white px-5 py-2.5 rounded-lg hover:bg-purple-700 transition shadow">
            Kelola Buku
        </a>
    </div>
</section>
```

</div>

{{-- 🔹 Chart.js --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('booksChart');
    if (!ctx) return;

    const labels = {!! json_encode(\App\Models\Genre::pluck('name')) !!};
    const values = {!! json_encode(\App\Models\Genre::withCount('books')->pluck('books_count')) !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Jumlah Buku',
                data: values,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.7)',   // biru
                    'rgba(16, 185, 129, 0.7)',   // hijau
                    'rgba(234, 179, 8, 0.7)',    // kuning
                    'rgba(239, 68, 68, 0.7)',    // merah
                    'rgba(139, 92, 246, 0.7)',   // ungu
                    'rgba(249, 115, 22, 0.7)'    // oranye
                ],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(17, 24, 39, 0.85)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 6
                }
            }
        }
    });
});
</script>

@endsection
