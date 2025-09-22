@extends('layouts.admin')

@push('styles')
    {{-- Menambahkan style khusus untuk halaman ini --}}
    <style>
        .icon-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            /* 48px */
            height: 3rem;
            /* 48px */
            border-radius: 9999px;
            /* rounded-full */
        }
    </style>
@endpush

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-600">Selamat datang kembali, {{ auth()->user()->name }}! Berikut ringkasan aktivitas bisnis
                Anda.</p>
        </div>

        {{-- Kartu Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Total Pendapatan -->
            <div class="bg-white rounded-lg shadow-lg p-6 flex items-center gap-6">
                <div class="icon-wrapper bg-green-100">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Pendapatan (Lunas)</p>
                    <p class="text-2xl font-bold text-gray-800">Rp{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
            <!-- Total Booking -->
            <div class="bg-white rounded-lg shadow-lg p-6 flex items-center gap-6">
                <div class="icon-wrapper bg-blue-100">
                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Booking</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalBookings ?? 0 }} Pesanan</p>
                </div>
            </div>
            <!-- Booking Pending -->
            <div class="bg-white rounded-lg shadow-lg p-6 flex items-center gap-6">
                <div class="icon-wrapper bg-yellow-100">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Menunggu Pembayaran</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pendingBookings ?? 0 }} Pesanan</p>
                </div>
            </div>
        </div>

        {{-- Grafik Booking --}}
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Tren Booking (7 Hari Terakhir)</h3>

            {{-- PERBAIKAN: Menambahkan kondisi untuk menampilkan pesan jika data kosong --}}
            @if(!empty($chartLabels) && $chartLabels->isNotEmpty())
                <div class="h-80">
                    <canvas id="bookingChart"></canvas>
                </div>
            @else
                <div class="h-80 flex items-center justify-center text-center bg-gray-50 rounded-md">
                    <p class="text-gray-500">Tidak ada data booking dalam 7 hari terakhir untuk ditampilkan.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Memuat library Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Pastikan variabel ada dan elemen canvas ada sebelum membuat chart
            const chartLabels = @json($chartLabels ?? []);
            const chartData = @json($chartData ?? []);

            if (chartLabels.length > 0 && document.getElementById('bookingChart')) {
                const ctx = document.getElementById('bookingChart').getContext('2d');
                const bookingChart = new Chart(ctx, {
                    type: 'line', // Tipe grafik: line, bar, pie, dll.
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Jumlah Booking',
                            data: chartData,
                            backgroundColor: 'rgba(59, 130, 246, 0.2)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 2,
                            tension: 0.3, // Membuat garis sedikit melengkung
                            fill: true,
                        }]
                    },
                    options: {
                        responsive: true, // Membuat chart responsif
                        maintainAspectRatio: false, // Memungkinkan chart mengisi container
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    // Memastikan sumbu Y hanya menampilkan angka bulat
                                    precision: 0
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false // Sembunyikan legenda jika hanya ada 1 dataset
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush