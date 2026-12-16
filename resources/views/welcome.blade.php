<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MotoX Service Center mengelola antrean bengkel motor, stok suku cadang, dan riwayat servis kendaraan secara terintegrasi.">
    <title>MotoX Service Center | Sistem Informasi Bengkel &amp; Servis Kendaraan</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
    <script>
        (function () {
            const saved = localStorage.getItem('motox-theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="min-h-[100dvh] bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-50 font-sans antialiased transition-colors duration-200">
    <!-- Navbar -->
    <header class="sticky top-0 z-[100] bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-slate-900 dark:text-white font-bold tracking-tight">
                <span class="w-9 h-9 rounded-xl bg-blue-800 text-white flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 016.336-4.486l-3.276 3.276a3.004 3.004 0 002.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852z"/>
                    </svg>
                </span>
                <span>MotoX Service Center</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600 dark:text-slate-300">
                <a href="#antrean" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Antrean Langsung</a>
                <a href="#arsitektur" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Aturan Sistem</a>
                <a href="#layanan" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors">Tarif Servis</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button type="button" data-theme-toggle aria-label="Ubah tema terang atau gelap" class="min-w-[44px] min-h-[44px] px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors flex items-center gap-2 text-sm font-medium">
                    <svg class="w-4 h-4 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                    <svg class="w-4 h-4 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                    <span class="hidden sm:inline dark:hidden">Gelap</span>
                    <span class="hidden dark:sm:inline">Terang</span>
                </button>

                @auth
                    <a href="{{ auth()->user()->isPelanggan() ? route('portal.pelanggan') : (auth()->user()->isMekanik() ? route('wo.index') : route('dashboard')) }}" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm flex items-center transition-colors">
                        Buka Panel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="min-h-[44px] px-4 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm flex items-center transition-colors">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- Split-Screen Hero -->
        <section class="max-w-[1280px] mx-auto px-4 sm:px-6 py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 animate-enter">
                    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-slate-900 dark:text-white leading-tight mb-5">
                        Kendali penuh antrean servis, stok suku cadang, dan komisi mekanik.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed max-w-[60ch] mb-8">
                        MotoX Service Center mencatat setiap Work Order dengan validasi kilometer, kesesuaian suku cadang per model motor, serta pembaruan stok secara otomatis.
                    </p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}" class="min-h-[44px] px-6 py-3 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors inline-flex items-center">
                            Masuk ke Sistem
                        </a>
                        <a href="{{ route('register') }}" class="min-h-[44px] px-6 py-3 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold text-sm transition-colors inline-flex items-center">
                            Daftar Akun Pelanggan
                        </a>
                    </div>
                    <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-wrap gap-8 text-sm">
                        <div>
                            <div class="font-mono text-2xl font-bold text-slate-900 dark:text-white">{{ $totalMekanik }}</div>
                            <div class="text-slate-600 dark:text-slate-400">Mekanik aktif</div>
                        </div>
                        <div>
                            <div class="font-mono text-2xl font-bold text-slate-900 dark:text-white">{{ $antreanAktif->count() }}</div>
                            <div class="text-slate-600 dark:text-slate-400">Antrean terpantau</div>
                        </div>
                        <div>
                            <div class="font-mono text-2xl font-bold text-slate-900 dark:text-white">{{ $jasaServis->count() }}</div>
                            <div class="text-slate-600 dark:text-slate-400">Jenis layanan servis</div>
                        </div>
                    </div>
                </div>

                <!-- Live Dashboard Preview -->
                <div id="antrean" class="lg:col-span-6 animate-enter">
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between gap-2">
                            <div>
                                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Papan Antrean Aktif</h2>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Daftar kendaraan yang sedang menunggu dan dikerjakan</p>
                            </div>
                            <span class="font-mono text-xs px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 dark:bg-blue-950 dark:text-blue-300">
                                {{ $antreanAktif->count() }} unit
                            </span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                                    <tr>
                                        <th class="px-4 py-3 font-medium">No</th>
                                        <th class="px-4 py-3 font-medium">No. Polisi</th>
                                        <th class="px-4 py-3 font-medium">Model</th>
                                        <th class="px-4 py-3 font-medium">Mekanik</th>
                                        <th class="px-4 py-3 font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @forelse($antreanAktif as $wo)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                            <td class="px-4 py-3 font-mono font-semibold">#{{ $wo->nomor_antrean }}</td>
                                            <td class="px-4 py-3 font-mono">{{ $wo->no_polisi }}</td>
                                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">{{ $wo->nama_model }}</td>
                                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $wo->mekanik }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium {{ $wo->status_wo === 'DIKERJAKAN' ? 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200' }}">
                                                    {{ $wo->status_wo }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                                Belum ada kendaraan dalam antrean aktif saat ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Zig-Zag Feature Section -->
        <section id="arsitektur" class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-800/40 py-14 lg:py-20">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 space-y-16">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div class="md:col-span-6">
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-3">
                            Pembagian antrean mekanik tertib tanpa bentrok
                        </h2>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed max-w-[60ch]">
                            Setiap mekanik hanya dapat menangani satu kendaraan aktif dalam satu waktu. Pengambilan antrean berikutnya selalu memprioritaskan nomor urut terdepan secara otomatis.
                        </p>
                    </div>
                    <div class="md:col-span-6 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-6 space-y-2.5 text-sm text-slate-700 dark:text-slate-300">
                        <div class="font-semibold text-slate-900 dark:text-white">Alur Pengambilan Tugas Mekanik</div>
                        <div class="text-slate-600 dark:text-slate-400">1. Sistem memeriksa apakah mekanik sedang mengerjakan unit lain.</div>
                        <div class="text-slate-600 dark:text-slate-400">2. Antrean terdepan dikunci agar tidak diambil mekanik lain.</div>
                        <div class="text-blue-700 dark:text-blue-400 font-medium">3. Status Work Order diperbarui menjadi Dikerjakan.</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div class="md:col-span-6 md:order-2">
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-3">
                            Kesesuaian suku cadang dan riwayat harga terjaga
                        </h2>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed max-w-[60ch]">
                            Setiap pemasangan suku cadang diperiksa kesesuaiannya dengan model motor serta ketersediaan stok, lalu harga transaksi dicatat tetap agar nota lama tidak berubah saat harga baru berlaku.
                        </p>
                    </div>
                    <div class="md:col-span-6 md:order-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-6 space-y-2 text-sm">
                        <div class="flex items-center justify-between py-2 border-b border-slate-200 dark:border-slate-800">
                            <span class="text-slate-600 dark:text-slate-400">Pemeriksaan model kendaraan</span>
                            <span class="text-xs font-medium text-blue-700 dark:text-blue-400">Otomatis</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-200 dark:border-slate-800">
                            <span class="text-slate-600 dark:text-slate-400">Validasi kilometer masuk</span>
                            <span class="text-xs font-medium text-blue-700 dark:text-blue-400">Aktif</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-600 dark:text-slate-400">Penyamaran kontak pada laporan</span>
                            <span class="text-xs font-medium text-blue-700 dark:text-blue-400">Terlindungi</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Service Catalog -->
        <section id="layanan" class="max-w-[1280px] mx-auto px-4 sm:px-6 py-14 lg:py-20">
            <div class="mb-8">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white mb-2">Daftar Jasa Servis</h2>
                <p class="text-slate-600 dark:text-slate-300">Tarif standar beserta interval pengingat servis berkala yang tercatat di sistem.</p>
            </div>
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 card-elevated overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-xs text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-5 py-3.5 font-medium">Kode</th>
                                <th class="px-5 py-3.5 font-medium">Nama Layanan</th>
                                <th class="px-5 py-3.5 font-medium">Interval Pengingat</th>
                                <th class="px-5 py-3.5 font-medium text-right">Tarif Jasa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($jasaServis as $jasa)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                    <td class="px-5 py-3.5 font-mono text-xs text-slate-600 dark:text-slate-400">{{ $jasa->kode_jasa }}</td>
                                    <td class="px-5 py-3.5 font-medium text-slate-900 dark:text-white">{{ $jasa->nama_jasa }}</td>
                                    <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300">
                                        @if($jasa->interval_km || $jasa->interval_bulan)
                                            {{ $jasa->interval_km ? number_format($jasa->interval_km, 0, ',', '.') . ' km' : '' }}
                                            {{ $jasa->interval_km && $jasa->interval_bulan ? ' / ' : '' }}
                                            {{ $jasa->interval_bulan ? $jasa->interval_bulan . ' bulan' : '' }}
                                        @else
                                            Sesuai kebutuhan
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono font-semibold text-slate-900 dark:text-white">
                                        Rp {{ number_format($jasa->harga_jasa, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">
                                        Belum ada data jasa servis yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 py-8">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-600 dark:text-slate-400">
            <div>MotoX Service Center &middot; Sistem Informasi Bengkel &amp; Servis Kendaraan</div>
            <div class="flex items-center gap-5">
                <a href="{{ route('login') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Daftar Pelanggan</a>
            </div>
        </div>
    </footer>
</body>
</html>
