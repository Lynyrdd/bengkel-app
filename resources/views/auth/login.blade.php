<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | MotoX Service Center</title>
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
            <button type="button" data-theme-toggle aria-label="Ubah tema" class="min-w-[44px] min-h-[44px] px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-medium flex items-center gap-2">
                <span class="dark:hidden">Gelap</span>
                <span class="hidden dark:inline">Terang</span>
            </button>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 sm:p-8 card-elevated">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white mb-1">Masuk ke Sistem</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-6">Gunakan email atau nama akun bengkel Anda.</p>

            @if($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/50 px-4 py-3 text-sm text-red-800 dark:text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Email atau Nama</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus placeholder="email@motox.test atau Nama"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required placeholder="Masukkan kata sandi"
                        class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 dark:focus:ring-offset-slate-800">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300 select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-blue-700 focus:ring-blue-600">
                    <span>Ingat sesi saya</span>
                </label>

                <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-700">
                <div class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-2">Akun uji cepat</div>
                <div class="grid grid-cols-2 gap-2">
                    @foreach([
                        ['Manajer', 'manajer@motox.test'],
                        ['Kasir', 'kasir@motox.test'],
                        ['Mekanik 1', 'mekanik1@motox.test'],
                        ['Pelanggan 1', 'pelanggan1@motox.test'],
                    ] as [$label, $email])
                        <button type="button" onclick="document.getElementById('username').value='{{ $email }}';document.getElementById('password').focus();" class="min-h-[40px] px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-left hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <div class="text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $label }}</div>
                            <div class="font-mono text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $email }}</div>
                        </button>
                    @endforeach
                </div>
            </div>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-300">
                Pelanggan baru? <a href="{{ route('register') }}" class="font-semibold text-blue-700 dark:text-blue-400 hover:underline">Daftar di sini</a>
            </p>
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-slate-500 dark:text-slate-400">
        MotoX Service Center
    </footer>
</body>
</html>
