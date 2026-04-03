# ANALISIS KEBUTUHAN SISTEM

## Aplikasi Pengaduan Sarana Sekolah

### 1. Latar Belakang

Aplikasi ini dikembangkan untuk memudahkan siswa dalam melaporkan kebutuhan dan keluhan terkait sarana dan prasarana sekolah. Selain itu, aplikasi ini membantu pihak administrasi sekolah dalam mengelola dan memproses aspirasi siswa secara efisien.

### 2. Tujuan Sistem

1. Menyediakan platform bagi siswa untuk menyampaikan aspirasi/pengaduan mengenai sarana sekolah
2. Memudahkan admin dalam mengelola, memproses, dan memantau status aspirasi siswa
3. Meningkatkan transparansi dalam penanganan aspirasi siswa
4. Menyimpan riwayat aspirasi untuk keperluan evaluasi dan analisis

### 3. Ruang Lingkup

#### A. Pengguna Sistem

1. **Admin (Petugas Sekolah)**
    - Melakukan login dengan username dan password
    - Melihat daftar aspirasi dari semua siswa
    - Memfilter aspirasi berdasarkan kategori, status, atau tanggal
    - Mengubah status aspirasi (Menunggu Proses → Diproses → Selesai)
    - Memberikan catatan/balasan untuk setiap aspirasi
    - Melihat statistik dan laporan

2. **Siswa**
    - Melakukan registrasi/login
    - Membuat aspirasi baru dengan kategori pilihan
    - Melihat status aspirasi mereka
    - Melihat catatan dari admin
    - Melihat riwayat aspirasi yang telah selesai
    - Melihat progress/tingkat penyelesaian aspirasi

#### B. Fitur-Fitur Utama

**Untuk Admin:**

1. Dashboard menampilkan statistik aspirasi (total, menunggu, diproses, selesai)
2. Daftar aspirasi dengan pencarian dan filter
3. Detail aspirasi dengan kemampuan update status
4. Laporan aspirasi per kategori
5. Statistik lengkap sistem

**Untuk Siswa:**

1. Dashboard menampilkan ringkasan aspirasi pribadi
2. Daftar aspirasi mereka
3. Form untuk membuat aspirasi baru
4. Detail aspirasi dengan status dan catatan admin
5. Riwayat aspirasi yang telah diselesaikan
6. Progress tracking

### 4. Proses Bisnis

#### Flow Aspirasi:

```
Siswa Membuat Aspirasi
        ↓
Admin Menerima Notifikasi
        ↓
Admin Mengubah Status → Diproses
        ↓
Admin Memberikan Catatan
        ↓
Admin Mengubah Status → Selesai
        ↓
Siswa Melihat Hasil
```

### 5. Kebutuhan Data

#### A. Master Data

1. **Users (Pengguna)**
    - ID, Nama, Email, Password, Role (Admin/Siswa), Created At, Updated At

2. **Categories (Kategori)**
    - ID, Nama Kategori, Created At, Updated At

#### B. Transaksi Data

1. **Aspirations (Aspirasi)**
    - ID, User ID, Category ID, Deskripsi, Status, Catatan Admin, Tanggal Selesai
    - Created At, Updated At

### 6. Kebutuhan Perangkat Keras dan Lunak

- **Processor**: Intel Core 2 GHz atau lebih tinggi
- **RAM**: 4 GB minimum
- **Storage**: 250 GB
- **Monitor**: 14 inchi
- **Keyboard dan Mouse**
- **Operating System**: Windows 10 atau Linux
- **Database**: SQLite atau MySQL
- **PHP**: 8.0 atau lebih tinggi
- **Laravel**: 10 atau lebih tinggi

### 7. Kebutuhan Tools dan Software

1. Text Editor / IDE: VS Code, PhpStorm, atau Sublime Text
2. Database Tool: SQLite Browser atau MySQL Workbench
3. Debugging Tools: Laravel Debugbar, VS Code Debugger
4. Version Control: Git

### 8. Batasan Sistem

1. Hanya pengguna yang ter-autentikasi yang dapat mengakses sistem
2. Siswa hanya dapat melihat aspirasi mereka sendiri
3. Admin dapat melihat semua aspirasi
4. Status aspirasi hanya bisa diubah oleh admin
5. Aspirasi tidak dapat dihapus setelah dibuat (hanya untuk integritas data)

### 9. Requirement Fungsional

1. Sistem harus mampu menangani minimal 500 aspirasi
2. Response time untuk menampilkan daftar aspirasi maksimal 2 detik
3. Sistem harus tersedia 24/7
4. Data harus backup setiap hari
5. Sistem harus mencatat semua aktivitas (audit trail)

### 10. Requirement Non-Fungsional

1. Sistem harus user-friendly dan mudah digunakan
2. Interface responsive di berbagai perangkat
3. Data yang sensitif harus dienkripsi
4. Semua password harus di-hash
5. Sistem harus aman dari SQL Injection dan XSS attack
