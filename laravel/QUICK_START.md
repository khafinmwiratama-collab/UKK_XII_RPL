# ⚡ QUICK START GUIDE

## Aplikasi Pengaduan Sarana Sekolah

**Waktu setup**: ~5 menit

---

## 1️⃣ SETUP AWAL (Hanya sekali)

```bash
cd c:\xampp\htdocs\UKK_XII_RPL\laravel

composer install

php artisan key:generate

php artisan migrate

php artisan db:seed
```

✅ **Selesai!** Database sudah siap dengan data sample.

---

## 2️⃣ MENJALANKAN APLIKASI

```bash
php artisan serve
```

📱 Buka browser: **http://localhost:8000**

---

## 3️⃣ LOGIN DENGAN AKUN TEST

### Admin

```
Email: admin@school.com
Password: admin123
```

### Siswa

```
Email: ahmad@school.com
Password: siswa123
```

---

## 4️⃣ NAVIGASI UTAMA

### Sebagai Admin:

1. **Dashboard** → Lihat statistik aspirasi
2. **Daftar Aspirasi** → Kelola semua aspirasi
3. **Per Kategori** → Lihat aspirasi per kategori
4. **Statistik** → Laporan lengkap

### Sebagai Siswa:

1. **Dashboard** → Ringkasan aspirasi Anda
2. **Aspirasi Saya** → Daftar aspirasi Anda
3. **Tambah Aspirasi** → Buat aspirasi baru
4. **Riwayat** → Aspirasi yang sudah selesai
5. **Progress** → Tracking penyelesaian

---

## 5️⃣ TUGAS UTAMA

### 📊 Admin Mengolah Aspirasi:

1. Lihat daftar aspirasi di "Daftar Aspirasi"
2. Klik "Detail" pada aspirasi yang ingin diproses
3. Pilih status baru: "Diproses" → "Selesai"
4. Tambahkan catatan untuk siswa
5. Klik "Simpan Perubahan"
6. Siswa akan melihat update status

### ✍️ Siswa Membuat Aspirasi:

1. Klik "Tambah Aspirasi"
2. Pilih kategori (Ruang Kelas, Lab, dll)
3. Tulis deskripsi aspirasi
4. Klik "Simpan Aspirasi"
5. Aspirasi akan muncul di "Aspirasi Saya"
6. Pantau status melalui "Progress"

---

## 6️⃣ FITUR PENTING

| Fitur             | Admin     | Siswa             |
| ----------------- | --------- | ----------------- |
| Dashboard         | ✓         | ✓                 |
| Lihat Aspirasi    | ✓ (semua) | ✓ (milik sendiri) |
| Buat Aspirasi     | ✗         | ✓                 |
| Update Status     | ✓         | ✗                 |
| Lihat Statistik   | ✓         | ✗                 |
| Tracking Progress | ✗         | ✓                 |
| Riwayat           | ✗         | ✓                 |

---

## 7️⃣ JIKA ADA MASALAH

### Port 8000 sudah digunakan

```bash
php artisan serve --port=8001
```

Akses: http://localhost:8001

### Database error

```bash
php artisan migrate:fresh
php artisan db:seed
```

### Cache error

```bash
php artisan cache:clear
php artisan config:cache
```

### Autoload error

```bash
composer dump-autoload
```

---

## 8️⃣ TESTING (Optional)

Jalankan test untuk verifikasi:

```bash
php artisan test
```

---

## 9️⃣ LOGOUT

Klik tombol **Logout** di pojok kanan atas untuk keluar.

---

## 🔟 DOKUMENTASI LENGKAP

Cek folder `docs/` untuk:

- 📋 Analisis Kebutuhan
- 🏗️ Desain Sistem & ERD
- 📖 Dokumentasi Fungsi
- 📊 Laporan Evaluasi

---

## 📞 BANTUAN CEPAT

**Lupa password?** → Ubah di database langsung (password di-hash)

```bash
php artisan tinker
# di dalam tinker:
$user = User::find(1);
$user->password = Hash::make('newpassword');
$user->save();
```

**Buat pengguna baru?**

```bash
php artisan tinker
User::create([
    'name' => 'Nama Siswa',
    'email' => 'siswa@email.com',
    'password' => Hash::make('password'),
    'role' => 'siswa'
]);
```

---

**Happy Testing! 🎉**

_Dokumentasi lengkap tersedia di folder `docs/`_
