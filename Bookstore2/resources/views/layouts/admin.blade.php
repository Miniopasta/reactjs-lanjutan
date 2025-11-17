<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Bookstore')</title>

    {{-- 🎨 Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- ⚙️ Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body 
    class="bg-gray-100 min-h-screen text-gray-800 flex flex-col"
    x-data="{ 
        showToast: false, 
        toastMessage: '', 
        toastType: '', 
        cartCount: {{ session('cart') ? count(session('cart')) : 0 }} 
    }"
    @cart-updated.window="cartCount = $event.detail"
>

    {{-- 🌐 Navbar (hanya tampil kalau bukan halaman login/register) --}}
    @if (!Request::is('admin/login') && !Request::is('admin/register'))
        <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">

                    {{-- 📘 Logo --}}
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-lg font-extrabold text-indigo-700 hover:text-indigo-800 transition">
                        📚 <span>Bookstore Admin</span>
                    </a>

                    {{-- 🧭 Navigasi --}}
                    <div class="hidden md:flex items-center space-x-6 text-sm font-medium">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 transition">Dashboard</a>
                        <a href="{{ route('admin.genres.index') }}" class="hover:text-indigo-600 transition">Genres</a>
                        <a href="{{ route('admin.authors.index') }}" class="hover:text-indigo-600 transition">Authors</a>
                        @if(Route::has('admin.books.index'))
                            <a href="{{ route('admin.books.index') }}" class="hover:text-indigo-600 transition">Books</a>
                        @endif

                        {{-- 🛒 Keranjang --}}
                        @if(Route::has('admin.cart.index'))
                            <a href="{{ route('admin.cart.index') }}" class="relative flex items-center hover:text-indigo-600 transition">
                                🛒 <span class="ml-1">Cart</span>
                                <span 
                                    x-show="cartCount > 0"
                                    x-text="cartCount"
                                    class="absolute -top-2 -right-3 bg-red-600 text-white text-xs font-bold rounded-full px-1.5 py-0.5">
                                </span>
                            </a>
                        @endif

                        {{-- 📞 Info --}}
                        <a href="{{ route('about') }}" class="hover:text-indigo-600 transition">Tentang</a>
                        <a href="{{ route('contact') }}" class="hover:text-indigo-600 transition">Kontak</a>
                    </div>

                    {{-- 👤 User + Logout --}}
                    <div class="flex items-center space-x-4">
                        @auth
                            <span class="text-sm text-gray-600">👋 {{ Auth::user()->name }}</span>
                            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1.5 rounded-md font-semibold shadow-sm transition">
                                    Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    @endif

    {{-- 📦 Main Content --}}
    <main class="flex-grow container max-w-6xl mx-auto mt-8 bg-white rounded-xl shadow p-6">
        @yield('content')
    </main>

    {{-- ⚡ Toast Notification --}}
    <div
        x-show="showToast"
        x-transition.opacity.duration.400ms
        x-init="setTimeout(() => showToast = false, 3000)"
        :class="{
            'bg-green-500': toastType === 'success',
            'bg-red-500': toastType === 'error',
            'bg-gray-600': toastType === ''
        }"
        class="fixed bottom-6 right-6 text-white font-semibold py-2 px-4 rounded-lg shadow-lg z-50"
        x-text="toastMessage">
    </div>

    {{-- 🚀 Toast dari Session --}}
    <script>
        document.addEventListener('alpine:init', () => {
            setTimeout(() => {
                const root = document.querySelector('[x-data]');
                if (!root || !root.__x) return;

                @if(session('success'))
                    root.__x.$data.toastMessage = "{{ session('success') }}";
                    root.__x.$data.toastType = 'success';
                    root.__x.$data.showToast = true;
                @elseif(session('error'))
                    root.__x.$data.toastMessage = "{{ session('error') }}";
                    root.__x.$data.toastType = 'error';
                    root.__x.$data.showToast = true;
                @endif
            }, 400);
        });
    </script>

    {{-- 🛒 Event Handler Tambah Keranjang --}}
    <script>
        window.addEventListener('add-to-cart', e => {
            const { url } = e.detail;
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: data.count }));
                    const root = document.querySelector('[x-data]');
                    root.__x.$data.toastMessage = data.message;
                    root.__x.$data.toastType = 'success';
                    root.__x.$data.showToast = true;
                }
            })
            .catch(() => {
                const root = document.querySelector('[x-data]');
                root.__x.$data.toastMessage = 'Terjadi kesalahan.';
                root.__x.$data.toastType = 'error';
                root.__x.$data.showToast = true;
            });
        });
    </script>

    {{-- ⚓ Footer --}}
    <footer class="bg-gray-100 border-t border-gray-300 text-center py-4 mt-8 text-sm text-gray-500">
        © {{ date('Y') }} <span class="font-semibold text-indigo-600">Bookstore Admin</span> • Dibuat oleh <strong>Villian Shah</strong>
    </footer>

</body>
</html>
