@extends('layouts.admin')

@section('title', 'Detail Pemesanan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.bookings.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1">
            ← Kembali ke Daftar Pemesanan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Booking Info -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="font-bold text-gray-900 text-lg mb-6">Informasi Penyewa</h2>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                <div>
                    <dt class="text-gray-500 mb-1">Nama Lengkap</dt>
                    <dd class="font-medium text-gray-900 text-base">{{ $booking->name }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-1">Email</dt>
                    <dd class="font-medium text-gray-900">
                        <a href="mailto:{{ $booking->email }}" class="text-blue-600 hover:underline">{{ $booking->email }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-1">Nomor Telepon</dt>
                    <dd class="font-medium text-gray-900">
                        <a href="tel:{{ $booking->phone }}" class="text-blue-600 hover:underline">{{ $booking->phone }}</a>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-1">Jangka Lama Sewa</dt>
                    <dd class="font-bold text-blue-600 text-base">{{ $booking->rental_duration ?? '1 Bulan' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-1">Tanggal Permintaan</dt>
                    <dd class="font-medium text-gray-900">{{ $booking->created_at->format('d F Y, H:i') }}</dd>
                </div>
                @if($booking->message)
                    <div class="md:col-span-2">
                        <dt class="text-gray-500 mb-1">Pesan</dt>
                        <dd class="font-medium text-gray-900 bg-gray-50 p-3 rounded-xl">{{ $booking->message }}</dd>
                    </div>
                @endif
            </dl>

            <!-- Apartment Info -->
            @if($booking->apartment)
                <div class="border-t border-gray-100 pt-6 mt-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Apartemen yang Diminati</h3>
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                        <div class="w-16 h-16 bg-blue-100 rounded-xl flex-shrink-0 flex items-center justify-center">
                            <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-gray-900">{{ $booking->apartment->name }}</div>
                            <div class="text-sm text-gray-500 mt-1">{{ $booking->apartment->address }}</div>
                            <div class="text-blue-600 font-semibold text-sm mt-1">Rp {{ number_format($booking->apartment->price, 0, ',', '.') }}/bulan</div>
                        </div>
                        <a href="{{ route('admin.apartments.show', $booking->apartment) }}" class="text-blue-600 text-sm hover:underline flex-shrink-0">Lihat →</a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Status Update -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h4 class="font-semibold text-gray-900 mb-4">Status Pemesanan</h4>

                <div class="mb-4 flex justify-center">
                    @if($booking->status === 'pending')
                        <span class="bg-yellow-100 text-yellow-700 text-base font-semibold px-5 py-2 rounded-full">⏳ Pending</span>
                    @elseif($booking->status === 'approved')
                        <span class="bg-green-100 text-green-700 text-base font-semibold px-5 py-2 rounded-full">✓ Disetujui</span>
                    @else
                        <span class="bg-red-100 text-red-700 text-base font-semibold px-5 py-2 rounded-full">✗ Ditolak</span>
                    @endif
                </div>

                <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ $booking->status === 'approved' ? 'selected' : '' }}>Setujui</option>
                        <option value="rejected" {{ $booking->status === 'rejected' ? 'selected' : '' }}>Tolak</option>
                    </select>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-medium text-sm hover:bg-blue-700 transition-colors">
                        Perbarui Status
                    </button>
                </form>

                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="mt-3"
                      onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2.5 rounded-xl font-medium text-sm hover:bg-red-100 transition-colors border border-red-200">
                        Hapus Pemesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
