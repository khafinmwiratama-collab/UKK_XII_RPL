<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Pengaduan Sarana Sekolah</title>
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

        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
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

        .form-group.role-select {
            margin-bottom: 30px;
        }

        .form-group.role-select label {
            margin-bottom: 12px;
        }

        .role-options {
            display: flex;
            gap: 10px;
        }

        .role-option {
            flex: 1;
        }

        .role-option input[type="radio"] {
            display: none;
        }

        .role-option label {
            display: block;
            padding: 12px;
            border: 2px solid #bdc3c7;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin: 0;
            transition: all 0.3s;
        }

        .role-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background-color: #667eea;
            color: white;
        }

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            display: none;
        }

        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-top: 30px;
            border-radius: 5px;
            font-size: 13px;
            color: #2c3e50;
            line-height: 1.6;
        }

        .info-box h4 {
            margin-bottom: 10px;
            color: #667eea;
        }

        .info-box p {
            margin: 5px 0;
        }

        .info-box strong {
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-section">
            <h1>🏫 Aspirasi Sekolah</h1>
            <p>Aplikasi Pengaduan Sarana Sekolah</p>
        </div>

        <form method="POST" action="/login" id="loginForm">
            @csrf

            <div class="error-message" id="errorMessage">
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                @endif
            </div>

            <div class="form-group">
                <label for="email">📧 Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">🔐 Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group role-select">
                <label>👤 Login Sebagai</label>
                <div class="role-options">
                    <div class="role-option">
                        <input type="radio" id="siswa" name="role" value="siswa" checked>
                        <label for="siswa">Siswa</label>
                    </div>
                    <div class="role-option">
                        <input type="radio" id="admin" name="role" value="admin">
                        <label for="admin">Admin</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 14px; color: #7f8c8d;">
            Belum punya akun? <a href="/register" style="color: #667eea; text-decoration: none; font-weight: bold;">Daftar di sini</a>
        </div>
    </div>

    <script>
        // Tampilkan error jika ada
        @if ($errors->any())
            document.getElementById('errorMessage').style.display = 'block';
        @endif

        // Handle form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                document.getElementById('errorMessage').innerText = 'Email dan password tidak boleh kosong!';
                document.getElementById('errorMessage').style.display = 'block';
            }
        });
    </script>
</body>
</html>
