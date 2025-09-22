@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Tambah Booking Manual</h1>
                <p class="text-gray-600 mt-1">Buat reservasi baru untuk pelanggan secara manual.</p>
            </div>
            <a href="{{ route('backend.bookings.index') }}"
               class="mt-4 sm:mt-0 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg shadow-sm transition duration-200 ease-in-out">
                &larr; Batal & Kembali
            </a>
        </div>

        {{-- Main Form Card --}}
        <div class="bg-white shadow-xl rounded-xl p-6 lg:p-8">
            {{-- Pastikan rute ini mengarah ke method controller yang benar untuk menyimpan booking manual --}}
            <form method="POST" action="{{ route('backend.bookings.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    {{-- Kolom Kiri --}}
                    <div class="space-y-6">
                        <!-- Pilih User -->
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700">Pilih Pelanggan</label>
                            <select name="user_id" id="user_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="" disabled selected>-- Cari dan pilih pelanggan --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" data-phone="{{ $user->phone ?? '' }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                             @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Akan terisi otomatis atau isi manual" />
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Pilih Paket -->
                        <div>
                            <label for="jetski_package_id" class="block text-sm font-medium text-gray-700">Pilih Paket</label>
                            <select name="jetski_package_id" id="jetski_package_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="" disabled selected>-- Pilih paket jetski --</option>
                                @foreach($packages as $package)
                                    <option value="{{ $package->id }}" {{ old('jetski_package_id') == $package->id ? 'selected' : '' }}>
                                        {{ $package->name }} - {{ number_format($package->price, 0, ',', '.') }} IDR
                                    </option>
                                @endforeach
                            </select>
                            @error('jetski_package_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="space-y-6">
                        <!-- Tanggal Booking -->
                        <div>
                            <label for="booking_date" class="block text-sm font-medium text-gray-700">Tanggal Booking</label>
                            <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date') }}" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                            @error('booking_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Waktu Booking -->
                        <div>
                            <label for="booking_time" class="block text-sm font-medium text-gray-700">Waktu Booking</label>
                            <input type="time" id="booking_time" name="booking_time" value="{{ old('booking_time') }}" required
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                            @error('booking_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Status Booking -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status Booking</label>
                            <select id="status" name="status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }} selected>Confirmed</option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                    </div>
                </div>

                {{-- Catatan & Status Pembayaran --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 pt-6 border-t border-gray-200">
                     <!-- Status Pembayaran -->
                     <div>
                        <label for="payment_status" class="block text-sm font-medium text-gray-700">Status Pembayaran</label>
                        <select id="payment_status" name="payment_status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="pending" {{ old('payment_status') == 'pending' ? 'selected' : '' }} selected>Pending</option>
                            <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ old('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                        @error('payment_status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <!-- Catatan -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Admin (Opsional)</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Contoh: Pembayaran tunai di tempat.">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end pt-6">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200 ease-in-out">
                        Simpan Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userSelect = document.getElementById('user_id');
        const phoneInput = document.getElementById('phone');

        userSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const phone = selectedOption.dataset.phone || '';
            phoneInput.value = phone;
        });
    });
</script>
@endpush
