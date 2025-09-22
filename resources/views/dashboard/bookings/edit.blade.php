@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-4xl mx-auto">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Edit Booking</h1>
                    <p class="text-gray-600 mt-1">Memperbarui booking dengan kode: <span
                            class="font-semibold text-blue-600">{{ $edit->booking_code }}</span></p>
                </div>
                <a href="{{ route('backend.bookings.index', $edit->id) }}"
                    class="mt-4 sm:mt-0 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg shadow-sm transition duration-200 ease-in-out">
                    &larr; Batal & Kembali
                </a>
            </div>

            {{-- Main Form Card --}}
            <div class="bg-white shadow-xl rounded-xl p-6 lg:p-8">
                <form method="POST" action="{{ route('backend.bookings.update', $edit->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        {{-- Kolom Kiri --}}
                        <div class="space-y-6">
                            {{-- Nama Pelanggan (readonly) --}}
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700">Nama
                                    Pelanggan</label>
                                <input type="text" id="customer_name" readonly value="{{ $edit->user->name }}"
                                    class="mt-1 block w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md shadow-sm cursor-not-allowed" />
                            </div>

                            {{-- Paket Jetski (editable) --}}
                            <div>
                                <label for="jetski_package_id" class="block text-sm font-medium text-gray-700">Paket
                                    Jetski</label>
                                <select id="jetski_package_id" name="jetski_package_id" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}" {{ $edit->jetski_package_id == $package->id ? 'selected' : '' }}>
                                            {{ $package->name }} - {{ number_format($package->price, 0, ',', '.') }} IDR
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status Booking --}}
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status Booking</label>
                                <select id="status" name="status" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="pending" {{ $edit->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="confirmed" {{ $edit->status == 'confirmed' ? 'selected' : '' }}>Confirmed
                                    </option>
                                    <option value="completed" {{ $edit->status == 'completed' ? 'selected' : '' }}>Completed
                                    </option>
                                    <option value="cancelled" {{ $edit->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="space-y-6">
                            {{-- Tanggal Booking --}}
                            <div>
                                <label for="booking_date" class="block text-sm font-medium text-gray-700">Tanggal
                                    Booking</label>
                                <input type="date" id="booking_date" name="booking_date"
                                    value="{{ \Carbon\Carbon::parse($edit->booking_date)->format('Y-m-d') }}"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    required />
                            </div>

                            {{-- Waktu Booking --}}
                            <div>
                                <label for="booking_time" class="block text-sm font-medium text-gray-700">Waktu
                                    Booking</label>
                                <input type="time" id="booking_time" name="booking_time"
                                    value="{{ \Carbon\Carbon::parse($edit->booking_time)->format('H:i') }}"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    required />
                            </div>
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="pt-6 border-t border-gray-200">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Admin</label>
                        <textarea id="notes" name="notes" rows="4"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Tambahkan catatan jika ada perubahan atau informasi penting lainnya...">{{ $edit->notes }}</textarea>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-end pt-6">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200 ease-in-out">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection