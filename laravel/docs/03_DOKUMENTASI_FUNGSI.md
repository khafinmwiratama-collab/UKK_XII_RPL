# DOKUMENTASI FUNGSI & PROSEDUR

## Aplikasi Pengaduan Sarana Sekolah

### 1. DOKUMENTASI MODELS

#### Model: User

```php
Namespace: App\Models\User

Relasi:
- hasMany('aspirations'): Seorang user memiliki banyak aspirasi

Properties:
- id: Primary Key
- name: Nama pengguna
- email: Email pengguna (unique)
- password: Password (hashed with bcrypt)
- role: Tipe pengguna (admin/siswa)
- created_at: Timestamp pembuatan
- updated_at: Timestamp update
```

#### Model: Aspiration

```php
Namespace: App\Models\Aspiration

Relasi:
- belongsTo('user'): Aspirasi milik seorang user
- belongsTo('category'): Aspirasi termasuk satu kategori

Properties:
- id: Primary Key
- user_id: Foreign Key ke users
- category_id: Foreign Key ke categories
- description: Isi aspirasi (text)
- status: Status pemrosesan (enum)
- admin_notes: Catatan dari admin
- completed_at: Timestamp penyelesaian
- created_at: Timestamp pembuatan
- updated_at: Timestamp update

Status Values:
- 'Menunggu Proses Selesai': Aspirasi baru, belum diproses
- 'Diproses': Sedang dalam proses penanganan
- 'Selesai': Telah selesai ditangani
```

#### Model: Category

```php
Namespace: App\Models\Category

Relasi:
- hasMany('aspirations'): Satu kategori memiliki banyak aspirasi

Properties:
- id: Primary Key
- name: Nama kategori (varchar, max 30 char)
- created_at: Timestamp pembuatan
- updated_at: Timestamp update
```

### 2. DOKUMENTASI CONTROLLERS

#### AdminDashboardController

**Namespace**: App\Http\Controllers\AdminDashboardController

**Method 1: index()**

```
Tujuan: Menampilkan dashboard admin dengan statistik
Parameters: void
Return: View - admin.dashboard

Logic:
1. Hitung total aspirasi
2. Hitung aspirasi dengan status 'Menunggu Proses Selesai'
3. Hitung aspirasi dengan status 'Diproses'
4. Hitung aspirasi dengan status 'Selesai'
5. Ambil 5 aspirasi terbaru dengan relasi user dan category
6. Return view dengan data statistik
```

**Method 2: aspirations(Request $request)**

```
Tujuan: Menampilkan daftar aspirasi dengan filter dan pagination
Parameters:
- request()->status (optional): Filter status
- request()->category (optional): Filter kategori
- request()->date_from (optional): Filter tanggal mulai
- request()->date_to (optional): Filter tanggal akhir
Return: View - admin.aspirations

Logic:
1. Buat query untuk aspirasi dengan relasi user dan category
2. Filter berdasarkan status jika ada
3. Filter berdasarkan kategori jika ada
4. Filter berdasarkan tanggal jika ada
5. Paginate hasil (10 per halaman)
6. Return view dengan data aspirasi dan kategori
```

**Method 3: show(Aspiration $aspiration)**

```
Tujuan: Menampilkan detail aspirasi
Parameters: Aspiration $aspiration (implicit route model binding)
Return: View - admin.aspiration-detail

Logic:
1. Terima parameter aspiration dari route
2. Return view dengan detail aspirasi lengkap
```

**Method 4: updateStatus(Request $request, Aspiration $aspiration)**

```
Tujuan: Mengupdate status aspirasi
Parameters:
- request()->status: Status baru (required)
- request()->admin_notes: Catatan admin (optional)
Return: Redirect dengan pesan sukses

Logic:
1. Validasi input status dan admin_notes
2. Update data aspirasi dengan status dan catatan baru
3. Jika status = 'Selesai', set completed_at = sekarang
4. Return redirect dengan pesan success
```

**Method 5: byCategory()**

```
Tujuan: Menampilkan aspirasi per kategori
Parameters: void
Return: View - admin.aspirations-by-category

Logic:
1. Ambil semua kategori dengan hitung jumlah aspirasi
2. Return view dengan data kategori dan jumlahnya
```

**Method 6: statistics()**

```
Tujuan: Menampilkan statistik aspirasi
Parameters: void
Return: View - admin.statistics

Logic:
1. Ambil semua kategori dengan total aspirasi per kategori
2. Ambil distribusi aspirasi berdasarkan status
3. Return view dengan data statistik lengkap
```

---

#### StudentDashboardController

**Namespace**: App\Http\Controllers\StudentDashboardController

**Method 1: index()**

```
Tujuan: Menampilkan dashboard siswa
Parameters: void
Return: View - student.dashboard

Logic:
1. Ambil user yang login
2. Hitung total aspirasi user
3. Hitung aspirasi dengan status 'Selesai'
4. Hitung aspirasi dengan status pending/processing
5. Ambil 5 aspirasi terbaru user
6. Return view dengan data ringkasan
```

**Method 2: aspirations(Request $request)**

```
Tujuan: Menampilkan daftar aspirasi siswa
Parameters: request()->status (optional): Filter status
Return: View - student.aspirations

Logic:
1. Ambil user yang login
2. Buat query aspirasi milik user
3. Filter berdasarkan status jika ada
4. Paginate hasil (10 per halaman)
5. Return view dengan daftar aspirasi
```

**Method 3: create()**

```
Tujuan: Menampilkan form membuat aspirasi baru
Parameters: void
Return: View - student.create-aspiration

Logic:
1. Ambil semua kategori dari database
2. Return view dengan daftar kategori
```

**Method 4: store(Request $request)**

```
Tujuan: Menyimpan aspirasi baru
Parameters:
- request()->category_id: ID kategori (required)
- request()->description: Deskripsi (required, max 1000)
Return: Redirect ke student.aspirations dengan pesan sukses

Logic:
1. Validasi input (category_id, description)
2. Create aspirasi baru milik user yang login
3. Return redirect dengan pesan sukses
```

**Method 5: show(Aspiration $aspiration)**

```
Tujuan: Menampilkan detail aspirasi
Parameters: Aspiration $aspiration
Return: View - student.aspiration-detail

Logic:
1. Authorize - cek apakah user adalah pemilik atau admin
2. Return view dengan detail aspirasi
```

**Method 6: history()**

```
Tujuan: Menampilkan riwayat aspirasi selesai
Parameters: void
Return: View - student.history

Logic:
1. Ambil user yang login
2. Ambil aspirasi user dengan status 'Selesai'
3. Sort by completed_at descending
4. Paginate hasil
5. Return view dengan riwayat aspirasi
```

**Method 7: progress()**

```
Tujuan: Menampilkan progress penyelesaian aspirasi
Parameters: void
Return: View - student.progress

Logic:
1. Ambil user yang login
2. Hitung aspirasi dengan status pending
3. Hitung aspirasi dengan status processing
4. Hitung aspirasi dengan status selesai
5. Hitung tingkat penyelesaian (completed/total * 100)
6. Return view dengan data progress
```

### 3. DOKUMENTASI MIDDLEWARE

#### IsAdmin Middleware

```php
Namespace: App\Http\Middleware\IsAdmin

Method: handle($request, $next)
Tujuan: Verifikasi user adalah admin

Logic:
1. Cek apakah user ter-autentikasi
2. Cek apakah user memiliki role = 'admin'
3. Jika ya: lanjutkan request
4. Jika tidak: abort dengan error 403
```

#### IsStudent Middleware

```php
Namespace: App\Http\Middleware\IsStudent

Method: handle($request, $next)
Tujuan: Verifikasi user adalah siswa

Logic:
1. Cek apakah user ter-autentikasi
2. Cek apakah user memiliki role = 'siswa'
3. Jika ya: lanjutkan request
4. Jika tidak: abort dengan error 403
```

### 4. DOKUMENTASI ROUTES

```php
// Public Route
GET / - Tampilkan welcome page

// Authentication Routes
POST /login - Process login
POST /logout - Logout user
POST /register - Proses registrasi siswa baru

// Admin Routes (middleware: auth, admin)
GET /admin/dashboard - Admin dashboard
GET /admin/aspirations - Daftar aspirasi
GET /admin/aspirations/{aspiration} - Detail aspirasi
PUT /admin/aspirations/{aspiration}/status - Update status
GET /admin/aspirations-by-category - Aspirasi per kategori
GET /admin/statistics - Statistik

// Student Routes (middleware: auth, siswa)
GET /student/dashboard - Student dashboard
GET /student/aspirations - Daftar aspirasi siswa
GET /student/aspirations/create - Form buat aspirasi
POST /student/aspirations - Simpan aspirasi baru
GET /student/aspirations/{aspiration} - Detail aspirasi
GET /student/history - Riwayat aspirasi selesai
GET /student/progress - Progress tracking

// Redirect Route
GET /dashboard - Redirect ke dashboard sesuai role
```

### 5. DOKUMENTASI POLICIES

#### AspirationPolicy

```php
Namespace: App\Policies\AspirationPolicy

Method 1: view($user, $aspiration)
Tujuan: Cek apakah user bisa melihat aspirasi
Return: bool

Logic:
- Jika role user = 'admin': return true (admin bisa lihat semua)
- Jika user_id = aspiration.user_id: return true (pemilik bisa lihat)
- Else: return false

Method 2: delete($user, $aspiration)
Tujuan: Cek apakah user bisa hapus aspirasi
Return: bool

Logic:
- Hanya pemilik aspirasi yang bisa hapus
- return (user.id === aspiration.user_id)
```

### 6. VALIDASI INPUT

#### Validasi di StudentDashboardController::store()

```
Field: category_id
- required (tidak boleh kosong)
- exists:categories,id (harus ada di tabel categories)

Field: description
- required (tidak boleh kosong)
- string (harus berupa text)
- max:1000 (maksimal 1000 karakter)
```

#### Validasi di AdminDashboardController::updateStatus()

```
Field: status
- required (tidak boleh kosong)
- in: 'Menunggu Proses Selesai', 'Diproses', 'Selesai'

Field: admin_notes
- nullable (boleh kosong)
- string (harus berupa text)
```

### 7. DATABASE QUERIES

#### Query di AdminDashboardController::index()

```php
Aspiration::count() - Total aspirasi
Aspiration::where('status', 'Menunggu Proses Selesai')->count()
Aspiration::where('status', 'Diproses')->count()
Aspiration::where('status', 'Selesai')->count()
Aspiration::with(['user', 'category'])->latest()->take(5)->get()
```

#### Query di StudentDashboardController::index()

```php
Auth::user()->aspirations()->count()
Auth::user()->aspirations()->where('status', 'Selesai')->count()
Auth::user()->aspirations()
  ->whereIn('status', ['Menunggu Proses Selesai', 'Diproses'])->count()
```

### 8. RELASI ANTAR MODEL

```
User 1 -- N Aspiration
  └─ User.aspirations()
  └─ Aspiration.user()

Category 1 -- N Aspiration
  └─ Category.aspirations()
  └─ Aspiration.category()
```
