<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bookstore - Pengguna')</title>

    {{-- 🎨 Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#EEF2FF',
                            600: '#4F46E5',
                            700: '#4338CA',
                        },
                    },
                }
            }
        };
    </script>

    {{-- 🧠 Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100 flex flex-col min-h-screen transition-colors duration-300">

    {{-- 🌐 NAVBAR --}}
    <nav class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                {{-- 📘 Logo --}}
                <a href="{{ route('user.home') }}" class="flex items-center gap-2 text-xl font-extrabold text-primary-700 dark:text-primary-400 hover:text-primary-600 transition">
                    <span>📚</span> Bookstore
                </a>

                {{-- 🧭 Menu Navigasi --}}
                <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('user.books') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition">Buku</a>
                    <a href="{{ route('user.cart') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition">Keranjang</a>
                    <a href="{{ route('about') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition">Tentang</a>
                    <a href="{{ route('contact') }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition">Kontak</a>
                </div>

                {{-- 👤 Profil & Toggle --}}
                <div class="flex items-center gap-4">
                    {{-- 🌙 Toggle Mode --}}
                    <button id="dark-toggle" class="text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition">
                        <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 3.75A6.25 6.25 0 1016.25 10 6.25 6.25 0 0010 3.75zm0 11A4.75 4.75 0 1114.75 10 4.76 4.76 0 0110 14.75z"/>
                        </svg>
                        <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                        </svg>
                    </button>

                    {{-- Nama user + Logout --}}
                    @auth
                        <span class="text-sm text-gray-700 dark:text-gray-300 font-medium hidden sm:inline">👋 {{ Auth::user()->name }}</span>
                        <form action="{{ route('user.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1.5 rounded-md font-semibold shadow-sm transition">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>

                {{-- 📱 Menu Mobile --}}
                <button id="menu-toggle" class="md:hidden text-gray-700 dark:text-gray-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- 📱 Dropdown Menu Mobile --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
            <div class="flex flex-col py-3 px-6 space-y-2 text-sm font-medium">
                <a href="{{ route('user.books') }}" class="hover:text-primary-600 dark:hover:text-primary-400">📘 Buku</a>
                <a href="{{ route('user.cart') }}" class="hover:text-primary-600 dark:hover:text-primary-400">🛒 Keranjang</a>
                <a href="{{ route('about') }}" class="hover:text-primary-600 dark:hover:text-primary-400">ℹ️ Tentang</a>
                <a href="{{ route('contact') }}" class="hover:text-primary-600 dark:hover:text-primary-400">📩 Kontak</a>
            </div>
        </div>
    </nav>

    {{-- ⚡ FLASH MESSAGE --}}
    <div class="max-w-5xl mx-auto mt-4 px-4 space-y-3 w-full">
        @if(session('success'))
            <div class="p-3 bg-green-50 dark:bg-green-900/40 border border-green-400 text-green-700 dark:text-green-300 rounded-md text-sm shadow-sm">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-3 bg-red-50 dark:bg-red-900/40 border border-red-400 text-red-700 dark:text-red-300 rounded-md text-sm shadow-sm">
                ❌ {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- 📦 KONTEN UTAMA --}}
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-10 transition">
        @yield('content')
    </main>

    {{-- ⚓ FOOTER --}}
    <footer class="bg-gray-100 dark:bg-gray-800 border-t border-gray-300 dark:border-gray-700 text-center py-5">
        <p class="text-sm text-gray-600 dark:text-gray-400">
            © {{ date('Y') }} <span class="font-semibold text-primary-600 dark:text-primary-400">Bookstore</span> •
            Dibuat dengan <span class="text-red-500">❤</span> oleh <strong>Villian Shah</strong>
        </p>
    </footer>

    {{-- ⚙️ SCRIPT --}}
    <script>
        // 🌙 Dark Mode Toggle
        const html = document.documentElement;
        const darkToggle = document.getElementById('dark-toggle');
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        }

        darkToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            localStorage.theme = isDark ? 'dark' : 'light';
            sunIcon.classList.toggle('hidden', !isDark);
            moonIcon.classList.toggle('hidden', isDark);
        });

        // 📱 Mobile Menu
        document.getElementById('menu-toggle')?.addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
