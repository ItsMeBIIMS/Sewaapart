@extends('layouts.app')

@section('title', 'Sarp')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Sewa Apartemen (SARP) </h1>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Beberapa Pilihan Apartemen terbaik di seluruh Indonesia.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#apartments" class="bg-white text-blue-600 px-8 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-colors shadow-md">
                    Lihat Apartemen
                </a>
                @guest
                    <a href="{{ route('login') }}" class="border border-white/40 bg-white/10 backdrop-blur-sm text-white px-8 py-3 rounded-xl font-semibold hover:bg-white/20 transition-colors">
                        Login Admin
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="bg-white border-b border-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <div class="text-3xl font-bold text-blue-600">{{ \App\Models\Apartment::count() }}+</div>
                    <div class="text-gray-500 text-sm mt-1">Total Apartemen</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-green-600">{{ \App\Models\Apartment::where('status', 'available')->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">Tersedia</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-purple-600">{{ \App\Models\Apartment::where('status', 'observation')->count() }}</div>
                    <div class="text-gray-500 text-sm mt-1">Observasi</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-orange-600">{{ \App\Models\Booking::count() }}+</div>
                    <div class="text-gray-500 text-sm mt-1">Pemesanan Masuk</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section id="apartments" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Daftar Apartemen</h2>

            <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-3 items-center">
                <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-4 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="observation" {{ request('status') === 'observation' ? 'selected' : '' }}>Observasi</option>
                    <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Disewa</option>
                    <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Pemeliharaan</option>
                </select>
                <select name="type" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-4 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Tipe</option>
                    <option value="studio" {{ request('type') === 'studio' ? 'selected' : '' }}>Studio</option>
                    <option value="1BR" {{ request('type') === '1BR' ? 'selected' : '' }}>1 Kamar</option>
                    <option value="2BR" {{ request('type') === '2BR' ? 'selected' : '' }}>2 Kamar</option>
                    <option value="3BR" {{ request('type') === '3BR' ? 'selected' : '' }}>3 Kamar</option>
                </select>
                @if(request('status') || request('type'))
                    <a href="{{ route('home') }}" class="text-sm text-red-500 hover:text-red-700">Reset Filter</a>
                @endif
            </form>
        </div>

        <!-- Grd -->
        @if($apartments->isEmpty())
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🏢</div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada apartemen ditemukan</h3>
                <p class="text-gray-500">Coba ubah filter pencarian Anda</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($apartments as $apartment)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                        <!-- Image -->
                        <div class="relative h-48 bg-gradient-to-br from-blue-100 to-blue-200 overflow-hidden">
                            @if($apartment->primaryImage)
                                <img src="{{ Storage::url($apartment->primaryImage->image_path) }}"
                                     alt="{{ $apartment->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                            @endif
                            <!-- Status Badge -->
                            <div class="absolute top-3 right-3">
                                @if($apartment->status === 'available')
                                    <span class="bg-green-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">Tersedia</span>
                                @elseif($apartment->status === 'rented')
                                    <span class="bg-red-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">Disewa</span>
                                @elseif($apartment->status === 'observation')
                                    <span class="bg-purple-600 text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">Observasi</span>
                                @else
                                    <span class="bg-yellow-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">Pemeliharaan</span>
                                @endif
                            </div>
                            <!-- Type Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-white bg-opacity-90 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ match($apartment->type) { 'studio' => 'Studio', '1BR' => '1 Kamar', '2BR' => '2 Kamar', '3BR' => '3 Kamar', default => $apartment->type } }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-5">
                            <h3 class="font-semibold text-gray-900 mb-1 truncate">{{ $apartment->name }}</h3>
                            <p class="text-gray-500 text-sm mb-3 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="truncate">{{ $apartment->address }}</span>
                            </p>

                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                    Lantai {{ $apartment->floor }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                    {{ number_format($apartment->area_sqm, 0) }} m²
                                </span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-blue-600 font-bold text-lg">Rp {{ number_format($apartment->price, 0, ',', '.') }}</span>
                                    <span class="text-gray-400 text-xs">/bulan</span>
                                </div>
                                <a href="{{ route('apartments.show', $apartment) }}"
                                   class="bg-blue-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $apartments->links() }}
            </div>
        @endif
    </section>
@endsection
