<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Aspiration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat kategori
        $categories = [
            'Ruang Kelas',
            'Perpustakaan',
            'Laboratorium',
            'Kafeteria',
            'Lapangan Olahraga',
            'Toilet/Kamar Mandi',
            'Asrama',
            'Lainnya'
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }

        // Buat admin user
        User::create([
            'name' => 'Admin School',
            'email' => 'admin@school.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin'
        ]);

        // Buat beberapa siswa
        $students = [
            ['name' => 'Ahmad Riyanto', 'email' => 'ahmad@school.com'],
            ['name' => 'Budi Santoso', 'email' => 'budi@school.com'],
            ['name' => 'Citra Dewi', 'email' => 'citra@school.com'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@school.com'],
            ['name' => 'Eka Putri', 'email' => 'eka@school.com'],
        ];

        foreach ($students as $student) {
            User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'password' => bcrypt('siswa123'),
                'role' => 'siswa'
            ]);
        }

        // Buat beberapa aspirasi
        $aspirationSamples = [
            [
                'user_id' => 2,
                'category_id' => 1,
                'description' => 'Ruang kelas kami sangat panas dan membutuhkan perbaikan sistem pendingin ruangan. AC yang ada sudah rusak sejak berbulan-bulan lalu.',
                'status' => 'Selesai',
                'admin_notes' => 'Perbaikan AC sudah dilakukan pada 25 Maret 2026. Sistem pendingin berfungsi normal.',
                'completed_at' => now()->subDays(5)
            ],
            [
                'user_id' => 3,
                'category_id' => 5,
                'description' => 'Lapangan olahraga membutuhkan cat ulang karena sudah banyak yang mengelupas. Juga perlu dibersihkan dari rumput-rumput liar.',
                'status' => 'Diproses',
                'admin_notes' => 'Sudah direncanakan pembersihan lapangan untuk minggu depan.',
                'completed_at' => null
            ],
            [
                'user_id' => 4,
                'category_id' => 6,
                'description' => 'Toilet di lantai 2 ada yang buntu dan sangat tidak nyaman digunakan. Mohon segera diperbaiki.',
                'status' => 'Menunggu Proses Selesai',
                'admin_notes' => null,
                'completed_at' => null
            ],
            [
                'user_id' => 5,
                'category_id' => 2,
                'description' => 'Perpustakaan membutuhkan lebih banyak koleksi buku pelajaran terutama untuk mata pelajaran IPA dan matematika.',
                'status' => 'Diproses',
                'admin_notes' => 'Tim sedang mencari supplier buku dengan harga terbaik.',
                'completed_at' => null
            ],
            [
                'user_id' => 2,
                'category_id' => 4,
                'description' => 'Kafeteria sekolah tidak memiliki tempat makan yang cukup. Meja dan kursi sangat minim untuk jumlah siswa yang banyak.',
                'status' => 'Menunggu Proses Selesai',
                'admin_notes' => null,
                'completed_at' => null
            ],
            [
                'user_id' => 6,
                'category_id' => 3,
                'description' => 'Laboratorium komputer membutuhkan upgrade untuk komputer yang sudah lama. Beberapa unit tidak bisa dinyalakan lagi.',
                'status' => 'Diproses',
                'admin_notes' => 'Sudah membuat list komputer yang perlu diganti. Menunggu persetujuan anggaran.',
                'completed_at' => null
            ]
        ];

        foreach ($aspirationSamples as $aspiration) {
            Aspiration::create($aspiration);
        }
    }
}
