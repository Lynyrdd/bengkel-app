<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard') | MotoX Service Center</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function () {
            const saved = localStorage.getItem('motox-theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        #desktop-sidebar.is-collapsed { width: 4.75rem; }
        #desktop-sidebar.is-collapsed .sidebar-label,
        #desktop-sidebar.is-collapsed .sidebar-brand-link { display: none; }
        #desktop-sidebar.is-collapsed .sidebar-header { justify-content: center; padding-left: 0; padding-right: 0; }
        #desktop-sidebar.is-collapsed .sidebar-nav-item { justify-content: center; padding-left: 0; padding-right: 0; gap: 0; }
    </style>
</head>
<body class="min-h-[100dvh] bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-50 font-sans antialiased transition-colors duration-200">
    <div class="min-h-[100dvh] flex">
        <!-- Desktop Sidebar -->
        <aside id="desktop-sidebar" class="print:hidden hidden lg:flex lg:flex-col lg:sticky lg:top-0 lg:h-[100dvh] w-64 shrink-0 border-r border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/95 transition-all duration-200">
            <div class="sidebar-header h-16 px-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="sidebar-brand-link flex items-center gap-2.5 text-slate-900 dark:text-white font-bold tracking-tight min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-blue-800 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75a4.5 4.5 0 01-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 11-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 016.336-4.486l-3.276 3.276a3.004 3.004 0 002.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852z"/>
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">MotoX Service</span>
                </a>
                <button type="button" data-sidebar-collapse aria-expanded="true" aria-label="Ciutkan navigasi" class="min-w-[36px] min-h-[36px] rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto px-3 py-5">
                @include('layouts.nav-items')
            </div>
        </aside>

        <!-- Mobile Drawer -->
        <div id="mobile-drawer-backdrop" class="fixed inset-0 z-[200] bg-slate-900/50 backdrop-blur-xs hidden lg:hidden"></div>
        <aside id="mobile-drawer" class="fixed inset-y-0 left-0 z-[300] w-72 max-w-[85vw] bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 transform -translate-x-full transition-transform duration-200 flex flex-col lg:hidden">
            <div class="h-16 px-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <span class="font-bold text-slate-900 dark:text-white">MotoX Service</span>
                <button type="button" data-drawer-close aria-label="Tutup menu" class="min-w-[44px] min-h-[44px] rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto px-3 py-5">
                @include('layouts.nav-items')
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="print:hidden sticky top-0 z-[100] h-16 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-drawer-open aria-expanded="false" aria-controls="mobile-drawer" class="lg:hidden min-w-[44px] min-h-[44px] px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center gap-2 text-sm font-medium">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                        <span>Menu</span>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold text-slate-900 dark:text-white truncate">@yield('judul', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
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
                        <a href="{{ route('profile.edit') }}" class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 hover:border-blue-500 text-sm transition-colors">
                            <span class="font-medium text-slate-800 dark:text-slate-100">{{ auth()->user()->name }}</span>
                            <span class="font-mono text-xs px-2 py-0.5 rounded-lg bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300 uppercase">{{ auth()->user()->role }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="min-h-[44px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-red-50 hover:text-red-700 hover:border-red-200 dark:hover:bg-red-950/40 dark:hover:text-red-300 text-sm font-medium transition-colors">
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-[1280px] w-full mx-auto">
                @if(session('sukses'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 px-4 py-3 text-sm text-emerald-900 dark:text-emerald-200 flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 text-emerald-600 dark:text-emerald-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('sukses') }}</span>
                    </div>
                @endif

                @if(session('galat'))
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/50 px-4 py-3 text-sm text-red-900 dark:text-red-200 flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 text-red-600 dark:text-red-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                        <span>{{ session('galat') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/50 px-4 py-3 text-sm text-red-900 dark:text-red-200">
                        <div class="font-semibold mb-1">Periksa kembali isian formulir:</div>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('isi')
            </main>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title" class="fixed inset-0 z-[300] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 shadow-xl">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 id="confirm-modal-title" class="text-base font-semibold text-slate-900 dark:text-white">Konfirmasi Tindakan</h2>
                    <p id="confirm-modal-message" class="mt-1.5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                </div>
            </div>
            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                <button type="button" id="confirm-modal-cancel" class="min-h-[44px] px-4 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-sm font-medium transition-colors">
                    Batal
                </button>
                <button type="button" id="confirm-modal-ok" class="min-h-[44px] px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition-colors">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</body>
</html>
