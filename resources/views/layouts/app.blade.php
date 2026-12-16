<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard') - MOTO-X GARAGE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Outfit:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>
        const savedTheme = localStorage.getItem('motox-theme') || 'dark';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
    </script>
    <style>
        :root, [data-bs-theme="dark"] {
            --bg-body: #090d16;
            --bg-nav: rgba(17, 25, 42, 0.92);
            --bg-card: #151e32;
            --border-card: rgba(255, 255, 255, 0.1);
            --shadow-nav: 0 8px 25px rgba(0, 0, 0, 0.5);
            --shadow-card: 0 10px 28px rgba(0, 0, 0, 0.3);
            --text-main: #f8fafc;
            --text-sub: #94a3b8;
        }
        [data-bs-theme="light"] {
            --bg-body: #eef2f6;
            --bg-nav: rgba(255, 255, 255, 0.94);
            --bg-card: #ffffff;
            --border-card: rgba(15, 23, 42, 0.09);
            --shadow-nav: 0 6px 20px rgba(15, 23, 42, 0.08);
            --shadow-card: 0 10px 25px rgba(15, 23, 42, 0.06);
            --text-main: #0f172a;
            --text-sub: #475569;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        h1, h2, h3, h4, h5, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.02em;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        .navbar-custom {
            background-color: var(--bg-nav);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-card);
            box-shadow: var(--shadow-nav);
        }
        .navbar-brand { color: var(--text-main) !important; white-space: nowrap; }
        .nav-link {
            color: var(--text-sub) !important;
            font-weight: 500;
            font-size: 0.92rem;
            white-space: nowrap;
            border-radius: 10px;
            padding: 8px 11px !important;
            transition: all 0.2s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #d97706 !important;
            background-color: rgba(245, 158, 11, 0.14);
        }

        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-card);
            border-radius: 16px;
            box-shadow: var(--shadow-card);
        }
        .table {
            --bs-table-bg: transparent;
            border-color: var(--border-card);
        }
        .table thead th {
            color: var(--text-sub);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-card);
        }
        .btn-amber {
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            border: none;
            color: #090d16;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.25);
        }
        .btn-amber:hover {
            color: #ffffff;
            transform: translateY(-1px);
        }
        .btn-theme {
            background: var(--bg-card);
            border: 1px solid var(--border-card);
            color: var(--text-main);
            border-radius: 999px;
            padding: 6px 12px;
        }
        .btn-theme:hover {
            border-color: #f59e0b;
            color: #d97706;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom sticky-top mb-4 py-3">
    <div class="container">
        <a class="navbar-brand brand-font fs-4 d-flex align-items-center gap-2" href="/">
            <span class="badge bg-warning text-dark px-2 py-1 rounded-2"><i class="bi bi-wrench-adjustable"></i></span>
            <span>MOTO<span class="text-warning">-X</span> GARAGE</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                @if (auth()->user()->isKasir())
                    <li class="nav-item"><a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('wo*') ? 'active' : '' }}" href="/wo">Work Order</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('pelanggan*') ? 'active' : '' }}" href="/pelanggan">Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('kendaraan*') ? 'active' : '' }}" href="/kendaraan">Data Motor</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('suku-cadang*') ? 'active' : '' }}" href="/suku-cadang">Suku Cadang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('mekanik*') ? 'active' : '' }}" href="/mekanik">Mekanik</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}" href="{{ route('laporan.komisi') }}">Laporan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('log-aktivitas*') ? 'active' : '' }}" href="{{ route('log.aktivitas') }}">Log WO</a></li>
                @elseif (auth()->user()->isManajer())
                    <li class="nav-item"><a class="nav-link {{ request()->is('laporan') ? 'active' : '' }}" href="/laporan">Ringkasan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('laporan/komisi*') ? 'active' : '' }}" href="{{ route('laporan.komisi') }}">Lap. Komisi</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('laporan/top-part*') ? 'active' : '' }}" href="{{ route('laporan.top-part') }}">Lap. Part</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('laporan/pelanggan*') ? 'active' : '' }}" href="{{ route('laporan.pelanggan') }}">Lap. Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('log-aktivitas*') ? 'active' : '' }}" href="{{ route('log.aktivitas') }}">Log WO</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('wo*') ? 'active' : '' }}" href="/wo">Pantau WO</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('suku-cadang*') ? 'active' : '' }}" href="/suku-cadang">Stok Part</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('mekanik*') ? 'active' : '' }}" href="/mekanik">Mekanik</a></li>
                @elseif (auth()->user()->isMekanik())
                    <li class="nav-item"><a class="nav-link {{ request()->is('wo*') ? 'active' : '' }}" href="/wo">Antrean Servis</a></li>
                @elseif (auth()->user()->isPelanggan())
                    <li class="nav-item"><a class="nav-link {{ request()->is('portal-pelanggan*') ? 'active' : '' }}" href="/portal-pelanggan">Riwayat Servis</a></li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <button type="button" class="btn-theme" id="toggleTheme" title="Ganti Mode Light / Dark">
                    <i class="bi bi-sun-fill" id="iconTheme"></i>
                </button>
                <span class="small px-2 fw-medium text-nowrap">
                    {{ auth()->user()->name }} <span class="badge bg-warning text-dark text-uppercase ms-1">{{ auth()->user()->role }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-nowrap">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('sukses'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('sukses') }}</div>
    @endif
    @if (session('galat'))
        <div class="alert alert-danger border-0 shadow-sm">{{ session('galat') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('isi')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const btnTheme = document.getElementById('toggleTheme');
    const iconTheme = document.getElementById('iconTheme');

    function updateIcon(theme) {
        iconTheme.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill text-dark';
    }
    updateIcon(savedTheme);

    btnTheme.addEventListener('click', () => {
        const current = document.documentElement.getAttribute('data-bs-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('motox-theme', next);
        updateIcon(next);
    });
</script>
</body>
</html>