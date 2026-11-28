@extends('layouts.admin')

@section('title', 'Manajemen Apartemen')

@section('content')
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Apartemen</h2>
            <p class="text-sm text-gray-500 mt-0.5">Kelola data unit, perbarui status ketersediaan, dan pantau apartemen sewa.</p>
        </div>
        <a href="{{ route('admin.apartments.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 transition-colors shadow-sm self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Apartemen
        </a>
    </div>

    <!-- Status Filter Tabs / Quick Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Filter Status Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Semua -->
                <a href="{{ route('admin.apartments.index', request()->except('status', 'page')) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ empty($status) ? 'bg-gray-900 text-white shadow-xs' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <span>Semua Status</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ empty($status) ? 'bg-gray-700 text-white' : 'bg-gray-200 text-gray-700' }}">
                        {{ $statusCounts['all'] }}
                    </span>
                </a>

                <!-- Tersedia (available) -->
                <a href="{{ route('admin.apartments.index', array_merge(request()->except('page'), ['status' => 'available'])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ $status === 'available' ? 'bg-emerald-600 text-white shadow-xs ring-2 ring-emerald-600 ring-offset-1' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                    <span>Tersedia</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $status === 'available' ? 'bg-emerald-800 text-white' : 'bg-emerald-200 text-emerald-800' }}">
                        {{ $statusCounts['available'] }}
                    </span>
                </a>

                <!-- Observasi (observation) -->
                <a href="{{ route('admin.apartments.index', array_merge(request()->except('page'), ['status' => 'observation'])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ $status === 'observation' ? 'bg-purple-600 text-white shadow-xs ring-2 ring-purple-600 ring-offset-1' : 'bg-purple-50 text-purple-800 hover:bg-purple-100' }}">
                    <span>Observasi</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $status === 'observation' ? 'bg-purple-800 text-white' : 'bg-purple-200 text-purple-800' }}">
                        {{ $statusCounts['observation'] }}
                    </span>
                </a>

                <!-- Disewa (rented) -->
                <a href="{{ route('admin.apartments.index', array_merge(request()->except('page'), ['status' => 'rented'])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ $status === 'rented' ? 'bg-rose-600 text-white shadow-xs ring-2 ring-rose-600 ring-offset-1' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }}">
                    <span>Disewa</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $status === 'rented' ? 'bg-rose-800 text-white' : 'bg-rose-200 text-rose-800' }}">
                        {{ $statusCounts['rented'] }}
                    </span>
                </a>

                <!-- Pemeliharaan (maintenance) -->
                <a href="{{ route('admin.apartments.index', array_merge(request()->except('page'), ['status' => 'maintenance'])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ $status === 'maintenance' ? 'bg-amber-600 text-white shadow-xs ring-2 ring-amber-600 ring-offset-1' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                    <span>Pemeliharaan</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $status === 'maintenance' ? 'bg-amber-800 text-white' : 'bg-amber-200 text-amber-800' }}">
                        {{ $statusCounts['maintenance'] }}
                    </span>
                </a>
            </div>

            <!-- Search & Type Filter Form -->
            <form action="{{ route('admin.apartments.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                @if(!empty($status))
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama apartemen..."
                           class="w-48 sm:w-56 pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50/50">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <select name="type" onchange="this.form.submit()" class="text-xs border border-gray-200 rounded-xl px-2.5 py-1.5 bg-gray-50/50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Tipe</option>
                    <option value="studio" {{ $type === 'studio' ? 'selected' : '' }}>Studio</option>
                    <option value="1BR" {{ $type === '1BR' ? 'selected' : '' }}>1 Kamar (1BR)</option>
                    <option value="2BR" {{ $type === '2BR' ? 'selected' : '' }}>2 Kamar (2BR)</option>
                    <option value="3BR" {{ $type === '3BR' ? 'selected' : '' }}>3 Kamar (3BR)</option>
                </select>

                <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-semibold rounded-xl hover:bg-gray-800 transition-colors">
                    Cari
                </button>

                @if(!empty($status) || !empty($search) || !empty($type))
                    <a href="{{ route('admin.apartments.index') }}" class="px-2.5 py-1.5 text-xs text-red-600 hover:text-red-800 font-medium hover:underline">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>

        <!-- Filter Status Alert Indicator -->
        <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <div>
                <span>Menampilkan <strong>{{ $apartments->total() }}</strong> apartemen</span>
                @if(!empty($status))
                    <span class="ml-1">dengan status
                        @if($status === 'available')
                            <strong class="text-emerald-700">Tersedia</strong>
                        @elseif($status === 'observation')
                            <strong class="text-purple-700">Dalam Observasi</strong>
                        @elseif($status === 'rented')
                            <strong class="text-rose-700">Sedang Disewa</strong>
                        @elseif($status === 'maintenance')
                            <strong class="text-amber-700">Pemeliharaan</strong>
                        @endif
                    </span>
                @endif
                @if(!empty($search))
                    <span class="ml-1">kata kunci: <em>"{{ $search }}"</em></span>
                @endif
            </div>
            <span class="text-gray-400">Total data sistem: {{ $statusCounts['all'] }}</span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">Apartemen</th>
                        <th class="px-6 py-3 text-left">Tipe</th>
                        <th class="px-6 py-3 text-left">Harga</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Ubah Status</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($apartments as $apartment)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($apartment->primaryImage)
                                            <img src="{{ Storage::url($apartment->primaryImage->image_path) }}" alt="{{ $apartment->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 text-sm">{{ $apartment->name }}</div>
                                        <div class="text-gray-400 text-xs">Lantai {{ $apartment->floor }} · {{ $apartment->area_sqm }} m²</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full font-medium">
                                    {{ match($apartment->type) { 'studio' => 'Studio', '1BR' => '1 Kamar', '2BR' => '2 Kamar', '3BR' => '3 Kamar', default => $apartment->type } }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                Rp {{ number_format($apartment->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($apartment->status === 'available')
                                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Tersedia</span>
                                @elseif($apartment->status === 'rented')
                                    <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Disewa</span>
                                @elseif($apartment->status === 'observation')
                                    <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-full">Observasi</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Pemeliharaan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.apartments.updateStatus', $apartment) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                                        <option value="available" {{ $apartment->status === 'available' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="rented" {{ $apartment->status === 'rented' ? 'selected' : '' }}>Disewa</option>
                                        <option value="observation" {{ $apartment->status === 'observation' ? 'selected' : '' }}>Observasi</option>
                                        <option value="maintenance" {{ $apartment->status === 'maintenance' ? 'selected' : '' }}>Pemeliharaan</option>
                                    </select>
                                    <button type="submit" class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 px-2 py-1.5 rounded-lg transition-colors font-medium">Simpan</button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.apartments.show', $apartment) }}" class="text-gray-500 hover:text-blue-600 transition-colors p-1" title="Lihat">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.apartments.edit', $apartment) }}" class="text-gray-500 hover:text-green-600 transition-colors p-1" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.apartments.destroy', $apartment) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus apartemen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-500 hover:text-red-600 transition-colors p-1" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <p class="text-sm font-medium text-gray-600">Tidak ada apartemen yang cocok dengan filter.</p>
                                <p class="text-xs text-gray-400 mt-1">Coba pilih status lain atau hapus filter pencarian.</p>
                                <div class="mt-4">
                                    <a href="{{ route('admin.apartments.index') }}" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:underline">
                                        ← Kembali ke Semua Apartemen
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $apartments->links() }}
        </div>
    </div>
@endsection
