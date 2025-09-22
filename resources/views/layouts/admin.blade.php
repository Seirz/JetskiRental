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
    @stack('scripts')
</head>

<body class="bg-gray-50">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Jetski Rental Baywalk</h1>
            <div class="space-x-4">
                {{-- <a href="/" class="hover:text-blue-200">Beranda</a> --}}
                @auth
                    <a href="{{ route('backend.v_index.index') }}" class="hover:text-blue-200">Dashboard</a>
                    <a href="{{ route('backend.bookings.index') }}" class="hover:text-blue-200">Booking</a>
                    <a href="{{ route('backend.jetskipackages.index') }}" class="hover:text-blue-200">Package</a>
                    <a href="{{ route('backend.users.index') }}" class="hover:text-blue-200">Management User</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-200">Logout</button>
                    </form>
                @else
                    <a href="/login" class="hover:text-blue-200">Akun</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto py-8 px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>