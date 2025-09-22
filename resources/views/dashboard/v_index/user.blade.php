@extends('layouts.app')

@push('styles')
    {{-- Menambahkan style khusus untuk halaman ini --}}
    <style>
        .loading-spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-left-color: #ffffff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p class="font-bold">Berhasil</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p class="font-bold">Gagal</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Pengguna</h1>
            <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}!</p>
        </div>

        <div class="grid lg:grid-cols-5 gap-8">
            {{-- Kolom Kiri: Form Booking atau Pesan Peringatan --}}
            <div class="lg:col-span-3">
                @if($hasPendingBooking)
                    <div class="bg-white rounded-lg shadow-xl p-6 md:p-8 h-full flex flex-col justify-center">
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-6 rounded-lg">
                            <h3 class="font-bold text-xl">Anda Memiliki Tagihan Tertunda</h3>
                            <p class="mt-2">Anda memiliki pesanan yang belum dibayar. Silakan selesaikan pembayaran pada riwayat
                                booking di samping sebelum dapat membuat pesanan baru.</p>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow-xl p-6 md:p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Formulir Pemesanan Jetski</h2>

                        <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" class="space-y-5">
                            @csrf
                            <input type="hidden" name="total_price" id="total_price_input">
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label for="full_name" class="block text-gray-700 text-sm font-bold mb-2">Nama
                                        Lengkap</label>
                                    <input type="text" id="full_name" value="{{ auth()->user()->name }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed"
                                        readonly>
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                                    <input type="email" id="email" value="{{ auth()->user()->email }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md bg-gray-100 cursor-not-allowed"
                                        readonly>
                                </div>
                            </div>
                            <div>
                                <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Nomor Telepon</label>
                                <input type="tel" id="phone" name="phone" value="{{ auth()->user()->phone ?? '' }}" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Contoh: 081234567890">
                            </div>
                            <div>
                                <label for="jetski_package_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih
                                    Paket</label>
                                <select id="jetski_package_id" name="jetski_package_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="" disabled selected>-- Pilih Paket Jetski --</option>
                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}" data-price="{{ $package->price }}">
                                            {{ $package->name }} - {{ $package->duration }} menit
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label for="booking_date" class="block text-gray-700 text-sm font-bold mb-2">Tanggal
                                        Booking</label>
                                    <input type="date" id="booking_date" name="booking_date" required
                                        min="{{ now()->addDay()->format('Y-m-d') }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="booking_time" class="block text-gray-700 text-sm font-bold mb-2">Waktu
                                        Booking</label>
                                    <input type="time" id="booking_time" name="booking_time" required min="08:00" max="18:00"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                            <div class="pt-4 flex justify-between items-center text-xl font-bold text-gray-800">
                                <span>Total Harga:</span>
                                <span id="display_total_price" class="text-blue-600">Rp 0</span>
                            </div>
                            <div class="pt-4">
                                <button type="submit" id="bookNowButton"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300 ease-in-out flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                                    disabled>
                                    Pesan Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan: Riwayat Booking --}}
            <div class="lg:col-span-2 bg-white rounded-lg shadow-xl p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-4">Riwayat Booking Anda</h2>
                <div id="booking-history" class="space-y-4 max-h-[600px] overflow-y-auto pr-2">
                    @forelse($bookings as $booking)
                        <div class="border border-gray-200 rounded-lg p-4 transition hover:shadow-md hover:border-blue-300">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-semibold text-gray-800">{{ $booking->jetskiPackage->name }}</h3>
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                            @if(in_array($booking->payment_status, ['capture', 'settlement', 'paid'])) bg-green-100 text-green-800
                                            @elseif($booking->payment_status == 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </div>

                            <p class="text-gray-600 text-sm">
                                Kode Booking: {{ $booking->booking_code }} <br>
                                Jadwal: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }},
                                {{ date('H:i', strtotime($booking->booking_time)) }}
                            </p>

                            <div class="flex justify-between items-center mt-4">
                                <p class="text-gray-800 font-bold text-lg">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </p>

                                @if($booking->payment_status == 'pending')
                                    <button
                                        class="pay-now-button bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg shadow"
                                        data-snap-token="{{ $booking->snap_token }}">
                                        Bayar
                                    </button>
                                @elseif(in_array($booking->payment_status, ['paid', 'settlement', 'capture']))
                                    <a href="{{ route('payment.success', ['booking_code' => $booking->booking_code]) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow">
                                        Lihat Tiket
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Anda belum memiliki riwayat booking.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Script Midtrans --}}
    @if (config('midtrans.is_production'))
        <script type="text/javascript" src="https://app.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    @else
        <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // === DOM ELEMENTS ===
            const packageSelect = document.getElementById('jetski_package_id');
            const displayPriceElement = document.getElementById('display_total_price');
            const totalPriceInput = document.getElementById('total_price_input');
            const bookingForm = document.getElementById('bookingForm');
            const bookNowButton = document.getElementById('bookNowButton');

            // === FORM VALIDATION & BUTTON STATE ===
            if (bookingForm) {
                const requiredInputs = bookingForm.querySelectorAll('[required]');
                const validateForm = () => {
                    let allFilled = true;
                    requiredInputs.forEach(input => {
                        if (!input.value) {
                            allFilled = false;
                        }
                    });
                    bookNowButton.disabled = !allFilled;
                };

                const updatePrice = () => {
                    const selectedOption = packageSelect.options[packageSelect.selectedIndex];
                    const price = selectedOption.dataset.price || 0;
                    displayPriceElement.innerText = `Rp ${parseInt(price).toLocaleString('id-ID')}`;
                    totalPriceInput.value = price;
                    validateForm();
                };

                bookingForm.addEventListener('input', validateForm);
                packageSelect.addEventListener('change', updatePrice);
                validateForm();
            }


            // === PAYMENT BUTTON HANDLER ===
            document.querySelectorAll('.pay-now-button').forEach(button => {
                button.addEventListener('click', function () {
                    const snapToken = this.dataset.snapToken;
                    if (snapToken) {
                        snap.pay(snapToken, {
                            onSuccess: function (result) {
                                // result.order_id dari Midtrans berisi booking_code kita
                                window.location.href = '{{ route("payment.success") }}?booking_code=' + result.order_id;
                            },
                            onPending: function (result) {
                                alert("Pembayaran Anda sedang diproses.");
                                window.location.reload();
                            },
                            onError: function (result) {
                                alert("Pembayaran gagal!");
                            },
                            onClose: function () {
                                console.log('Popup ditutup tanpa menyelesaikan pembayaran.');
                            }
                        });
                    } else {
                        alert('Token pembayaran tidak ditemukan!');
                    }
                });
            });
        });
    </script>
@endpush