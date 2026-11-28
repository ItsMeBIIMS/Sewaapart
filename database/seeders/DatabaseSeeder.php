<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ContactSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kepala Admin (Super Admin - Bisa kelola akun admin & semua fitur)
        User::create([
            'name' => 'Bima Sakti',
            'email' => 'kepala@sewaapart.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'role' => 'kepala',
        ]);

        // 2. Admin Biasa (Contoh: Bulu (Admin))
        User::create([
            'name' => 'Bulu',
            'email' => 'bulu@sewaapart.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'role' => 'admin',
        ]);

        // Admin Utama umum
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@sewaapart.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'role' => 'admin',
        ]);

        // 3. Staff Admin (Petugas/Operator)
        User::create([
            'name' => 'Siti Staff',
            'email' => 'staff@sewaapart.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'role' => 'staff',
        ]);

        // Sample apartments
        $this->call(ApartmentSeeder::class);

        // Sample bookings with monthly history for trend chart & Excel export
        $history = [
            // 5 months ago
            ['apt' => 1, 'name' => 'Budi Setiawan', 'email' => 'budi@example.com', 'phone' => '08111111111', 'duration' => '1 Tahun (12 Bulan)', 'status' => 'approved', 'monthsAgo' => 5],
            ['apt' => 2, 'name' => 'Maya Indah', 'email' => 'maya@example.com', 'phone' => '08111111112', 'duration' => '6 Bulan', 'status' => 'pending', 'monthsAgo' => 5],
            // 4 months ago
            ['apt' => 3, 'name' => 'Reza Rahardian', 'email' => 'reza@example.com', 'phone' => '08111111113', 'duration' => '3 Bulan', 'status' => 'approved', 'monthsAgo' => 4],
            ['apt' => 4, 'name' => 'Indah Permata', 'email' => 'indah@example.com', 'phone' => '08111111114', 'duration' => '1 Bulan', 'status' => 'rejected', 'monthsAgo' => 4],
            ['apt' => 5, 'name' => 'Kevin Sanjaya', 'email' => 'kevin@example.com', 'phone' => '08111111115', 'duration' => '6 Bulan', 'status' => 'approved', 'monthsAgo' => 4],
            // 3 months ago
            ['apt' => 1, 'name' => 'Nadia Putri', 'email' => 'nadia@example.com', 'phone' => '08111111116', 'duration' => '1 Tahun (12 Bulan)', 'status' => 'approved', 'monthsAgo' => 3],
            ['apt' => 2, 'name' => 'Dimas Anggara', 'email' => 'dimas@example.com', 'phone' => '08111111117', 'duration' => '3 Bulan', 'status' => 'approved', 'monthsAgo' => 3],
            ['apt' => 3, 'name' => 'Citra Kirana', 'email' => 'citra@example.com', 'phone' => '08111111118', 'duration' => '6 Bulan', 'status' => 'pending', 'monthsAgo' => 3],
            // 2 months ago
            ['apt' => 4, 'name' => 'Fajar Alfian', 'email' => 'fajar@example.com', 'phone' => '08111111119', 'duration' => '1 Bulan', 'status' => 'approved', 'monthsAgo' => 2],
            ['apt' => 5, 'name' => 'Gita Gutawa', 'email' => 'gita@example.com', 'phone' => '08111111120', 'duration' => '6 Bulan', 'status' => 'rejected', 'monthsAgo' => 2],
            ['apt' => 1, 'name' => 'Hendra Setiawan', 'email' => 'hendra@example.com', 'phone' => '08111111121', 'duration' => '1 Tahun (12 Bulan)', 'status' => 'approved', 'monthsAgo' => 2],
            // 1 month ago (Bulan Kemarin: 4 pemesanan)
            ['apt' => 2, 'name' => 'Jessica Mila', 'email' => 'jessica@example.com', 'phone' => '08111111122', 'duration' => '6 Bulan', 'status' => 'approved', 'monthsAgo' => 1],
            ['apt' => 3, 'name' => 'Lukman Sardi', 'email' => 'lukman@example.com', 'phone' => '08111111123', 'duration' => '1 Tahun (12 Bulan)', 'status' => 'approved', 'monthsAgo' => 1],
            ['apt' => 4, 'name' => 'Raisa Andriana', 'email' => 'raisa@example.com', 'phone' => '08111111124', 'duration' => '3 Bulan', 'status' => 'approved', 'monthsAgo' => 1],
            ['apt' => 5, 'name' => 'Tulus Rusydi', 'email' => 'tulus@example.com', 'phone' => '08111111125', 'duration' => '1 Bulan', 'status' => 'rejected', 'monthsAgo' => 1],
            // This month (Bulan Ini: 6 pemesanan -> NAIK dibanding bulan kemarin!)
            ['apt' => 1, 'name' => 'Ahmad Fauzi', 'email' => 'ahmad@example.com', 'phone' => '081234567890', 'duration' => '6 Bulan', 'status' => 'approved', 'monthsAgo' => 0],
            ['apt' => 2, 'name' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'phone' => '081987654321', 'duration' => '1 Tahun (12 Bulan)', 'status' => 'approved', 'monthsAgo' => 0],
            ['apt' => 3, 'name' => 'Rian Pratama', 'email' => 'rian@example.com', 'phone' => '085678901234', 'duration' => '3 Bulan', 'status' => 'pending', 'monthsAgo' => 0],
            ['apt' => 4, 'name' => 'Siti Badriah', 'email' => 'badriah@example.com', 'phone' => '087812345678', 'duration' => '6 Bulan', 'status' => 'approved', 'monthsAgo' => 0],
            ['apt' => 5, 'name' => 'Andi Wijaya', 'email' => 'andi@example.com', 'phone' => '089912345678', 'duration' => '1 Bulan', 'status' => 'pending', 'monthsAgo' => 0],
            ['apt' => 1, 'name' => 'Putri Marino', 'email' => 'putri@example.com', 'phone' => '081298765432', 'duration' => '1 Tahun (12 Bulan)', 'status' => 'approved', 'monthsAgo' => 0],
        ];

        foreach ($history as $h) {
            $createdAt = Carbon::now()->subMonths($h['monthsAgo'])->subDays(rand(1, 15));
            Booking::create([
                'apartment_id' => $h['apt'],
                'name' => $h['name'],
                'email' => $h['email'],
                'phone' => $h['phone'],
                'rental_duration' => $h['duration'],
                'status' => $h['status'],
                'message' => 'Pemesanan sewa unit apartemen.',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        // Initialize contact & footer settings
        ContactSetting::getSettings();
    }
}
