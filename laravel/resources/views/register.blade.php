<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Aplikasi Pengaduan Sarana Sekolah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-section h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .logo-section p {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .logo-section small {
            color: #95a5a6;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .error-messages {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .error-messages ul {
            margin: 0;
            padding-left: 20px;
        }

        .error-messages li {
            margin-bottom: 5px;
            font-size: 13px;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            font-size: 13px;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #7f8c8d;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
            font-size: 12px;
            color: #2c3e50;
            line-height: 1.6;
        }

        .info-box strong {
            display: block;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo-section">
            <h1>🏫 Aspirasi Sekolah</h1>
            <p>Aplikasi Pengaduan Sarana Sekolah</p>
            <small>Buat akun baru</small>
        </div>

        @if ($errors->any())
            <div class="error-messages">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/register" id="registerForm">
            @csrf

            <!-- Name Field -->
            <div class="form-group">
                <label for="name">📝 Nama Lengkap</label>
                <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" 
                    value="{{ old('name') }}" required>
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email">✉️ Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email" 
                    value="{{ old('email') }}" required>
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password">🔐 Password</label>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <!-- Password Confirmation Field -->
            <div class="form-group">
                <label for="password_confirmation">🔐 Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" 
                    placeholder="Ulangi password" required>
            </div>

            <!-- Hidden role field - automatically set to siswa -->
            <input type="hidden" name="role" value="siswa">

            <!-- Submit Button -->
            <button type="submit" class="btn-register">Daftar Akun</button>
        </form>

        <!-- Link to Login -->
        <div class="login-link">
            Sudah punya akun? <a href="/login">Masuk di sini</a>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <strong>ℹ️ Catatan Penting:</strong>
            Pastikan email yang Anda daftarkan valid. Anda akan login menggunakan email dan password yang didaftarkan di sini.
        </div>
    </div>
</body>
</html>
