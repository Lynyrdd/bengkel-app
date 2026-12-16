<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelanggan | MotoX Service Center</title>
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
<body class="min-h-[100dvh] bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-50 font-sans antialiased flex flex-col justify-between transition-colors duration-200">
    <header class="w-full border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold text-slate-900 dark:text-white tracking-tight">MotoX Service Center</a>
            <button type="button" data-theme-toggle aria-label="Ubah tema" class="min-w-[44px] min-h-[44px] px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-medium">
                <span class="dark:hidden">Gelap</span>
                <span class="hidden dark:inline">Terang</span>
            </button>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 sm:p-8 card-elevated">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-1">Daftar Akun Pelanggan</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-6">Pantau antrean, riwayat servis, dan jadwal perawatan motor Anda.</p>

            @if($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/50 px-4 py-3 text-sm text-red-800 dark:text-red-200">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.proses') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Nama Lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}" required placeholder="Nama Lengkap Anda"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Nomor HP</label>
                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}" required placeholder="0812xxxxxxxx"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label for="alamat" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Alamat</label>
                    <input id="alamat" name="alamat" type="text" value="{{ old('alamat') }}" placeholder="Alamat domisili"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Kata Sandi</label>
                        <input id="password" name="password" type="password" required placeholder="Minimal 6 karakter"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Konfirmasi Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi"
                            class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>
                <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                    Daftar Akun
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-300">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-blue-700 dark:text-blue-400 hover:underline">Masuk</a>
            </p>
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-slate-500 dark:text-slate-400">
        MotoX Service Center
    </footer>
</body>
</html>
