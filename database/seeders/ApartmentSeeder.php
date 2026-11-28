<?php

namespace Database\Seeders;

use App\Models\Apartment;
use Illuminate\Database\Seeder;

class ApartmentSeeder extends Seeder
{
    public function run(): void
    {
        $apartments = [
            [
                'name' => 'Studio Modern Kuningan',
                'description' => 'Studio modern dengan desain kontemporer di kawasan bisnis Kuningan. Cocok untuk profesional muda yang menginginkan hunian dekat pusat bisnis Jakarta Selatan. Dilengkapi furnitur lengkap dan interior stylish.',
                'price' => 3500000,
                'type' => 'studio',
                'status' => 'available',
                'floor' => 12,
                'area_sqm' => 28,
                'address' => 'Jl. HR Rasuna Said Kav. 5, Kuningan, Jakarta Selatan',
                'facilities' => ['AC', 'WiFi', 'Keamanan 24 Jam', 'Lift', 'CCTV'],
            ],
            [
                'name' => 'Unit 1BR Kemang Village',
                'description' => 'Apartemen 1 kamar tidur di kompleks premium Kemang Village. Pemandangan kota yang indah dari lantai tinggi. Sedang dalam tahap observasi kelayakan & kelengkapan interior.',
                'price' => 7500000,
                'type' => '1BR',
                'status' => 'observation',
                'floor' => 18,
                'area_sqm' => 45,
                'address' => 'Jl. Kemang Raya No. 1, Kemang, Jakarta Selatan',
                'facilities' => ['AC', 'WiFi', 'Kolam Renang', 'Gym', 'Parkir', 'Keamanan 24 Jam', 'Lift'],
            ],
            [
                'name' => 'Studio Cozy Sudirman',
                'description' => 'Studio nyaman di jantung kawasan bisnis Sudirman. Lokasi strategis dekat dengan MRT dan berbagai fasilitas publik. Ideal untuk pekerja kantoran.',
                'price' => 4000000,
                'type' => 'studio',
                'status' => 'rented',
                'floor' => 8,
                'area_sqm' => 30,
                'address' => 'Jl. Jenderal Sudirman Kav. 10, Tanah Abang, Jakarta Pusat',
                'facilities' => ['AC', 'WiFi', 'Keamanan 24 Jam', 'Lift', 'Laundry'],
            ],
            [
                'name' => 'Apartemen 2BR Pondok Indah',
                'description' => 'Apartemen 2 kamar tidur mewah di kawasan elite Pondok Indah. Desain interior premium dengan view golf course. Sangat cocok untuk keluarga kecil.',
                'price' => 12000000,
                'type' => '2BR',
                'status' => 'available',
                'floor' => 5,
                'area_sqm' => 75,
                'address' => 'Jl. Metro Pondok Indah No. 20, Pondok Indah, Jakarta Selatan',
                'facilities' => ['AC', 'WiFi', 'Kolam Renang', 'Gym', 'Parkir', 'Keamanan 24 Jam', 'Lift', 'CCTV'],
            ],
            [
                'name' => 'Unit 3BR Grand Indonesia',
                'description' => 'Apartemen penthouse 3 kamar tidur di lokasi premium Grand Indonesia. Pemandangan 360 derajat kota Jakarta. Fasilitas bintang lima dan layanan concierge.',
                'price' => 25000000,
                'type' => '3BR',
                'status' => 'available',
                'floor' => 45,
                'area_sqm' => 150,
                'address' => 'Jl. MH Thamrin No. 1, Menteng, Jakarta Pusat',
                'facilities' => ['AC', 'WiFi', 'Kolam Renang', 'Gym', 'Parkir', 'Keamanan 24 Jam', 'Lift', 'CCTV', 'Laundry'],
            ],
            [
                'name' => 'Studio Budget Tebet',
                'description' => 'Studio terjangkau di kawasan Tebet yang ramai. Dekat dengan berbagai restoran, kafe, dan pusat perbelanjaan. Pilihan tepat untuk mahasiswa dan pekerja pemula.',
                'price' => 2000000,
                'type' => 'studio',
                'status' => 'available',
                'floor' => 3,
                'area_sqm' => 22,
                'address' => 'Jl. Tebet Raya No. 55, Tebet, Jakarta Selatan',
                'facilities' => ['AC', 'WiFi', 'Keamanan 24 Jam'],
            ],
            [
                'name' => 'Apartemen 1BR BSD City',
                'description' => 'Apartemen 1 kamar tidur modern di kawasan terpadu BSD City, Tangerang Selatan. Dekat dengan berbagai pusat perbelanjaan, sekolah internasional, dan akses tol.',
                'price' => 5500000,
                'type' => '1BR',
                'status' => 'rented',
                'floor' => 7,
                'area_sqm' => 42,
                'address' => 'The Breeze, BSD City, Tangerang Selatan',
                'facilities' => ['AC', 'WiFi', 'Kolam Renang', 'Parkir', 'Keamanan 24 Jam', 'Lift'],
            ],
            [
                'name' => 'Unit 2BR Kelapa Gading',
                'description' => 'Apartemen 2 kamar tidur di kawasan Kelapa Gading yang berkembang pesat. Fasilitas lengkap dengan akses mudah ke mall dan restoran populer.',
                'price' => 9000000,
                'type' => '2BR',
                'status' => 'maintenance',
                'floor' => 10,
                'area_sqm' => 68,
                'address' => 'Jl. Boulevard Kelapa Gading, Kelapa Gading, Jakarta Utara',
                'facilities' => ['AC', 'WiFi', 'Kolam Renang', 'Gym', 'Parkir', 'Keamanan 24 Jam', 'Lift', 'CCTV'],
            ],
            [
                'name' => 'Studio View Laut Ancol',
                'description' => 'Studio unik dengan pemandangan laut langsung dari jendela di kawasan Ancol. Suasana resort dalam kota, cocok untuk yang menyukai nuansa tepi pantai.',
                'price' => 4500000,
                'type' => 'studio',
                'status' => 'available',
                'floor' => 6,
                'area_sqm' => 32,
                'address' => 'Jl. Lodan Timur No. 7, Ancol, Jakarta Utara',
                'facilities' => ['AC', 'WiFi', 'Kolam Renang', 'Parkir', 'Keamanan 24 Jam', 'Lift'],
            ],
            [
                'name' => 'Apartemen 2BR Depok',
                'description' => 'Apartemen 2 kamar tidur nyaman di Depok, dekat dengan kampus UI dan Stasiun Depok Baru. Pilihan ideal untuk mahasiswa dan dosen yang menginginkan hunian tenang.',
                'price' => 6000000,
                'type' => '2BR',
                'status' => 'available',
                'floor' => 4,
                'area_sqm' => 60,
                'address' => 'Jl. Margonda Raya No. 100, Depok, Jawa Barat',
                'facilities' => ['AC', 'WiFi', 'Parkir', 'Keamanan 24 Jam', 'Lift', 'Laundry'],
            ],
        ];

        foreach ($apartments as $apartment) {
            Apartment::create($apartment);
        }
    }
}
