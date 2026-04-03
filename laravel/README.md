# Aplikasi Pengaduan Sarana Sekolah

Aplikasi web untuk mengelola pengaduan dan aspirasi siswa terkait sarana dan prasarana sekolah.

## 📋 Informasi Proyek

- **Nama Proyek**: Aplikasi Pengaduan Sarana Sekolah
- **Kode**: KM25.4.1.1
- **Tahun Ajaran**: 2025/2026
- **Framework**: Laravel 10
- **PHP Version**: 8.0+
- **Database**: SQLite (default) / MySQL

## ✨ Fitur Utama

### Untuk Admin

- 📊 Dashboard dengan statistik aspirasi
- 📝 Mengelola daftar aspirasi dari semua siswa
- 🔍 Filter berdasarkan status, kategori, dan tanggal
- ✅ Update status aspirasi (3 tahap)
- 💬 Memberikan catatan/respon kepada siswa
- 📈 Melihat statistik dan laporan

### Untuk Siswa

- 📋 Dashboard dengan ringkasan aspirasi pribadi
- ✍️ Membuat aspirasi baru dengan kategori pilihan
- 👀 Melihat status aspirasi mereka
- 📊 Tracking progress penyelesaian aspirasi
- 📜 Melihat riwayat aspirasi yang sudah selesai

## 🚀 Instalasi & Setup

### Prasyarat Sistem

```
- PHP 8.0 atau lebih tinggi
- Composer
- SQLite atau MySQL
- Web Server (Apache/Nginx)
```

### Langkah Instalasi

1. **Navigasi ke folder proyek**

    ```bash
    cd c:\xampp\htdocs\UKK_XII_RPL\laravel
    ```

2. **Install dependencies**

    ```bash
    composer install
    ```

3. **Copy file environment**

    ```bash
    copy .env.example .env
    # atau jika menggunakan Linux/Mac:
    # cp .env.example .env
    ```

4. **Generate application key**

    ```bash
    php artisan key:generate
    ```

5. **Jalankan migrations**

    ```bash
    php artisan migrate
    ```

6. **Seed database dengan data sample (optional)**

    ```bash
    php artisan db:seed
    ```

7. **Jalankan development server**

    ```bash
    php artisan serve
    ```

    Aplikasi akan berjalan di: **http://localhost:8000**

## 🔑 Akun Test

Jika Anda menjalankan `php artisan db:seed`, berikut akun default:

### Akun Admin

```
Email: admin@school.com
Password: admin123
```

### Akun Siswa

```
Email: ahmad@school.com
Password: siswa123

Email: budi@school.com
Password: siswa123

Dan 3 siswa lainnya dengan password: siswa123
```

## 📂 Struktur Folder

```
laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminDashboardController.php
│   │   │   └── StudentDashboardController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Aspiration.php
│   │   └── Category.php
│   └── Policies/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   ├── admin/
│   └── student/
├── routes/
│   └── web.php
├── docs/
│   ├── 01_ANALISIS_KEBUTUHAN.md
│   ├── 02_DESAIN_SISTEM.md
│   ├── 03_DOKUMENTASI_FUNGSI.md
│   └── 04_LAPORAN_EVALUASI.md
└── tests/
    ├── Feature/
    └── Unit/
```

## 📡 Routes/URL

### Admin Routes (Prefix: /admin)

```
GET  /admin/dashboard                    - Dashboard
GET  /admin/aspirations                 - Daftar aspirasi
GET  /admin/aspirations/{id}            - Detail aspirasi
PUT  /admin/aspirations/{id}/status     - Update status
GET  /admin/aspirations-by-category     - Per kategori
GET  /admin/statistics                  - Statistik
```

### Student Routes (Prefix: /student)

```
GET  /student/dashboard                 - Dashboard
GET  /student/aspirations               - Daftar aspirasi saya
GET  /student/aspirations/create        - Form buat aspirasi
POST /student/aspirations               - Simpan aspirasi
GET  /student/aspirations/{id}          - Detail aspirasi
GET  /student/history                   - Riwayat
GET  /student/progress                  - Progress tracking
```

## 🧪 Testing

### Menjalankan semua test

```bash
php artisan test
```

### Menjalankan test spesifik

```bash
php artisan test tests/Feature/AdminDashboardTest.php
php artisan test tests/Feature/StudentDashboardTest.php
php artisan test tests/Unit/ModelTest.php
```

## 🔒 Fitur Keamanan

- ✅ Authentication dengan Laravel Auth
- ✅ Role-based access control (Admin/Siswa)
- ✅ Password hashing menggunakan bcrypt
- ✅ CSRF protection di setiap form
- ✅ Input validation dan sanitasi
- ✅ SQL Injection prevention (Eloquent ORM)
- ✅ XSS prevention (Blade template escaping)

## 📝 Documentation

Dokumentasi lengkap tersedia di folder `docs/`:

1. **01_ANALISIS_KEBUTUHAN.md** - Analisis kebutuhan sistem
2. **02_DESAIN_SISTEM.md** - Desain sistem, ERD, dan flowchart
3. **03_DOKUMENTASI_FUNGSI.md** - Dokumentasi fungsi dan controller
4. **04_LAPORAN_EVALUASI.md** - Laporan evaluasi dan testing

## ⚙️ Konfigurasi Database

### Menggunakan SQLite

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Menggunakan MySQL

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sekolah_aspirasi
DB_USERNAME=root
DB_PASSWORD=
```

Setelah mengubah `.env`, jalankan:

```bash
php artisan migrate
php artisan db:seed
```

## 🛠️ Troubleshooting

### Error "No application encryption key has been generated"

```bash
php artisan key:generate
```

### Error "Class not found"

```bash
composer dump-autoload
```

### Database belum ada

```bash
php artisan migrate
```

### Port 8000 sudah digunakan

```bash
php artisan serve --port=8001
```

## 📚 Teknologi yang Digunakan

| Komponen          | Teknologi      |
| ----------------- | -------------- |
| Backend Framework | Laravel 10     |
| Language          | PHP 8.0+       |
| Database          | SQLite / MySQL |
| Frontend Template | Blade          |
| ORM               | Eloquent       |
| Authentication    | Laravel Auth   |
| CSS               | CSS3           |
| Version Control   | Git            |

## 📧 Fitur yang Bisa Ditambahkan di Masa Depan

- [ ] Email notification
- [ ] File upload & attachments
- [ ] Real-time notifications
- [ ] Export ke PDF/Excel
- [ ] Advanced analytics & charts
- [ ] Mobile app (Flutter/React Native)
- [ ] REST API
- [ ] Audit trail / Activity log

## 👨‍💼 Informasi Developer

- **Kelas**: XII RPL
- **Kompetensi**: Junior Assistant Programmer
- **Sekolah**: Menengah Kejuruan (SMK)

## 📄 License

Proyek ini dibuat untuk keperluan Uji Kompetensi Keahlian 2025/2026.

## 📞 Support

Untuk pertanyaan atau bantuan teknis, hubungi:

- Guru Pembimbing: [Nama Guru]
- Email: [Email Support]

---

**Status**: ✅ Production Ready  
**Last Updated**: April 3, 2026

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
