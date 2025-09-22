@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-4xl mx-auto">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Detail Booking</h1>
                    <p class="text-gray-600 mt-1">Kode Booking: <span
                            class="font-semibold text-blue-600">{{ $booking->booking_code }}</span></p>
                </div>
                <a href="{{ route('backend.bookings.index') }}"
                    class="mt-4 sm:mt-0 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg shadow-sm transition duration-200 ease-in-out">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            {{-- Main Content Card --}}
            <div class="bg-white shadow-xl rounded-xl p-6 lg:p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    {{-- Kolom 1: Detail Booking --}}
                    <div class="md:col-span-2 space-y-5">
                        <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Informasi Booking</h3>
                        <div class="flex">
                            <p class="font-semibold w-32 text-gray-500">Paket Jetski</p>
                            <p class="flex-grow text-gray-800">: {{ $booking->jetskiPackage->name }}</p>
                        </div>
                        <div class="flex">
                            <p class="font-semibold w-32 text-gray-500">Durasi</p>
                            <p class="flex-grow text-gray-800">: {{ $booking->jetskiPackage->duration }} menit</p>
                        </div>
                        <div class="flex">
                            <p class="font-semibold w-32 text-gray-500">Jadwal</p>
                            <p class="flex-grow text-gray-800">:
                                {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }} pukul
                                {{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</p>
                        </div>
                        <div class="flex">
                            <p class="font-semibold w-32 text-gray-500">Status Booking</p>
                            <p class="flex-grow text-gray-800">:
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    @if($booking->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status == 'confirmed') bg-green-100 text-green-800
                                    @elseif($booking->status == 'completed') bg-blue-100 text-blue-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    {{-- Kolom 2: Detail Pembayaran --}}
                    <div class="space-y-5">
                        <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Informasi Pembayaran</h3>
                        <div class="flex">
                            <p class="font-semibold w-32 text-gray-500">Total Harga</p>
                            <p class="flex-grow text-gray-800 font-bold">: Rp
                                {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex">
                            <p class="font-semibold w-32 text-gray-500">Order ID</p>
                            <p class="flex-grow text-gray-800">: {{ $booking->order_id }}</p>
                        </div>
                        <div class="flex items-center">
                            <p class="font-semibold w-32 text-gray-500">Status Bayar</p>
                            <div class="flex-grow text-gray-800">:
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                    @if(in_array($booking->payment_status, ['capture', 'settlement', 'paid'])) bg-green-100 text-green-800
                                    @elseif($booking->payment_status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($booking->payment_status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Detail Pelanggan & Catatan --}}
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Detail Pelanggan --}}
                        <div class="space-y-5">
                            <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Informasi Pelanggan</h3>
                            <div class="flex">
                                <p class="font-semibold w-32 text-gray-500">Nama</p>
                                <p class="flex-grow text-gray-800">: {{ $booking->user->name }}</p>
                            </div>
                            <div class="flex">
                                <p class="font-semibold w-32 text-gray-500">Email</p>
                                <p class="flex-grow text-gray-800">: {{ $booking->user->email }}</p>
                            </div>
                            <div class="flex">
                                <p class="font-semibold w-32 text-gray-500">No. Telepon</p>
                                <p class="flex-grow text-gray-800">: {{ $booking->user->phone ?? '-' }}</p>
                            </div>
                        </div>
                        {{-- Catatan --}}
                        <div class="space-y-5">
                            <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Catatan</h3>
                            <div
                                class="bg-gray-50 p-3 rounded-md border border-gray-200 leading-relaxed italic text-gray-600">
                                {{ $booking->notes ?? 'Tidak ada catatan tambahan.' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('backend.bookings.edit', $booking->id) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-5 rounded-lg shadow transition duration-200 ease-in-out">
                        Edit Booking
                    </a>
                    <form action="{{ route('backend.bookings.destroy', $booking->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-5 rounded-lg shadow transition duration-200 ease-in-out">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection