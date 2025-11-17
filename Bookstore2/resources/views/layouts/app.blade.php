<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <nav class="bg-indigo-600 text-white py-3">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <a href="/admin" class="font-bold text-lg">📘 Bookstore Admin</a>
            <div class="space-x-4">
                <a href="/admin/genres" class="hover:underline">Genres</a>
                <a href="/admin/authors" class="hover:underline">Authors</a>
            </div>
        </div>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>
</body>
</html>
