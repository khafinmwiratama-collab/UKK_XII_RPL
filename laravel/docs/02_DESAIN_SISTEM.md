# DESAIN SISTEM

## Aplikasi Pengaduan Sarana Sekolah

### 1. ENTITY RELATIONSHIP DIAGRAM (ERD)

#### Relasi Tabel:

```
┌─────────────────┐         ┌──────────────────┐         ┌──────────────────┐
│     USERS       │         │  ASPIRATIONS     │         │   CATEGORIES     │
├────────────────┤         ├──────────────────┤         ├──────────────────┤
│ id (PK)        │←────────│ user_id (FK)     │         │ id (PK)          │
│ name           │         │ id (PK)          │         │ name             │
│ email          │         │ category_id (FK)─┼────────→│ created_at       │
│ password       │         │ description      │         │ updated_at       │
│ role           │         │ status           │         └──────────────────┘
│ created_at     │         │ admin_notes      │
│ updated_at     │         │ completed_at     │
└─────────────────┘         │ created_at       │
                            │ updated_at       │
                            └──────────────────┘
```

#### Spesifikasi Tabel:

**USERS Table:**

```
Column          Type        Constraint          Description
─────────────────────────────────────────────────────────
id              BIGINT      PK, AUTO_INCREMENT   Unique identifier
name            VARCHAR     NOT NULL             Nama pengguna
email           VARCHAR     NOT NULL, UNIQUE     Email pengguna
email_verified  TIMESTAMP   NULLABLE             Verifikasi email
password        VARCHAR     NOT NULL             Password (hashed)
role            ENUM        NOT NULL, DEFAULT    'admin' atau 'siswa'
remember_token  VARCHAR     NULLABLE             Token remember-me
created_at      TIMESTAMP   NOT NULL             Waktu pembuatan
updated_at      TIMESTAMP   NOT NULL             Waktu pembaruan
```

**CATEGORIES Table:**

```
Column          Type        Constraint          Description
─────────────────────────────────────────────────────────
id              BIGINT      PK, AUTO_INCREMENT   Unique identifier
name            VARCHAR     NOT NULL             Nama kategori (max 30 char)
created_at      TIMESTAMP   NOT NULL             Waktu pembuatan
updated_at      TIMESTAMP   NOT NULL             Waktu pembaruan
```

**ASPIRATIONS Table:**

```
Column          Type        Constraint          Description
─────────────────────────────────────────────────────────
id              BIGINT      PK, AUTO_INCREMENT   Unique identifier
user_id         BIGINT      FK → users.id        User yang membuat
category_id     BIGINT      FK → categories.id   Kategori aspirasi
description     TEXT        NOT NULL             Deskripsi aspirasi
status          ENUM        NOT NULL             Status aspirasi
                            DEFAULT              'Menunggu Proses Selesai'
admin_notes     TEXT        NULLABLE             Catatan dari admin
completed_at    TIMESTAMP   NULLABLE             Waktu selesai
created_at      TIMESTAMP   NOT NULL             Waktu pembuatan
updated_at      TIMESTAMP   NOT NULL             Waktu pembaruan
```

### 2. DIAGRAM ALUR SISTEM (FLOWCHART)

#### Flow Login:

```
START
  ↓
Masukkan Email & Password
  ↓
Email & Password Valid? ---NO--→ Tampilkan Error ↲
  ↓ YES                           ↓
Cek Role                    Ulangi Input
  ↓                               ↓
Admin? ──YES→ Redirect ke Admin Dashboard
  ↓ NO
Siswa? ──YES→ Redirect ke Student Dashboard
  ↓ NO
ERROR
  ↓
END
```

#### Flow Membuat Aspirasi (Siswa):

```
START
  ↓
Masukkan Kategori & Deskripsi
  ↓
Data Valid? ---NO--→ Tampilkan Error ↲
  ↓ YES               ↓
Simpan ke Database   Ulangi Input
  ↓
Aspirasi Berhasil Dibuat
  ↓
Redirect ke Daftar Aspirasi
  ↓
END
```

#### Flow Update Status (Admin):

```
START
  ↓
Pilih Aspirasi
  ↓
Lihat Detail Aspirasi
  ↓
Pilih Status Baru & Masukkan Catatan
  ↓
Simpan Perubahan ke Database
  ↓
Update Timestamp completed_at jika Status=Selesai
  ↓
Tampilkan Notifikasi Sukses
  ↓
END
```

### 3. STRUKTUR FOLDER PROYEK

```
laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminDashboardController.php
│   │   │   └── StudentDashboardController.php
│   │   └── Middleware/
│   │       ├── IsAdmin.php
│   │       └── IsStudent.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Aspiration.php
│   │   └── Category.php
│   └── Policies/
│       └── AspirationPolicy.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2024_01_01_000003_create_aspirations_table.php
│   │   ├── 2024_01_01_000004_create_categories_table.php
│   │   └── 2024_01_01_000005_add_role_to_users_table.php
│   ├── seeders/
│   │   └── DatabaseSeeder.php
│   └── factories/
│       └── UserFactory.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── aspirations.blade.php
│       │   ├── aspiration-detail.blade.php
│       │   ├── aspirations-by-category.blade.php
│       │   └── statistics.blade.php
│       └── student/
│           ├── dashboard.blade.php
│           ├── aspirations.blade.php
│           ├── create-aspiration.blade.php
│           ├── aspiration-detail.blade.php
│           ├── history.blade.php
│           └── progress.blade.php
├── routes/
│   └── web.php
├── docs/
│   ├── 01_ANALISIS_KEBUTUHAN.md
│   ├── 02_DESAIN_SISTEM.md
│   ├── 03_DOKUMENTASI_FUNGSI.md
│   ├── 04_LAPORAN_EVALUASI.md
│   └── ERD_DIAGRAM.txt
└── composer.json
```

### 4. ARSITEKTUR SISTEM

Sistem menggunakan arsitektur **MVC (Model-View-Controller)**:

- **Model**: Menangani logika data (User, Aspiration, Category)
- **View**: Tampilan UI menggunakan Blade templates
- **Controller**: Menangani logika bisnis dan request dari user

### 5. ALUR DATA SISTEM

```
User Request
    ↓
Routes (routes/web.php) - Routing
    ↓
Controller (AdminDashboardController / StudentDashboardController)
    ↓
Model (User, Aspiration, Category) - Database Query
    ↓
Database (SQLite/MySQL)
    ↓
Response ke View
    ↓
Blade Template Render HTML
    ↓
Response ke Browser User
```

### 6. SECURITY DESIGN

1. **Authentication**: Laravel AuthGuard dengan password hashing bcrypt
2. **Authorization**: Policy-based authorization (AspirationPolicy)
3. **Middleware**: IsAdmin dan IsStudent untuk role-based access
4. **Input Validation**: Server-side validation di setiap controller
5. **CSRF Protection**: Automatic CSRF token di setiap form
6. **SQL Injection Prevention**: Parameterized queries (Eloquent ORM)
7. **XSS Prevention**: Blade template escaping

### 7. TEKNOLOGI YANG DIGUNAKAN

- **Framework**: Laravel 10
- **Database**: SQLite (default) atau MySQL
- **Backend**: PHP 8.0+
- **Frontend**: HTML5, CSS3, Blade Templates
- **Authentication**: Laravel Auth Guard
- **ORM**: Eloquent Model
