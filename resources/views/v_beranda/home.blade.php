@extends('layouts.app')

@section('content')
    <!-- Hero Section - Tema Pantai -->
    <div class="relative bg-gradient-to-r from-blue-500 to-blue-700 py-20 rounded-b-xl shadow-lg overflow-hidden">
        <!-- Gambar latar belakang pantai -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/home1.svg') }}" alt="Latar Belakang Pantai"
                class="w-full h-full object-cover opacity-70">
            <div class="absolute inset-0 bg-gradient-to-t from-blue-800 to-transparent"></div>
        </div>

        <div class="relative z-10 text-center text-white max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> {{-- Added max-w and px
            for inner content --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-md animate-fade-in-down">Selamat
                Datang di Jetski Rental Baywalk</h1>
            <p class="text-xl sm:text-2xl mb-6 drop-shadow-sm animate-fade-in-up">Nikmati sensasi berkendara jetski di
                perairan Jakarta!</p>
            <a href="#packages-section"
                class="inline-block bg-white text-blue-700 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-100 transform hover:scale-105 transition duration-300 ease-in-out">
                Lihat Paket Kami
            </a>
        </div>
    </div>

    <!-- Bagian Paket Jetski -->
    <div id="packages-section" class="py-16 bg-gray-50"> {{-- Removed px-* here --}}
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-10 text-center">Pilih Petualangan Anda</h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"> {{-- Added px for
            inner content --}}
            @foreach($packages as $package)
                <div
                    class="bg-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300 ease-in-out flex flex-col justify-between border-t-4 border-blue-500">
                    <div>
                        <h3 class="text-2xl font-bold text-blue-700 mb-2">{{ $package->name }}</h3>
                        <p class="text-gray-600 mb-3">Durasi: <span class="font-semibold">{{ $package->duration }} menit</span>
                        </p>
                        <p class="text-4xl font-extrabold text-green-600 mb-4">{{ $package->formatted_price }}</p>
                        @if($package->description)
                            <p class="text-gray-500 mb-4 text-sm">{{ $package->description }}</p>
                        @endif
                    </div>
                    <div class="mt-auto">
                        @auth
                            <a href="/dashboard"
                                class="w-full inline-block text-center bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-200 ease-in-out">
                                Pesan Sekarang
                            </a>
                        @else
                            <a href="/login"
                                class="w-full inline-block text-center bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium transition duration-200 ease-in-out">
                                Login untuk Pesan
                            </a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Bagian Tentang Kami -->
    <div class="py-16 bg-blue-800 text-white"> {{-- Removed px-* here --}}
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"> {{-- Added px for inner content --}}
            <h2 class="text-3xl sm:text-4xl font-bold mb-6 text-center text-white">Tentang Kami</h2>
            <div class="text-white space-y-6 text-lg text-center leading-relaxed">
                <p>Jetski Rental Baywalk adalah penyedia layanan penyewaan jetski terpercaya yang berlokasi di Baywalk
                    Mall Jakarta Utara. Kami menawarkan pengalaman berkendara jetski yang aman, menyenangkan, dan tak
                    terlupakan di perairan Jakarta.</p>

                {{-- <p>Dengan armada jetski berkualitas tinggi, terawat dengan baik, dan tim instruktur yang berpengalaman serta
                    bersertifikat, kami berkomitmen untuk memberikan pelayanan terbaik dan memastikan setiap petualangan
                    Anda di laut berjalan lancar dan aman.</p> --}}

                <div class="grid md:grid-cols-2 gap-8 mt-10">
                    <div class="text-center bg-blue-700 p-6 rounded-lg shadow-md">
                        <h3 class="text-2xl font-semibold mb-3">Lokasi Kami</h3>
                        <p class="opacity-90">Baywalk Mall Jakarta Utara</p>
                        <p class="opacity-90">Jl. Boulevard Barat Raya</p>
                        <p class="opacity-90">Kelapa Gading, Jakarta Utara</p>
                        <a href="https://www.google.com/maps/place/Seadoo+Safari+Baywalk/@-6.1069673,106.7785015,20.17z/data=!3m1!5s0x2e6a1da5a44a7b7f:0x51d5eeb181fa4942!4m14!1m7!3m6!1s0x2e6a1da4559545a7:0xba8f1565cc043679!2sBaywalk+Mall!8m2!3d-6.1077144!4d106.7792084!16s%2Fg%2F1ywpnvqjq!3m5!1s0x2e6a1d5611047073:0x1770a683e2398b4a!8m2!3d-6.1068249!4d106.7784185!16s%2Fg%2F11ty0f2srr?entry=ttu&g_ep=EgoyMDI1MDYzMC4wIKXMDSoASAFQAw%3D%3D" target="_blank"
                            class="inline-block mt-4 text-blue-200 hover:text-blue-100 underline text-sm">Lihat di Peta</a>
                    </div>
                    <div class="text-center bg-blue-700 p-6 rounded-lg shadow-md">
                        <h3 class="text-2xl font-semibold mb-3">Jam Operasional</h3>
                        <p class="opacity-90">Senin - Minggu: 09:00 - 18:00</p>
                        <p class="text-sm opacity-80 mt-2">(Waktu dapat berubah sewaktu-waktu tergantung cuaca dan kondisi
                            laut)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Footer (Optional) -->
    <footer class="bg-gray-800 text-white py-6 text-center text-sm">
        <p>&copy; {{ date('Y') }} Jetski Rental Baywalk. All rights reserved.</p>
    </footer>

    <style>
        /* Custom keyframes for animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 1s ease-out forwards;
        }

        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
            animation-delay: 0.3s;
            /* Delay for a staggered effect */
        }
    </style>
@endsection