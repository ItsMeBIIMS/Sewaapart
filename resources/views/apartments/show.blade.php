@extends('layouts.app')

@section('title', $apartment->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('home') }}#apartments" class="hover:text-blue-600">Apartemen</a>
            <span>/</span>
            <span class="text-gray-900 font-medium truncate">{{ $apartment->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Images & Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Image Gallery Carousel (Bisa Digeser / Swipeable) -->
                @php
                    $imageUrls = $apartment->images->map(fn($img) => Storage::url($img->image_path))->values();
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100"
                     x-data="{
                        active: 0,
                        images: {{ json_encode($imageUrls) }},
                        touchStartX: 0,
                        touchEndX: 0,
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
                        },
                        touchStart(e) {
                            this.touchStartX = e.changedTouches[0].screenX;
                        },
                        touchEnd(e) {
                            this.touchEndX = e.changedTouches[0].screenX;
                            if (this.touchEndX < this.touchStartX - 40) {
                                this.next();
                            } else if (this.touchEndX > this.touchStartX + 40) {
                                this.prev();
                            }
                        }
                     }"
                     @keydown.arrow-right.window="next()"
                     @keydown.arrow-left.window="prev()">
                    @if($apartment->images->isNotEmpty())
                        <!-- Main Image Stage with Swipe -->
                        <div class="relative h-96 md:h-[430px] bg-gray-900 overflow-hidden select-none"
                             @touchstart="touchStart($event)"
                             @touchend="touchEnd($event)">

                            <!-- Slide Images -->
                            <template x-for="(img, idx) in images" :key="idx">
                                <div x-show="active === idx"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-200"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute inset-0 w-full h-full flex items-center justify-center bg-gray-950">
                                    <img :src="img"
                                         alt="{{ $apartment->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            </template>

                            @if($apartment->images->count() > 1)
                                <!-- Tombol Geser Kiri (Prev) -->
                                <button type="button"
                                        @click="prev()"
                                        class="absolute left-3.5 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-black/40 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md transition-all hover:scale-110 shadow-lg group focus:outline-none"
                                        aria-label="Geser ke foto sebelumnya">
                                    <svg class="w-6 h-6 -translate-x-0.5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>

                                <!-- Tombol Geser Kanan (Next) -->
                                <button type="button"
                                        @click="next()"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-black/40 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md transition-all hover:scale-110 shadow-lg group focus:outline-none"
                                        aria-label="Geser ke foto selanjutnya">
                                    <svg class="w-6 h-6 translate-x-0.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>

                                <!-- Counter Badge -->
                                <div class="absolute top-4 right-4 z-10 bg-black/60 backdrop-blur-md text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-md flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Foto <strong x-text="active + 1"></strong> / {{ $apartment->images->count() }}</span>
                                </div>

                                <!-- Dot Indicators -->
                                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2 bg-black/40 backdrop-blur-md px-3 py-1.5 rounded-full">
                                    <template x-for="(img, idx) in images" :key="'dot-' + idx">
                                        <button type="button"
                                                @click="goTo(idx)"
                                                class="h-2 rounded-full transition-all duration-300"
                                                :class="active === idx ? 'w-6 bg-blue-500 shadow-xs' : 'w-2 bg-white/60 hover:bg-white'"
                                                :aria-label="'Pindah ke foto ' + (idx + 1)"></button>
                                    </template>
                                </div>
                            @endif
                        </div>

                        <!-- Thumbnail Strip -->
                        @if($apartment->images->count() > 1)
                            <div class="p-4 flex gap-3 overflow-x-auto bg-gray-50 border-t border-gray-100">
                                @foreach($apartment->images as $index => $image)
                                    @php $imgUrl = Storage::url($image->image_path); @endphp
                                    <button type="button"
                                            @click="goTo({{ $index }})"
                                            class="relative w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 cursor-pointer border-2 transition-all group"
                                            :class="active === {{ $index }} ? 'border-blue-600 ring-2 ring-blue-200 scale-105' : 'border-transparent opacity-70 hover:opacity-100 hover:border-gray-300'">
                                        <img src="{{ $imgUrl }}"
                                             alt="Foto {{ $loop->iteration }}"
                                             class="w-full h-full object-cover">
                                        <span class="absolute bottom-1 right-1 bg-black/60 text-white text-[9px] font-bold px-1 rounded">
                                            {{ $loop->iteration }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="h-80 bg-gradient-to-br from-blue-100 to-blue-200 flex flex-col items-center justify-center text-blue-400">
                            <svg class="w-20 h-20 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="text-sm font-medium">Foto apartemen belum tersedia</span>
                        </div>
                    @endif
                </div>

                <!-- Apartment Info -->
                <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100">
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                        <div class="flex-1 min-w-0">
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">{{ $apartment->name }}</h1>
                            <p class="text-gray-500 flex items-start gap-2 text-sm">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $apartment->address }}</span>
                            </p>
                        </div>
                        <div>
                            @if($apartment->status === 'available')
                                <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 text-sm font-semibold px-4 py-1.5 rounded-full">
                                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                    Tersedia
                                </span>
                            @elseif($apartment->status === 'observation')
                                <span class="inline-flex items-center gap-1.5 bg-purple-100 text-purple-700 text-sm font-semibold px-4 py-1.5 rounded-full">
                                    <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                                    Dalam Observasi
                                </span>
                            @elseif($apartment->status === 'rented')
                                <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 text-sm font-semibold px-4 py-1.5 rounded-full">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                    Sedang Disewa
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-yellow-100 text-yellow-700 text-sm font-semibold px-4 py-1.5 rounded-full">
                                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                                    Pemeliharaan
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Status Notification Banner -->
                    @if($apartment->status === 'observation')
                        <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-6 flex items-start gap-3">
                            <span class="text-xl">👁️</span>
                            <div class="text-sm">
                                <p class="font-semibold text-purple-900">Unit Sedang Dalam Tahap Observasi</p>
                                <p class="text-purple-700 mt-0.5">Unit ini sedang dalam proses pengecekan kualitas dan kelengkapan. Anda tetap bisa menanyakan estimasi siap huni atau melakukan pemesanan awal via WhatsApp.</p>
                            </div>
                        </div>
                    @elseif($apartment->status === 'rented')
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex items-start gap-3">
                            <span class="text-xl">🔒</span>
                            <div class="text-sm">
                                <p class="font-semibold text-red-900">Unit Sedang Dihuni / Disewa</p>
                                <p class="text-red-700 mt-0.5">Unit ini sedang disewa. Hubungi admin via WhatsApp jika Anda ingin masuk daftar antrean saat masa sewa selesai.</p>
                            </div>
                        </div>
                    @elseif($apartment->status === 'maintenance')
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 flex items-start gap-3">
                            <span class="text-xl">🔧</span>
                            <div class="text-sm">
                                <p class="font-semibold text-yellow-900">Unit Dalam Pemeliharaan</p>
                                <p class="text-yellow-700 mt-0.5">Unit sedang mengalami renovasi / perawatan rutin. Hubungi admin via WhatsApp untuk info ketersediaan mendatang.</p>
                            </div>
                        </div>
                    @endif

                    <!-- Quick Details -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 p-4 bg-gray-50 rounded-xl">
                        <div class="text-center p-2">
                            <div class="text-blue-600 font-bold text-lg md:text-xl">{{ match($apartment->type) { 'studio' => 'Studio', '1BR' => '1 Kamar', '2BR' => '2 Kamar', '3BR' => '3 Kamar', default => $apartment->type } }}</div>
                            <div class="text-gray-500 text-xs mt-1">Tipe Unit</div>
                        </div>
                        <div class="text-center p-2">
                            <div class="text-blue-600 font-bold text-lg md:text-xl">Lantai {{ $apartment->floor }}</div>
                            <div class="text-gray-500 text-xs mt-1">Lantai</div>
                        </div>
                        <div class="text-center p-2">
                            <div class="text-blue-600 font-bold text-lg md:text-xl">{{ number_format($apartment->area_sqm, 0) }} m²</div>
                            <div class="text-gray-500 text-xs mt-1">Luas Bangunan</div>
                        </div>
                        <div class="text-center p-2">
                            <div class="text-blue-600 font-bold text-lg md:text-xl">Rp {{ number_format($apartment->price, 0, ',', '.') }}</div>
                            <div class="text-gray-500 text-xs mt-1">per Bulan</div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-900 mb-3 text-lg">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $apartment->description }}</p>
                    </div>

                    <!-- Facilities -->
                    @if($apartment->facilities && count($apartment->facilities) > 0)
                        <div>
                            <h3 class="font-bold text-gray-900 mb-3 text-lg">Fasilitas Unit</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($apartment->facilities as $facility)
                                    <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-sm px-3.5 py-1.5 rounded-xl font-medium border border-blue-100">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        {{ $facility }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: WhatsApp & Booking Contact -->
            <div class="lg:col-span-1">
                <div class="space-y-6 sticky top-20"
                     x-data="{
                        activeTab: 'whatsapp',
                        selectedQuestion: '{{ $apartment->status === "observation" ? "observation" : "available" }}',
                        customMessage: '',
                        userName: '',
                        surveyDate: '',
                        rentalDuration: '1 Bulan',
                        waNumber: '{{ config('app.whatsapp_number', '6281234567890') }}',
                        apartmentName: '{{ addslashes($apartment->name) }}',
                        apartmentType: '{{ addslashes(match($apartment->type) { 'studio' => 'Studio', '1BR' => '1 Kamar', '2BR' => '2 Kamar', '3BR' => '3 Kamar', default => $apartment->type }) }}',
                        apartmentPrice: 'Rp {{ number_format($apartment->price, 0, ',', '.') }}/bulan',
                        apartmentFloor: '{{ $apartment->floor }}',
                        apartmentArea: '{{ number_format($apartment->area_sqm, 0) }} m²',
                        apartmentAddress: '{{ addslashes($apartment->address) }}',
                        apartmentStatus: '{{ $apartment->status_label }}',

                        getQuestionText() {
                            switch(this.selectedQuestion) {
                                case 'available':
                                    return 'Apakah unit apartemen ini masih tersedia untuk periode sewa dalam waktu dekat?';
                                case 'survey':
                                    return 'Saya tertarik dan ingin menjadwalkan kunjungan / survei langsung ke unit ini.';
                                case 'deposit':
                                    return 'Berapa biaya deposit, minimal periode sewa, dan apa saja syarat dokumen untuk menyewa unit ini?';
                                case 'facilities':
                                    return 'Apakah harga sewa sudah termasuk biaya maintenance (IPL), air, listrik, dan WiFi?';
                                case 'observation':
                                    return 'Saya melihat unit ini berstatus Observasi. Kapan estimasi selesai observasi dan apakah saya bisa booking terlebih dahulu?';
                                case 'custom':
                                    return this.customMessage.trim() || '(Silakan tulis pertanyaan Anda)';
                                default:
                                    return 'Halo Admin, saya tertarik dengan apartemen ini.';
                            }
                        },

                        buildMessage() {
                            let text = `Halo Admin SewApart,\n\nSaya ingin menanyakan tentang apartemen berikut:\n🏢 *Unit:* ${this.apartmentName}\n🏷️ *Tipe:* ${this.apartmentType}\n💰 *Harga:* ${this.apartmentPrice}\n📍 *Lantai / Luas:* Lantai ${this.apartmentFloor} · ${this.apartmentArea}\n📌 *Alamat:* ${this.apartmentAddress}\n📊 *Status Saat Ini:* ${this.apartmentStatus}\n⏳ *Rencana Jangka Sewa:* ${this.rentalDuration}\n\n❓ *Pertanyaan:* \n${this.getQuestionText()}`;

                            if (this.userName.trim()) {
                                text += `\n\n👤 *Nama Saya:* ${this.userName.trim()}`;
                            }
                            if (this.surveyDate) {
                                text += `\n📅 *Rencana Tanggal (Survei/Masuk):* ${this.surveyDate}`;
                            }
                            if (this.selectedQuestion !== 'custom' && this.customMessage.trim()) {
                                text += `\n📝 *Catatan Tambahan:* ${this.customMessage.trim()}`;
                            }

                            text += `\n\nMohon informasinya lebih lanjut, terima kasih!`;
                            return text;
                        },

                        sendWhatsApp() {
                            if (this.selectedQuestion === 'custom' && !this.customMessage.trim()) {
                                alert('Silakan tulis pertanyaan Anda terlebih dahulu.');
                                return;
                            }
                            const text = encodeURIComponent(this.buildMessage());
                            const url = `https://wa.me/${this.waNumber}?text=${text}`;
                            window.open(url, '_blank');
                        }
                     }">

                    <!-- Price Card -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-baseline justify-between mb-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Harga Sewa</span>
                            @if($apartment->status === 'available')
                                <span class="text-xs font-medium text-green-600 bg-green-50 px-2.5 py-0.5 rounded-full">Siap Huni</span>
                            @elseif($apartment->status === 'observation')
                                <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2.5 py-0.5 rounded-full">Tahap Observasi</span>
                            @elseif($apartment->status === 'rented')
                                <span class="text-xs font-medium text-red-600 bg-red-50 px-2.5 py-0.5 rounded-full">Sedang Terisi</span>
                            @else
                                <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2.5 py-0.5 rounded-full">Perbaikan</span>
                            @endif
                        </div>
                        <div class="flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold text-blue-600">Rp {{ number_format($apartment->price, 0, ',', '.') }}</span>
                            <span class="text-gray-500 text-sm">/bulan</span>
                        </div>
                    </div>

                    <!-- Contact & Inquiry Card with Tabs -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <!-- Navigation Tabs -->
                        <div class="flex border-b border-gray-100 mb-5">
                            <button type="button"
                                    @click="activeTab = 'whatsapp'"
                                    :class="activeTab === 'whatsapp' ? 'border-green-500 text-green-700 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                                    class="flex-1 pb-3 text-center border-b-2 text-sm flex items-center justify-center gap-2 transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                Tanya via WhatsApp
                            </button>
                            @if($apartment->status === 'available')
                                <button type="button"
                                        @click="activeTab = 'form'"
                                        :class="activeTab === 'form' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
                                        class="flex-1 pb-3 text-center border-b-2 text-sm transition-colors">
                                    Form Website
                                </button>
                            @endif
                        </div>

                        <!-- TAB 1: WhatsApp Inquiry with Question Selector -->
                        <div x-show="activeTab === 'whatsapp'" class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-sm font-bold text-gray-900">Pilih Pertanyaan</label>
                                    <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full">Respon Cepat</span>
                                </div>
                                <p class="text-xs text-gray-500 mb-3">Pilih salah satu template pertanyaan untuk langsung dikirim ke WhatsApp admin:</p>

                                <!-- Question Options List -->
                                <div class="space-y-2">
                                    <!-- Option: Availability -->
                                    <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-all text-xs"
                                           :class="selectedQuestion === 'available' ? 'border-green-500 bg-green-50/60 ring-1 ring-green-500 text-green-900 font-medium' : 'border-gray-200 hover:border-gray-300 text-gray-700'">
                                        <input type="radio" name="question_type" value="available" x-model="selectedQuestion" class="mt-0.5 text-green-600 focus:ring-green-500">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900 flex items-center gap-1.5">
                                                <span>🔑</span> Cek Ketersediaan Unit
                                            </div>
                                            <div class="text-gray-500 mt-0.5">"Apakah unit ini masih tersedia untuk disewa dalam waktu dekat?"</div>
                                        </div>
                                    </label>

                                    <!-- Option: Survey / Visit -->
                                    <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-all text-xs"
                                           :class="selectedQuestion === 'survey' ? 'border-green-500 bg-green-50/60 ring-1 ring-green-500 text-green-900 font-medium' : 'border-gray-200 hover:border-gray-300 text-gray-700'">
                                        <input type="radio" name="question_type" value="survey" x-model="selectedQuestion" class="mt-0.5 text-green-600 focus:ring-green-500">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900 flex items-center gap-1.5">
                                                <span>📅</span> Jadwalkan Survei / Kunjungan
                                            </div>
                                            <div class="text-gray-500 mt-0.5">"Saya ingin menjadwalkan kunjungan / survei langsung ke unit ini."</div>
                                        </div>
                                    </label>

                                    <!-- Option: Deposit & Terms -->
                                    <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-all text-xs"
                                           :class="selectedQuestion === 'deposit' ? 'border-green-500 bg-green-50/60 ring-1 ring-green-500 text-green-900 font-medium' : 'border-gray-200 hover:border-gray-300 text-gray-700'">
                                        <input type="radio" name="question_type" value="deposit" x-model="selectedQuestion" class="mt-0.5 text-green-600 focus:ring-green-500">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900 flex items-center gap-1.5">
                                                <span>💵</span> Deposit & Ketentuan Sewa
                                            </div>
                                            <div class="text-gray-500 mt-0.5">"Berapa deposit, minimal periode sewa, & syarat dokumennya?"</div>
                                        </div>
                                    </label>

                                    <!-- Option: IPL & Utilities -->
                                    <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-all text-xs"
                                           :class="selectedQuestion === 'facilities' ? 'border-green-500 bg-green-50/60 ring-1 ring-green-500 text-green-900 font-medium' : 'border-gray-200 hover:border-gray-300 text-gray-700'">
                                        <input type="radio" name="question_type" value="facilities" x-model="selectedQuestion" class="mt-0.5 text-green-600 focus:ring-green-500">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900 flex items-center gap-1.5">
                                                <span>⚡</span> Fasilitas & Biaya IPL
                                            </div>
                                            <div class="text-gray-500 mt-0.5">"Apakah sewa sudah termasuk IPL/maintenance, listrik, & air?"</div>
                                        </div>
                                    </label>

                                    <!-- Option: Observation (Specific template for observation status or any status) -->
                                    @if($apartment->status === 'observation')
                                        <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-all text-xs border-purple-300 bg-purple-50/50"
                                               :class="selectedQuestion === 'observation' ? 'border-purple-600 bg-purple-50 ring-1 ring-purple-600 text-purple-900 font-medium' : 'border-purple-200 hover:border-purple-300 text-gray-700'">
                                            <input type="radio" name="question_type" value="observation" x-model="selectedQuestion" class="mt-0.5 text-purple-600 focus:ring-purple-500">
                                            <div class="flex-1">
                                                <div class="font-semibold text-purple-900 flex items-center gap-1.5">
                                                    <span>👁️</span> Tanya Status Observasi Unit
                                                </div>
                                                <div class="text-purple-700 mt-0.5">"Kapan selesai observasi dan apakah bisa booking awal?"</div>
                                            </div>
                                        </label>
                                    @endif

                                    <!-- Option: Custom Question -->
                                    <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-all text-xs"
                                           :class="selectedQuestion === 'custom' ? 'border-green-500 bg-green-50/60 ring-1 ring-green-500 text-green-900 font-medium' : 'border-gray-200 hover:border-gray-300 text-gray-700'">
                                        <input type="radio" name="question_type" value="custom" x-model="selectedQuestion" class="mt-0.5 text-green-600 focus:ring-green-500">
                                        <div class="flex-1">
                                            <div class="font-semibold text-gray-900 flex items-center gap-1.5">
                                                <span>✏️</span> Tulis Pertanyaan Sendiri
                                            </div>
                                            <div class="text-gray-500 mt-0.5">Ketik pertanyaan khusus yang belum ada di daftar.</div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Optional User Name -->
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Anda (Opsional)</label>
                                <input type="text"
                                       x-model="userName"
                                       placeholder="Contoh: Budi Santoso"
                                       class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>

                            <!-- Rental Duration for WhatsApp -->
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Rencana Jangka Sewa</label>
                                <select x-model="rentalDuration" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-green-500">
                                    <option value="1 Bulan">1 Bulan</option>
                                    <option value="3 Bulan">3 Bulan</option>
                                    <option value="6 Bulan">6 Bulan</option>
                                    <option value="1 Tahun (12 Bulan)">1 Tahun (12 Bulan)</option>
                                    <option value="2 Tahun">2 Tahun</option>
                                    <option value="Fleksibel / Sesuai Kesepakatan">Fleksibel / Sesuai Kesepakatan</option>
                                </select>
                            </div>

                            <!-- Optional Survey Date (shown especially when survey or custom selected) -->
                            <div x-show="selectedQuestion === 'survey' || selectedQuestion === 'custom'">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Rencana Tanggal Survei (Opsional)</label>
                                <input type="date"
                                       x-model="surveyDate"
                                       min="{{ date('Y-m-d') }}"
                                       class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>

                            <!-- Custom Message Textarea (mandatory if custom, optional note otherwise) -->
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1" x-text="selectedQuestion === 'custom' ? 'Tulis Pertanyaan Anda *' : 'Catatan Tambahan (Opsional)'"></label>
                                <textarea x-model="customMessage"
                                          rows="2"
                                          :placeholder="selectedQuestion === 'custom' ? 'Tulis pertanyaan lengkap Anda disini...' : 'Ada catatan tambahan atau permintaan khusus? Tulis disini...'"
                                          class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 resize-none"></textarea>
                            </div>

                            <!-- WhatsApp Message Preview -->
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-3 text-xs">
                                <div class="flex items-center justify-between text-gray-500 mb-1 font-semibold">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                                        Pratinjau Pesan
                                    </span>
                                </div>
                                <div class="text-gray-600 line-clamp-3 italic bg-white p-2 rounded-lg border border-gray-100" x-text="getQuestionText()"></div>
                            </div>

                            <!-- WhatsApp Action Button -->
                            <button type="button"
                                    @click="sendWhatsApp()"
                                    class="w-full bg-[#25D366] hover:bg-[#1EBE5D] text-white py-3.5 px-4 rounded-xl font-bold flex items-center justify-center gap-2.5 shadow-md shadow-green-100 hover:shadow-lg transition-all text-sm group">
                                <svg class="w-5 h-5 fill-current flex-shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.115.549 4.102 1.509 5.833l-1.509 5.511 5.642-1.48c1.671.91 3.58 1.436 5.608 1.436 6.627 0 12-5.373 12-12s-5.373-12-12-12z"/>
                                </svg>
                                <span>Kirim Pertanyaan via WhatsApp</span>
                            </button>
                            <p class="text-[11px] text-center text-gray-400">Pesan otomatis terformat dengan data unit ini & langsung diarahkan ke nomor WhatsApp admin.</p>
                        </div>

                        <!-- TAB 2: Website Booking Form -->
                        @if($apartment->status === 'available')
                            <div x-show="activeTab === 'form'" class="space-y-4">
                                <h3 class="font-bold text-gray-900 text-sm">Formulir Permintaan Sewa</h3>

                                @if(session('success'))
                                    <div class="bg-green-50 border border-green-200 text-green-800 px-3.5 py-2.5 rounded-xl text-xs">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="apartment_id" value="{{ $apartment->id }}">

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                        <input type="text" name="name" value="{{ old('name') }}" required
                                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                                               placeholder="Masukkan nama lengkap">
                                        @error('name') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                        <input type="email" name="email" value="{{ old('email') }}" required
                                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                                               placeholder="email@contoh.com">
                                        @error('email') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Nomor Telepon / WA <span class="text-red-500">*</span></label>
                                        <input type="text" name="phone" value="{{ old('phone') }}" required
                                               class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror"
                                               placeholder="08xxxxxxxxxx">
                                        @error('phone') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Jangka Lama Sewa <span class="text-red-500">*</span></label>
                                        <select name="rental_duration" required
                                                class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('rental_duration') border-red-500 @enderror">
                                            <option value="1 Bulan" {{ old('rental_duration') === '1 Bulan' ? 'selected' : '' }}>1 Bulan</option>
                                            <option value="3 Bulan" {{ old('rental_duration') === '3 Bulan' ? 'selected' : '' }}>3 Bulan</option>
                                            <option value="6 Bulan" {{ old('rental_duration') === '6 Bulan' ? 'selected' : '' }}>6 Bulan</option>
                                            <option value="1 Tahun (12 Bulan)" {{ old('rental_duration') === '1 Tahun (12 Bulan)' ? 'selected' : '' }}>1 Tahun (12 Bulan)</option>
                                            <option value="2 Tahun" {{ old('rental_duration') === '2 Tahun' ? 'selected' : '' }}>2 Tahun</option>
                                            <option value="Fleksibel / Sesuai Kesepakatan" {{ old('rental_duration') === 'Fleksibel / Sesuai Kesepakatan' ? 'selected' : '' }}>Fleksibel / Sesuai Kesepakatan</option>
                                        </select>
                                        @error('rental_duration') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Pesan / Catatan (Opsional)</label>
                                        <textarea name="message" rows="3"
                                                  class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none @error('message') border-red-500 @enderror"
                                                  placeholder="Catatan tambahan atau jadwal survei...">{{ old('message') }}</textarea>
                                        @error('message') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold text-xs transition-colors">
                                        Kirim Formulir ke Website
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
