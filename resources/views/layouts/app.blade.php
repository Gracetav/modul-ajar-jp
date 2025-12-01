<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title','Laravel Barang')</title>

        @if (file_exists(public_path('build/manifest.json')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <!-- Vite manifest not found; using CDN fallback for styles and minimal JS -->
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@^3/dist/tailwind.min.css" rel="stylesheet">
            <script>
                // Minimal client-side behavior: mobile menu toggle
                document.addEventListener('DOMContentLoaded', function () {
                    const btn = document.getElementById('menu-toggle');
                    const menu = document.getElementById('mobile-menu');
                    if (btn && menu) {
                        btn.addEventListener('click', function () {
                            const isHidden = menu.classList.contains('hidden');
                            if (isHidden) {
                                menu.classList.remove('hidden');
                                btn.setAttribute('aria-expanded', 'true');
                            } else {
                                menu.classList.add('hidden');
                                btn.setAttribute('aria-expanded', 'false');
                            }
                        });
                    }
                });
            </script>
        @endif
    </head>
    <body class="bg-gray-50 min-h-screen text-gray-800">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ url('/') }}" class="text-2xl font-semibold text-primary">Laravel Barang</a>
                        <nav class="hidden md:flex space-x-3">
                            <a href="{{ route('barang.index') }}" class="text-gray-600 hover:text-primary">Items</a>
                            <a href="{{ route('barang.create') }}" class="text-gray-600 hover:text-primary">Create</a>
                            <a href="#" class="text-gray-600 hover:text-primary">Settings</a>
                        </nav>
                    </div>
                    <div class="md:hidden">
                        <button id="menu-toggle" class="p-2 rounded-md text-gray-600 hover:text-primary focus:outline-none" aria-expanded="false" aria-controls="mobile-menu">
                            ☰
                        </button>
                    </div>
                    <div class="flex items-center space-x-3">
                        <form action="{{ route('barang.index') }}" method="GET" class="hidden sm:flex">
                            <input type="search" name="q" placeholder="Search items..." class="form-input" />
                        </form>
                        <a href="{{ route('barang.create') }}" class="btn">Add Item</a>
                    </div>
                </div>
                <div id="mobile-menu" class="md:hidden hidden">
                    <nav class="px-2 pb-3 space-y-1">
                        <a href="{{ route('barang.index') }}" class="block px-3 py-2 rounded-md text-gray-600 hover:text-primary">Items</a>
                        <a href="{{ route('barang.create') }}" class="block px-3 py-2 rounded-md text-gray-600 hover:text-primary">Create</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-gray-600 hover:text-primary">Settings</a>
                    </nav>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-8">
            @yield('content')
        </main>

        <footer class="text-center text-sm text-gray-500 py-6">
            &copy; {{ date('Y') }} Laravel Barang — Crafted with care.
        </footer>
    </body>
</html>