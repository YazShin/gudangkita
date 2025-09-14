<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GudangKita - Sistem Manajemen Inventaris</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Smooth fade-in animation */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s ease-in-out;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="antialiased font-sans bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <div class="min-h-screen flex flex-col">
        {{-- Navbar --}}
        <header class="sticky top-0 z-50 bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">
                    Gudang<span class="text-indigo-600">Kita</span>
                </h1>
                <nav class="space-x-6 text-sm font-medium">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-indigo-600 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 transition">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700 transition shadow">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        {{-- Hero Section --}}
        <main class="flex-grow flex items-center justify-center text-center px-6 fade-in">
            <div class="max-w-3xl">
                <h2 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight">
                    Manajemen Inventaris <span class="text-indigo-600">Modern</span>
                </h2>
                <p class="mt-6 text-lg sm:text-xl text-gray-500">
                    Kelola stok barang Anda secara efisien, pantau setiap pergerakan, 
                    dan buat keputusan berbasis data akurat dengan <strong>GudangKita</strong>.
                </p>
                <div class="mt-8 flex justify-center gap-4">
                    <a href="{{ route('dashboard') }}" 
                       class="px-8 py-3 rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 
                              shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                        🚀 Mulai Kelola
                    </a>
                    <a href="#fitur"
                       class="px-8 py-3 rounded-lg text-indigo-600 bg-white border border-indigo-600 
                              hover:bg-indigo-50 transition">
                        Lihat Fitur
                    </a>
                </div>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="py-6 bg-gray-100 text-center text-sm text-gray-500">
            <p>© {{ date('Y') }} GudangKita. All rights reserved.</p>
            <p class="mt-2">Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})</p>
        </footer>
    </div>

    {{-- JavaScript buat animasi fade-in --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const fadeEls = document.querySelectorAll(".fade-in");
            fadeEls.forEach(el => {
                setTimeout(() => el.classList.add("visible"), 300);
            });
        });
    </script>
</body>
</html>
