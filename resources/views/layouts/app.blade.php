<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jetski Rental - Baywalk Mall Jakarta Utara</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            /* Latar belakang abu-abu muda yang lembut */
        }

        /* Style untuk sticky navbar agar tetap di atas */
        .sticky-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            /* Pastikan navbar di atas konten lain */
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-50">

    <nav class="bg-blue-600 text-white p-4 sticky-nav shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo/Nama Brand -->
            <a href="/" class="text-2xl font-bold tracking-wide">Jetski Rental Baywalk</a>

            <!-- Navigation Links (Desktop) -->
            <div class="hidden md:flex space-x-6 items-center">
                <a href="/about"
                    class="hover:text-blue-200 transition duration-200 ease-in-out {{ Request::is('/') ? 'underline font-bold text-yellow-300' : '' }}">
                    Sertifikasi
                </a>
                <a href="/"
                    class="hover:text-blue-200 transition duration-200 ease-in-out {{ Request::is('/') ? 'underline font-bold text-yellow-300' : '' }}">
                    Beranda
                </a>

                @auth
                    <a href="{{ route('backend.v_index.index') }}"
                        class="hover:text-blue-200 transition duration-200 ease-in-out {{ Request::is('dashboard') ? 'underline font-bold text-yellow-300' : '' }}">
                        Booking
                    </a>
                    <a href="/about"
                        class="hover:text-blue-200 transition duration-200 ease-in-out {{ Request::is('about') ? 'underline font-bold text-yellow-300' : '' }}">
                        Tentang Kami
                    </a>

                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-md text-sm font-medium transition duration-200">Logout</button>
                    </form>
                @else
                    <a href="/about"
                        class="hover:text-blue-200 transition duration-200 ease-in-out {{ Request::is('about') ? 'underline font-bold text-yellow-300' : '' }}">
                        Tentang Kami
                    </a>
                    <a href="/login"
                        class="bg-yellow-400 hover:bg-yellow-500 text-blue-800 font-medium px-3 py-1 rounded-md text-sm transition duration-200">
                        Login
                    </a>
                @endauth
            </div>
            <!-- Mobile Menu Button (Hamburger Icon) -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white focus:outline-none focus:text-blue-200">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-4 6h4"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default, toggled by JS) -->
        <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-3 text-center bg-blue-700 py-3 rounded-b-lg">
            <a href="/" class="block px-4 py-2 text-sm hover:bg-blue-600 rounded-md">Beranda</a>
            <a href="/about" class="block px-4 py-2 text-sm hover:bg-blue-600 rounded-md">Tentang Kami</a>
            @auth
                <a href="{{ route('backend.v_index.index') }}" class="block px-4 py-2 text-sm hover:bg-blue-600 rounded-md">Booking</a>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit"
                        class="block w-full text-left px-4 py-2 text-sm hover:bg-blue-600 rounded-md">Logout</button>
                </form>
            @else
                <a href="/login" class="block px-4 py-2 text-sm hover:bg-blue-600 rounded-md">Login</a>
            @endauth
        </div>
    </nav>

    {{-- PERUBAHAN: Kelas container dan padding dihapus dari <main> --}}
        {{-- Setiap halaman sekarang bertanggung jawab atas layoutnya sendiri --}}
        <main>
            {{-- PERUBAHAN: Blok notifikasi dihapus dari layout utama --}}
            {{-- Ini untuk mencegah notifikasi ganda dan menyerahkannya ke masing-masing view --}}
            @yield('content')
        </main>

        <!-- JavaScript for Mobile Menu Toggle -->
        <script>
            document.getElementById('mobile-menu-button').addEventListener('click', function () {
                var mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.remove('hidden');
                } else {
                    mobileMenu.classList.add('hidden');
                }
            });
        </script>
        @stack('scripts')
</body>

</html>