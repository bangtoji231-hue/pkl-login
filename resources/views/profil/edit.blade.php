<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(180deg, #87CEEB 0%, #5EC8E8 35%, #2E9CCA 60%, #1E7BA8 100%);
        }
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 40px; background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
        }
        .navbar .logo { color: #fff; font-size: 20px; font-weight: 700; }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; margin-left: 20px; }
        .container {
            display: flex; justify-content: center; padding: 50px 20px 100px;
        }
        .card {
            background: rgba(255,255,255,0.9); border-radius: 18px; padding: 35px;
            width: 420px; box-shadow: 0 10px 40px rgba(0,60,90,0.3);
        }
        h2 { color: #1E7BA8; margin-bottom: 6px; text-align: center; }
        .subtitle { text-align: center; color: #5EC8E8; font-size: 13px; margin-bottom: 20px; }
        label { display: block; color: #2E7A9C; font-size: 13px; font-weight: 600; margin-top: 12px; margin-bottom: 4px; }
        input {
            width: 100%; padding: 9px 12px; border: 1.5px solid #B8E0F0; border-radius: 10px; font-size: 14px;
        }
        button {
            width: 100%; padding: 12px; margin-top: 20px;
            background: linear-gradient(135deg, #2E9CCA, #1E7BA8); color: #fff; border: none;
            border-radius: 10px; font-weight: 600; cursor: pointer;
        }
        .error { background:#FFE8E8; border-left:4px solid #E74C3C; padding:8px 12px; border-radius:6px; margin-bottom:10px; }
        .error p { color:#C0392B; font-size:12.5px; }
        .success { background:#E6F9EE; border-left:4px solid #27AE60; padding:8px 12px; border-radius:6px; margin-bottom:10px; color:#1E7B44; font-size:13px; }
        .hint { font-size: 11.5px; color: #7A96A8; margin-top: 4px; }
        .back { display:block; text-align:center; margin-top:15px; color:#1E7BA8; font-size:13px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">🏖️ PKL Login App</div>
        <div>
            <a href="/dashboard">Beranda</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>👤 Profil Saya</h2>
            <p class="subtitle">Ubah data akun kamu di sini</p>

            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/profil">
                @csrf
                @method('PUT')

                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>

                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>

                <label>Password Baru</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti">
                <div class="hint">Minimal 8 karakter, kosongkan kalau tidak ingin mengubah password</div>

                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password baru">

                <button type="submit">Simpan Perubahan</button>
            </form>

            <a href="/dashboard" class="back">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>