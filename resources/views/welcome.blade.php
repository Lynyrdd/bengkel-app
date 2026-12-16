<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MOTO-X GARAGE — Sistem Informasi Servis Bengkel Motor</title>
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
            --bg-glow-1: rgba(245, 158, 11, 0.14);
            --bg-glow-2: rgba(56, 189, 248, 0.11);
            --bg-nav: rgba(13, 19, 33, 0.85);
            --bg-card: rgba(22, 31, 50, 0.78);
            --bg-sub: rgba(255, 255, 255, 0.04);
            --border-card: rgba(255, 255, 255, 0.1);
            --shadow-card: 0 18px 38px rgba(0, 0, 0, 0.4);
            --shadow-nav: 0 8px 24px rgba(0, 0, 0, 0.45);
            --text-main: #f8fafc;
            --text-sub: #94a3b8;
        }
        [data-bs-theme="light"] {
            --bg-body: #eef2f6;
            --bg-glow-1: rgba(245, 158, 11, 0.12);
            --bg-glow-2: rgba(37, 99, 235, 0.08);
            --bg-nav: rgba(255, 255, 255, 0.88);
            --bg-card: #ffffff;
            --bg-sub: #f8fafc;
            --border-card: rgba(15, 23, 42, 0.09);
            --shadow-card: 0 14px 32px rgba(15, 23, 42, 0.07);
            --shadow-nav: 0 6px 20px rgba(15, 23, 42, 0.07);
            --text-main: #0f172a;
            --text-sub: #475569;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
            background-image:
                radial-gradient(circle at 12% 18%, var(--bg-glow-1), transparent 38%),
                radial-gradient(circle at 88% 78%, var(--bg-glow-2), transparent 42%);
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        h1, h2, h3, h5, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.03em;
        }
        .font-mono { font-family: 'JetBrains Mono', monospace; }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .anim-fade-up { animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .anim-delay-1 { animation-delay: 0.15s; opacity: 0; }
        .anim-delay-2 { animation-delay: 0.28s; opacity: 0; }

        .nav-glass {
            background: var(--bg-nav);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-card);
            box-shadow: var(--shadow-nav);
        }
        .navbar-brand { color: var(--text-main) !important; }

        .btn-amber {
            background: linear-gradient(135deg, #f59e0b, #ea580c);
            color: #090d16;
            font-weight: 700;
            border: none;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
            transition: all 0.25s ease;
        }
        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.45);
            color: #ffffff;
        }
        .btn-glass {
            background: var(--bg-card);
            border: 1px solid var(--border-card);
            color: var(--text-main);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.25s ease;
        }
        .btn-glass:hover {
            border-color: #f59e0b;
            color: #d97706;
            transform: translateY(-2px);
        }

        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border-card);
            backdrop-filter: blur(16px);
            border-radius: 20px;
            box-shadow: var(--shadow-card);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .glass-card:hover {
            transform: translateY(-5px);
            border-color: rgba(245, 158, 11, 0.55);
        }
        .sub-item {
            background: var(--bg-sub);
            border: 1px solid var(--border-card);
        }
        .floating-panel { animation: floatSlow 5s ease-in-out infinite; }

        .badge-live {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #10b981;
        }
        .dot-live {
            width: 8px; height: 8px; background: #10b981; border-radius: 50%;
            display: inline-block; box-shadow: 0 0 8px #10b981;
        }
        .text-gradient {
            background: linear-gradient(90deg, #f59e0b, #ea580c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .text-sub { color: var(--text-sub); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg nav-glass sticky-top py-3">
    <div class="container">
        <a class="navbar-brand brand-font fs-4 d-flex align-items-center gap-2" href="/">
            <span class="badge bg-warning text-dark px-2 py-1 rounded-2"><i class="bi bi-wrench-adjustable"></i></span>
            <span>MOTO<span class="text-warning">-X</span> GARAGE</span>
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <button type="button" class="btn btn-glass rounded-pill px-3" id="toggleTheme" title="Ganti Mode Light / Dark">
                <i class="bi bi-sun-fill" id="iconTheme"></i>
            </button>
            <a href="{{ route('login') }}" class="btn btn-glass rounded-pill px-4">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="btn btn-amber rounded-pill px-4">
                Daftar Pelanggan
            </a>
        </div>
    </div>
</nav>

<section class="py-5 mt-lg-3">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 anim-fade-up">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill badge-live mb-3 font-mono small fw-semibold">
                    <span class="dot-live"></span> ANTREAN SERVIS LIVE
                </div>
                <h1 class="display-4 fw-bold mb-3 lh-sm">
                    Pantau Antrean & Riwayat Servis Motor <span class="text-gradient">Secara Langsung.</span>
                </h1>
                <p class="lead text-sub mb-4" style="max-width: 580px;">
                    Sistem Informasi Bengkel Motor untuk memantau status pengerjaan di pit-stop, rekam jejak kilometer, validasi suku cadang, dan pengingat jadwal perawatan berkala.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="{{ route('register') }}" class="btn btn-amber btn-lg rounded-pill px-4 py-3">
                        Daftar Akun Pelanggan <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-glass btn-lg rounded-pill px-4 py-3">
                        <i class="bi bi-shield-lock me-2"></i> Login Akun
                    </a>
                </div>

                <div class="row g-3 pt-3 border-top border-secondary border-opacity-25">
                    <div class="col-4">
                        <div class="fs-3 fw-bold font-mono text-warning">{{ $totalMekanik }}</div>
                        <div class="small text-sub">Mekanik Bertugas</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-3 fw-bold font-mono text-primary">{{ $antreanAktif->count() }}</div>
                        <div class="small text-sub">Antrean Pit-Stop</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-3 fw-bold font-mono text-success">08.00 - 17.00</div>
                        <div class="small text-sub">Jam Operasional</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 anim-fade-up anim-delay-1">
                <div class="glass-card p-4 floating-panel">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-broadcast text-warning me-2"></i>Antrean Servis Live</h5>
                        <span class="badge badge-live font-mono">REAL-TIME</span>
                    </div>

                    @if($antreanAktif->isEmpty())
                        <div class="text-center py-4 text-sub">
                            <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                            Semua pit-stop sedang kosong. Motor Anda bisa langsung ditangani.
                        </div>
                    @else
                        <div class="d-flex flex-column gap-2">
                            @foreach($antreanAktif->take(4) as $wo)
                                <div class="p-3 rounded-3 sub-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-warning text-dark font-mono me-2">#{{ $wo->nomor_antrean }}</span>
                                        <span class="fw-bold font-mono">{{ $wo->no_polisi }}</span>
                                        <div class="small text-sub mt-1">{{ $wo->nama_model }} &bull; Mekanik: {{ $wo->mekanik }}</div>
                                    </div>
                                    <span class="badge {{ $wo->status_wo === 'DIKERJAKAN' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                        {{ $wo->status_wo }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container anim-fade-up anim-delay-2">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Daftar Layanan & Estimasi Tarif</h2>
            <p class="text-sub">Standar biaya jasa perawatan motor beserta rekomendasi interval kilometer</p>
        </div>

        <div class="row g-4">
            @foreach($jasaServis as $jasa)
                <div class="col-md-4">
                    <div class="glass-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25 font-mono">
                                {{ $jasa->kode_jasa }}
                            </span>
                            @if($jasa->interval_km)
                                <span class="small text-primary font-mono fw-semibold"><i class="bi bi-arrow-repeat"></i> Tiap {{ number_format($jasa->interval_km) }} km</span>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-2">{{ $jasa->nama_jasa }}</h5>
                        <div class="fs-5 fw-bold font-mono text-warning mt-3">
                            Rp {{ number_format($jasa->harga_jasa, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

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