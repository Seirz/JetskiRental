@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Packages Manager</h1>
    </div>

    <p class="text-gray-600 mb-6">Kelola Paket Sewa Jetski, lihat detail, perbarui status Sewa Jetski.
    </p>

    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Form Booking -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Tambah Jenis Paket</h2>

            <form method="POST" action="{{ route('backend.jetskipackages.store') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Paket</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="duration" class="block text-gray-700 text-sm font-bold mb-2">Durasi (Menit)</label>
                    <input type="text" id="duration" name="duration" value="{{ old('duration') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    @error('duration')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="price" class="block text-gray-700 text-sm font-bold mb-2">Harga</label>
                    <input type="text" id="price" name="price" value="{{ old('price') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    @error('price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                    <textarea id="description" name="description" required
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                        rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                    Buat Paket
                </button>
            </form>
        </div>

        <!-- Daftar Paket Tersedia -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Daftar Paket Tersedia</h2>

            @if($JetskiPackages->count() > 0)
                <div class="space-y-4">
                    @foreach($JetskiPackages as $package)
                        <div class="border border-gray-200 rounded p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4 flex-grow">
                                <h3 class="font-semibold text-lg">{{ $package->name }}</h3>
                                <h3 class="font-semibold text-gray-600">{{ $package->duration }} menit</h3>
                                <h3 class="text-green-600 font-bold">
                                    {{ number_format($package->price, 0, ',', '.') }} IDR
                                </h3>
                                <span class="px-2 py-1 text-xs rounded
                                                                    @if($package->is_active) bg-green-100 text-green-800
                                                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $package->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 mt-2">
                                <a href="{{ route('backend.jetskipackages.edit', $package->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold shadow transition">
                                    Edit
                                </a>
                                <form action="{{ route('backend.jetskipackages.destroy', $package->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold shadow transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Belum ada Paket</p>
            @endif
        </div>
    </div>
@endsection