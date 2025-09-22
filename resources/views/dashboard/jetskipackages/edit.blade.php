@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-4xl mx-auto">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Edit Paket Jetski</h1>
                    {{-- Asumsi variabel yang dikirim dari controller adalah $package --}}
                    <p class="text-gray-600 mt-1">Memperbarui detail untuk paket: <span
                            class="font-semibold text-blue-600">{{ $package->name }}</span></p>
                </div>
                <a href="{{ route('backend.jetskipackages.index') }}"
                    class="mt-4 sm:mt-0 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg shadow-sm transition duration-200 ease-in-out">
                    &larr; Batal & Kembali
                </a>
            </div>

            {{-- Main Form Card --}}
            <div class="bg-white shadow-xl rounded-xl p-6 lg:p-8">
                <form method="POST" action="{{ route('backend.jetskipackages.update', $package->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        {{-- Kolom Kiri --}}
                        <div class="space-y-6">
                            <!-- Nama Paket -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Nama Paket</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $package->name) }}" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Durasi -->
                            <div>
                                <label for="duration" class="block text-sm font-medium text-gray-700">Durasi (Menit)</label>
                                <input type="number" id="duration" name="duration"
                                    value="{{ old('duration', $package->duration) }}" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('duration')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Harga -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700">Harga (IDR)</label>
                                <input type="number" id="price" name="price" value="{{ old('price', $package->price) }}"
                                    required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                @error('price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="space-y-6">
                            <!-- Status Aktif/Tidak Aktif -->
                            <div>
                                <label for="is_active" class="block text-sm font-medium text-gray-700">Status Paket</label>
                                <select id="is_active" name="is_active" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="1" {{ old('is_active', $package->is_active) == 1 ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="0" {{ old('is_active', $package->is_active) == 0 ? 'selected' : '' }}>Tidak
                                        Aktif</option>
                                </select>
                                @error('is_active')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                <textarea id="description" name="description" rows="6" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Jelaskan detail paket, fasilitas yang didapat, dll.">{{ old('description', $package->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-end pt-6 border-t border-gray-200">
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