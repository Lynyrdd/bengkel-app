<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - MOTO-X GARAGE</title>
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
            background-image: radial-gradient(circle at 20% 20%, var(--glow), transparent 45%);
            font-family: 'Outfit', sans-serif; color: var(--text); padding: 20px;
            transition: 0.25s ease;
        }
        .kartu {
            width: 100%; max-width: 410px; background: var(--bg-card); border: 1px solid var(--border);
            padding: 36px 32px; border-radius: 20px; box-shadow: var(--shadow);
            border-top: 4px solid #f59e0b;
        }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        h1 { font-family: 'Space Grotesk', sans-serif; margin: 0; font-size: 1.65rem; letter-spacing: -0.02em; }
        .theme-btn {
            background: transparent; border: 1px solid var(--border); color: var(--text);
            border-radius: 999px; padding: 6px 10px; cursor: pointer;
        }
        p.sub { margin: 0 0 22px; color: var(--sub); font-size: 0.92rem; }
        label { display: block; margin: 14px 0 6px; font-size: 0.85rem; font-weight: 600; }
        input {
            width: 100%; padding: 11px 14px; background: var(--bg-input); border: 1px solid var(--border);
            border-radius: 11px; color: var(--text); font-size: 0.96rem; font-family: inherit; transition: 0.2s;
        }
        input:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2); }
        button[type="submit"] {
            width: 100%; margin-top: 24px; padding: 12px; border: 0; border-radius: 11px;
            background: linear-gradient(135deg, #f59e0b, #ea580c); color: #090d16;
            font-size: 0.98rem; font-weight: 700; cursor: pointer; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.28);
            transition: 0.2s;
        }
        button[type="submit"]:hover { transform: translateY(-2px); color: #ffffff; }
        .galat {
            margin-top: 14px; padding: 10px 12px; background: rgba(239, 68, 68, 0.14);
            color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 10px; font-size: 0.85rem;
        }
        .links {
            margin-top: 22px; padding-top: 16px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; font-size: 0.88rem;
        }
        .links a { color: var(--link); text-decoration: none; font-weight: 600; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="kartu">
        <div class="top-bar">
            <h1>MOTO<span style="color:#f59e0b">-X</span> GARAGE</h1>
            <button type="button" class="theme-btn" id="toggleTheme"><i class="bi bi-sun-fill" id="iconTheme"></i></button>
        </div>
        <p class="sub">Masuk menggunakan username akun Anda</p>

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Contoh: kasir" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>

            @if ($errors->any())
                <div class="galat">{{ $errors->first() }}</div>
            @endif

            <button type="submit">Masuk Sekarang</button>
        </form>

        <div class="links">
            <a href="{{ route('home') }}">&larr; Beranda</a>
            <a href="{{ route('register') }}">Daftar Pelanggan &rarr;</a>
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