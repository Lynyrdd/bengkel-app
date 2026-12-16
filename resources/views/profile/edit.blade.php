@extends('layouts.app')

@section('judul', 'Kelola Akun Pribadi')

@section('isi')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Data Pribadi -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white mb-1">Data Pribadi</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-5">Perbarui nama, email, dan informasi kontak akun Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium mb-1.5">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-1.5">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                @if($pelanggan)
                    <div>
                        <label for="no_hp" class="block text-sm font-medium mb-1.5">Nomor HP</label>
                        <input id="no_hp" name="no_hp" type="text" required value="{{ old('no_hp', $pelanggan->no_hp) }}"
                            class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-medium mb-1.5">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    </div>
                @endif

                @if($mekanik)
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 p-3.5 text-xs text-slate-600 dark:text-slate-300 flex items-center justify-between">
                        <span>Kode Mekanik: <strong class="font-mono">{{ $mekanik->kode_mekanik }}</strong></span>
                        <span>Komisi: <strong class="font-mono">{{ number_format($mekanik->persentase_komisi, 2) }}%</strong></span>
                    </div>
                @endif

                <div class="pt-2">
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Ganti Kata Sandi -->
        <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 card-elevated">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white mb-1">Ganti Kata Sandi</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300 mb-5">Masukkan kata sandi saat ini sebelum membuat kata sandi baru.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium mb-1.5">Kata Sandi Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1.5">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required placeholder="Minimal 6 karakter"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ulangi kata sandi baru"
                        class="w-full min-h-[44px] px-3.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="pt-2">
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm transition-colors">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
