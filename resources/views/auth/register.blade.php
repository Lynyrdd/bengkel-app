<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelanggan - MOTO-X GARAGE</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>
        const savedTheme = localStorage.getItem('motox-theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
    <style>
        :root, [data-theme="dark"] {
            --bg-body: #090d16; --glow: rgba(245, 158, 11, 0.14); --bg-card: #151e32;
            --bg-input: #0d1322; --border: rgba(255,255,255,0.12); --text: #f8fafc;
            --sub: #94a3b8; --link: #fbbf24; --shadow: 0 22px 45px rgba(0,0,0,0.5);
        }
        [data-theme="light"] {
            --bg-body: #eef2f6; --glow: rgba(245, 158, 11, 0.15); --bg-card: #ffffff;
            --bg-input: #f8fafc; --border: rgba(15,23,42,0.12); --text: #0f172a;
            --sub: #475569; --link: #d97706; --shadow: 0 20px 40px rgba(15,23,42,0.08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background-color: var(--bg-body);
            background-image: radial-gradient(circle at 80% 20%, var(--glow), transparent 45%);
            font-family: 'Outfit', sans-serif; color: var(--text); padding: 24px;
            transition: 0.25s ease;
        }
        .kartu {
            width: 100%; max-width: 460px; background: var(--bg-card); border: 1px solid var(--border);
            padding: 34px 32px; border-radius: 20px; box-shadow: var(--shadow);
            border-top: 4px solid #f59e0b;
        }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        h1 { font-family: 'Space Grotesk', sans-serif; margin: 0; font-size: 1.6rem; letter-spacing: -0.02em; }
        .theme-btn {
            background: transparent; border: 1px solid var(--border); color: var(--text);
            border-radius: 999px; padding: 6px 10px; cursor: pointer;
        }
        p.sub { margin: 0 0 20px; color: var(--sub); font-size: 0.9rem; }
        label { display: block; margin: 12px 0 5px; font-size: 0.84rem; font-weight: 600; }
        input, textarea {
            width: 100%; padding: 10px 13px; background: var(--bg-input); border: 1px solid var(--border);
            border-radius: 10px; color: var(--text); font-size: 0.95rem; font-family: inherit; transition: 0.2s;
        }
        input:focus, textarea:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2); }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        button[type="submit"] {
            width: 100%; margin-top: 22px; padding: 12px; border: 0; border-radius: 11px;
            background: linear-gradient(135deg, #f59e0b, #ea580c); color: #090d16;
            font-size: 0.98rem; font-weight: 700; cursor: pointer; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.28);
            transition: 0.2s;
        }
        button[type="submit"]:hover { transform: translateY(-2px); color: #ffffff; }
        .galat {
            margin-top: 12px; padding: 10px 12px; background: rgba(239, 68, 68, 0.14);
            color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 10px; font-size: 0.85rem;
        }
        .links {
            margin-top: 20px; padding-top: 15px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; font-size: 0.88rem;
        }
        .links a { color: var(--link); text-decoration: none; font-weight: 600; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="kartu">
        <div class="top-bar">
            <h1>Daftar Pelanggan</h1>
            <button type="button" class="theme-btn" id="toggleTheme"><i class="bi bi-sun-fill" id="iconTheme"></i></button>
        </div>
        <p class="sub">Buat akun MOTO-X GARAGE untuk melihat riwayat servis motor Anda.</p>

        <form method="POST" action="{{ route('register.proses') }}">
            @csrf

            <div class="grid-2">
                <div>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="budi_santoso" required autofocus>
                </div>
                <div>
                    <label for="no_hp">Nomor HP / WA</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" required>
                </div>
            </div>

            <label for="nama_pelanggan">Nama Lengkap</label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama sesuai STNK" required>

            <label for="alamat">Alamat (Opsional)</label>
            <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>

            <div class="grid-2">
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div>
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                </div>
            </div>

            @if ($errors->any())
                <div class="galat">{{ $errors->first() }}</div>
            @endif

            <button type="submit">Daftar & Masuk</button>
        </form>

        <div class="links">
            <a href="{{ route('home') }}">&larr; Beranda</a>
            <a href="{{ route('login') }}">Sudah punya akun? Login</a>
        </div>
    </div>

    <script>
        const btn = document.getElementById('toggleTheme');
        const icon = document.getElementById('iconTheme');
        function setIcon(t) { icon.className = t === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill'; }
        setIcon(savedTheme);
        btn.addEventListener('click', () => {
            const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('motox-theme', next);
            setIcon(next);
        });
    </script>
</body>
</html>