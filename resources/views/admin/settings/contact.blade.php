@extends('layouts.admin')

@section('title', 'Kelola Kontak & Footer')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Pengaturan Kontak & Footer</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Pengaturan -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
            <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="p-2 bg-blue-50 text-blue-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-gray-900">Form Kontak Website</h3>
                        <p class="text-xs text-gray-400">Dapat diedit oleh Kepala Admin dan Admin Biasa.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.contact.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        📧 Alamat Email Kontak <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $contact->email) }}" required
                           placeholder="info@sewaapart.com"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                    <p class="text-[11px] text-gray-400 mt-1">Email resmi layanan yang ditampilkan di footer.</p>
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        📞 Nomor Telepon Kantor <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}" required
                           placeholder="(021) 1234-5678"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-500 @enderror">
                    <p class="text-[11px] text-gray-400 mt-1">Nomor telepon kantor / customer support.</p>
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        💬 Nomor WhatsApp
                    </label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}"
                           placeholder="081234567890"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('whatsapp') border-red-500 @enderror">
                    <p class="text-[11px] text-gray-400 mt-1">Nomor WhatsApp untuk konsultasi dan pertanyaan sewa.</p>
                    @error('whatsapp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Address -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        📍 Alamat Kantor / Lokasi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="address" value="{{ old('address', $contact->address) }}" required
                           placeholder="Jakarta, Indonesia"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('address') border-red-500 @enderror">
                    <p class="text-[11px] text-gray-400 mt-1">Kota atau alamat lengkap kantor penyedia sewa apartemen.</p>
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Description / Slogan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        📝 Deskripsi Singkat Footer
                    </label>
                    <textarea name="description" rows="3"
                              placeholder="Platform sewa apartemen terpercaya di Indonesia. Temukan hunian impian Anda."
                              class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $contact->description) }}</textarea>
                    <p class="text-[11px] text-gray-400 mt-1">Deskripsi singkat di bawah logo pada bagian footer website.</p>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                        Lihat Website ↗
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Card -->
        <div class="bg-gray-900 text-white rounded-2xl p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-800">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-400">Preview Tampilan Footer</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <div class="bg-blue-500 text-white font-bold text-sm px-2 py-0.5 rounded">SA</div>
                            <span class="text-white font-bold">SewApart</span>
                        </div>
                        <p class="text-xs text-gray-400 leading-relaxed">
                            {{ $contact->description ?: 'Platform sewa apartemen terpercaya di Indonesia. Temukan hunian impian Anda.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-gray-800">
                        <h4 class="text-xs font-bold text-gray-300 uppercase tracking-wider mb-2.5">Kontak</h4>
                        <ul class="space-y-2 text-xs text-gray-300">
                            <li class="flex items-center gap-2">
                                <span>📧</span>
                                <span>{{ $contact->email }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span>📞</span>
                                <span>{{ $contact->phone }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span>📍</span>
                                <span>{{ $contact->address }}</span>
                            </li>
                            @if($contact->whatsapp)
                                <li class="flex items-center gap-2 text-emerald-400">
                                    <span>💬</span>
                                    <span>{{ $contact->whatsapp }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-800 text-[11px] text-gray-500">
                Data kontak ini otomatis diperbarui di seluruh halaman website publik.
            </div>
        </div>
    </div>
@endsection
