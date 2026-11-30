@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Cards (Clickable Filter Shortcuts) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <a href="{{ route('admin.apartments.index') }}" class="group block bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:border-blue-300 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 p-3 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6 text-blue-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full group-hover:bg-blue-50 group-hover:text-blue-700 transition-colors">Semua Unit →</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $totalApartments }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Apartemen</div>
        </a>

        <a href="{{ route('admin.apartments.index', ['status' => 'available']) }}" class="group block bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:border-emerald-300 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-100 p-3 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6 text-green-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full group-hover:bg-emerald-600 group-hover:text-white transition-colors">Filter Tersedia →</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $availableApartments }}</div>
            <div class="text-sm text-gray-500 mt-1">Apartemen Tersedia</div>
        </a>

        <a href="{{ route('admin.apartments.index', ['status' => 'observation']) }}" class="group block bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:border-purple-300 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-purple-100 p-3 rounded-xl group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6 text-purple-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <span class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-full group-hover:bg-purple-600 group-hover:text-white transition-colors">Filter Observasi →</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $observationApartments }}</div>
            <div class="text-sm text-gray-500 mt-1">Dalam Observasi</div>
        </a>

        <a href="{{ route('admin.apartments.index', ['status' => 'rented']) }}" class="group block bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:border-rose-300 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-red-100 p-3 rounded-xl group-hover:bg-rose-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6 text-red-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <span class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded-full group-hover:bg-rose-600 group-hover:text-white transition-colors">Filter Disewa →</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $rentedApartments }}</div>
            <div class="text-sm text-gray-500 mt-1">Sedang Disewa</div>
        </a>

        <a href="{{ route('admin.bookings.index') }}" class="group block bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:border-orange-300 hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-orange-100 p-3 rounded-xl group-hover:bg-orange-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6 text-orange-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs text-orange-600 bg-orange-50 px-2 py-1 rounded-full group-hover:bg-orange-600 group-hover:text-white transition-colors">Ke Pemesanan →</span>
            </div>
            <div class="text-3xl font-bold text-gray-900">{{ $pendingBookings }}</div>
            <div class="text-sm text-gray-500 mt-1">Pemesanan Pending</div>
        </a>
    </div>

    <!-- Grafik Tren Sewa per Bulan (Section Baru) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-7 mb-8">
        <!-- Header & Analisis Tren Bulan Ini vs Bulan Kemarin -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-6 border-b border-gray-100">
            <div>
                <div class="flex items-center gap-2">
                    <span class="p-2 bg-blue-50 text-blue-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                    </span>
                    <h3 class="text-lg font-bold text-gray-900">Grafik Tren Sewa & Pemesanan per Bulan</h3>
                </div>
                <p class="text-xs text-gray-500 mt-1">Pergerakan permintaan sewa apartemen dalam 6 bulan terakhir beserta komparasi bulan ini vs bulan kemarin.</p>
            </div>

            <!-- Month-over-Month Comparison Cards -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Bulan Kemarin -->
                <div class="bg-gray-50 border border-gray-200/80 px-4 py-2.5 rounded-xl text-center min-w-[130px]">
                    <span class="text-[11px] font-medium text-gray-500 block uppercase tracking-wider">Bulan Kemarin ({{ $lastMonthName }})</span>
                    <span class="text-lg font-bold text-gray-700">{{ $lastMonthCount }} <span class="text-xs font-normal text-gray-500">pemesanan</span></span>
                </div>

                <!-- Bulan Ini -->
                <div class="bg-blue-50/70 border border-blue-200 px-4 py-2.5 rounded-xl text-center min-w-[130px]">
                    <span class="text-[11px] font-semibold text-blue-700 block uppercase tracking-wider">Bulan Ini ({{ $currentMonthName }})</span>
                    <span class="text-lg font-extrabold text-blue-700">{{ $currentMonthCount }} <span class="text-xs font-medium text-blue-500">pemesanan</span></span>
                </div>

                <!-- Status Perubahan (Naik/Turun) -->
                <div>
                    @if($trendStatus === 'up')
                        <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl shadow-xs">
                            <span class="flex items-center justify-center w-7 h-7 bg-emerald-500 text-white rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </span>
                            <div>
                                <div class="text-xs font-black text-emerald-800 uppercase tracking-wide">Tren Naik (+{{ $percentageChange }}%)</div>
                                <div class="text-[11px] text-emerald-700">Meningkat +{{ $diffCount }} sewa dari bulan lalu</div>
                            </div>
                        </div>
                    @elseif($trendStatus === 'down')
                        <div class="flex items-center gap-2 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl shadow-xs">
                            <span class="flex items-center justify-center w-7 h-7 bg-rose-500 text-white rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                            </span>
                            <div>
                                <div class="text-xs font-black text-rose-800 uppercase tracking-wide">Tren Turun (-{{ $percentageChange }}%)</div>
                                <div class="text-[11px] text-rose-700">Berkurang {{ abs($diffCount) }} sewa dari bulan lalu</div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2 bg-gray-100 border border-gray-300 text-gray-700 px-4 py-3 rounded-xl">
                            <span class="flex items-center justify-center w-7 h-7 bg-gray-400 text-white rounded-lg font-bold">
                                =
                            </span>
                            <div>
                                <div class="text-xs font-bold text-gray-800 uppercase tracking-wide">Stabil (0%)</div>
                                <div class="text-[11px] text-gray-600">Sama dengan jumlah bulan kemarin</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Canvas Grafik -->
        <div class="pt-6">
            <div class="relative h-72 w-full">
                <canvas id="rentalTrendChart"></canvas>
            </div>
            <div class="flex items-center justify-center gap-6 mt-4 text-xs text-gray-500">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-blue-600"></span>
                    <span>Total Permintaan Sewa</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    <span>Sewa Disetujui (Berhasil)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Pemesanan Terbaru</h3>
            <a href="{{ route('admin.bookings.index') }}" class="text-blue-600 text-sm hover:underline font-medium">Lihat Semua →</a>
        </div>

        @if($recentBookings->isEmpty())
            <div class="text-center py-12 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p>Belum ada pemesanan</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3 text-left">Penyewa</th>
                            <th class="px-6 py-3 text-left">Apartemen</th>
                            <th class="px-6 py-3 text-left">Jangka Sewa</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentBookings as $booking)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 text-sm">{{ $booking->name }}</div>
                                    <div class="text-gray-400 text-xs">{{ $booking->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $booking->apartment?->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full">
                                        {{ $booking->rental_duration ?? '1 Bulan' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($booking->status === 'pending')
                                        <span class="bg-yellow-100 text-yellow-700 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span>
                                    @elseif($booking->status === 'approved')
                                        <span class="bg-green-100 text-green-700 text-xs font-medium px-2.5 py-1 rounded-full">Disetujui</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 text-xs font-medium px-2.5 py-1 rounded-full">Ditolak</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $booking->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <!-- Grafik.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('rentalTrendChart');
            if (!ctx) return;

            const labels = JSON.parse('@json($chartLabels)');
            const totalBookings = JSON.parse('@json($chartTotalBookings)');
            const approvedBookings = JSON.parse('@json($chartApprovedBookings)');

            new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Total Pemesanan',
                            data: totalBookings,
                            borderColor: '#2563EB',
                            backgroundColor: 'rgba(37, 99, 235, 0.08)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#2563EB',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                        },
                        {
                            label: 'Sewa Disetujui',
                            data: approvedBookings,
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.08)',
                            borderWidth: 2.5,
                            borderDash: [5, 5],
                            fill: false,
                            tension: 0.35,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#10B981',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1E293B',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y + ' sewa';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                font: { size: 11, family: 'Figtree, sans-serif' },
                                color: '#64748B'
                            },
                            grid: {
                                color: '#F1F5F9',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 11, family: 'Figtree, sans-serif' },
                                color: '#64748B'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush


<! -- 1. Otomatisasi bagian pemesanan dengan status apartemen (jika penyewa di setujui maka status apartemen menjadi disewa, jika penyewa ditolak maka status apartemen menjadi tersedia) -->
<! -- 2. jika apartemen di hapus maka pemesanan yang sudah lewat (sudah selesai) tidak ikut terhapus, tetapi jika apartemen di hapus maka pemesanan yang masih pending akan ikut terhapus. -->
<! -- 3. tambahkan lupa password  (untuk admin) di halaman login admin, dan tambahkan fitur reset password dengan mengirimkan link reset password ke email admin yang  terdaftar dan jika email tidak terdaftar tidak dapat melakukan reset password. -->