# 🏢 Sewaapart — Sistem Manajemen & Pemesanan Sewa Apartemen

**Sewaapart** adalah aplikasi web berbasis **Laravel 13** untuk pengelolaan katalog unit apartemen dan pemrosesan pengajuan sewa secara digital. Aplikasi ini menyediakan katalog publik bagi calon penyewa untuk melihat detail unit dan mengajukan sewa, serta panel administrasi multi-role bagi pengelola properti.

---

## ✨ Fitur Utama

### 🌐 Halaman Publik (Calon Penyewa)
- **Katalog Unit Apartemen:** Menampilkan daftar unit lengkap dengan foto utama, harga sewa bulanan, luas ruangan ($m^2$), lantai, serta badge status ketersediaan (`Tersedia`, `Disewa`, `Observasi`, `Pemeliharaan`).
- **Filter Pencarian:** Penyaringan daftar unit berdasarkan tipe apartemen (`Studio`, `1BR`, `2BR`, `3BR`) dan status unit.
- **Detail Unit & Galeri Foto:** Halaman informasi lengkap unit beserta galeri multi-foto, daftar fasilitas, dan alamat properti.
- **Formulir Pengajuan Sewa (Booking):** Calon penyewa dapat langsung mengajukan permintaan sewa dengan memilih durasi sewa (`1 Bulan`, `3 Bulan`, `6 Bulan`, `1 Tahun`) tanpa harus membuat akun terlebih dahulu.

### 🛠️ Panel Admin & Manajemen Operasional
- **Dashboard Analitik & Tren Sewa:**
  - Ringkasan statistik unit (Total Unit, Tersedia, Disewa, Observasi) dan jumlah pemesanan berstatus *Pending*.
  - Grafik tren pemesanan bulanan (6 bulan terakhir) yang membandingkan total pengajuan masuk vs. pengajuan disetujui, lengkap dengan persentase perbandingan bulan ini terhadap bulan sebelumnya.
  - Daftar 5 aktivitas pemesanan terbaru.
- **Manajemen Unit Apartemen (CRUD):** Tambah, ubah, dan hapus data unit, unggah banyak foto sekaligus (*multiple image upload*) dengan penentuan foto utama otomatis, hapus foto satuan, serta pembaruan status unit secara cepat.
- **Manajemen Pemesanan & Ekspor CSV:**
  - Tinjau detail pengajuan sewa dan ubah status (`Pending`, `Disetujui`, `Ditolak`).
  - **Ekspor Data ke CSV:** Unduh seluruh rekapan data pemesanan dalam format `.csv` (dilengkapi UTF-8 BOM agar rapi saat dibuka di Microsoft Excel maupun Google Sheets).
- **Manajemen Pengguna Multi-Role (RBAC):**
  - **Kepala Admin (`kepala`):** Akses penuh ke seluruh fitur, pengaturan kontak, serta pengelolaan akun `Kepala Admin`, `Admin`, dan `Staff`.
  - **Admin (`admin`):** Mengelola operasional unit, pemesanan, pengaturan kontak, serta menambah/mengelola akun dengan peran `Staff`.
  - **Staff / Operator (`staff`):** Fokus pada operasional harian manajemen unit apartemen dan pemesanan.
- **Pengaturan Kontak & Footer Dinamis:** Pengelolaan informasi email, nomor telepon, WhatsApp, alamat, dan deskripsi perusahaan yang tampil di halaman publik dari panel admin.

---

## 🧰 Tech Stack & Framework

- **Backend:** PHP 8.3+, Laravel Framework `^13.17`
- **Autentikasi:** Laravel Breeze `^2.4`
- **Frontend & Styling:** Blade Templates, Tailwind CSS `^3.1`, Alpine.js `^3.4`, Chart.js (Grafik Dashboard)
- **Build Tool:** Vite `^8.0`
- **Database:** MySQL / MariaDB (kompatibel dengan SQLite)
- **Testing:** PHPUnit `^12.5`

---
