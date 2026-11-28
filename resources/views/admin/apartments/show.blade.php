@extends('layouts.admin')

@section('title', $apartment->name)

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.apartments.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1">
            ← Kembali ke Daftar Apartemen
        </a>
        <div class="flex gap-3">
            <a href="{{ route('admin.apartments.edit', $apartment) }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-blue-700 transition-colors">Edit</a>
            <form action="{{ route('admin.apartments.destroy', $apartment) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus apartemen ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-5 py-2.5 rounded-xl font-medium text-sm hover:bg-red-600 transition-colors">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <h2 class="text-xl font-bold text-gray-900 flex-1">{{ $apartment->name }}</h2>
                    @if($apartment->status === 'available')
                        <span class="bg-green-100 text-green-700 text-sm font-medium px-3 py-1 rounded-full">Tersedia</span>
                    @elseif($apartment->status === 'rented')
                        <span class="bg-red-100 text-red-700 text-sm font-medium px-3 py-1 rounded-full">Disewa</span>
                    @elseif($apartment->status === 'observation')
                        <span class="bg-purple-100 text-purple-700 text-sm font-medium px-3 py-1 rounded-full">Observasi</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 text-sm font-medium px-3 py-1 rounded-full">Pemeliharaan</span>
                    @endif
                </div>

                <dl class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div>
                        <dt class="text-gray-500">Tipe</dt>
                        <dd class="font-medium text-gray-900">{{ match($apartment->type) { 'studio' => 'Studio', '1BR' => '1 Kamar', '2BR' => '2 Kamar', '3BR' => '3 Kamar', default => $apartment->type } }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Harga</dt>
                        <dd class="font-medium text-blue-600">Rp {{ number_format($apartment->price, 0, ',', '.') }}/bln</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Lantai</dt>
                        <dd class="font-medium text-gray-900">{{ $apartment->floor }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Luas</dt>
                        <dd class="font-medium text-gray-900">{{ number_format($apartment->area_sqm, 0) }} m²</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-gray-500">Alamat</dt>
                        <dd class="font-medium text-gray-900">{{ $apartment->address }}</dd>
                    </div>
                </dl>

                <div class="border-t border-gray-100 pt-4">
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $apartment->description }}</p>
                </div>

                @if($apartment->facilities && count($apartment->facilities) > 0)
                    <div class="border-t border-gray-100 pt-4 mt-4">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Fasilitas</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($apartment->facilities as $facility)
                                <span class="bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full border border-blue-100">{{ $facility }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Images Slider / Carousel -->
            @if($apartment->images->isNotEmpty())
                @php
                    $adminImageUrls = $apartment->images->map(fn($img) => Storage::url($img->image_path))->values();
                @endphp
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
                     x-data="{
                        active: 0,
                        images: {{ json_encode($adminImageUrls) }},
                        next() {
                            if (this.images.length > 1) {
                                this.active = (this.active + 1) % this.images.length;
                            }
                        },
                        prev() {
                            if (this.images.length > 1) {
                                this.active = (this.active - 1 + this.images.length) % this.images.length;
                            }
                        },
                        goTo(i) {
                            this.active = i;
                        }
                     }">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-gray-900">Galeri Foto Apartemen</h4>
                            <p class="text-xs text-gray-400">Total {{ $apartment->images->count() }} foto tersimpan · Bisa digeser (slide)</p>
                        </div>
                        <a href="{{ route('admin.apartments.edit', $apartment) }}" class="text-xs font-semibold text-blue-600 hover:underline">
                            + Kelola / Tambah Foto
                        </a>
                    </div>

                    <!-- Slide Stage -->
                    <div class="relative h-80 bg-gray-950 overflow-hidden select-none">
                        <template x-for="(img, idx) in images" :key="idx">
                            <div x-show="active === idx"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute inset-0 w-full h-full flex items-center justify-center">
                                <img :src="img"
                                     alt="{{ $apartment->name }}"
                                     class="w-full h-full object-cover">
                            </div>
                        </template>

                        @if($apartment->images->count() > 1)
                            <!-- Tombol Panah Geser Kiri -->
                            <button type="button"
                                    @click="prev()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-black/40 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md transition-all shadow-md"
                                    aria-label="Foto Sebelumnya">
                                <svg class="w-5 h-5 -translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </button>

                            <!-- Tombol Panah Geser Kanan -->
                            <button type="button"
                                    @click="next()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-black/40 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md transition-all shadow-md"
                                    aria-label="Foto Selanjutnya">
                                <svg class="w-5 h-5 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>

                            <!-- Counter -->
                            <div class="absolute top-3 right-3 z-10 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full shadow-xs">
                                <span x-text="active + 1"></span> / {{ $apartment->images->count() }} Foto
                            </div>
                        @endif
                    </div>

                    <!-- Thumbnails -->
                    @if($apartment->images->count() > 1)
                        <div class="p-3 bg-gray-50 flex gap-2.5 overflow-x-auto border-t border-gray-100">
                            @foreach($apartment->images as $index => $image)
                                @php $imgUrl = Storage::url($image->image_path); @endphp
                                <button type="button"
                                        @click="goTo({{ $index }})"
                                        class="relative w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 cursor-pointer border-2 transition-all"
                                        :class="active === {{ $index }} ? 'border-blue-600 ring-2 ring-blue-200' : 'border-transparent opacity-70 hover:opacity-100'">
                                    <img src="{{ $imgUrl }}" alt="Foto" class="w-full h-full object-cover">
                                    @if($image->is_primary)
                                        <span class="absolute top-1 left-1 bg-blue-600 text-white text-[8px] font-bold px-1 rounded">Utama</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Bookings -->
        <div>
            <!-- Quick Status Update -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <h4 class="font-semibold text-gray-900 mb-4">Ubah Status</h4>
                <form action="{{ route('admin.apartments.updateStatus', $apartment) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="available" {{ $apartment->status === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="rented" {{ $apartment->status === 'rented' ? 'selected' : '' }}>Disewa</option>
                        <option value="observation" {{ $apartment->status === 'observation' ? 'selected' : '' }}>Observasi</option>
                        <option value="maintenance" {{ $apartment->status === 'maintenance' ? 'selected' : '' }}>Pemeliharaan</option>
                    </select>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-medium text-sm hover:bg-blue-700 transition-colors">Simpan Status</button>
                </form>
            </div>

            <!-- Bookings List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h4 class="font-semibold text-gray-900">Pemesanan ({{ $apartment->bookings->count() }})</h4>
                </div>
                @if($apartment->bookings->isEmpty())
                    <p class="text-sm text-gray-400 text-center py-8">Belum ada pemesanan</p>
                @else
                    <div class="divide-y divide-gray-50">
                        @foreach($apartment->bookings->take(5) as $booking)
                            <div class="px-5 py-3">
                                <div class="font-medium text-gray-900 text-sm">{{ $booking->name }}</div>
                                <div class="text-gray-400 text-xs">{{ $booking->email }}</div>
                                <div class="mt-1">
                                    @if($booking->status === 'pending')
                                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Pending</span>
                                    @elseif($booking->status === 'approved')
                                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Disetujui</span>
                                    @else
                                        <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Ditolak</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
