@extends('layouts.admin')

@section('title', 'Tambah Apartemen')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.apartments.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1">
            ← Kembali ke Daftar Apartemen
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.apartments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Apartemen <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('type') border-red-500 @enderror">
                        <option value="">Pilih Tipe</option>
                        <option value="studio" {{ old('type') === 'studio' ? 'selected' : '' }}>Studio</option>
                        <option value="1BR" {{ old('type') === '1BR' ? 'selected' : '' }}>1 Kamar (1BR)</option>
                        <option value="2BR" {{ old('type') === '2BR' ? 'selected' : '' }}>2 Kamar (2BR)</option>
                        <option value="3BR" {{ old('type') === '3BR' ? 'selected' : '' }}>3 Kamar (3BR)</option>
                    </select>
                    @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                        <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="rented" {{ old('status') === 'rented' ? 'selected' : '' }}>Disewa</option>
                        <option value="observation" {{ old('status') === 'observation' ? 'selected' : '' }}>Observasi</option>
                        <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Pemeliharaan</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga per Bulan (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('price') border-red-500 @enderror"
                           placeholder="Contoh: 3500000">
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Floor -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Lantai <span class="text-red-500">*</span></label>
                    <input type="number" name="floor" value="{{ old('floor') }}" required min="1"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('floor') border-red-500 @enderror">
                    @error('floor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Area -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Luas (m²) <span class="text-red-500">*</span></label>
                    <input type="number" name="area_sqm" value="{{ old('area_sqm') }}" required min="1" step="0.01"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('area_sqm') border-red-500 @enderror">
                    @error('area_sqm') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat <span class="text-red-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('address') border-red-500 @enderror">
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="4" required
                              class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Facilities -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach(['AC', 'WiFi', 'Parkir', 'Kolam Renang', 'Gym', 'Laundry', 'Keamanan 24 Jam', 'Lift', 'CCTV'] as $facility)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                                       {{ is_array(old('facilities')) && in_array($facility, old('facilities')) ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">{{ $facility }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Images Upload Section -->
                <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <label class="block text-sm font-bold text-gray-800">
                                Foto-foto Apartemen <span class="text-xs font-normal text-blue-600">(Bisa pilih banyak sekaligus)</span>
                            </label>
                            <p class="text-xs text-gray-500 mt-0.5">Foto pertama (<strong class="text-blue-700">Foto Awal</strong>) otomatis menjadi <strong>Foto Sampul</strong> di halaman depan & katalog.</p>
                        </div>
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full border border-blue-200">
                            <span>🖼️</span> Galeri Slider (Bisa Digeser)
                        </span>
                    </div>

                    <!-- Dropzone -->
                    <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-blue-500 hover:bg-blue-50/20 transition-all bg-gray-50/50">
                        <input type="file" name="images[]" multiple accept="image/*" class="hidden" id="images-input">
                        
                        <div class="cursor-pointer" onclick="document.getElementById('images-input').click()">
                            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-xs">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-base font-bold text-gray-800">
                                Klik untuk Memilih Banyak Foto Sekaligus
                            </p>
                            <p class="text-xs text-gray-500 mt-1 max-w-md mx-auto">
                                Anda bisa memilih beberapa file sekaligus (gunakan <kbd class="px-1.5 py-0.5 bg-white border border-gray-300 rounded text-[11px] font-mono">Ctrl</kbd> / <kbd class="px-1.5 py-0.5 bg-white border border-gray-300 rounded text-[11px] font-mono">Shift</kbd> saat memilih) atau langsung seret beberapa foto ke sini.
                            </p>
                            <p class="text-[11px] text-gray-400 mt-2">Mendukung format JPG, PNG, WEBP, GIF (maks. 2MB per foto).</p>
                        </div>

                        <!-- Action Bar Saat Foto Terpilih -->
                        <div id="selected-bar" class="hidden mt-4 pt-4 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span id="selected-count" class="text-xs font-bold text-gray-800">0 foto dipilih</span>
                                <span class="text-xs text-gray-400">· Foto paling kiri adalah Foto Sampul</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="document.getElementById('images-input').click()"
                                        class="px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Foto Lagi
                                </button>
                                <button type="button" onclick="clearAllFiles()"
                                        class="px-3 py-1.5 bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 rounded-xl text-xs font-semibold transition-colors">
                                    Hapus Semua
                                </button>
                            </div>
                        </div>

                        <!-- Grid Preview Foto -->
                        <div id="image-previews" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3.5 mt-4"></div>
                    </div>

                    @error('images') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    @error('images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-4 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 text-white px-8 py-2.5 rounded-xl font-medium text-sm hover:bg-blue-700 transition-colors shadow-sm">
                    Simpan Apartemen
                </button>
                <a href="{{ route('admin.apartments.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
let selectedFiles = [];
const fileInput = document.getElementById('images-input');
const dropZone = document.getElementById('drop-zone');
const previewContainer = document.getElementById('image-previews');
const selectedBar = document.getElementById('selected-bar');
const selectedCount = document.getElementById('selected-count');

// Sinkronkan selectedFiles ke fileInput asli form
function syncFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    fileInput.files = dt.files;
    renderPreviews();
}

// Tambahkan file sekaligus (tidak menimpa file sebelumnya)
function handleFilesAdded(files) {
    if (!files || files.length === 0) return;

    Array.from(files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        // Cegah duplikasi nama & ukuran persis
        const exists = selectedFiles.some(f => f.name === file.name && f.size === file.size);
        if (!exists) {
            selectedFiles.push(file);
        }
    });

    syncFileInput();
}

// Hapus satu foto dari daftar
function removeFile(index) {
    selectedFiles.splice(index, 1);
    syncFileInput();
}

// Jadikan foto tertentu sebagai foto sampul (pindah ke posisi pertama)
function setAsCover(index) {
    if (index === 0 || index >= selectedFiles.length) return;
    const coverFile = selectedFiles.splice(index, 1)[0];
    selectedFiles.unshift(coverFile);
    syncFileInput();
}

// Hapus semua foto
function clearAllFiles() {
    selectedFiles = [];
    syncFileInput();
}

// Render kartu thumbnail preview
function renderPreviews() {
    previewContainer.innerHTML = '';

    if (selectedFiles.length === 0) {
        selectedBar.classList.add('hidden');
        return;
    }

    selectedBar.classList.remove('hidden');
    selectedCount.textContent = `${selectedFiles.length} foto siap diunggah`;

    selectedFiles.forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const card = document.createElement('div');
            const isCover = (index === 0);

            card.className = `relative group rounded-xl overflow-hidden bg-white border transition-all shadow-xs flex flex-col ${
                isCover ? 'ring-2 ring-blue-600 border-blue-500 shadow-md' : 'border-gray-200 hover:border-gray-300'
            }`;

            // Gambar
            const imgWrapper = document.createElement('div');
            imgWrapper.className = 'w-full aspect-square bg-gray-100 overflow-hidden relative';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = file.name;
            img.className = 'w-full h-full object-cover';
            imgWrapper.appendChild(img);

            // Badge Sampul / Urutan
            const badge = document.createElement('div');
            if (isCover) {
                badge.className = 'absolute top-1.5 left-1.5 bg-blue-600 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-md shadow-sm flex items-center gap-1';
                badge.innerHTML = '⭐ FOTO SAMPUL';
            } else {
                badge.className = 'absolute top-1.5 left-1.5 bg-black/60 text-white text-[10px] font-semibold px-1.5 py-0.5 rounded-md backdrop-blur-xs';
                badge.textContent = `Foto #${index + 1}`;
            }
            imgWrapper.appendChild(badge);

            // Tombol Hapus (✕)
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'absolute top-1.5 right-1.5 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center text-xs opacity-80 hover:opacity-100 hover:scale-110 transition-all shadow-sm';
            removeBtn.title = 'Hapus foto ini';
            removeBtn.textContent = '✕';
            removeBtn.onclick = (event) => {
                event.stopPropagation();
                removeFile(index);
            };
            imgWrapper.appendChild(removeBtn);

            card.appendChild(imgWrapper);

            // Footer info / Tombol jadikan sampul
            const footer = document.createElement('div');
            footer.className = 'p-2 text-center bg-white border-t border-gray-100';

            if (isCover) {
                const label = document.createElement('span');
                label.className = 'text-[11px] font-bold text-blue-700 block truncate';
                label.textContent = 'Foto Utama';
                footer.appendChild(label);
            } else {
                const makeCoverBtn = document.createElement('button');
                makeCoverBtn.type = 'button';
                makeCoverBtn.className = 'w-full text-[10px] font-bold text-gray-700 hover:text-blue-700 bg-gray-100 hover:bg-blue-50 py-1 rounded transition-colors';
                makeCoverBtn.textContent = 'Jadikan Sampul ⭐';
                makeCoverBtn.onclick = (event) => {
                    event.stopPropagation();
                    setAsCover(index);
                };
                footer.appendChild(makeCoverBtn);
            }

            card.appendChild(footer);
            previewContainer.appendChild(card);
        };
        reader.readAsDataURL(file);
    });
}

// Event input file berubah (tambah foto)
fileInput.addEventListener('change', function () {
    handleFilesAdded(this.files);
    // Reset nilai input agar memilih file yang sama tetap memicu onchange
    this.value = '';
});

// Drag and drop event listeners
['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropZone.classList.add('border-blue-600', 'bg-blue-50/40');
    });
});

['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropZone.classList.remove('border-blue-600', 'bg-blue-50/40');
    });
});

dropZone.addEventListener('drop', (e) => {
    const dt = e.dataTransfer;
    if (dt && dt.files && dt.files.length > 0) {
        handleFilesAdded(dt.files);
    }
});
</script>
@endpush
