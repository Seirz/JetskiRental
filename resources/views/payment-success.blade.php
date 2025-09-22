@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-cyan-50 py-12 px-4">
        <div class="max-w-4xl mx-auto">
            {{-- Success Header --}}
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="bg-green-100 rounded-full p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h1>
                <p class="text-gray-600 text-lg">Terima kasih, pesanan jetski Anda telah kami konfirmasi.</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                {{-- Booking Details --}}
                <div class="bg-white rounded-xl shadow-xl border-0 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white p-4">
                        <h3 class="font-bold text-lg flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h2a2 2 0 002-2V4a2 2 0 00-2-2H9z" />
                                <path d="M4 12a2 2 0 012-2h10a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z" />
                            </svg>
                            Detail Pesanan
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center">
                            {{-- PERBAIKAN: Menampilkan booking_code --}}
                            <span class="text-gray-600">Kode Booking:</span>
                            <span class="font-mono bg-gray-100 text-gray-800 px-2 py-1 rounded-md text-sm">
                                {{ $booking->booking_code }}
                            </span>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Paket Jetski</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Paket:</span>
                                    <span class="font-medium text-right">{{ $booking->jetskiPackage->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Durasi:</span>
                                    <span class="font-medium">{{ $booking->jetskiPackage->duration }} menit</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Jadwal Booking</h4>
                            <div class="space-y-2">
                                <div class="flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Informasi Pelanggan</h4>
                            <div class="space-y-2">
                                <div class="flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>{{ $booking->user->name }}</span>
                                </div>
                                <div class="text-sm text-gray-600 pl-8">
                                    <p>{{ $booking->user->email }}</p>
                                    <p>{{ $booking->user->phone }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payment Information --}}
                <div class="bg-white rounded-xl shadow-xl border-0 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-600 to-emerald-600 text-white p-4">
                        <h3 class="font-bold text-lg flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                                <path fill-rule="evenodd"
                                    d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h2a1 1 0 100-2H9z"
                                    clip-rule="evenodd" />
                            </svg>
                            Informasi Pembayaran
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-green-600 mb-2">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </div>
                            {{-- PERBAIKAN: Menampilkan status pembayaran dinamis --}}
                            <span class="px-3 py-1 text-sm font-semibold rounded-full
                                @if(in_array($booking->payment_status, ['capture', 'settlement', 'paid'])) bg-green-100 text-green-800 border-green-200
                                @else bg-yellow-100 text-yellow-800 border-yellow-200 @endif">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                        </div>

                        <div class="border-t pt-4 space-y-3">
                            {{-- PENAMBAHAN: Menampilkan Order ID dari Midtrans --}}
                            <div class="flex justify-between">
                                <span class="text-gray-600">ID Transaksi Midtrans:</span>
                                <span class="font-mono text-sm">{{ $booking->order_id ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Metode Pembayaran:</span>
                                <span class="font-medium">{{ $booking->payment_method ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Waktu Pembayaran:</span>
                                <span
                                    class="font-medium">{{ $booking->payment_time ?? now()->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <h4 class="font-semibold text-blue-800 mb-2">Langkah Selanjutnya:</h4>
                                <ul class="text-sm text-blue-700 list-disc list-inside space-y-1">
                                    <li>Bukti pembayaran telah dikirim ke email Anda.</li>
                                    <li>Tiba di lokasi 15 menit sebelum waktu booking.</li>
                                    <li>Tunjukkan kartu identitas dan bukti pembayaran ini.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('backend.v_index.index') }}"
                    class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg shadow-lg transition duration-300 ease-in-out flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <a href="#"
                    class="w-full sm:w-auto text-center border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-8 py-3 rounded-lg shadow-lg transition duration-300 ease-in-out flex items-center justify-center gap-2 bg-transparent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                            clip-rule="evenodd" />
                    </svg>
                    Unduh Bukti Pembayaran
                </a>
            </div>
        </div>
    </div>
@endsection